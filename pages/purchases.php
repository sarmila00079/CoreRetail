<div class="page-head">
    <div>
        <h1>Purchase Order & Utang Supplier</h1>
        <p>Buat pesanan pembelian ke supplier, konfirmasi penerimaan barang, dan catat pelunasan utang.</p>
    </div>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-title">Buat Purchase Order (PO) Baru</div>
    <form method="POST" id="poForm">
        <input type="hidden" name="action" value="create_po">
        <div style="display:grid; grid-template-columns: 1.5fr 1fr 1fr 1.5fr; gap:12px; margin-bottom:14px;">
            <div>
                <label>Pilih Supplier</label>
                <select name="supplier_id" required>
                    <?php foreach ($suppliers as $s): ?>
                        <option value="<?= $s['id'] ?>"><?= e($s['code'] . ' — ' . $s['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Jatuh Tempo Pembayaran</label>
                <input type="date" name="due_date" value="<?= date('Y-m-d', strtotime('+14 days')) ?>" required>
            </div>
            <div>
                <label>Uang Muka / Dibayar (Rp)</label>
                <input type="number" name="paid_amount" value="0" min="0">
            </div>
            <div>
                <label>Catatan PO</label>
                <input name="note" placeholder="Contoh: Restok bulanan">
            </div>
        </div>

        <div style="background:var(--surface-soft); border:1px solid var(--border); border-radius:8px; padding:12px; margin-bottom:12px;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                <strong style="font-size:12.5px; color:var(--navy);">Daftar Barang yang Dipesan</strong>
                <button type="button" class="btn btn-outline btn-sm" onclick="addPoRow()">+ Tambah Baris Barang</button>
            </div>
            <div id="poRows">
                <div class="po-row" style="display:grid; grid-template-columns: 2fr 1fr 1.2fr auto; gap:8px; margin-bottom:8px; align-items:end;">
                    <div>
                        <label>Produk</label>
                        <select name="product_id[]" required onchange="fillCost(this)">
                            <option value="">-- Pilih Produk --</option>
                            <?php foreach ($products as $p): ?>
                                <option value="<?= $p['id'] ?>" data-cost="<?= $p['cost_price'] ?>"><?= e($p['sku'] . ' — ' . $p['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div><label>Qty Pesan</label><input type="number" name="qty[]" min="1" value="10" required></div>
                    <div><label>Harga Beli Satuan (Rp)</label><input type="number" name="cost_price[]" min="0" required placeholder="0"></div>
                    <button type="button" class="btn btn-outline btn-sm" onclick="this.parentElement.remove()" style="color:var(--danger); height:36px;">×</button>
                </div>
            </div>
        </div>

        <button type="submit" class="btn">Simpan Purchase Order</button>
    </form>
</div>

<div class="card">
    <div class="card-title">Daftar Purchase Order & Status Utang</div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No. PO & Tanggal</th>
                    <th>Supplier</th>
                    <th>Total PO</th>
                    <th>Dibayar / Sisa Utang</th>
                    <th>Status Barang</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($purchases)): ?>
                <tr><td colspan="6" style="text-align:center; color:var(--muted);">Belum ada Purchase Order.</td></tr>
            <?php endif; ?>
            <?php foreach ($purchases as $po):
                $sisa = max(0, $po['total_amount'] - $po['paid_amount']);
            ?>
                <tr>
                    <td>
                        <strong><?= e($po['po_number']) ?></strong><br>
                        <span style="font-size:11px; color:var(--muted);">Tempo: <?= $po['due_date'] ? date('d/m/Y', strtotime($po['due_date'])) : '-' ?></span>
                    </td>
                    <td><?= e($po['supplier_name']) ?></td>
                    <td class="num"><strong><?= rp($po['total_amount']) ?></strong></td>
                    <td class="num">
                        Dibayar: <?= rp($po['paid_amount']) ?><br>
                        <?php if ($sisa > 0): ?>
                            <span style="color:var(--danger); font-weight:600; font-size:11.5px;">Utang: <?= rp($sisa) ?></span>
                        <?php else: ?>
                            <span class="badge b-ok">Lunas</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($po['status'] === 'received'): ?>
                            <span class="badge b-ok">Diterima (Stok Masuk)</span>
                        <?php else: ?>
                            <span class="badge b-warn">Dipesan (Ordered)</span>
                        <?php endif; ?>
                    </td>
                    <td style="white-space:nowrap;">
                        <?php if ($po['status'] === 'ordered'): ?>
                            <a href="?page=purchases&receive_po=<?= $po['id'] ?>" onclick="return confirm('Konfirmasi barang sudah diterima? Stok akan otomatis bertambah.')" class="btn btn-sm">Terima Barang</a>
                        <?php endif; ?>
                        <?php if ($sisa > 0): ?>
                            <a href="?page=purchases&pay_po=<?= $po['id'] ?>" onclick="return confirm('Tandai utang PO ini sudah LUNAS?')" class="btn btn-outline btn-sm" style="margin-left:4px;">Lunasi</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function fillCost(sel) {
    const opt = sel.options[sel.selectedIndex];
    const cost = opt.getAttribute('data-cost') || 0;
    const row = sel.closest('.po-row');
    row.querySelector('input[name="cost_price[]"]').value = cost;
}
function addPoRow() {
    const container = document.getElementById('poRows');
    const first = container.querySelector('.po-row');
    const clone = first.cloneNode(true);
    clone.querySelector('select').selectedIndex = 0;
    clone.querySelector('input[name="qty[]"]').value = 10;
    clone.querySelector('input[name="cost_price[]"]').value = '';
    container.appendChild(clone);
}
</script>