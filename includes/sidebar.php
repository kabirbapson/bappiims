<?php
$nav = [
  'dashboard' => ['label' => 'Dashboard', 'icon' => 'fa-border-all'],
  'products' => ['label' => 'Products', 'icon' => 'fa-cube'],
  'inventory' => ['label' => 'Inventory', 'icon' => 'fa-warehouse'],
  'pos' => ['label' => 'Sales POS', 'icon' => 'fa-cart-shopping'],
  'customers' => ['label' => 'Customers', 'icon' => 'fa-circle-user'],
  'branches' => ['label' => 'Branches', 'icon' => 'fa-building'],
  'stock_transfer' => ['label' => 'Stock Transfer', 'icon' => 'fa-right-left'],
  'reports' => ['label' => 'Reports', 'icon' => 'fa-file-lines'],
  'users' => ['label' => 'Users', 'icon' => 'fa-users'],
  'settings' => ['label' => 'Settings', 'icon' => 'fa-gear'],
];

$currentPage = $page ?? 'dashboard';
?>
<aside class="sidebar">
  <div>
    <div class="brand-block">
      <div class="logo-box"><i class="fa-regular fa-window-restore"></i></div>
      <div>
        <h1>Bappi Stores</h1>
        <p>Nigeria</p>
      </div>
    </div>

    <nav class="side-nav">
      <?php foreach ($nav as $key => $item): ?>
        <a class="nav-link <?php echo $currentPage === $key ? 'active' : ''; ?>" href="?page=<?php echo $key; ?>">
          <i class="fa-solid <?php echo $item['icon']; ?>"></i>
          <?php echo $item['label']; ?>
        </a>
      <?php endforeach; ?>
    </nav>
  </div>

  <a class="nav-link logout" href="#">
    <i class="fa-solid fa-right-from-bracket"></i>
    Logout
  </a>
</aside>
<div class="main-shell">
  <header class="topbar">
    <div class="topbar-brand">
      <div class="logo-box"><i class="fa-regular fa-window-restore"></i></div>
      <div>
        <h2>Bappi Stores</h2>
        <p>Multi-Branch Retail System</p>
      </div>
    </div>

    <button class="branch-btn" type="button">
      <i class="fa-regular fa-building"></i>
      <span>
        <small>Current Branch:</small>
        <strong>Kano - Bata</strong>
      </span>
      <i class="fa-solid fa-chevron-down"></i>
    </button>
  </header>
  <main class="main-content">
