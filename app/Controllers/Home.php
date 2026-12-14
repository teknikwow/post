<?php

namespace App\Controllers;

use App\Models\CompanyProfileModel;
use App\Models\InquiryMessageModel;
use App\Models\InquiryModel;
use App\Models\InvoiceItemModel;
use App\Models\InvoiceModel;
use App\Libraries\InvoicePdfGenerator;
use App\Models\PortfolioProjectModel;
use App\Models\ServiceCategoryModel;
use App\Libraries\WhatsAppNotificationService;
use CodeIgniter\Exceptions\PageNotFoundException;

class Home extends BaseController
{
    private const ACCEPTANCE_STATEMENT = 'Saya menyetujui harga yang ditawarkan dengan DP 50% di awal pembayaran, lunas setelah pekerjaan selesai.';
    private const MAX_SIGNATURE_DATA_LENGTH = 400000;

    public function index(): string
    {
        $company = (new CompanyProfileModel())->find(1);
        if ($company === null) {
            throw new \RuntimeException('Company profile has not been initialized.');
        }

        return view('home', [
            'title'      => 'Instalasi CCTV, Solar Panel & Jaringan | ' . $company['company_name'],
            'company'    => $company,
            'services'   => (new ServiceCategoryModel())->getCatalog(),
        ]);
    }

    public function category(string $slug): string
    {
        $category = (new ServiceCategoryModel())->where('slug', $slug)->first();
        if ($category === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $company = (new CompanyProfileModel())->find(1);
        if ($company === null) {
            throw new \RuntimeException('Company profile has not been initialized.');
        }

        return view('portfolio/category', [
            'title'    => $category['name'] . ' | ' . $company['company_name'],
            'company'  => $company,
            'category' => $category,
            'projects' => (new PortfolioProjectModel())->forCategory((int) $category['id']),
        ]);
    }

    public function project(int $id): string
    {
        $project = (new PortfolioProjectModel())->withCategory($id);
        if ($project === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $company = (new CompanyProfileModel())->find(1);
        if ($company === null) {
            throw new \RuntimeException('Company profile has not been initialized.');
        }

        return view('portfolio/detail', [
            'title'   => $project['title'] . ' | ' . $company['company_name'],
            'company' => $company,
            'project' => $project,
        ]);
    }

    public function submitInquiry()
    {
        $services = (new ServiceCategoryModel())->getCatalog();
        if ($services === []) {
            throw new \RuntimeException('At least one service category must be available.');
        }

        $rules = [
            'name'    => 'required|min_length[2]|max_length[100]',
            'email'   => 'required|valid_email|max_length[150]',
            'phone'   => 'required|min_length[8]|max_length[25]',
            'service' => 'required|in_list[' . implode(',', array_keys($services)) . ']',
            'message' => 'required|min_length[10]|max_length[2000]',
        ];

        $messages = [
            'name' => [
                'required'   => 'Nama wajib diisi.',
                'min_length' => 'Nama harus terdiri dari minimal 2 karakter.',
                'max_length' => 'Nama tidak boleh melebihi 100 karakter.',
            ],
            'email' => [
                'required'    => 'Email wajib diisi.',
                'valid_email' => 'Masukkan alamat email yang valid.',
                'max_length'  => 'Email tidak boleh melebihi 150 karakter.',
            ],
            'phone' => [
                'required'   => 'Nomor telepon wajib diisi.',
                'min_length' => 'Nomor telepon minimal 8 karakter.',
                'max_length' => 'Nomor telepon tidak boleh melebihi 25 karakter.',
            ],
            'service' => [
                'required' => 'Silakan pilih layanan.',
                'in_list'  => 'Layanan yang dipilih tidak valid.',
            ],
            'message' => [
                'required'   => 'Pesan wajib diisi.',
                'min_length' => 'Pesan harus terdiri dari minimal 10 karakter.',
                'max_length' => 'Pesan tidak boleh melebihi 2.000 karakter.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->to('/#kontak')->withInput()->with('errors', $this->validator->getErrors());
        }

        $database = \Config\Database::connect();
        $database->transBegin();

        $inquiryId = (new InquiryModel())->insert([
            'name'    => trim((string) $this->request->getPost('name')),
            'email'   => trim((string) $this->request->getPost('email')),
            'phone'   => trim((string) $this->request->getPost('phone')),
            'service' => (string) $this->request->getPost('service'),
            'message' => trim((string) $this->request->getPost('message')),
            'status'  => 'baru',
        ], true);
        if ($inquiryId === false || $inquiryId === null) {
            $database->transRollback();
            throw new \RuntimeException('Consultation request could not be saved.');
        }

        $invoiceNumber = $this->generateInvoiceNumber();
        $invoiceId = (new InvoiceModel())->insert([
            'inquiry_id'     => $inquiryId,
            'invoice_number' => $invoiceNumber,
        ], true);
        if ($invoiceId === false || $invoiceId === null || ! $database->transStatus()) {
            $database->transRollback();
            throw new \RuntimeException('Invoice number could not be created for the consultation request.');
        }
        $database->transCommit();

        session()->set('verified_invoice_id', (int) $invoiceId);
        (new WhatsAppNotificationService())->notifyAdminOfNewInquiry((int) $inquiryId, $invoiceNumber);

        return redirect()->to('/invoice/' . $invoiceNumber)->with(
            'success',
            'Permintaan Anda berhasil dikirim. Invoice ' . $invoiceNumber . ' sudah dibuat; Anda dapat langsung melanjutkan percakapan di halaman ini.'
        );
    }

    public function searchInvoice()
    {
        $rules = ['invoice_number' => 'required|max_length[32]'];
        if (! $this->validate($rules)) {
            return redirect()->to('/#invoice')->with('invoice_error', 'Masukkan nomor invoice yang valid.');
        }

        $invoiceNumber = strtoupper(trim((string) $this->request->getPost('invoice_number')));
        if (! preg_match('~^(?:INV[A-F0-9]{20}|INV-[0-9]{8}-[A-F0-9]{10}|INV-[0-9]{4,})$~', $invoiceNumber)) {
            return redirect()->to('/#invoice')->with('invoice_error', 'Nomor invoice tidak valid atau tidak ditemukan.');
        }

        $invoice = (new InvoiceModel())->withInquiryByNumber($invoiceNumber);
        if ($invoice === null) {
            return redirect()->to('/#invoice')->with('invoice_error', 'Nomor invoice tidak valid atau tidak ditemukan.');
        }

        session()->set('verified_invoice_id', (int) $invoice['id']);

        return redirect()->to('/invoice/' . $invoice['invoice_number']);
    }

    public function invoice(string $invoiceNumber)
    {
        $invoice = $this->verifiedInvoice($invoiceNumber);
        if ($invoice === null) {
            return redirect()->to('/#invoice')->with('invoice_error', 'Masukkan nomor invoice untuk membuka percakapan.');
        }

        $company = (new CompanyProfileModel())->find(1);
        if ($company === null) {
            throw new \RuntimeException('Company profile has not been initialized.');
        }

        $category = (new ServiceCategoryModel())->where('slug', $invoice['service'])->first();
        $items = (new InvoiceItemModel())->forInvoice((int) $invoice['id']);

        $page = view('invoice/chat', [
            'title'   => 'Invoice ' . $invoice['invoice_number'] . ' | ' . $company['company_name'],
            'company' => $company,
            'invoice' => $invoice,
            'serviceName' => $category['name'] ?? $invoice['service'],
            'items'   => $items,
            'total'   => array_sum(array_column($items, 'line_total')),
            'messages' => (new InquiryMessageModel())->forInquiry((int) $invoice['inquiry_id']),
            'acceptanceStatement' => self::ACCEPTANCE_STATEMENT,
        ]);
        return $this->response
            ->setHeader('Cache-Control', 'no-store, private')
            ->setBody($page);
    }

    public function invoiceMessages(string $invoiceNumber)
    {
        $invoice = $this->verifiedInvoice($invoiceNumber);
        if ($invoice === null) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Invoice access is not available.']);
        }

        $afterId = max(0, (int) $this->request->getGet('after'));

        return $this->response
            ->setHeader('Cache-Control', 'no-store, private')
            ->setJSON([
                'messages' => (new InquiryMessageModel())->afterId((int) $invoice['inquiry_id'], $afterId),
            ]);
    }

    public function sendInvoiceMessage(string $invoiceNumber)
    {
        $invoice = $this->verifiedInvoice($invoiceNumber);
        if ($invoice === null) {
            return redirect()->to('/#invoice')->with('invoice_error', 'Masukkan nomor invoice untuk mengirim pesan.');
        }
        if (! $this->validate(['message' => 'required|min_length[1]|max_length[2000]'])) {
            return redirect()->to('/invoice/' . $invoice['invoice_number'] . '#chat')
                ->withInput()->with('chat_error', 'Pesan wajib diisi dan maksimal 2.000 karakter.');
        }

        $saved = (new InquiryMessageModel())->insert([
            'inquiry_id'  => $invoice['inquiry_id'],
            'sender'      => 'customer',
            'sender_name' => $invoice['name'],
            'message'     => trim((string) $this->request->getPost('message')),
        ]);
        if ($saved === false || $saved === null) {
            throw new \RuntimeException('Customer message could not be saved.');
        }

        return redirect()->to('/invoice/' . $invoice['invoice_number'] . '#chat');
    }

    public function signInvoice(string $invoiceNumber)
    {
        $invoice = $this->verifiedInvoice($invoiceNumber);
        if ($invoice === null) {
            return redirect()->to('/#invoice')->with('invoice_error', 'Masukkan nomor invoice untuk menyetujui penawaran.');
        }
        if ($invoice['quote_published_at'] === null) {
            return redirect()->to('/invoice/' . $invoice['invoice_number'])
                ->with('chat_error', 'Tanda tangan dapat diberikan setelah admin mengirimkan penawaran harga.');
        }
        if ($invoice['signed_at'] !== null) {
            return redirect()->to('/invoice/' . $invoice['invoice_number'])
                ->with('success', 'Persetujuan penawaran Anda sudah tersimpan.');
        }
        if ($this->request->getPost('confirm_acceptance') !== '1') {
            return redirect()->to('/invoice/' . $invoice['invoice_number'])
                ->with('chat_error', 'Centang persetujuan sebelum mengirim tanda tangan.');
        }
        $signerName = trim((string) $this->request->getPost('signer_name'));
        if (! $this->validate(['signer_name' => 'required|min_length[2]|max_length[100]'])
            || mb_strlen($signerName) < 2
        ) {
            return redirect()->to('/invoice/' . $invoice['invoice_number'])
                ->withInput()->with('chat_error', 'Nama penandatangan wajib diisi (2–100 karakter).');
        }

        $signatureData = (string) $this->request->getPost('signature_data');
        if (strlen($signatureData) > self::MAX_SIGNATURE_DATA_LENGTH
            || ! preg_match('#^data:image/png;base64,([A-Za-z0-9+/]+={0,2})$#D', $signatureData, $matches)
        ) {
            return redirect()->to('/invoice/' . $invoice['invoice_number'])
                ->with('chat_error', 'Tanda tangan tidak valid. Silakan gambar ulang tanda tangan Anda.');
        }

        $png = base64_decode($matches[1], true);
        if ($png === false || strlen($png) < 24 || substr($png, 0, 8) !== "\x89PNG\r\n\x1a\n") {
            return redirect()->to('/invoice/' . $invoice['invoice_number'])
                ->with('chat_error', 'Format tanda tangan tidak valid. Silakan gambar ulang tanda tangan Anda.');
        }
        $dimensions = unpack('Nwidth/Nheight', substr($png, 16, 8));
        if ($dimensions === false || $dimensions['width'] < 1 || $dimensions['width'] > 4096
            || $dimensions['height'] < 1 || $dimensions['height'] > 1200
        ) {
            return redirect()->to('/invoice/' . $invoice['invoice_number'])
                ->with('chat_error', 'Ukuran tanda tangan tidak valid. Silakan gambar ulang tanda tangan Anda.');
        }

        $database = \Config\Database::connect();
        $database->transBegin();
        $saved = (new InvoiceModel())->update($invoice['id'], [
            'signature_data'      => $matches[1],
            'signature_name'      => $signerName,
            'signature_statement' => self::ACCEPTANCE_STATEMENT,
            'signed_at'           => date('Y-m-d H:i:s'),
        ]);
        if (! $saved || ! $database->transStatus()) {
            $database->transRollback();
            throw new \RuntimeException('Customer invoice approval could not be saved.');
        }
        $database->transCommit();

        return redirect()->to('/invoice/' . $invoice['invoice_number'])
            ->with('success', 'Persetujuan dan tanda tangan Anda berhasil disimpan. Invoice kini dapat diunduh.');
    }

    public function downloadInvoice(string $invoiceNumber)
    {
        $invoice = $this->verifiedInvoice($invoiceNumber);
        if ($invoice === null) {
            return redirect()->to('/#invoice')->with('invoice_error', 'Masukkan nomor invoice untuk mengunduh dokumen.');
        }
        if ($invoice['quote_published_at'] === null) {
            return redirect()->to('/invoice/' . $invoice['invoice_number'])
                ->with('chat_error', 'Invoice dapat diunduh setelah admin mengirimkan penawaran harga.');
        }
        if ($invoice['signed_at'] === null || $invoice['signature_data'] === null
            || $invoice['signature_name'] === null || $invoice['signature_statement'] === null
        ) {
            return redirect()->to('/invoice/' . $invoice['invoice_number'])
                ->with('chat_error', 'Setujui penawaran dan tanda tangani terlebih dahulu sebelum mengunduh invoice.');
        }

        $company = (new CompanyProfileModel())->find(1);
        if ($company === null) {
            throw new \RuntimeException('Company profile has not been initialized.');
        }

        $items = (new InvoiceItemModel())->forInvoice((int) $invoice['id']);
        $category = (new ServiceCategoryModel())->where('slug', $invoice['service'])->first();
        $pdf = (new InvoicePdfGenerator())->generate(
            $invoice,
            $items,
            $company,
            $category['name'] ?? $invoice['service']
        );
        $fileName = 'invoice-' . preg_replace('/[^A-Za-z0-9_-]/', '-', $invoice['invoice_number']) . '.pdf';

        return $this->response
            ->setHeader('Cache-Control', 'no-store, private')
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $fileName . '"')
            ->setBody($pdf);
    }

    private function verifiedInvoice(string $invoiceNumber): ?array
    {
        $invoiceId = (int) session()->get('verified_invoice_id');
        if ($invoiceId < 1) {
            return null;
        }

        $invoice = (new InvoiceModel())->withInquiryById($invoiceId);
        if ($invoice === null || ! hash_equals($invoice['invoice_number'], strtoupper($invoiceNumber))) {
            return null;
        }

        return $invoice;
    }

    private function generateInvoiceNumber(): string
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $invoiceNumber = 'INV' . strtoupper(bin2hex(random_bytes(10)));
            if ((new InvoiceModel())->where('invoice_number', $invoiceNumber)->first() === null) {
                return $invoiceNumber;
            }
        }

        throw new \RuntimeException('A unique invoice number could not be generated.');
    }
}
