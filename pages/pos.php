<div class="page-head">
    <div>
        <h1>Kasir (Point of Sale)</h1>
        <p>Pilih barang berdasarkan foto, kategori, atau scan barcode lalu tekan Enter.</p>
    </div>
</div>

<div class="pos-wrap">
    <div class="card">
        <div class="pos-search-bar">
            <input type="text" id="qSearch" placeholder="Scan barcode atau ketik nama produk / SKU..." oninput="filterPOS()" autofocus>
        </div>
        <div class="cat-pills">
            <button type="button" class="pill active" onclick="setCat('all', this)">Semua</button>
            <?php foreach ($categories as $c): ?>
                <button type="button" class="pill" onclick="setCat('<?= strtolower(e($c['name'])) ?>', this)"><?= e($c['name']) ?></button>
            <?php endforeach; ?>
        </div>
        <div class="prod-grid">
            <?php foreach ($products as $p): ?>
            <button type="button" class="p-card <?= $p['stock'] <= 0 ? 'empty' : '' ?>"
                data-cat="<?= strtolower(e($p['category_name'] ?? '')) ?>"
                data-text="<?= strtolower(e($p['name'] . ' ' . $p['sku'] . ' ' . ($p['barcode'] ?? ''))) ?>"
                onclick='addCart(<?= json_encode(["id" => $p["id"], "name" => $p["name"], "price" => (float)$p["sell_price"], "stock" => (int)$p["stock"]]) ?>)'>
                <?= productImageTag($p['image'], $p['name'], 'pos-img') ?>
                <div class="p-name"><?= e($p['name']) ?></div>
                <div class="p-price num"><?= rp($p['sell_price']) ?></div>
                <div class="p-meta"><span><?= e($p['sku']) ?></span><span>Stok: <?= $p['stock'] ?></span></div>
            </button>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="card">
        <div class="card-title">
            <span>Keranjang Belanja</span>
            <button type="button" class="btn btn-outline btn-sm" onclick="clearCart()">Kosongkan</button>
        </div>
        <div id="cartItems" class="cart-list">Belum ada produk dipilih.</div>
        <form method="POST" onsubmit="return submitPOS()" style="margin-top:12px;">
            <input type="hidden" name="action" value="checkout">
            <input type="hidden" name="cart_data" id="cartJson">
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-bottom:10px;">
                <div><label>Diskon (Rp)</label><input type="number" name="discount" id="discInput" value="0" min="0" oninput="renderCart()"></div>
                <div style="display:flex; align-items:flex-end; padding-bottom:6px;">
                    <label style="display:flex; align-items:center; gap:6px; cursor:pointer; margin:0;">
                        <input type="checkbox" name="use_tax" value="1" id="taxCheck" onchange="renderCart()" style="width:auto;"> PPN 11%
                    </label>
                </div>
            </div>
            <div class="sum-line"><span>Subtotal</span><span class="num" id="sSub">Rp 0</span></div>
            <div class="sum-line"><span>PPN 11%</span><span class="num" id="sTax">Rp 0</span></div>
            <div class="sum-total"><span>Total</span><span class="num" id="sTotal">Rp 0</span></div>
            <div style="margin-bottom:8px;">
                <label>Metode Pembayaran</label>
                <select name="payment_method" id="payMethod" onchange="togglePaid()">
                    <option value="cash">Tunai (Cash)</option>
                    <option value="qris">QRIS</option>
                    <option value="transfer">Transfer Bank</option>
                </select>
            </div>
            <div id="paidWrap" style="margin-bottom:10px;">
                <label>Uang Diterima (Rp)</label>
                <input type="number" name="paid_amount" id="paidInput" value="0" oninput="calcChange()">
                <div class="quick-cash">
                    <button type="button" onclick="setQuickCash('exact')">Uang Pas</button>
                    <button type="button" onclick="setQuickCash(50000)">50.000</button>
                    <button type="button" onclick="setQuickCash(100000)">100.000</button>
                </div>
            </div>
            <div class="sum-line" style="font-weight:700; color:var(--ok); margin-bottom:12px;">
                <span>Kembalian</span><span class="num" id="sChange">Rp 0</span>
            </div>
            <button type="submit" class="btn" style="width:100%; padding:11px;">SELESAIKAN & CETAK STRUK</button>
        </form>
    </div>
</div>