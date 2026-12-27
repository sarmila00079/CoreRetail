let cart = [];
let activeCat = 'all';
let finalTotal = 0;

function setCat(cat, btn) {
    activeCat = cat;
    document.querySelectorAll('.pill').forEach(p => p.classList.remove('active'));
    btn.classList.add('active');
    filterPOS();
}

function filterPOS() {
    const q = (document.getElementById('qSearch')?.value || '').toLowerCase().trim();
    document.querySelectorAll('.p-card').forEach(c => {
        const matchCat = activeCat === 'all' || c.dataset.cat === activeCat;
        const matchTxt = c.dataset.text.includes(q);
        c.style.display = (matchCat && matchTxt) ? 'flex' : 'none';
    });
}

// Fitur Scan Barcode: tekan Enter jika cocok persis 1 produk langsung masuk keranjang
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('qSearch');
    if (searchInput) {
        searchInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                const visibleCards = Array.from(document.querySelectorAll('.p-card'))
                    .filter(c => c.style.display !== 'none' && !c.classList.contains('empty'));
                if (visibleCards.length === 1) {
                    visibleCards[0].click();
                    searchInput.value = '';
                    filterPOS();
                }
            }
        });
    }
});

function addCart(p) {
    if (p.stock <= 0) return alert('Stok barang habis!');
    const ex = cart.find(i => i.id === p.id);
    if (ex) {
        if (ex.qty + 1 > p.stock) return alert('Melebihi stok tersedia!');
        ex.qty++;
    } else {
        cart.push({ ...p, qty: 1 });
    }
    renderCart();
}

function chgQty(id, d) {
    const it = cart.find(i => i.id === id);
    if (!it) return;
    it.qty += d;
    if (it.qty <= 0) cart = cart.filter(i => i.id !== id);
    else if (it.qty > it.stock) {
        it.qty = it.stock;
        alert('Batas stok tersedia tercapai!');
    }
    renderCart();
}

function clearCart() {
    if (cart.length > 0 && confirm('Kosongkan seluruh keranjang?')) {
        cart = [];
        renderCart();
    }
}

function setQuickCash(amount) {
    const paidInput = document.getElementById('paidInput');
    if (paidInput) {
        paidInput.value = amount === 'exact' ? finalTotal : amount;
        calcChange();
    }
}

function renderCart() {
    const box = document.getElementById('cartItems');
    if (!box) return;
    let sub = 0;

    if (cart.length === 0) {
        box.innerHTML = 'Belum ada produk dipilih.';
    } else {
        box.innerHTML = cart.map(i => {
            sub += i.price * i.qty;
            return `<div class="cart-row">
                <div>
                    <strong>${i.name}</strong><br>
                    <span style="color:#67727A">${fmtRp(i.price)}</span>
                </div>
                <div style="display:flex;align-items:center;gap:6px;">
                    <button type="button" class="qbtn" onclick="chgQty(${i.id},-1)">-</button>
                    <span class="num" style="min-width:18px;text-align:center;">${i.qty}</span>
                    <button type="button" class="qbtn" onclick="chgQty(${i.id},1)">+</button>
                </div>
            </div>`;
        }).join('');
    }

    const disc = Math.max(0, Number(document.getElementById('discInput')?.value || 0));
    const afterDisc = Math.max(0, sub - disc);
    const tax = document.getElementById('taxCheck')?.checked ? Math.round(afterDisc * 0.11) : 0;
    finalTotal = afterDisc + tax;

    document.getElementById('sSub').textContent = fmtRp(sub);
    document.getElementById('sTax').textContent = fmtRp(tax);
    document.getElementById('sTotal').textContent = fmtRp(finalTotal);

    if (document.getElementById('payMethod')?.value !== 'cash') {
        document.getElementById('paidInput').value = finalTotal;
    }
    calcChange();
}

function togglePaid() {
    const m = document.getElementById('payMethod').value;
    const wrap = document.getElementById('paidWrap');
    if (wrap) wrap.style.display = m === 'cash' ? 'block' : 'none';
    if (m !== 'cash') document.getElementById('paidInput').value = finalTotal;
    calcChange();
}

function calcChange() {
    const paid = Number(document.getElementById('paidInput')?.value || 0);
    document.getElementById('sChange').textContent = fmtRp(Math.max(0, paid - finalTotal));
}

function submitPOS() {
    if (cart.length === 0) {
        alert('Keranjang masih kosong!');
        return false;
    }
    const m = document.getElementById('payMethod').value;
    const paid = Number(document.getElementById('paidInput').value || 0);
    if (m === 'cash' && paid < finalTotal) {
        alert('Uang pembayaran kurang dari total belanja!');
        return false;
    }
    document.getElementById('cartJson').value = JSON.stringify(cart);
    return true;
}