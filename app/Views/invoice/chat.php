<?= $this->extend('layouts/site') ?>

<?= $this->section('content') ?>
<section class="invoice-hero" id="top">
    <div class="container">
        <p class="eyebrow"><span class="eyebrow-line"></span> RUANG KONSULTASI</p>
        <h1>Invoice & percakapan</h1>
        <p class="invoice-number-line">
            Nomor invoice <strong><?= esc($invoice['invoice_number']) ?></strong>
            <button class="invoice-copy-button" type="button" data-copy-invoice data-invoice-number="<?= esc($invoice['invoice_number']) ?>">Salin nomor invoice</button>
            <span class="invoice-copy-status" data-invoice-copy-status role="status" aria-live="polite"></span>
        </p>
        <div class="invoice-reminder" role="note">
            <span class="invoice-reminder-icon" aria-hidden="true">!</span>
            <p><strong>Simpan nomor invoice ini.</strong> Gunakan nomor invoice dan nomor telepon yang Anda daftarkan untuk kembali membuka percakapan dan terhubung dengan admin.</p>
        </div>
    </div>
</section>

<section class="invoice-content section-pad">
    <div class="container">
        <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
        <?php if (session()->getFlashdata('chat_error')): ?><div class="alert alert-error"><?= esc(session()->getFlashdata('chat_error')) ?></div><?php endif; ?>
        <div class="invoice-layout">
            <section class="invoice-card">
                <div class="invoice-card-heading">
                    <div><p>STATUS PENAWARAN</p><h2><?= $invoice['quote_published_at'] === null ? 'Menunggu verifikasi admin' : 'Penawaran tersedia' ?></h2></div>
                    <span class="status-pill <?= $invoice['quote_published_at'] === null ? 'status-diproses' : 'status-selesai' ?>"><?= $invoice['quote_published_at'] === null ? 'Diproses' : 'Diterbitkan' ?></span>
                </div>
                <dl class="invoice-meta">
                    <div><dt>Pemesan</dt><dd><?= esc($invoice['name']) ?></dd></div>
                    <div><dt>Layanan</dt><dd><?= esc($serviceName) ?></dd></div>
                    <div><dt>Tanggal permintaan</dt><dd><?= esc(date('d/m/Y H:i', strtotime($invoice['inquiry_created_at']))) ?></dd></div>
                </dl>
                <div class="invoice-request"><strong>Permintaan Anda</strong><p><?= nl2br(esc($invoice['inquiry_message'])) ?></p></div>
                <?php if ($invoice['quote_published_at'] === null): ?>
                    <div class="invoice-pending">Admin sedang memeriksa kebutuhan Anda. Anda tetap dapat mengirim pesan melalui chat di samping.</div>
                <?php else: ?>
                    <div class="invoice-card-heading quote-heading"><div><p>RINCIAN PENAWARAN</p><h2>Estimasi biaya</h2></div></div>
                    <div class="table-scroll">
                        <table class="invoice-table">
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
                            <tfoot><tr><th colspan="3">Total penawaran</th><th>Rp <?= esc(number_format((float) $total, 0, ',', '.')) ?></th></tr></tfoot>
                        </table>
                    </div>
                    <?php if ($invoice['quote_notes'] !== null && $invoice['quote_notes'] !== ''): ?>
                        <div class="invoice-request"><strong>Catatan penawaran</strong><p><?= nl2br(esc($invoice['quote_notes'])) ?></p></div>
                    <?php endif; ?>
                    <section class="invoice-acceptance" aria-labelledby="invoice-acceptance-title">
                        <div class="invoice-card-heading quote-heading">
                            <div><p>PERSETUJUAN PENAWARAN</p><h2 id="invoice-acceptance-title">Tanda tangan digital</h2></div>
                        </div>
                        <p class="invoice-acceptance-statement"><?= esc($acceptanceStatement) ?></p>
                        <?php if ($invoice['signed_at'] !== null && $invoice['signature_data'] !== null): ?>
                            <div class="signature-confirmation">
                                <p>Penawaran disetujui oleh <strong><?= esc($invoice['signature_name']) ?></strong> pada <?= esc(date('d/m/Y H:i', strtotime($invoice['signed_at']))) ?>.</p>
                                <img class="saved-signature" src="data:image/png;base64,<?= esc($invoice['signature_data']) ?>" alt="Tanda tangan <?= esc($invoice['signature_name']) ?>">
                                <a class="button button-lime invoice-download" href="<?= site_url('invoice/' . $invoice['invoice_number'] . '/download') ?>">Unduh invoice PDF <span>↓</span></a>
                                <p class="invoice-download-help">File PDF tersedia setelah penawaran disetujui dan ditandatangani.</p>
                            </div>
                        <?php else: ?>
                            <form class="signature-form" action="<?= site_url('invoice/' . $invoice['invoice_number'] . '/sign') ?>" method="post" data-signature-form>
                                <?= csrf_field() ?>
                                <label for="signer-name">Nama lengkap penandatangan</label>
                                <input id="signer-name" name="signer_name" type="text" value="<?= esc(old('signer_name', $invoice['name'])) ?>" maxlength="100" autocomplete="name" required>
                                <label for="customer-signature">Tanda tangan Anda</label>
                                <canvas id="customer-signature" class="signature-canvas" width="900" height="240" aria-label="Area untuk menggambar tanda tangan"></canvas>
                                <input type="hidden" name="signature_data" data-signature-input>
                                <div class="signature-actions">
                                    <button class="button button-outline" type="button" data-signature-clear>Hapus tanda tangan</button>
                                    <span data-signature-status role="status">Gambar tanda tangan di area di atas.</span>
                                </div>
                                <label class="signature-consent">
                                    <input type="checkbox" name="confirm_acceptance" value="1" required>
                                    <span>Saya telah membaca dan menyetujui pernyataan persetujuan di atas.</span>
                                </label>
                                <button class="button button-lime" type="submit" data-signature-submit disabled>Simpan persetujuan & tanda tangan <span>↗</span></button>
                            </form>
                        <?php endif; ?>
                    </section>
                <?php endif; ?>
            </section>

            <section class="chat-card" id="chat">
                <div class="chat-heading"><div><p>CHAT DUA ARAH</p><h2>Diskusi dengan admin</h2></div><span class="chat-live-dot">● AKTIF</span></div>
                <p class="chat-status" data-chat-status role="status">Pesan diperbarui otomatis.</p>
                <div class="chat-messages" data-chat-messages data-endpoint="<?= esc(site_url('invoice/' . $invoice['invoice_number'] . '/messages')) ?>" data-after-id="<?= esc((string) ($messages === [] ? 0 : end($messages)['id'])) ?>">
                    <?php if ($messages === []): ?><p class="chat-empty">Belum ada pesan. Mulai percakapan dengan admin.</p><?php endif; ?>
                    <?php foreach ($messages as $message): ?>
                        <article class="chat-message <?= $message['sender'] === 'customer' ? 'chat-message-customer' : 'chat-message-admin' ?>" data-message-id="<?= esc((string) $message['id']) ?>">
                            <div><strong><?= esc($message['sender_name']) ?></strong><time datetime="<?= esc($message['created_at']) ?>"><?= esc(date('d/m/Y H:i', strtotime($message['created_at']))) ?></time></div>
                            <p><?= nl2br(esc($message['message'])) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
                <form class="chat-form" action="<?= site_url('invoice/' . $invoice['invoice_number'] . '/chat') ?>" method="post">
                    <?= csrf_field() ?>
                    <label for="customer-message">Pesan Anda</label>
                    <textarea id="customer-message" name="message" rows="3" maxlength="2000" required placeholder="Tulis pesan atau pertanyaan..."><?= esc(old('message')) ?></textarea>
                    <button class="button button-lime" type="submit">Kirim pesan <span>↗</span></button>
                </form>
            </section>
        </div>
    </div>
</section>
<script src="<?= base_url('assets/js/invoice-chat.js') ?>" defer></script>
<script src="<?= base_url('assets/js/invoice-signature.js') ?>" defer></script>
<script src="<?= base_url('assets/js/invoice-copy.js') ?>" defer></script>
<?= $this->endSection() ?>
