<div class="page-head">
    <div>
        <h1>Dashboard Analitik</h1>
        <p>Pantau tren penjualan, produk terlaris, laba bersih, dan kondisi stok secara real-time.</p>
    </div>
    <a href="?page=pos" class="btn">+ Buka Kasir (POS)</a>
</div>

<div class="kpi-grid">
    <div class="card stat-card stat-accent">
        <div class="stat-label">Omzet Hari Ini</div>
        <div class="stat-val num"><?= rp($today_omzet) ?></div>
        <div class="stat-sub"><?= $today_trx ?> transaksi selesai</div>
    </div>
    <div class="card stat-card">
        <div class="stat-label">Laba Kotor (Kumulatif)</div>
        <div class="stat-val num" style="color:var(--ok);"><?= rp($gross_profit) ?></div>
        <div class="stat-sub">HPP: <?= rp($total_hpp) ?></div>
    </div>
    <div class="card stat-card">
        <div class="stat-label">Beban Operasional</div>
        <div class="stat-val num" style="color:var(--warn);"><?= rp($total_expense) ?></div>
        <div class="stat-sub">Total pengeluaran tercatat</div>
    </div>
    <div class="card stat-card">
        <div class="stat-label">Estimasi Laba Bersih</div>
        <div class="stat-val num" style="color:<?= $net_profit >= 0 ? 'var(--teal)' : 'var(--danger)' ?>;"><?= rp($net_profit) ?></div>
        <div class="stat-sub">Setelah dikurangi beban ops</div>
    </div>
</div>

<div class="dash-main-grid">
    <div class="card">
        <div class="card-title">Tren Penjualan 7 Hari Terakhir</div>
        <div class="chart-box"><canvas id="salesChart"></canvas></div>
    </div>
    <div class="card">
        <div class="card-title">Produk Terlaris</div>
        <?php if (empty($top_products)): ?>
            <p style="color:var(--muted); font-size:12.5px;">Belum ada data penjualan. Lakukan transaksi di Kasir (POS) untuk melihat peringkat.</p>
        <?php else: ?>
            <?php foreach ($top_products as$tp): ?>
            <div class="top-prod-row">
                <?= productImageTag($tp['image'],$tp['name'], 'prod-thumb') ?>
                <div style="flex:1;">
                    <div class="top-prod-name"><?= e($tp['name']) ?></div>
                    <div class="top-prod-sku"><?= e($tp['sku']) ?></div>
                </div>
                <div style="text-align:right;">
                    <div class="num" style="font-weight:700; color:var(--navy);"><?= $tp['total_qty'] ?> terjual</div>
                    <div class="num" style="font-size:11px; color:var(--teal);"><?= rp($tp['total_rev']) ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <div class="card-title">
        <span>Peringatan Stok Kritis (<?= count($low_stock) ?> Produk)</span>
        <a href="?page=products" class="btn btn-outline btn-sm">Restok Sekarang</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Produk</th><th>SKU</th><th>Stok Saat Ini</th><th>Batas Min</th><th>Status</th></tr></thead>
            <tbody>
            <?php if (empty($low_stock)): ?>
                <tr><td colspan="5" style="text-align:center; color:var(--muted);">Seluruh stok berada di atas batas minimum.</td></tr>
            <?php endif; ?>
            <?php foreach ($low_stock as$ls): ?>
                <tr>
                    <td style="display:flex;align-items:center;gap:10px;"><?= productImageTag($ls['image'], $ls['name']) ?><strong><?= e($ls['name']) ?></strong></td>
                    <td><?= e($ls['sku']) ?></td>
                    <td class="num" style="color:var(--danger); font-weight:700;"><?= $ls['stock'] ?> <?= e($ls['unit']) ?></td>
                    <td class="num"><?= $ls['min_stock'] ?></td>
                    <td><span class="badge b-err">Kritis</span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
const ctx = document.getElementById('salesChart');
if (ctx) {
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($trend_labels) ?>,
            datasets: [{
                label: 'Omzet (Rp)',
                data: <?= json_encode($trend_values) ?>,
                borderColor: '#34736F',
                backgroundColor: 'rgba(52, 115, 111, 0.12)',
                borderWidth: 2.5,
                pointBackgroundColor: '#1F303B',
                pointRadius: 4,
                fill: true,
                tension: 0.35
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#EAECE7' } },
                x: { grid: { display: false } }
            }
        }
    });
}
</script>