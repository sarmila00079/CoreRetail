<div class="page-head">
    <div>
        <h1>Stock Ledger (Riwayat Stok)</h1>
        <p>Jejak audit lengkap setiap pergerakan barang masuk dan keluar.</p>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Waktu</th><th>Produk</th><th>Jenis</th><th>Sebelum</th><th>Perubahan</th><th>Sesudah</th><th>Catatan</th></tr></thead>
            <tbody>
            <?php if (empty($ledgers)): ?>
                <tr><td colspan="7" style="text-align:center; color:var(--muted);">Belum ada riwayat pergerakan stok.</td></tr>
            <?php endif; ?>
            <?php foreach ($ledgers as $l): ?>
                <tr>
                    <td><?= date('d/m/Y H:i', strtotime($l['created_at'])) ?></td>
                    <td><strong><?= e($l['product_name']) ?></strong> <span style="color:var(--muted);font-size:11px;">(<?= e($l['sku']) ?>)</span></td>
                    <td><span class="badge <?= $l['type'] === 'in' ? 'b-ok' : 'b-warn' ?>"><?= $l['type'] === 'in' ? 'Masuk' : 'Keluar' ?></span></td>
                    <td class="num"><?= $l['qty_before'] ?></td>
                    <td class="num" style="font-weight:700;color:<?= $l['qty_change'] > 0 ? 'var(--ok)' : 'var(--danger)' ?>;"><?= $l['qty_change'] > 0 ? '+' : '' ?><?= $l['qty_change'] ?></td>
                    <td class="num"><strong><?= $l['qty_after'] ?></strong></td>
                    <td><?= e($l['note']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>