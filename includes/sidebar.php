<?php
// Sidebar partial with navigation links
$nav = [
  'dashboard' => 'Dashboard',
  'products' => 'Products',
  'add_product' => 'Add Product',
  'inventory' => 'Inventory',
  'pos' => 'POS',
  'customers' => 'Customers',
  'branches' => 'Branches',
  'stock_transfer' => 'Stock Transfer',
  'reports' => 'Reports',
];
?>
<aside class="sidebar">
  <nav>
    <ul>
      <?php foreach ($nav as $key => $label): ?>
        <li><a href="?page=<?php echo $key; ?>"><?php echo $label; ?></a></li>
      <?php endforeach; ?>
    </ul>
  </nav>
</aside>
<div class="content">