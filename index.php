<?php
require_once 'config.php';

$sql = "SELECT * FROM products ORDER BY products_ID ASC";
$sql = "
SELECT
    p.products_ID,
    p.products_name,
    p.products_Description,
    p.product_Price,
    p.product_Stock,
    c.category_Name,
    s.supplier_Name,
    p.created_At
FROM products p
INNER JOIN category c
    ON p.category_ID = c.category_ID
INNER JOIN suppliers s
    ON p.suppliers_ID = s.suppliers_ID
ORDER BY p.products_ID;";


$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Student List</title>
    <link rel="stylesheet" href="index.css">
</head>

<body>

    <div class="container">
        <h1>PRODUCTS</h1>

        <table>
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Category</th>
                <th>Supplier</th>
                <th>Date Created</th>
                <th>Actions</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['products_name'] ?></td>
                    <td><?= htmlspecialchars($row['products_Description']) ?></td>
                    <td><?= htmlspecialchars($row['product_Price']) ?></td>
                    <td><?= $row['product_Stock'] ?></td>
                    <td><?= $row['category_Name'] ?></td>
                    <td><?= htmlspecialchars($row['supplier_Name']) ?></td>
                    <td><?= htmlspecialchars($row['created_At']) ?></td>

                    <td>
                        <a href="edit.php?id=<?= $row['products_ID'] ?>"
                            style="color: #2196F3; text-decoration: none; margin-right: 10px;">Edit</a>
                        <a href="delete.php?id=<?= $row['products_ID'] ?>" 
                            style="color: #f44336; text-decoration: none;">Delete</a>
                    </td>

                </tr>
            <?php endwhile; ?>
        </table>

        <p class="count">Total: <?= $result->num_rows ?> student(s)</p>
        <link rel="stylesheet" href="style.css">
    </div>


</body>

</html>