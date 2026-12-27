// Format angka ke Rupiah
window.fmtRp = function(n) {
    return 'Rp ' + Math.round(Number(n || 0)).toLocaleString('id-ID');
};

// Otomatis sembunyikan notifikasi sukses setelah 3 detik
document.addEventListener('DOMContentLoaded', () => {
    const okAlert = document.querySelector('.alert-ok');
    if (okAlert) {
        setTimeout(() => {
            okAlert.style.opacity = '0';
            setTimeout(() => okAlert.remove(), 350);
        }, 3000);
    }
});

// Pencarian cepat pada tabel (bisa dipakai di halaman produk/transaksi)
function filterTable(inputId, tableId) {
    const q = (document.getElementById(inputId)?.value || '').toLowerCase();
    const rows = document.querySelectorAll(`#${tableId} tbody tr`);
    rows.forEach(r => {
        r.style.display = r.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
}