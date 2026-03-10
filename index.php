<?php


require_once 'db_connect.php';

$sql = "SELECT 
            o.order_id,
            c.customer_name,
            m.item_name,
            m.price,
            o.quantity,
            o.order_date,
            (m.price * o.quantity) as total_price
        FROM orders o
        INNER JOIN customers c ON o.customer_id = c.customer_id
        INNER JOIN menu_items m ON o.menu_id = m.menu_id
        ORDER BY o.order_id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Restaurant Management System</h1>
    </header>
    
    <div class="container">
        <nav>
            <ul>
                <li><a href="index.php">Orders</a></li>
                <li><a href="customers.php">Customers</a></li>
                <li><a href="menu.php">Menu</a></li>
            </ul>
        </nav>
        
        <main>
            <h2>Order Management</h2>
            <a href="add_order.php" class="btn btn-add">Add New Order</a>
            
            <?php
            if (isset($_GET['message'])) {
                $message = htmlspecialchars($_GET['message']);
                echo '<div class="message message-success">' . $message . '</div>';
            }
            ?>
            
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer Name</th>
                        <th>Food Item</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Order Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo '<tr>';
                            echo '<td>' . $row['order_id'] . '</td>';
                            echo '<td>' . htmlspecialchars($row['customer_name']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['item_name']) . '</td>';
                            echo '<td>$' . number_format($row['price'], 2) . '</td>';
                            echo '<td>' . $row['quantity'] . '</td>';
                            echo '<td>$' . number_format($row['total_price'], 2) . '</td>';
                            echo '<td>' . date('M d, Y', strtotime($row['order_date'])) . '</td>';
                            echo '<td class="action-links">';
                            echo '<a href="edit_order.php?id=' . $row['order_id'] . '">Edit</a>';
                            echo '<a href="delete_order.php?id=' . $row['order_id'] . '" class="delete" onclick="return confirm(\'Are you sure you want to delete this order?\')">Delete</a>';
                            echo '</td>';
                            echo '</tr>';
                        }
                    } else {
                        echo '<tr><td colspan="8" style="text-align: center;">No orders found. <a href="add_order.php">Add your first order</a></td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </main>
        
        <footer>
            <p>&copy; 2024 Restaurant Management System</p>
        </footer>
    </div>
</body>
</html>

<?php
$conn->close();
?>
