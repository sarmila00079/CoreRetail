<div class="page-head">
    <div>
        <h1>Data Supplier</h1>
        <p>Kelola informasi pemasok barang dan pantau total kewajiban (utang) pembelian.</p>
    </div>
    <a href="?page=purchases" class="btn">+ Buat Purchase Order</a>
</div>

<div class="grid-2" style="grid-template-columns: 1fr 1.6fr; align-items: start;">
    <div class="card">
        <div class="card-title">Tambah Supplier Baru</div>
        <form method="POST" style="display:grid; gap:10px;">
            <input type="hidden" name="action" value="add_supplier">
            <div><label>Kode Supplier</label><input name="code" required placeholder="SUP-004"></div>
            <div><label>Nama Perusahaan / Supplier</label><input name="name" required placeholder="PT Distribusi Jaya"></div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                <div><label>Nama Kontak (PIC)</label><input name="contact_person" placeholder="Budi"></div>
                <div><label>No. Telepon / WA</label><input name="phone" placeholder="0812-..."></div>
            </div>
            <div><label>Email</label><input type="email" name="email" placeholder="order@supplier.com"></div>
            <div><label>Alamat</label><input name="address" placeholder="Alamat lengkap gudang/kantor"></div>
            <button type="submit" class="btn" style="margin-top:4px;">Simpan Supplier</button>
        </form>
    </div>

    <div class="card">
        <div class="card-title">Daftar Supplier Aktif (<?= count($suppliers) ?>)</div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Supplier</th>
                        <th>Kontak</th>
                        <th>Total PO</th>
                        <th>Sisa Utang</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($suppliers)): ?>
                    <tr><td colspan="4" style="text-align:center; color:var(--muted);">Belum ada data supplier.</td></tr>
                <?php endif; ?>
                <?php foreach ($suppliers as$sup): ?>
                    <tr>
                        <td>
                            <strong><?= e($sup['name']) ?></strong><br>
                            <span style="font-size:11px; color:var(--muted);"><?= e($sup['code']) ?> · <?= e($sup['address'] ?: '-') ?></span>
                        </td>
                        <td>
                            <?= e($sup['contact_person'] ?: '-') ?><br>
                            <span style="font-size:11px; color:var(--muted);"><?= e($sup['phone'] ?: '-') ?></span>
                        </td>
                        <td class="num"><?= (int)$sup['total_po'] ?> PO</td>
                        <td class="num">
                            <?php if ($sup['total_debt'] > 0): ?>
                                <strong style="color:var(--danger);"><?= rp($sup['total_debt']) ?></strong>
                            <?php else: ?>
                                <span class="badge b-ok">Lunas</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>