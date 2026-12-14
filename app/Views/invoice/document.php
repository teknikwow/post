<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice <?= esc($invoice['invoice_number']) ?></title>
    <style>
        @page { margin: 22mm 16mm; }
        body { margin: 0; padding: 0; color: #172321; background: #fff; font: 11px "DejaVu Sans", Arial, sans-serif; }
        .invoice-sheet { width: 100%; margin: 0 auto; background: #fff; }
        header, .invoice-meta { display: table; width: 100%; table-layout: fixed; }
        header { padding-bottom: 18px; border-bottom: 2px solid #172321; }
        header > div, .invoice-meta > div { display: table-cell; width: 50%; vertical-align: top; }
        header > div:last-child, .invoice-meta > div:last-child { text-align: right; }
        h1 { margin: 0 0 8px; font-size: 20px; }
        h2 { margin: 0; font-size: 15px; }
        p { line-height: 1.6; }
        .muted { color: #68746d; }
        .invoice-meta { margin: 22px 0; }
        .invoice-meta p { margin: 5px 0; }
        table { width: 100%; margin-top: 16px; border-collapse: collapse; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
        th, td { padding: 9px 7px; border-bottom: 1px solid #e1e5df; text-align: left; }
        th:last-child, td:last-child { text-align: right; }
        .total { margin-top: 18px; text-align: right; font-size: 15px; font-weight: 700; }
        .notes { margin-top: 24px; padding: 13px; background: #f4f6f1; }
        .approval { margin-top: 24px; padding: 16px; border: 1px solid #dfe5dc; page-break-inside: avoid; }
        .approval img { display: block; max-width: 100%; height: 80px; border-bottom: 1px solid #cbd3c9; }
    </style>
</head>
<body>
    <main class="invoice-sheet">
        <header>
            <div><h1><?= esc($company['company_name']) ?></h1><p class="muted"><?= esc($company['phone']) ?><br><?= esc($company['email']) ?></p></div>
            <div><h2>PENAWARAN HARGA</h2><p><strong><?= esc($invoice['invoice_number']) ?></strong><br><span class="muted">Diterbitkan <?= esc(date('d/m/Y', strtotime($invoice['quote_published_at']))) ?></span></p></div>
        </header>
        <section class="invoice-meta">
            <div><p class="muted">DITUJUKAN KEPADA</p><strong><?= esc($invoice['name']) ?></strong><br><?= esc($invoice['phone']) ?><br><?= esc($invoice['email']) ?></div>
            <div><p class="muted">PERMINTAAN</p><strong><?= esc($service_name) ?></strong><br><span class="muted"><?= esc(date('d/m/Y', strtotime($invoice['inquiry_created_at']))) ?></span></div>
        </section>
        <table>
            <thead><tr><th>Deskripsi</th><th>Jumlah</th><th>Harga satuan</th><th>Subtotal</th></tr></thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= esc($item['description']) ?></td>
                    <td><?= esc((string) $item['quantity']) ?></td>
                    <td>Rp <?= esc(number_format((float) $item['unit_price'], 0, ',', '.')) ?></td>
                    <td>Rp <?= esc(number_format((float) $item['line_total'], 0, ',', '.')) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <div class="total">Total&nbsp; Rp <?= esc(number_format((float) $total, 0, ',', '.')) ?></div>
        <?php if ($invoice['quote_notes'] !== null && $invoice['quote_notes'] !== ''): ?><div class="notes"><strong>Catatan</strong><p><?= nl2br(esc($invoice['quote_notes'])) ?></p></div><?php endif; ?>
        <?php if ($invoice['signed_at'] !== null && $invoice['signature_data'] !== null && $invoice['signature_name'] !== null && $invoice['signature_statement'] !== null): ?>
            <section class="approval">
                <h2>Persetujuan pelanggan</h2>
                <p><?= esc($invoice['signature_statement']) ?></p>
                <img src="data:image/png;base64,<?= esc($invoice['signature_data']) ?>" alt="Tanda tangan <?= esc($invoice['signature_name']) ?>">
                <p><strong><?= esc($invoice['signature_name']) ?></strong><br><span class="muted">Ditandatangani <?= esc(date('d/m/Y H:i', strtotime($invoice['signed_at']))) ?></span></p>
            </section>
        <?php endif; ?>
        <p class="muted">Dokumen ini berisi penawaran harga untuk permintaan konsultasi dan bukan bukti pembayaran.</p>
    </main>
</body>
</html>
