<div class="page-head">
    <div>
        <h1>Laporan Laba Rugi (Ringkas)</h1>
        <p>Evaluasi struktur pendapatan, harga pokok penjualan (HPP), dan beban operasional.</p>
    </div>
    <button onclick="window.print()" class="btn btn-outline no-print">Cetak Laporan</button>
</div>

<div class="card" style="max-width:760px;">
    <table>
        <thead><tr><th>Pos Keuangan</th><th style="text-align:right;">Nominal (Rp)</th></tr></thead>
        <tbody>
            <tr><td><strong>1. Pendapatan Penjualan (Omzet)</strong></td><td class="num" style="text-align:right;font-weight:700;"><?= rp($total_omzet) ?></td></tr>
            <tr><td style="padding-left:28px;color:var(--muted);">Harga Pokok Penjualan (HPP)</td><td class="num" style="text-align:right;color:var(--danger);">- <?= rp($total_hpp) ?></td></tr>
            <tr style="background:var(--surface-soft);"><td><strong>2. Laba Kotor (Gross Profit)</strong></td><td class="num" style="text-align:right;font-weight:700;color:var(--ok);"><?= rp($gross_profit) ?></td></tr>
            <tr><td style="padding-left:28px;color:var(--muted);">Total Beban Operasional</td><td class="num" style="text-align:right;color:var(--danger);">- <?= rp($total_expense) ?></td></tr>
            <tr style="background:var(--teal-soft);"><td><strong>3. Laba Bersih (Net Profit)</strong></td><td class="num" style="text-align:right;font-weight:700;font-size:15px;color:var(--teal);"><?= rp($net_profit) ?></td></tr>
            <tr><td style="padding-top:16px;color:var(--muted);">Nilai Aset Persediaan (Stok saat ini × Harga Modal)</td><td class="num" style="text-align:right;padding-top:16px;font-weight:600;"><?= rp($inventory_value) ?></td></tr>
        </tbody>
    </table>
</div>