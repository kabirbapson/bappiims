<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Simple router for Bappi POS System
$pages = [
  'dashboard','products','add_product','inventory','pos','customers','branches','stock_transfer','reports'
];

$page = isset($_GET['page']) && in_array($_GET['page'], $pages) ? $_GET['page'] : 'dashboard';

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';

$pageFile = __DIR__ . '/pages/' . $page . '.php';

if (file_exists($pageFile)) {
    include $pageFile;
} else {
    echo '<div class="container"><h2>Page not found</h2></div>';
}

include __DIR__ . '/includes/footer.php';