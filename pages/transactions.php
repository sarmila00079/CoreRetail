<div class="page-head">
    <div>
        <h1>Riwayat Transaksi</h1>
        <p>Catatan seluruh transaksi penjualan yang telah diselesaikan.</p>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>No. Invoice</th><th>Waktu</th><th>Metode</th><th>Total</th><th>Bayar</th><th>Kembali</th></tr></thead>
            <tbody>
            <?php if (empty($sales)): ?>
                <tr><td colspan="6" style="text-align:center; color:var(--muted);">Belum ada transaksi penjualan.</td></tr>
            <?php endif; ?>
            <?php foreach ($sales as $s): ?>
                <tr>
                    <td><strong><?= e($s['invoice_no']) ?></strong></td>
                    <td><?= date('d/m/Y H:i', strtotime($s['created_at'])) ?></td>
                    <td><span class="badge b-ok"><?= strtoupper(e($s['payment_method'])) ?></span></td>
                    <td class="num"><strong><?= rp($s['total_amount']) ?></strong></td>
                    <td class="num"><?= rp($s['paid_amount']) ?></td>
                    <td class="num"><?= rp($s['change_amount']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>