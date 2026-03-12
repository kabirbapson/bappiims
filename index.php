<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$pages = [
  'dashboard',
  'products',
  'add_product',
  'inventory',
  'pos',
  'customers',
  'customer_ledger',
  'branches',
  'stock_transfer',
  'reports',
  'users',
  'settings',
];

$page = isset($_GET['page']) && in_array($_GET['page'], $pages, true) ? $_GET['page'] : 'dashboard';

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';

$pageFile = __DIR__ . '/pages/' . $page . '.php';

if (file_exists($pageFile)) {
    include $pageFile;
} else {
    echo '<section><h1 class="page-title">Page not found</h1></section>';
}

include __DIR__ . '/includes/footer.php';
