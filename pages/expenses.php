<div class="page-head">
    <div>
        <h1>Pengeluaran Operasional</h1>
        <p>Catat beban operasional terpisah dari modal pembelian stok barang.</p>
    </div>
</div>

<div class="card" style="margin-bottom:18px;">
    <form method="POST" style="display:grid; grid-template-columns:1fr 2fr 1fr 1fr auto; gap:10px; align-items:end;">
        <input type="hidden" name="action" value="add_expense">
        <div><label>Kategori</label>
            <select name="category">
                <option>Listrik & Air</option><option>Internet</option><option>Gaji Karyawan</option>
                <option>Sewa Tempat</option><option>Transportasi</option><option>Lainnya</option>
            </select>
        </div>
        <div><label>Keterangan</label><input name="description" required placeholder="Contoh: Bayar listrik toko"></div>
        <div><label>Nominal (Rp)</label><input type="number" name="amount" required min="1"></div>
        <div><label>Tanggal</label><input type="date" name="expense_date" value="<?= date('Y-m-d') ?>" required></div>
        <button type="submit" class="btn">Simpan</button>
    </form>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Tanggal</th><th>Kategori</th><th>Keterangan</th><th>Nominal</th></tr></thead>
            <tbody>
            <?php if (empty($expenses)): ?>
                <tr><td colspan="4" style="text-align:center; color:var(--muted);">Belum ada pengeluaran tercatat.</td></tr>
            <?php endif; ?>
            <?php foreach ($expenses as $e): ?>
                <tr>
                    <td><?= date('d/m/Y', strtotime($e['expense_date'])) ?></td>
                    <td><span class="badge b-warn"><?= e($e['category']) ?></span></td>
                    <td><?= e($e['description']) ?></td>
                    <td class="num"><strong><?= rp($e['amount']) ?></strong></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>