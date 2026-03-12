<?php
require 'config/database.php';

$result = $conn->query("SELECT * FROM products");
?>

<h2>Products</h2>

<table border="1">
<tr>
<th>ID</th>
<th>Name</th>
<th>Category</th>
<th>Sell Price</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>

<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['category'] ?></td>
<td><?= $row['sell_price'] ?></td>
</tr>

<?php endwhile; ?>

</table>