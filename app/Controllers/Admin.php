<?php

namespace App\Controllers;

use App\Models\AdminUserModel;
use App\Models\CompanyProfileModel;
use App\Models\InquiryMessageModel;
use App\Models\InquiryModel;
use App\Models\InvoiceItemModel;
use App\Models\InvoiceModel;
use App\Libraries\InvoicePdfGenerator;
use App\Models\PortfolioProjectModel;
use App\Models\ProductModel;
use App\Models\ServiceCategoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Admin extends BaseController
{
    public function company(): string
    {
        $company = (new CompanyProfileModel())->find(1);
        if ($company === null) {
            throw new \RuntimeException('Company profile has not been initialized.');
        }

        return view('admin/company', [
            'title'     => 'Edit Company Profile | Teknik',
            'adminName' => session()->get('admin_name'),
            'company'   => $company,
        ]);
    }

    public function saveCompany()
    {
        $rules = [
            'company_name'        => 'required|min_length[2]|max_length[100]',
            'brand_subtitle'      => 'required|max_length[100]',
            'hero_eyebrow'        => 'required|max_length[100]',
            'hero_title'          => 'required|max_length[120]',
            'hero_accent'         => 'required|max_length[120]',
            'hero_description'    => 'required|max_length[2000]',
            'about_eyebrow'       => 'required|max_length[100]',
            'about_title'         => 'required|max_length[120]',
            'about_accent'        => 'required|max_length[120]',
            'about_description'   => 'required|max_length[2000]',
            'contact_eyebrow'     => 'required|max_length[100]',
            'contact_title'       => 'required|max_length[120]',
            'contact_accent'      => 'required|max_length[120]',
            'contact_description' => 'required|max_length[2000]',
            'phone'               => 'required|max_length[40]',
            'whatsapp'            => 'required|min_length[8]|max_length[30]',
            'email'               => 'required|valid_email|max_length[150]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('/admin/company')->withInput()->with('errors', $this->validator->getErrors());
        }

        $profile = new CompanyProfileModel();
        if ($profile->find(1) === null) {
            throw new \RuntimeException('Company profile has not been initialized.');
        }

        $data = [];
        foreach (array_keys($rules) as $field) {
            $data[$field] = trim((string) $this->request->getPost($field));
        }
        $profile->update(1, $data);

        return redirect()->to('/admin/company')->with('success', 'Company profile berhasil diperbarui.');
    }

    public function catalog(): string
    {
        $categories = new ServiceCategoryModel();
        $projects = new PortfolioProjectModel();
        $editCategoryId = (int) $this->request->getGet('edit_category');
        $editProjectId = (int) $this->request->getGet('edit_project');
        $editingCategory = $editCategoryId > 0 ? $categories->find($editCategoryId) : null;
        $editingProject = $editProjectId > 0 ? $projects->find($editProjectId) : null;

        if (($editCategoryId > 0 && $editingCategory === null) || ($editProjectId > 0 && $editingProject === null)) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('admin/catalog', [
            'title'           => 'Layanan & Portofolio | Teknik',
            'adminName'       => session()->get('admin_name'),
            'categories'      => $categories->orderBy('sort_order', 'ASC')->orderBy('name', 'ASC')->findAll(),
            'projects'        => $projects->forAdmin(),
            'editingCategory' => $editingCategory,
            'editingProject'  => $editingProject,
        ]);
    }

    public function products(): string
    {
        $products = new ProductModel();
        $editId = (int) $this->request->getGet('edit');
        $editing = $editId > 0 ? $products->find($editId) : null;

        if ($editId > 0 && $editing === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('admin/products', [
            'title'     => 'Katalog Barang | Teknik',
            'adminName' => session()->get('admin_name'),
            'products'  => $products->orderBy('name', 'ASC')->findAll(),
            'editing'   => $editing,
        ]);
    }

    public function saveProduct()
    {
        $products = new ProductModel();
        $id = (int) $this->request->getPost('id');
        $editing = $id > 0 ? $products->find($id) : null;
        if ($id > 0 && $editing === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $image = $this->request->getFile('image');
        $hasImageUpload = $image !== null && $image->getError() !== UPLOAD_ERR_NO_FILE;
        $name = trim((string) $this->request->getPost('name'));
        $purchasePriceText = trim((string) $this->request->getPost('purchase_price'));
        $hasPurchasePrice = $purchasePriceText !== '';
        $rules = [
            'name' => 'required|min_length[2]|max_length[200]',
        ];
        if ($editing === null || $hasPurchasePrice) {
            $rules['purchase_price'] = 'required|integer|greater_than_equal_to[0]|less_than_equal_to[869565217391]';
        }
        if ($editing === null || $hasImageUpload) {
            $rules['image'] = 'uploaded[image]|is_image[image]|mime_in[image,image/jpeg,image/png,image/webp]|max_size[image,5120]';
        }

        if (! $this->validate($rules) || mb_strlen($name) < 2) {
            return redirect()->to('/admin/products' . ($id > 0 ? '?edit=' . $id : ''))
                ->withInput()->with('errors', $this->validator->getErrors());
        }

        $purchasePrice = $editing['purchase_price'] ?? null;
        $unitPrice = (int) ($editing['unit_price'] ?? 0);
        if ($hasPurchasePrice && ! ctype_digit($purchasePriceText)) {
            return redirect()->to('/admin/products' . ($id > 0 ? '?edit=' . $id : ''))
                ->withInput()->with('errors', ['Harga beli harus berupa angka Rupiah yang valid.']);
        }
        if ($hasPurchasePrice) {
            $purchasePrice = (int) $purchasePriceText;
            $unitPrice = intdiv($purchasePrice * 115 + 50, 100);
        }

        $imagePath = $editing['image_path'] ?? null;
        $newImagePath = null;
        if ($hasImageUpload || $editing === null) {
            $newImagePath = $this->storeProductImage($image);
            $imagePath = $newImagePath;
        }

        $data = [
            'name'           => $name,
            'purchase_price' => $purchasePrice,
            'unit_price'     => $unitPrice,
            'image_path'     => $imagePath,
        ];
        $saved = $id > 0 ? $products->update($id, $data) : $products->insert($data);
        if ($saved === false || $saved === null) {
            if ($newImagePath !== null && ! $this->removeProductImage($newImagePath)) {
                throw new \RuntimeException('Product could not be saved and the newly uploaded image could not be cleaned up.');
            }
            throw new \RuntimeException('Product could not be saved.');
        }

        $message = 'Barang berhasil disimpan.';
        if ($newImagePath !== null && isset($editing['image_path']) && ! $this->removeProductImage($editing['image_path'])) {
            $message .= ' Foto lama tidak dapat dihapus dari penyimpanan.';
        }

        return redirect()->to('/admin/products')->with('success', $message);
    }

    public function deleteProduct(int $id)
    {
        $products = new ProductModel();
        $product = $products->find($id);
        if ($product === null) {
            throw PageNotFoundException::forPageNotFound();
        }
        if (! $products->delete($id)) {
            throw new \RuntimeException('Product could not be deleted.');
        }
        if (! $this->removeProductImage($product['image_path'])) {
            return redirect()->to('/admin/products')->with('error', 'Barang dihapus, tetapi file fotonya tidak dapat dihapus dari penyimpanan.');
        }

        return redirect()->to('/admin/products')->with('success', 'Barang berhasil dihapus.');
    }

    public function saveCategory()
    {
        $categories = new ServiceCategoryModel();
        $id = (int) $this->request->getPost('id');
        $editing = $id > 0 ? $categories->find($id) : null;
        if ($id > 0 && $editing === null) {
            throw PageNotFoundException::forPageNotFound();
        }
        $image = $this->request->getFile('image');
        $hasImageUpload = $image !== null && $image->getError() !== UPLOAD_ERR_NO_FILE;

        $slugRule = 'required|alpha_dash|max_length[120]|is_unique[service_categories.slug';
        if ($id > 0) {
            $slugRule .= ',id,' . $id;
        }
        $slugRule .= ']';
        $rules = [
            'name'              => 'required|min_length[2]|max_length[100]',
            'slug'              => $slugRule,
            'short_description' => 'required|max_length[500]',
            'description'       => 'required|min_length[10]|max_length[4000]',
            'icon'              => 'required|in_list[eye,sun,screen,queue,network]',
            'sort_order'        => 'permit_empty|integer|greater_than_equal_to[0]|less_than_equal_to[9999]',
        ];
        if ($hasImageUpload) {
            $rules['image'] = 'uploaded[image]|is_image[image]|mime_in[image,image/jpeg,image/png,image/webp]|max_size[image,5120]';
        }

        if (! $this->validate($rules)) {
            return redirect()->to('/admin/catalog' . ($id > 0 ? '?edit_category=' . $id : ''))
                ->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'              => trim((string) $this->request->getPost('name')),
            'slug'              => strtolower(trim((string) $this->request->getPost('slug'))),
            'short_description' => trim((string) $this->request->getPost('short_description')),
            'description'       => trim((string) $this->request->getPost('description')),
            'icon'              => (string) $this->request->getPost('icon'),
            'sort_order'        => (int) $this->request->getPost('sort_order'),
        ];

        if ($editing !== null && $editing['slug'] !== $data['slug']) {
            $inquiryCount = (new InquiryModel())->where('service', $editing['slug'])->countAllResults();
            if ($inquiryCount > 0) {
                return redirect()->to('/admin/catalog?edit_category=' . $id)
                    ->withInput()->with('error', 'Slug tidak dapat diubah karena sudah tercatat pada permintaan konsultasi.');
            }
        }

        $imagePath = $editing['image_path'] ?? null;
        $newImagePath = null;
        if ($hasImageUpload) {
            $newImagePath = $this->storeCategoryImage($image);
            $imagePath = $newImagePath;
        }
        $data['image_path'] = $imagePath;

        $saved = $id > 0 ? $categories->update($id, $data) : $categories->insert($data);
        if ($saved === false || $saved === null) {
            if ($newImagePath !== null && ! $this->removeCategoryImage($newImagePath)) {
                throw new \RuntimeException('Service category could not be saved and the uploaded image could not be cleaned up.');
            }
            throw new \RuntimeException('Service category could not be saved.');
        }

        $message = 'Kategori layanan berhasil disimpan.';
        if ($newImagePath !== null && isset($editing['image_path']) && ! $this->removeCategoryImage($editing['image_path'])) {
            $message .= ' Foto lama tidak dapat dihapus dari penyimpanan.';
        }

        return redirect()->to('/admin/catalog')->with('success', $message);
    }

    public function deleteCategory(int $id)
    {
        $categories = new ServiceCategoryModel();
        $category = $categories->find($id);
        if ($category === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        if ($categories->countAllResults() <= 1) {
            return redirect()->to('/admin/catalog')->with('error', 'Setidaknya satu kategori layanan harus tersedia.');
        }

        $projectCount = (new PortfolioProjectModel())->where('category_id', $id)->countAllResults();
        $inquiryCount = (new InquiryModel())->where('service', $category['slug'])->countAllResults();
        if ($projectCount > 0 || $inquiryCount > 0) {
            return redirect()->to('/admin/catalog')->with('error', 'Kategori yang sudah memiliki portofolio atau permintaan konsultasi tidak dapat dihapus.');
        }

        if (! $categories->delete($id)) {
            throw new \RuntimeException('Service category could not be deleted.');
        }
        if (! $this->removeCategoryImage($category['image_path'] ?? null)) {
            return redirect()->to('/admin/catalog')->with('error', 'Kategori dihapus, tetapi file fotonya tidak dapat dihapus dari penyimpanan.');
        }

        return redirect()->to('/admin/catalog')->with('success', 'Kategori layanan berhasil dihapus.');
    }

    public function saveProject()
    {
        $projects = new PortfolioProjectModel();
        $id = (int) $this->request->getPost('id');
        $editing = $id > 0 ? $projects->find($id) : null;
        if ($id > 0 && $editing === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $categoryId = (int) $this->request->getPost('category_id');
        if ((new ServiceCategoryModel())->find($categoryId) === null) {
            return redirect()->to('/admin/catalog' . ($id > 0 ? '?edit_project=' . $id : ''))
                ->withInput()->with('error', 'Pilih kategori layanan yang tersedia.');
        }

        $image = $this->request->getFile('image');
        $hasImageUpload = $image !== null && $image->getError() !== UPLOAD_ERR_NO_FILE;
        $rules = [
            'category_id' => 'required|integer',
            'title'       => 'required|min_length[2]|max_length[150]',
            'description' => 'required|min_length[10]|max_length[4000]',
            'location'    => 'permit_empty|max_length[160]',
            'completed_at' => 'permit_empty|valid_date[Y-m-d]',
        ];
        if ($editing === null || $hasImageUpload) {
            $rules['image'] = 'uploaded[image]|is_image[image]|mime_in[image,image/jpeg,image/png,image/webp]|max_size[image,5120]';
        }

        if (! $this->validate($rules)) {
            return redirect()->to('/admin/catalog' . ($id > 0 ? '?edit_project=' . $id : ''))
                ->withInput()->with('errors', $this->validator->getErrors());
        }

        $imagePath = $editing['image_path'] ?? null;
        $newImagePath = null;
        if ($hasImageUpload || $editing === null) {
            $newImagePath = $this->storePortfolioImage($image);
            $imagePath = $newImagePath;
        }

        $data = [
            'category_id'  => $categoryId,
            'title'        => trim((string) $this->request->getPost('title')),
            'description'  => trim((string) $this->request->getPost('description')),
            'location'     => trim((string) $this->request->getPost('location')) ?: null,
            'completed_at' => trim((string) $this->request->getPost('completed_at')) ?: null,
            'image_path'   => $imagePath,
        ];

        $saved = $id > 0 ? $projects->update($id, $data) : $projects->insert($data);
        if ($saved === false || $saved === null) {
            if ($newImagePath !== null && ! $this->removePortfolioImage($newImagePath)) {
                throw new \RuntimeException('Portfolio project could not be saved and the newly uploaded image could not be cleaned up.');
            }
            throw new \RuntimeException('Portfolio project could not be saved.');
        }

        $message = 'Detail pekerjaan berhasil disimpan.';
        if ($newImagePath !== null && isset($editing['image_path']) && ! $this->removePortfolioImage($editing['image_path'])) {
            $message .= ' Foto lama tidak dapat dihapus dari penyimpanan.';
        }

        return redirect()->to('/admin/catalog')->with('success', $message);
    }

    public function deleteProject(int $id)
    {
        $projects = new PortfolioProjectModel();
        $project = $projects->find($id);
        if ($project === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        if (! $projects->delete($id)) {
            throw new \RuntimeException('Portfolio project could not be deleted.');
        }

        if (! $this->removePortfolioImage($project['image_path'])) {
            return redirect()->to('/admin/catalog')->with('error', 'Detail pekerjaan dihapus, tetapi file fotonya tidak dapat dihapus dari penyimpanan.');
        }

        return redirect()->to('/admin/catalog')->with('success', 'Detail pekerjaan berhasil dihapus.');
    }

    public function inquiry(int $id): string
    {
        $inquiry = (new InquiryModel())->find($id);
        $invoice = (new InvoiceModel())->byInquiry($id);
        if ($inquiry === null || $invoice === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $items = (new InvoiceItemModel())->forInvoice((int) $invoice['id']);
        $services = (new ServiceCategoryModel())->getCatalog();

        return view('admin/inquiry', [
            'title'       => 'Permintaan ' . $invoice['invoice_number'] . ' | Teknik',
            'adminName'   => session()->get('admin_name'),
            'inquiry'     => $inquiry,
            'invoice'     => $invoice,
            'items'       => $items,
            'products'    => (new ProductModel())->orderBy('name', 'ASC')->findAll(),
            'serviceName' => $services[$inquiry['service']]['name'] ?? $inquiry['service'],
            'messages'    => (new InquiryMessageModel())->forInquiry($id),
        ]);
    }

    public function downloadInvoicePdf(int $id)
    {
        $invoices = new InvoiceModel();
        $invoice = $invoices->byInquiry($id);
        if ($invoice === null) {
            throw PageNotFoundException::forPageNotFound();
        }
        $invoice = $invoices->withInquiryById((int) $invoice['id']);
        if ($invoice === null) {
            throw PageNotFoundException::forPageNotFound();
        }
        if ($invoice['quote_published_at'] === null) {
            return redirect()->to('/admin/permintaan/' . $id)
                ->with('chat_error', 'PDF invoice tersedia setelah penawaran harga diterbitkan.');
        }

        $company = (new CompanyProfileModel())->find(1);
        if ($company === null) {
            throw new \RuntimeException('Company profile has not been initialized.');
        }

        $category = (new ServiceCategoryModel())->where('slug', $invoice['service'])->first();
        $items = (new InvoiceItemModel())->forInvoice((int) $invoice['id']);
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

    public function inquiryMessages(int $id)
    {
        if ((new InquiryModel())->find($id) === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $afterId = max(0, (int) $this->request->getGet('after'));

        return $this->response
            ->setHeader('Cache-Control', 'no-store, private')
            ->setJSON([
                'messages' => (new InquiryMessageModel())->afterId($id, $afterId),
            ]);
    }

    public function sendInquiryMessage(int $id)
    {
        $inquiry = (new InquiryModel())->find($id);
        if ($inquiry === null) {
            throw PageNotFoundException::forPageNotFound();
        }
        if (! $this->validate(['message' => 'required|min_length[1]|max_length[2000]'])) {
            return redirect()->to('/admin/permintaan/' . $id)
                ->withInput()->with('chat_error', 'Pesan wajib diisi dan maksimal 2.000 karakter.');
        }

        $saved = (new InquiryMessageModel())->insert([
            'inquiry_id'  => $id,
            'sender'      => 'admin',
            'sender_name' => (string) session()->get('admin_name'),
            'message'     => trim((string) $this->request->getPost('message')),
        ]);
        if ($saved === false || $saved === null) {
            throw new \RuntimeException('Admin message could not be saved.');
        }

        return redirect()->to('/admin/permintaan/' . $id . '#chat');
    }

    public function saveQuote(int $id)
    {
        $inquiry = (new InquiryModel())->find($id);
        $invoice = (new InvoiceModel())->byInquiry($id);
        if ($inquiry === null || $invoice === null) {
            throw PageNotFoundException::forPageNotFound();
        }
        if (! $this->validate(['quote_notes' => 'permit_empty|max_length[2000]'])) {
            return redirect()->to('/admin/permintaan/' . $id)
                ->withInput()->with('errors', $this->validator->getErrors());
        }

        $rawItems = $this->request->getPost('items');
        $items = [];
        $errors = [];
        if (! is_array($rawItems) || $rawItems === [] || count($rawItems) > 20) {
            $errors[] = 'Penawaran harus memiliki 1 sampai 20 item.';
        } else {
            foreach ($rawItems as $rawItem) {
                if (! is_array($rawItem)) {
                    $errors[] = 'Format item penawaran tidak valid.';
                    continue;
                }

                $description = trim((string) ($rawItem['description'] ?? ''));
                $quantityText = trim((string) ($rawItem['quantity'] ?? ''));
                $priceText = trim((string) ($rawItem['unit_price'] ?? ''));
                $quantity = filter_var($quantityText, FILTER_VALIDATE_INT);
                $unitPrice = ctype_digit($priceText) ? (int) $priceText : false;

                if ($description === '' || mb_strlen($description) > 200) {
                    $errors[] = 'Deskripsi setiap item wajib diisi dan maksimal 200 karakter.';
                    continue;
                }
                if ($quantity === false || $quantity < 1 || $quantity > 100000) {
                    $errors[] = 'Jumlah item harus berupa angka bulat antara 1 dan 100.000.';
                    continue;
                }
                if ($unitPrice === false || $unitPrice > 1000000000000) {
                    $errors[] = 'Harga satuan harus berupa angka Rupiah yang valid.';
                    continue;
                }
                if ($unitPrice > intdiv(PHP_INT_MAX, $quantity)) {
                    $errors[] = 'Subtotal item melebihi batas nilai yang dapat disimpan.';
                    continue;
                }

                $items[] = [
                    'description' => $description,
                    'quantity'    => $quantity,
                    'unit_price'  => $unitPrice,
                    'line_total'  => $quantity * $unitPrice,
                ];
            }
        }

        if ($errors !== []) {
            return redirect()->to('/admin/permintaan/' . $id)
                ->withInput()->with('errors', $errors);
        }

        $total = array_sum(array_column($items, 'line_total'));
        if ($total > PHP_INT_MAX) {
            return redirect()->to('/admin/permintaan/' . $id)
                ->withInput()->with('errors', ['Total penawaran melebihi batas nilai yang dapat disimpan.']);
        }

        $database = \Config\Database::connect();
        $database->transBegin();
        $invoiceItems = new InvoiceItemModel();
        if ($invoiceItems->where('invoice_id', $invoice['id'])->delete() === false) {
            $database->transRollback();
            throw new \RuntimeException('Existing quote items could not be replaced.');
        }

        foreach ($items as $index => $item) {
            $saved = $invoiceItems->insert([
                'invoice_id'  => $invoice['id'],
                'description' => $item['description'],
                'quantity'    => $item['quantity'],
                'unit_price'  => $item['unit_price'],
                'line_total'  => $item['line_total'],
                'sort_order'  => $index,
            ]);
            if ($saved === false || $saved === null) {
                $database->transRollback();
                throw new \RuntimeException('Quote item could not be saved.');
            }
        }

        $invoiceModel = new InvoiceModel();
        if (! $invoiceModel->update($invoice['id'], [
            'quote_notes'        => trim((string) $this->request->getPost('quote_notes')) ?: null,
            'quote_published_at' => date('Y-m-d H:i:s'),
            'signature_data'      => null,
            'signature_name'      => null,
            'signature_statement' => null,
            'signed_at'           => null,
        ])) {
            $database->transRollback();
            throw new \RuntimeException('Quote could not be published.');
        }

        $messageSaved = (new InquiryMessageModel())->insert([
            'inquiry_id'  => $id,
            'sender'      => 'admin',
            'sender_name' => (string) session()->get('admin_name'),
            'message'     => 'Penawaran harga telah dikirim. Silakan periksa rincian invoice.',
        ]);
        if ($messageSaved === false || $messageSaved === null || ! $database->transStatus()) {
            $database->transRollback();
            throw new \RuntimeException('Quote notification could not be saved.');
        }
        $database->transCommit();

        return redirect()->to('/admin/permintaan/' . $id)->with('success', 'Penawaran berhasil diterbitkan dan dikirim kepada pelanggan.');
    }

    public function users(): string
    {
        $admins = new AdminUserModel();
        $editId = (int) $this->request->getGet('edit');
        $editing = $editId > 0 ? $admins->find($editId) : null;

        if ($editId > 0 && $editing === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('admin/users', [
            'title'     => 'Kelola Pengguna | Teknik',
            'adminName' => session()->get('admin_name'),
            'users'     => $admins->orderBy('name')->findAll(),
            'editing'   => $editing,
            'currentId' => (int) session()->get('admin_id'),
        ]);
    }

    public function saveUser()
    {
        $admins = new AdminUserModel();
        $id = (int) $this->request->getPost('id');
        $editing = $id > 0 ? $admins->find($id) : null;

        if ($id > 0 && $editing === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $password = (string) $this->request->getPost('password');
        if ($id === (int) session()->get('admin_id') && $password !== '') {
            return redirect()->to('/admin/users?edit=' . $id)
                ->with('error', 'Gunakan menu Ganti kata sandi untuk mengubah kata sandi akun Anda.');
        }

        $emailRule = 'required|valid_email|max_length[150]|is_unique[admin_users.email';
        if ($id > 0) {
            $emailRule .= ',id,' . $id;
        }
        $emailRule .= ']';
        $rules = [
            'name'  => 'required|min_length[2]|max_length[100]',
            'email' => $emailRule,
            'phone' => $id === 0 ? 'required|min_length[8]|max_length[25]' : 'permit_empty|max_length[25]',
        ];
        if ($id === 0) {
            $rules['password'] = 'required|min_length[8]|max_length[200]';
        } elseif ($password !== '') {
            $rules['password'] = 'min_length[8]|max_length[200]';
        }

        if (! $this->validate($rules, [
            'name' => [
                'required'   => 'Nama wajib diisi.',
                'min_length' => 'Nama minimal 2 karakter.',
                'max_length' => 'Nama maksimal 100 karakter.',
            ],
            'email' => [
                'required'    => 'Email wajib diisi.',
                'valid_email' => 'Masukkan alamat email yang valid.',
                'max_length'  => 'Email maksimal 150 karakter.',
                'is_unique'   => 'Email tersebut sudah digunakan.',
            ],
            'password' => [
                'required'   => 'Kata sandi wajib diisi.',
                'min_length' => 'Kata sandi minimal 8 karakter.',
                'max_length' => 'Kata sandi maksimal 200 karakter.',
            ],
        ])) {
            $target = $id > 0 ? '/admin/users?edit=' . $id : '/admin/users';
            return redirect()->to($target)->withInput()->with('errors', $this->validator->getErrors());
        }

        $phone = trim((string) $this->request->getPost('phone'));
        $phoneDigits = preg_replace('/\D+/', '', $phone) ?? '';
        if ($phone !== '' && (! preg_match('/^[+0-9\s().-]+$/', $phone) || strlen($phoneDigits) < 8 || strlen($phoneDigits) > 15)) {
            $target = $id > 0 ? '/admin/users?edit=' . $id : '/admin/users';
            return redirect()->to($target)->withInput()
                ->with('errors', ['Nomor telepon harus berisi 8 sampai 15 digit, gunakan kode negara untuk WhatsApp.']);
        }

        $data = [
            'name'  => trim((string) $this->request->getPost('name')),
            'email' => strtolower(trim((string) $this->request->getPost('email'))),
            'phone' => $phone !== '' ? $phone : ($editing['phone'] ?? null),
        ];
        if ($id === 0 || $password !== '') {
            $data['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
            $data['must_change_password'] = 1;
        }

        if ($id > 0) {
            $admins->update($id, $data);
            if ($id === (int) session()->get('admin_id')) {
                session()->set('admin_name', $data['name']);
            }
        } else {
            $admins->insert($data);
        }

        return redirect()->to('/admin/users')->with('success', $id > 0 ? 'Pengguna berhasil diperbarui.' : 'Pengguna berhasil ditambahkan.');
    }

    public function deleteUser(int $id)
    {
        $admins = new AdminUserModel();
        if ($id === (int) session()->get('admin_id')) {
            return redirect()->to('/admin/users')->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }
        if ($admins->find($id) === null) {
            throw PageNotFoundException::forPageNotFound();
        }
        if ($admins->countAllResults() <= 1) {
            return redirect()->to('/admin/users')->with('error', 'Pengguna admin terakhir tidak dapat dihapus.');
        }

        $admins->delete($id);

        return redirect()->to('/admin/users')->with('success', 'Pengguna berhasil dihapus.');
    }

    public function password(): string
    {
        return view('admin/password', [
            'title'     => 'Ganti Kata Sandi | Teknik',
            'adminName' => session()->get('admin_name'),
            'required'  => (bool) session()->get('admin_must_change_password'),
        ]);
    }

    public function updatePassword()
    {
        $rules = [
            'current_password' => 'required|max_length[200]',
            'password'         => 'required|min_length[8]|max_length[200]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules, [
            'current_password' => ['required' => 'Kata sandi saat ini wajib diisi.'],
            'password' => [
                'required'   => 'Kata sandi baru wajib diisi.',
                'min_length' => 'Kata sandi baru minimal 8 karakter.',
                'max_length' => 'Kata sandi baru terlalu panjang.',
            ],
            'password_confirm' => [
                'required' => 'Ulangi kata sandi baru.',
                'matches'  => 'Konfirmasi kata sandi tidak sama.',
            ],
        ])) {
            return redirect()->to('/admin/password')->withInput()->with('errors', $this->validator->getErrors());
        }

        $admins = new AdminUserModel();
        $admin = $admins->find(session()->get('admin_id'));
        if ($admin === null || ! password_verify((string) $this->request->getPost('current_password'), $admin['password_hash'])) {
            return redirect()->to('/admin/password')->with('error', 'Kata sandi saat ini tidak sesuai.');
        }

        if (! $admins->update($admin['id'], [
            'password_hash'        => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'must_change_password' => 0,
        ])) {
            log_message('error', 'Failed to update password for admin ID {id}.', ['id' => $admin['id']]);

            return redirect()->to('/admin/password')->with('error', 'Kata sandi gagal disimpan. Silakan coba lagi.');
        }

        session()->set('admin_must_change_password', false);

        return redirect()->to('/admin')->with('success', 'Kata sandi berhasil diperbarui.');
    }

    public function index(): string
    {
        $inquiries = new InquiryModel();
        $latestInquiries = $inquiries->orderBy('created_at', 'DESC')->findAll(50);
        $invoicesByInquiry = [];
        if ($latestInquiries !== []) {
            foreach ((new InvoiceModel())->whereIn('inquiry_id', array_column($latestInquiries, 'id'))->findAll() as $invoice) {
                $invoicesByInquiry[(int) $invoice['inquiry_id']] = $invoice;
            }
        }

        return view('admin/dashboard', [
            'title'      => 'Dashboard Admin | Teknik',
            'adminName'  => session()->get('admin_name'),
            'total'      => $inquiries->countAllResults(),
            'newCount'   => $inquiries->where('status', 'baru')->countAllResults(),
            'progress'   => $inquiries->where('status', 'diproses')->countAllResults(),
            'completed'  => $inquiries->where('status', 'selesai')->countAllResults(),
            'inquiries'  => $latestInquiries,
            'invoicesByInquiry' => $invoicesByInquiry,
            'services'          => (new ServiceCategoryModel())->getCatalog(),
        ]);
    }

    private function storePortfolioImage($image): string
    {
        return $this->storeImageUpload($image, 'projects');
    }

    private function storeProductImage($image): string
    {
        return $this->storeImageUpload($image, 'products');
    }

    private function removePortfolioImage(string $imagePath): bool
    {
        return $this->removeStoredImage($imagePath, 'projects');
    }

    private function removeProductImage(string $imagePath): bool
    {
        return $this->removeStoredImage($imagePath, 'products');
    }

    private function storeCategoryImage($image): string
    {
        return $this->storeImageUpload($image, 'categories');
    }

    private function removeCategoryImage(?string $imagePath): bool
    {
        return $imagePath === null || $imagePath === ''
            ? true
            : $this->removeStoredImage($imagePath, 'categories');
    }

    private function storeImageUpload($image, string $directoryName): string
    {
        if (! in_array($directoryName, ['projects', 'products', 'categories'], true)) {
            throw new \InvalidArgumentException('Unsupported image upload directory.');
        }
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];
        $mime = $image->getMimeType();
        if (! isset($extensions[$mime])) {
            throw new \RuntimeException('Unsupported image type.');
        }

        $directory = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . $directoryName;
        if (! is_dir($directory) && ! mkdir($directory, 0755, true) && ! is_dir($directory)) {
            throw new \RuntimeException('Image upload directory could not be created.');
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
        if (! $image->move($directory, $filename)) {
            throw new \RuntimeException('Image could not be stored.');
        }

        return 'uploads/' . $directoryName . '/' . $filename;
    }

    private function removeStoredImage(string $imagePath, string $directoryName): bool
    {
        if (! in_array($directoryName, ['projects', 'products', 'categories'], true)
            || ! preg_match('~^uploads/' . preg_quote($directoryName, '~') . '/[a-f0-9]{32}\.(?:jpg|png|webp)$~D', $imagePath)
        ) {
            return false;
        }

        $path = FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $imagePath);
        return ! is_file($path) || unlink($path);
    }

    public function updateStatus(int $id)
    {
        $status = (string) $this->request->getPost('status');
        if (! in_array($status, ['baru', 'diproses', 'selesai'], true)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $inquiries = new InquiryModel();
        if ($inquiries->find($id) === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $inquiries->update($id, ['status' => $status]);

        return redirect()->to('/admin')->with('success', 'Status permintaan berhasil diperbarui.');
    }

    public function deleteInquiry(int $id)
    {
        $inquiries = new InquiryModel();
        if ($inquiries->find($id) === null) {
            throw PageNotFoundException::forPageNotFound();
        }
        if (! $inquiries->delete($id)) {
            throw new \RuntimeException('Consultation request could not be deleted.');
        }

        return redirect()->to('/admin')->with('success', 'Permintaan konsultasi beserta invoice dan percakapan terkait berhasil dihapus.');
    }
}
