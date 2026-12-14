<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/site.css') ?>">
    <script src="<?= base_url('assets/js/admin.js') ?>" defer></script>
    <script src="<?= base_url('assets/js/inquiry-admin.js') ?>" defer></script>
    <script src="<?= base_url('assets/js/invoice-chat.js') ?>" defer></script>
</head>
<body class="admin-body">
    <div class="admin-shell">
        <aside class="admin-sidebar" id="admin-sidebar">
            <a class="brand brand-light" href="<?= site_url('/') ?>">
                <span class="brand-mark"><small>wow</small></span></span>
                <span class="brand-name">TEKNIK<span> ADMIN PANEL</span></span>
            </a>
            <p class="admin-side-label">MENU UTAMA</p>
            <nav class="admin-nav" aria-label="Menu admin">
                <a href="<?= site_url('/admin') ?>" class="admin-nav-link active">▦ &nbsp; Ringkasan</a>
                <a href="<?= site_url('admin/company') ?>" class="admin-nav-link">◈ &nbsp; Company profile</a>
                <a href="<?= site_url('admin/catalog') ?>" class="admin-nav-link">▣ &nbsp; Layanan & portofolio</a>
                <a href="<?= site_url('admin/products') ?>" class="admin-nav-link">▤ &nbsp; Katalog barang</a>
                <a href="<?= site_url('admin/users') ?>" class="admin-nav-link">♙ &nbsp; Pengguna</a>
                <a href="<?= site_url('admin/password') ?>" class="admin-nav-link">⚙ &nbsp; Kata sandi</a>
            </nav>
            <div class="admin-side-bottom">
                <p>Masuk sebagai <?= esc($adminName) ?></p>
                <form action="<?= site_url('admin/logout') ?>" method="post"><?= csrf_field() ?><button type="submit">↪ &nbsp; Keluar dari dashboard</button></form>
            </div>
        </aside>
        <main class="admin-main">
            <header class="admin-topbar">
                <button class="sidebar-toggle" type="button" aria-label="Sembunyikan sidebar admin" aria-controls="admin-sidebar" aria-expanded="true" data-sidebar-toggle><span aria-hidden="true">☰</span></button>
                <span class="admin-breadcrumb"><a href="<?= site_url('/admin') ?>">Dashboard</a> &nbsp; / &nbsp; <?= esc($invoice['invoice_number']) ?></span>
                <div class="admin-user-actions">
                    <form action="<?= site_url('admin/logout') ?>" method="post"><?= csrf_field() ?><button type="submit">Keluar</button></form>
                    <div class="admin-user"><span class="admin-avatar"><?= esc(strtoupper(substr((string) $adminName, 0, 1))) ?></span><?= esc($adminName) ?></div>
                </div>
            </header>
            <div class="admin-heading">
                <div><p>PERMINTAAN KONSULTASI</p><h1><?= esc($invoice['invoice_number']) ?></h1></div>
                <div class="admin-invoice-actions">
                    <span class="admin-date"><?= esc(date('d/m/Y H:i', strtotime($inquiry['created_at']))) ?></span>
                    <?php if ($invoice['quote_published_at'] !== null): ?><a class="button button-outline" href="<?= site_url('admin/permintaan/' . $inquiry['id'] . '/download') ?>">Unduh invoice PDF <span>↓</span></a><?php endif; ?>
                </div>
            </div>
            <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
            <?php if (session()->getFlashdata('chat_error')): ?><div class="alert alert-error"><?= esc(session()->getFlashdata('chat_error')) ?></div><?php endif; ?>
            <?php $errors = session()->getFlashdata('errors') ?? []; ?>
            <?php if ($errors !== []): ?><div class="alert alert-error"><ul><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>

            <section class="inquiry-customer-card">
                <div><p>PELANGGAN</p><h2><?= esc($inquiry['name']) ?></h2></div>
                <div><p>KONTAK</p><a href="mailto:<?= esc($inquiry['email']) ?>"><?= esc($inquiry['email']) ?></a><a href="tel:<?= esc(preg_replace('/\D+/', '', $inquiry['phone'])) ?>"><?= esc($inquiry['phone']) ?></a></div>
                <div><p>LAYANAN</p><strong><?= esc($serviceName) ?></strong></div>
                <div><p>STATUS</p><span class="status-pill status-<?= esc($inquiry['status']) ?>"><?= esc(ucfirst($inquiry['status'])) ?></span></div>
                <div class="inquiry-customer-message"><p>PERMINTAAN AWAL</p><span><?= nl2br(esc($inquiry['message'])) ?></span></div>
            </section>
            <section class="invoice-approval-admin">
                <div>
                    <p>PERSETUJUAN PELANGGAN</p>
                    <?php if ($invoice['signed_at'] !== null): ?>
                        <h2>Penawaran disetujui</h2>
                        <span><?= esc($invoice['signature_name']) ?> · <?= esc(date('d/m/Y H:i', strtotime($invoice['signed_at']))) ?></span>
                        <p><?= esc($invoice['signature_statement']) ?></p>
                        <img src="data:image/png;base64,<?= esc($invoice['signature_data']) ?>" alt="Tanda tangan <?= esc($invoice['signature_name']) ?>">
                    <?php else: ?>
                        <h2>Menunggu persetujuan</h2>
                        <span>Pelanggan belum menyimpan tanda tangan digital.</span>
                    <?php endif; ?>
                </div>
            </section>

            <div class="inquiry-workspace">
                <section class="quote-card">
                    <div class="chat-heading"><div><p>PENAWARAN HARGA</p><h2><?= $invoice['quote_published_at'] === null ? 'Belum diterbitkan' : 'Penawaran terkirim' ?></h2></div>
                        <span class="status-pill <?= $invoice['quote_published_at'] === null ? 'status-diproses' : 'status-selesai' ?>"><?= $invoice['quote_published_at'] === null ? 'Menunggu' : 'Diterbitkan' ?></span>
                    </div>
                    <?php $formItems = old('items'); ?>
                    <?php if (! is_array($formItems) || $formItems === []): ?>
                        <?php $formItems = $items === [] ? [['description' => '', 'quantity' => 1, 'unit_price' => '']] : $items; ?>
                    <?php endif; ?>
                    <form class="quote-form" action="<?= site_url('admin/permintaan/' . $inquiry['id'] . '/quote') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="quote-items" data-quote-items>
                            <?php foreach ($formItems as $index => $item): ?>
                                <div class="quote-item" data-quote-item>
                                    <div class="quote-item-heading"><strong>Item <?= esc((string) ($index + 1)) ?></strong><button type="button" data-remove-quote-item aria-label="Hapus item">Hapus</button></div>
                                    <label class="quote-product-picker">Isi otomatis dari katalog
                                        <select data-product-picker>
                                            <option value="">Pilih barang (opsional)</option>
                                            <?php foreach ($products as $product): ?>
                                                <option value="<?= esc((string) $product['id']) ?>" data-name="<?= esc($product['name']) ?>" data-unit-price="<?= esc((string) $product['unit_price']) ?>" data-image="<?= esc(base_url($product['image_path'])) ?>"><?= esc($product['name']) ?> — Rp <?= esc(number_format((float) $product['unit_price'], 0, ',', '.')) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </label>
                                    <div class="quote-product-preview" data-product-preview hidden><img src="" alt=""><span data-product-preview-name></span></div>
                                    <label>Deskripsi<input data-quote-description name="items[<?= esc((string) $index) ?>][description]" value="<?= esc($item['description'] ?? '') ?>" required maxlength="200" placeholder="Jasa pemasangan / perangkat"></label>
                                    <div class="quote-item-row">
                                        <label>Jumlah<input type="number" name="items[<?= esc((string) $index) ?>][quantity]" value="<?= esc((string) ($item['quantity'] ?? 1)) ?>" required min="1" max="100000" step="1"></label>
                                        <label>Harga satuan (Rp)<input data-quote-price type="number" name="items[<?= esc((string) $index) ?>][unit_price]" value="<?= esc((string) ($item['unit_price'] ?? '')) ?>" required min="0" max="1000000000000" step="1"></label>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <template id="quote-item-template">
                            <div class="quote-item" data-quote-item>
                                <div class="quote-item-heading"><strong>Item baru</strong><button type="button" data-remove-quote-item aria-label="Hapus item">Hapus</button></div>
                                <label class="quote-product-picker">Isi otomatis dari katalog
                                    <select data-product-picker>
                                        <option value="">Pilih barang (opsional)</option>
                                        <?php foreach ($products as $product): ?>
                                            <option value="<?= esc((string) $product['id']) ?>" data-name="<?= esc($product['name']) ?>" data-unit-price="<?= esc((string) $product['unit_price']) ?>" data-image="<?= esc(base_url($product['image_path'])) ?>"><?= esc($product['name']) ?> — Rp <?= esc(number_format((float) $product['unit_price'], 0, ',', '.')) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </label>
                                <div class="quote-product-preview" data-product-preview hidden><img src="" alt=""><span data-product-preview-name></span></div>
                                <label>Deskripsi<input data-quote-description name="items[__INDEX__][description]" required maxlength="200" placeholder="Jasa pemasangan / perangkat"></label>
                                <div class="quote-item-row">
                                    <label>Jumlah<input type="number" name="items[__INDEX__][quantity]" value="1" required min="1" max="100000" step="1"></label>
                                    <label>Harga satuan (Rp)<input data-quote-price type="number" name="items[__INDEX__][unit_price]" required min="0" max="1000000000000" step="1"></label>
                                </div>
                            </div>
                        </template>
                        <button class="button button-outline quote-add-item" type="button" data-add-quote-item>+ Tambah item</button>
                        <label class="quote-notes-label">Catatan penawaran<textarea name="quote_notes" rows="3" maxlength="2000" placeholder="Masa berlaku penawaran, garansi, atau catatan lain."><?= esc(old('quote_notes', $invoice['quote_notes'] ?? '')) ?></textarea></label>
                        <p class="form-help">Menerbitkan penawaran akan menampilkan rincian ini di invoice pelanggan dan mengirim notifikasi chat.</p>
                        <button class="button button-lime" type="submit">Simpan & kirim penawaran <span>↗</span></button>
                    </form>
                </section>

                <section class="chat-card admin-chat-card" id="chat">
                    <div class="chat-heading"><div><p>CHAT DUA ARAH</p><h2>Percakapan pelanggan</h2></div><span class="chat-live-dot">● AKTIF</span></div>
                    <p class="chat-status" data-chat-status role="status">Pesan diperbarui otomatis.</p>
                    <div class="chat-messages" data-chat-messages data-endpoint="<?= esc(site_url('admin/permintaan/' . $inquiry['id'] . '/messages')) ?>" data-after-id="<?= esc((string) ($messages === [] ? 0 : end($messages)['id'])) ?>">
                        <?php if ($messages === []): ?><p class="chat-empty">Belum ada pesan dari pelanggan.</p><?php endif; ?>
                        <?php foreach ($messages as $message): ?>
                            <article class="chat-message <?= $message['sender'] === 'admin' ? 'chat-message-admin' : 'chat-message-customer' ?>" data-message-id="<?= esc((string) $message['id']) ?>">
                                <div><strong><?= esc($message['sender_name']) ?></strong><time datetime="<?= esc($message['created_at']) ?>"><?= esc(date('d/m/Y H:i', strtotime($message['created_at']))) ?></time></div>
                                <p><?= nl2br(esc($message['message'])) ?></p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                    <form class="chat-form" action="<?= site_url('admin/permintaan/' . $inquiry['id'] . '/chat') ?>" method="post">
                        <?= csrf_field() ?>
                        <label for="admin-message">Balas pelanggan</label>
                        <textarea id="admin-message" name="message" rows="3" maxlength="2000" required placeholder="Tulis balasan..."><?= esc(old('message')) ?></textarea>
                        <button class="button button-lime" type="submit">Kirim balasan <span>↗</span></button>
                    </form>
                </section>
            </div>
            <a class="admin-back-link" href="<?= site_url('/admin') ?>">← Kembali ke daftar permintaan</a>
        </main>
    </div>
</body>
</html>
