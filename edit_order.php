<?php


require_once 'db_connect.php';

$message = '';
$message_type = '';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php?message=Invalid order ID!");
    exit();
}

$order_id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: index.php?message=Order not found!");
    exit();
}

$order = $result->fetch_assoc();
$stmt->close();

$customers_result = $conn->query("SELECT customer_id, customer_name FROM customers ORDER BY customer_name");

$menu_result = $conn->query("SELECT menu_id, item_name, price FROM menu_items ORDER BY item_name");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_id = $_POST['customer_id'];
    $menu_id = $_POST['menu_id'];
    $quantity = $_POST['quantity'];
    $order_date = $_POST['order_date'];
    
    $stmt = $conn->prepare("UPDATE orders SET customer_id = ?, menu_id = ?, quantity = ?, order_date = ? WHERE order_id = ?");
    $stmt->bind_param("iiisi", $customer_id, $menu_id, $quantity, $order_date, $order_id);
    
    if ($stmt->execute()) {
        header("Location: index.php?message=Order updated successfully!");
        exit();
    } else {
        $message = "Error updating order: " . $conn->error;
        $message_type = 'error';
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Order - Restaurant System</title>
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
            <h2>Edit Order</h2>
            
            <?php if ($message): ?>
                <div class="message <?php echo $message_type == 'success' ? 'message-success' : 'message-error'; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="edit_order.php?id=<?php echo $order_id; ?>">
                <div class="form-group">
                    <label for="customer_id">Select Customer:</label>
                    <select id="customer_id" name="customer_id" required>
                        <option value="">-- Select Customer --</option>
                        <?php
                        if ($customers_result && $customers_result->num_rows > 0) {
                            while ($customer = $customers_result->fetch_assoc()) {
                                $selected = ($customer['customer_id'] == $order['customer_id']) ? 'selected' : '';
                                echo '<option value="' . $customer['customer_id'] . '" ' . $selected . '>';
                                echo htmlspecialchars($customer['customer_name']);
                                echo '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="menu_id">Select Menu Item:</label>
                    <select id="menu_id" name="menu_id" required>
                        <option value="">-- Select Menu Item --</option>
                        <?php
                        if ($menu_result && $menu_result->num_rows > 0) {
                            while ($item = $menu_result->fetch_assoc()) {
                                $selected = ($item['menu_id'] == $order['menu_id']) ? 'selected' : '';
                                echo '<option value="' . $item['menu_id'] . '" ' . $selected . '>';
                                echo htmlspecialchars($item['item_name']) . ' - $' . number_format($item['price'], 2);
                                echo '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="quantity">Quantity:</label>
                    <input type="number" id="quantity" name="quantity" min="1" 
                           value="<?php echo htmlspecialchars($order['quantity']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="order_date">Order Date:</label>
                    <input type="date" id="order_date" name="order_date" 
                           value="<?php echo htmlspecialchars($order['order_date']); ?>" required>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn">Update Order</button>
                    <a href="index.php" class="btn" style="background-color: #7f8c8d;">Cancel</a>
                </div>
            </form>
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
