<?php $role =$_SESSION['user_role'] ?? 'cashier'; ?>
<aside class="sidebar no-print">
    <div class="brand">
        <div class="brand-mark">M</div>
        <div>
            <h2>CoreRetail</h2>
            <small>Enterprise Retail</small>
        </div>
    </div>

    <div class="nav-group">Utama</div>
    <a href="?page=dashboard" class="nav-link <?= $page === 'dashboard' ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
        Dashboard
    </a>
    <a href="?page=pos" class="nav-link <?= $page === 'pos' ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
        Kasir (POS)
    </a>

    <?php if (in_array($role, ['owner', 'admin'])): ?>
        <div class="nav-group">Inventori & Pembelian</div>
        <a href="?page=products" class="nav-link <?= $page === 'products' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
            Produk & Restok
        </a>
        <a href="?page=suppliers" class="nav-link <?= $page === 'suppliers' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
            Supplier
        </a>
        <a href="?page=purchases" class="nav-link <?= $page === 'purchases' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
            Purchase Order
        </a>
        <a href="?page=ledger" class="nav-link <?= $page === 'ledger' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
            Stock Ledger
        </a>
    <?php endif; ?>

    <div class="nav-group">Keuangan & Laporan</div>
    <a href="?page=transactions" class="nav-link <?= $page === 'transactions' ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
        Riwayat Transaksi
    </a>
    <?php if (in_array($role, ['owner', 'admin'])): ?>
        <a href="?page=expenses" class="nav-link <?= $page === 'expenses' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
            Pengeluaran
        </a>
        <a href="?page=reports" class="nav-link <?= $page === 'reports' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
            Laporan Laba Rugi
        </a>
    <?php endif; ?>

    <?php if ($role === 'owner'): ?>
        <div class="nav-group">Sistem</div>
        <a href="?page=users" class="nav-link <?= $page === 'users' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            Karyawan & Akses
        </a>
    <?php endif; ?>

    <div class="sidebar-status" style="flex-direction:column; align-items:flex-start; gap:8px;">
        <div>
            <strong style="color:#fff; font-size:12.5px; display:block;"><?= e($_SESSION['user_name'] ?? 'Pengguna') ?></strong>
            <span style="font-size:10.5px; color:var(--gold); text-transform:uppercase; letter-spacing:0.5px;"><?= e($role) ?></span>
        </div>
        <a href="logout.php" onclick="return confirm('Keluar dari CoreRetail?')" style="color:#F87171; text-decoration:none; font-size:12px; font-weight:600;">
            Keluar (Logout) →
        </a>
    </div>
</aside>