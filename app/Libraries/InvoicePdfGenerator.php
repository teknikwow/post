<?php

namespace App\Libraries;

use Dompdf\Dompdf;
use Dompdf\Options;

class InvoicePdfGenerator
{
    public function generate(array $invoice, array $items, array $company, string $serviceName): string
    {
        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isRemoteEnabled', false);
        $options->set('isPhpEnabled', false);
        $options->set('isJavascriptEnabled', false);
        $options->set('chroot', ROOTPATH);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml(view('invoice/document', [
            'company'      => $company,
            'invoice'      => $invoice,
            'service_name' => $serviceName,
            'items'        => $items,
            'total'        => array_sum(array_column($items, 'line_total')),
        ]), 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->output();
    }
}
