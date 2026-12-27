<div class="page-head">
    <div>
        <h1>Manajemen Produk & Inventori</h1>
        <p>Kelola foto produk, merek, satuan, harga modal/jual, serta barang masuk.</p>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-title"><?= $edit_product ? 'Edit Produk: ' . e($edit_product['name']) : 'Tambah Produk Baru' ?></div>
        <form method="POST" enctype="multipart/form-data" style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
            <input type="hidden" name="action" value="<?= $edit_product ? 'edit_product' : 'add_product' ?>">
            <?php if ($edit_product): ?><input type="hidden" name="product_id" value="<?= $edit_product['id'] ?>"><?php endif; ?>
            <div><label>SKU</label><input name="sku" required value="<?= e($edit_product['sku'] ?? '') ?>" placeholder="PRD-021"></div>
            <div><label>Barcode</label><input name="barcode" value="<?= e($edit_product['barcode'] ?? '') ?>" placeholder="899..."></div>
            <div style="grid-column:span 2;"><label>Nama Produk</label><input name="name" required value="<?= e($edit_product['name'] ?? '') ?>"></div>
            <div><label>Kategori</label>
                <select name="category_id">
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= ($edit_product && $edit_product['category_id'] == $c['id']) ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div><label>Merek (Brand)</label><input name="brand" value="<?= e($edit_product['brand'] ?? '') ?>" placeholder="Contoh: Indomie"></div>
            <div><label>Satuan</label><input name="unit" value="<?= e($edit_product['unit'] ?? 'Pcs') ?>" placeholder="Pcs / Box / Botol"></div>
            <div><label>Tanggal Kedaluwarsa</label><input type="date" name="expired_date" value="<?= e($edit_product['expired_date'] ?? '') ?>"></div>
            <div><label>Harga Modal (HPP)</label><input type="number" name="cost_price" required value="<?= e($edit_product['cost_price'] ?? '') ?>"></div>
            <div><label>Harga Jual</label><input type="number" name="sell_price" required value="<?= e($edit_product['sell_price'] ?? '') ?>"></div>
            <?php if (!$edit_product): ?><div><label>Stok Awal</label><input type="number" name="stock" value="10" required></div><?php endif; ?>
            <div><label>Batas Min. Stok</label><input type="number" name="min_stock" value="<?= e($edit_product['min_stock'] ?? '5') ?>" required></div>
            <div style="grid-column:span 2;">
                <label>Foto Produk (JPG/PNG/WEBP, maks 2MB)</label>
                <input type="file" name="product_image" accept=".jpg,.jpeg,.png,.webp">
                <?php if ($edit_product && $edit_product['image']): ?>
                    <label style="display:flex;align-items:center;gap:6px;margin-top:6px;color:var(--danger);cursor:pointer;">
                        <input type="checkbox" name="remove_image" value="1" style="width:auto;"> Hapus foto saat ini
                    </label>
                <?php endif; ?>
            </div>
            <div style="grid-column:span 2; display:flex; gap:8px;">
                <button type="submit" class="btn" style="flex:1;"><?= $edit_product ? 'Simpan Perubahan' : 'Simpan Produk' ?></button>
                <?php if ($edit_product): ?><a href="?page=products" class="btn btn-outline">Batal</a><?php endif; ?>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="card-title">Barang Masuk / Restok Cepat</div>
        <form method="POST" style="display:grid; gap:10px;">
            <input type="hidden" name="action" value="restock">
            <div><label>Pilih Produk</label>
                <select name="product_id" required>
                    <?php foreach ($products as $p): ?><option value="<?= $p['id'] ?>"><?= e($p['sku'] . ' — ' . $p['name'] . ' (Stok: ' . $p['stock'] . ')') ?></option><?php endforeach; ?>
                </select>
            </div>
            <div><label>Jumlah Masuk (Qty)</label><input type="number" name="qty" min="1" value="10" required></div>
            <div><label>Catatan / Supplier</label><input name="note" placeholder="Contoh: Penerimaan barang dari Supplier A"></div>
            <button type="submit" class="btn">Konfirmasi Barang Masuk</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-title">
        <span>Katalog Produk Aktif (<?= count($products) ?> Item)</span>
        <input type="text" id="prodSearch" placeholder="Cari produk di tabel..." oninput="filterTable('prodSearch','prodTable')" style="width:240px;">
    </div>
    <div class="table-wrap">
        <table id="prodTable">
            <thead><tr><th>Produk</th><th>SKU / Merek</th><th>Modal</th><th>Harga Jual</th><th>Stok</th><th>Kedaluwarsa</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td style="display:flex;align-items:center;gap:10px;">
                        <?= productImageTag($p['image'], $p['name']) ?>
                        <div><strong><?= e($p['name']) ?></strong><br><span style="font-size:11px;color:var(--muted);"><?= e($p['category_name'] ?? '-') ?></span></div>
                    </td>
                    <td><?= e($p['sku']) ?><br><span style="font-size:11px;color:var(--muted);"><?= e($p['brand'] ?? '-') ?></span></td>
                    <td class="num"><?= rp($p['cost_price']) ?></td>
                    <td class="num"><strong><?= rp($p['sell_price']) ?></strong></td>
                    <td class="num"><span class="badge <?= $p['stock'] <= $p['min_stock'] ? 'b-err' : 'b-ok' ?>"><?= $p['stock'] ?> <?= e($p['unit']) ?></span></td>
                    <td><?= $p['expired_date'] ? date('d/m/Y', strtotime($p['expired_date'])) : '-' ?></td>
                    <td style="white-space:nowrap;">
                        <a href="?page=products&edit_id=<?= $p['id'] ?>" class="btn btn-outline btn-sm">Edit / Foto</a>
                        <a href="?page=products&delete_product=<?= $p['id'] ?>" onclick="return confirm('Nonaktifkan produk ini?')" style="color:var(--danger);font-size:12px;margin-left:8px;text-decoration:none;font-weight:600;">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>