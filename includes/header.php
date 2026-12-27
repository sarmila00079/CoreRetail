<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CoreRetail — Enterprise Retail Management</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <?php if ($page === 'dashboard'): ?>
        <link rel="stylesheet" href="assets/dashboard.css">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <?php elseif ($page === 'pos'): ?>
        <link rel="stylesheet" href="assets/pos.css">
    <?php endif; ?>
</head>
<body>

<?php require_once 'includes/sidebar.php'; ?>

<main class="main">
    <?php if (!empty($flash_ok)): ?>
        <div class="alert alert-ok no-print"><?= e($flash_ok) ?></div>
    <?php endif; ?>
    <?php if (!empty($flash_err)): ?>
        <div class="alert alert-err no-print"><?= e($flash_err) ?></div>
    <?php endif; ?>

    <?php if (!empty($receipt)): ?>
        <div class="card" style="margin-bottom:20px;">
            <div class="receipt">
                <div style="text-align:center; margin-bottom:10px;">
                    <strong>CoreRetail</strong><br>Struk Pembayaran Resmi<br>----------------------------<br>
                    <?= e($receipt['invoice_no']) ?><br><?= e($receipt['date']) ?>
                </div>
                <?php foreach ($receipt['items'] as $ri): ?>
                <div style="display:flex; justify-content:space-between; margin-bottom:3px;">
                    <span><?= e($ri['name']) ?> x<?= $ri['qty'] ?></span>
                    <span><?= number_format($ri['subtotal'], 0, ',', '.') ?></span>
                </div>
                <?php endforeach; ?>
                <div style="border-top:1px dashed #888; margin-top:8px; padding-top:8px;">
                    <div style="display:flex; justify-content:space-between;"><span>Subtotal</span><span><?= number_format($receipt['subtotal'], 0, ',', '.') ?></span></div>
                    <?php if ($receipt['discount'] > 0): ?>
                        <div style="display:flex; justify-content:space-between;"><span>Diskon</span><span>-<?= number_format($receipt['discount'], 0, ',', '.') ?></span></div>
                    <?php endif; ?>
                    <?php if ($receipt['tax'] > 0): ?>
                        <div style="display:flex; justify-content:space-between;"><span>PPN 11%</span><span><?= number_format($receipt['tax'], 0, ',', '.') ?></span></div>
                    <?php endif; ?>
                    <div style="display:flex; justify-content:space-between; font-weight:bold; margin-top:4px;"><span>TOTAL</span><span><?= rp($receipt['total']) ?></span></div>
                    <div style="display:flex; justify-content:space-between;"><span>Bayar (<?= e($receipt['method']) ?>)</span><span><?= rp($receipt['paid']) ?></span></div>
                    <div style="display:flex; justify-content:space-between;"><span>Kembali</span><span><?= rp($receipt['change']) ?></span></div>
                </div>
                <div style="text-align:center; margin-top:12px;">Terima Kasih Telah Berbelanja!</div>
            </div>
            <div style="text-align:center; margin-top:12px;" class="no-print">
                <button onclick="window.print()" class="btn">Cetak Struk</button>
                <a href="?page=pos" class="btn btn-outline">Transaksi Baru</a>
            </div>
        </div>
    <?php endif; ?>