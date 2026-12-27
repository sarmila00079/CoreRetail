<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'config/database.php';
require_once 'includes/functions.php';

$upload_dir      = 'uploads/products/';
$flash_ok        = $_GET['ok'] ?? '';
$flash_err       = '';
$receipt         = null;
$default_user_id = (int)$_SESSION['user_id'];
$user_role       = $_SESSION['user_role'] ?? 'cashier';

// =========================================================================
// 1. PROSES AKSI (POST / GET) — Dijalankan sebelum HTML dicetak
// =========================================================================

// Tambah Produk
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_product') {
    try {
        $image_name = handleImageUpload('product_image', $upload_dir);
        $stmt = $pdo->prepare("INSERT INTO products (category_id, brand, sku, barcode, image, name, unit, cost_price, sell_price, stock, min_stock, expired_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null,
            trim($_POST['brand']) ?: null,
            trim($_POST['sku']),
            trim($_POST['barcode']) ?: null,
            $image_name,
            trim($_POST['name']),
            trim($_POST['unit']) ?: 'Pcs',
            (float)$_POST['cost_price'],
            (float)$_POST['sell_price'],
            (int)$_POST['stock'],
            (int)$_POST['min_stock'],
            !empty($_POST['expired_date']) ? $_POST['expired_date'] : null
        ]);
        $new_id = $pdo->lastInsertId();
        if ((int)$_POST['stock'] > 0) {
            $pdo->prepare("INSERT INTO stock_movements (product_id, user_id, type, qty_before, qty_change, qty_after, note) VALUES (?, ?, 'in', 0, ?, ?, 'Stok awal produk baru')")
                ->execute([$new_id, $default_user_id, (int)$_POST['stock'], (int)$_POST['stock']]);
        }
        header("Location: index.php?page=products&ok=Produk+baru+berhasil+ditambahkan");
        exit;
    } catch (Exception $e) {
        $flash_err = "Gagal menambah produk: " . $e->getMessage();
    }
}

// Edit Produk & Foto
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'edit_product') {
    try {
        $id = (int)$_POST['product_id'];
        $curr = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $curr->execute([$id]);
        $old = $curr->fetch();
        if (!$old) throw new Exception("Produk tidak ditemukan.");

        $image_name = $old['image'];
        if (($_POST['remove_image'] ?? '') === '1') {
            if ($old['image'] && file_exists($upload_dir . $old['image'])) unlink($upload_dir . $old['image']);
            $image_name = null;
        }
        $new_img = handleImageUpload('product_image', $upload_dir);
        if ($new_img) {
            if ($old['image'] && file_exists($upload_dir . $old['image'])) unlink($upload_dir . $old['image']);
            $image_name = $new_img;
        }

        $new_cost = (float)$_POST['cost_price'];
        $new_sell = (float)$_POST['sell_price'];
        if ($old['cost_price'] != $new_cost || $old['sell_price'] != $new_sell) {
            $pdo->prepare("INSERT INTO price_history (product_id, old_cost, new_cost, old_sell, new_sell) VALUES (?, ?, ?, ?, ?)")
                ->execute([$id, $old['cost_price'], $new_cost, $old['sell_price'], $new_sell]);
        }

        $pdo->prepare("UPDATE products SET category_id=?, brand=?, sku=?, barcode=?, image=?, name=?, unit=?, cost_price=?, sell_price=?, min_stock=?, expired_date=? WHERE id=?")
            ->execute([
                !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null,
                trim($_POST['brand']) ?: null,
                trim($_POST['sku']),
                trim($_POST['barcode']) ?: null,
                $image_name,
                trim($_POST['name']),
                trim($_POST['unit']) ?: 'Pcs',
                $new_cost,
                $new_sell,
                (int)$_POST['min_stock'],
                !empty($_POST['expired_date']) ? $_POST['expired_date'] : null,
                $id
            ]);
        header("Location: index.php?page=products&ok=Data+produk+berhasil+diperbarui");
        exit;
    } catch (Exception $e) {
        $flash_err = "Gagal memperbarui produk: " . $e->getMessage();
    }
}

// Restok Barang Masuk
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'restock') {
    $pid  = (int)$_POST['product_id'];
    $qty  = (int)$_POST['qty'];
    $note = trim($_POST['note']) ?: 'Barang masuk dari supplier';
    if ($qty > 0) {
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("SELECT stock FROM products WHERE id = ? FOR UPDATE");
            $stmt->execute([$pid]);
            $old_stock = (int)$stmt->fetchColumn();
            $new_stock = $old_stock + $qty;

            $pdo->prepare("UPDATE products SET stock = ? WHERE id = ?")->execute([$new_stock, $pid]);
            $pdo->prepare("INSERT INTO stock_movements (product_id, user_id, type, qty_before, qty_change, qty_after, note) VALUES (?, ?, 'in', ?, ?, ?, ?)")
                ->execute([$pid, $default_user_id, $old_stock, $qty, $new_stock, $note]);

            $pdo->commit();
            header("Location: index.php?page=ledger&ok=Stok+berhasil+ditambahkan");
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $flash_err = "Gagal restok: " . $e->getMessage();
        }
    }
}

// Nonaktifkan Produk
if (isset($_GET['delete_product'])) {
    $pdo->prepare("UPDATE products SET is_active = 0 WHERE id = ?")->execute([(int)$_GET['delete_product']]);
    header("Location: index.php?page=products&ok=Produk+berhasil+dinonaktifkan");
    exit;
}

// Tambah Supplier
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_supplier') {
    try {
        $pdo->prepare("INSERT INTO suppliers (code, name, contact_person, phone, email, address) VALUES (?, ?, ?, ?, ?, ?)")
            ->execute([trim($_POST['code']), trim($_POST['name']), trim($_POST['contact_person']), trim($_POST['phone']), trim($_POST['email']), trim($_POST['address'])]);
        header("Location: index.php?page=suppliers&ok=Supplier+berhasil+ditambahkan");
        exit;
    } catch (Exception $e) {
        $flash_err = "Gagal menambah supplier (Kode mungkin sudah dipakai).";
    }
}

// Buat Purchase Order (PO)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create_po') {
    $supplier_id = (int)$_POST['supplier_id'];
    $due_date    = $_POST['due_date'] ?: null;
    $paid_amount = max(0, (float)($_POST['paid_amount'] ?? 0));
    $note        = trim($_POST['note'] ?? '');
    $pids        = $_POST['product_id'] ?? [];
    $qtys        = $_POST['qty'] ?? [];
    $costs       = $_POST['cost_price'] ?? [];

    if (!empty($pids)) {
        $pdo->beginTransaction();
        try {
            $total_po = 0;
            $items = [];
            for ($i = 0; $i < count($pids); $i++) {
                if (empty($pids[$i]) || (int)$qtys[$i] <= 0) continue;
                $sub = (int)$qtys[$i] * (float)$costs[$i];
                $total_po += $sub;
                $items[] = ['pid' => (int)$pids[$i], 'qty' => (int)$qtys[$i], 'cost' => (float)$costs[$i], 'sub' => $sub];
            }
            if (empty($items)) throw new Exception("Minimal pilih 1 barang.");

            $pay_status = $paid_amount >= $total_po ? 'paid' : ($paid_amount > 0 ? 'partial' : 'unpaid');
            $po_number  = 'PO-' . date('Ymd-His');

            $pdo->prepare("INSERT INTO purchases (po_number, supplier_id, user_id, total_amount, paid_amount, payment_status, status, due_date, note) VALUES (?, ?, ?, ?, ?, ?, 'ordered', ?, ?)")
                ->execute([$po_number, $supplier_id, $default_user_id, $total_po, min($paid_amount, $total_po), $pay_status, $due_date, $note]);
            $po_id = $pdo->lastInsertId();

            $stItem = $pdo->prepare("INSERT INTO purchase_items (purchase_id, product_id, qty, cost_price, subtotal) VALUES (?, ?, ?, ?, ?)");
            foreach ($items as $it) {
                $stItem->execute([$po_id, $it['pid'], $it['qty'], $it['cost'], $it['sub']]);
            }
            $pdo->commit();
            header("Location: index.php?page=purchases&ok=Purchase+Order+$po_number+berhasil+dibuat");
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $flash_err = "Gagal membuat PO: " . $e->getMessage();
        }
    }
}

// Terima Barang PO (Otomatis tambah stok & catat ke Stock Ledger)
if (isset($_GET['receive_po'])) {
    $po_id = (int)$_GET['receive_po'];
    $pdo->beginTransaction();
    try {
        $po = $pdo->prepare("SELECT * FROM purchases WHERE id = ? AND status = 'ordered' FOR UPDATE");
        $po->execute([$po_id]);
        $po_data = $po->fetch();
        if ($po_data) {
            $items = $pdo->prepare("SELECT * FROM purchase_items WHERE purchase_id = ?");
            $items->execute([$po_id]);
            foreach ($items->fetchAll() as $it) {
                $stProd = $pdo->prepare("SELECT stock FROM products WHERE id = ? FOR UPDATE");
                $stProd->execute([$it['product_id']]);
                $old_stk = (int)$stProd->fetchColumn();
                $new_stk = $old_stk + $it['qty'];

                $pdo->prepare("UPDATE products SET stock = ?, cost_price = ? WHERE id = ?")
                    ->execute([$new_stk, $it['cost_price'], $it['product_id']]);
                $pdo->prepare("INSERT INTO stock_movements (product_id, user_id, type, qty_before, qty_change, qty_after, note) VALUES (?, ?, 'in', ?, ?, ?, ?)")
                    ->execute([$it['product_id'], $default_user_id, $old_stk, $it['qty'], $new_stk, "Penerimaan " . $po_data['po_number']]);
            }
            $pdo->prepare("UPDATE purchases SET status = 'received' WHERE id = ?")->execute([$po_id]);
        }
        $pdo->commit();
        header("Location: index.php?page=purchases&ok=Barang+PO+diterima+dan+stok+otomatis+bertambah");
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        $flash_err = "Gagal menerima PO: " . $e->getMessage();
    }
}

// Lunasi Utang PO
if (isset($_GET['pay_po'])) {
    $po_id = (int)$_GET['pay_po'];
    $pdo->prepare("UPDATE purchases SET paid_amount = total_amount, payment_status = 'paid' WHERE id = ?")->execute([$po_id]);
    header("Location: index.php?page=purchases&ok=Utang+Purchase+Order+ditandai+LUNAS");
    exit;
}

// Tambah Karyawan (Khusus Owner)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_user' && $user_role === 'owner') {
    try {
        $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)")
            ->execute([
                trim($_POST['name']),
                trim($_POST['email']),
                password_hash($_POST['password'], PASSWORD_DEFAULT),
                $_POST['role']
            ]);
        header("Location: index.php?page=users&ok=Akun+karyawan+berhasil+dibuat");
        exit;
    } catch (Exception $e) {
        $flash_err = "Gagal membuat akun (Email mungkin sudah terdaftar).";
    }
}

// Hapus Karyawan (Khusus Owner)
if (isset($_GET['delete_user']) && $user_role === 'owner') {
    $del_id = (int)$_GET['delete_user'];
    if ($del_id !== $default_user_id) {
        $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$del_id]);
        header("Location: index.php?page=users&ok=Akun+karyawan+berhasil+dihapus");
        exit;
    }
}

// Catat Pengeluaran
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_expense') {
    $pdo->prepare("INSERT INTO expenses (category, description, amount, expense_date) VALUES (?, ?, ?, ?)")
        ->execute([trim($_POST['category']), trim($_POST['description']), (float)$_POST['amount'], $_POST['expense_date']]);
    header("Location: index.php?page=expenses&ok=Pengeluaran+berhasil+dicatat");
    exit;
}

// Checkout Kasir (POS)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'checkout') {
    $cart           = json_decode($_POST['cart_data'] ?? '[]', true);
    $discount       = max(0, (float)($_POST['discount'] ?? 0));
    $use_tax        = ($_POST['use_tax'] ?? '') === '1';
    $paid_amount    = (float)$_POST['paid_amount'];
    $payment_method = $_POST['payment_method'] ?? 'cash';

    if (!empty($cart)) {
        $pdo->beginTransaction();
        try {
            $subtotal_all = 0;
            $verified = [];
            foreach ($cart as $item) {
                $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? FOR UPDATE");
                $stmt->execute([(int)$item['id']]);
                $prod = $stmt->fetch();
                $qty  = (int)$item['qty'];
                if (!$prod || $prod['stock'] < $qty) {
                    throw new Exception("Stok tidak mencukupi untuk: " . ($prod['name'] ?? 'Produk'));
                }
                $sub = $prod['sell_price'] * $qty;
                $subtotal_all += $sub;
                $verified[] = [
                    'id' => $prod['id'], 'name' => $prod['name'], 'qty' => $qty,
                    'cost_price' => $prod['cost_price'], 'sell_price' => $prod['sell_price'],
                    'subtotal' => $sub, 'old_stock' => $prod['stock']
                ];
            }

            $after_disc  = max(0, $subtotal_all - $discount);
            $tax_amount  = $use_tax ? round($after_disc * 0.11) : 0;
            $grand_total = $after_disc + $tax_amount;

            if ($payment_method === 'cash' && $paid_amount < $grand_total) {
                throw new Exception("Uang pembayaran kurang dari total belanja.");
            }
            if ($payment_method !== 'cash') $paid_amount = $grand_total;
            $change_amount = max(0, $paid_amount - $grand_total);
            $invoice_no    = 'INV-' . date('Ymd-His');

            $pdo->prepare("INSERT INTO sales (invoice_no, user_id, total_amount, paid_amount, change_amount, payment_method) VALUES (?, ?, ?, ?, ?, ?)")
                ->execute([$invoice_no, $default_user_id, $grand_total, $paid_amount, $change_amount, $payment_method]);
            $sale_id = $pdo->lastInsertId();

            $stmtItem   = $pdo->prepare("INSERT INTO sale_items (sale_id, product_id, qty, cost_price, sell_price, subtotal) VALUES (?, ?, ?, ?, ?, ?)");
            $stmtStock  = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            $stmtLedger = $pdo->prepare("INSERT INTO stock_movements (product_id, user_id, type, qty_before, qty_change, qty_after, note) VALUES (?, ?, 'out', ?, ?, ?, ?)");

            foreach ($verified as $vi) {
                $stmtItem->execute([$sale_id, $vi['id'], $vi['qty'], $vi['cost_price'], $vi['sell_price'], $vi['subtotal']]);
                $stmtStock->execute([$vi['qty'], $vi['id']]);
                $stmtLedger->execute([$vi['id'], $default_user_id, $vi['old_stock'], -$vi['qty'], $vi['old_stock'] - $vi['qty'], "Penjualan $invoice_no"]);
            }

            $pdo->commit();
            $receipt = [
                'invoice_no' => $invoice_no, 'date' => date('d/m/Y H:i'),
                'items' => $verified, 'subtotal' => $subtotal_all,
                'discount' => $discount, 'tax' => $tax_amount,
                'total' => $grand_total, 'paid' => $paid_amount,
                'change' => $change_amount, 'method' => strtoupper($payment_method)
            ];
        } catch (Exception $e) {
            $pdo->rollBack();
            $flash_err = $e->getMessage();
        }
    }
}

// =========================================================================
// 2. ROUTING & PENGAMBILAN DATA HALAMAN
// =========================================================================
$role_pages = [
    'owner'   => ['dashboard', 'pos', 'products', 'suppliers', 'purchases', 'ledger', 'transactions', 'expenses', 'reports', 'users'],
    'admin'   => ['dashboard', 'pos', 'products', 'suppliers', 'purchases', 'ledger', 'transactions', 'expenses', 'reports'],
    'cashier' => ['dashboard', 'pos', 'transactions'],
];
$allowed_pages = $role_pages[$user_role] ?? ['dashboard'];
$page = in_array($_GET['page'] ?? '', $allowed_pages) ? $_GET['page'] : 'dashboard';

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$products   = $pdo->query("SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.is_active = 1 ORDER BY p.name ASC")->fetchAll();
$sales      = $pdo->query("SELECT * FROM sales ORDER BY id DESC LIMIT 30")->fetchAll();
$expenses   = $pdo->query("SELECT * FROM expenses ORDER BY expense_date DESC, id DESC LIMIT 30")->fetchAll();
$ledgers    = $pdo->query("SELECT m.*, p.name AS product_name, p.sku FROM stock_movements m JOIN products p ON m.product_id = p.id ORDER BY m.id DESC LIMIT 40")->fetchAll();

$suppliers = $pdo->query("
    SELECT s.*,
           COUNT(p.id) AS total_po,
           COALESCE(SUM(p.total_amount - p.paid_amount), 0) AS total_debt
    FROM suppliers s
    LEFT JOIN purchases p ON s.id = p.supplier_id
    GROUP BY s.id
    ORDER BY s.name ASC
")->fetchAll();

$purchases = $pdo->query("
    SELECT p.*, s.name AS supplier_name
    FROM purchases p
    JOIN suppliers s ON p.supplier_id = s.id
    ORDER BY p.id DESC LIMIT 30
")->fetchAll();

$users_list = ($page === 'users' && $user_role === 'owner')
    ? $pdo->query("SELECT id, name, email, role FROM users ORDER BY id ASC")->fetchAll()
    : [];

$edit_product = null;
if ($page === 'products' && isset($_GET['edit_id'])) {
    $ep = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $ep->execute([(int)$_GET['edit_id']]);
    $edit_product = $ep->fetch();
}

// Metrik Keuangan & Dashboard
$today_omzet     = (float)$pdo->query("SELECT COALESCE(SUM(total_amount),0) FROM sales WHERE DATE(created_at) = CURDATE()")->fetchColumn();
$today_trx       = (int)$pdo->query("SELECT COUNT(*) FROM sales WHERE DATE(created_at) = CURDATE()")->fetchColumn();
$total_omzet     = (float)$pdo->query("SELECT COALESCE(SUM(total_amount),0) FROM sales")->fetchColumn();
$total_hpp       = (float)$pdo->query("SELECT COALESCE(SUM(cost_price * qty),0) FROM sale_items")->fetchColumn();
$gross_profit    = $total_omzet - $total_hpp;
$total_expense   = (float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM expenses")->fetchColumn();
$net_profit      = $gross_profit - $total_expense;
$low_stock       = array_filter($products, fn($p) => $p['stock'] <= $p['min_stock']);
$inventory_value = array_reduce($products, fn($carry, $p) => $carry + ($p['cost_price'] * $p['stock']), 0);

$trend_labels = [];
$trend_values = [];
$top_products = [];
if ($page === 'dashboard') {
    for ($i = 6; $i >= 0; $i--) {
        $d = date('Y-m-d', strtotime("-$i days"));
        $trend_labels[] = date('d M', strtotime($d));
        $st = $pdo->prepare("SELECT COALESCE(SUM(total_amount),0) FROM sales WHERE DATE(created_at) = ?");
        $st->execute([$d]);
        $trend_values[] = (float)$st->fetchColumn();
    }
    $top_products = $pdo->query("
        SELECT p.name, p.sku, p.image, SUM(si.qty) AS total_qty, SUM(si.subtotal) AS total_rev
        FROM sale_items si
        JOIN products p ON si.product_id = p.id
        GROUP BY si.product_id
        ORDER BY total_qty DESC
        LIMIT 5
    ")->fetchAll();
}

// =========================================================================
// 3. RENDER TAMPILAN
// =========================================================================
require_once 'includes/header.php';
require_once 'pages/' . $page . '.php';
require_once 'includes/footer.php';