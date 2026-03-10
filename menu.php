<?php


require_once 'db_connect.php';

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        $item_name = trim($_POST['item_name']);
        $price = trim($_POST['price']);
        
        if ($_POST['action'] == 'add') {
            $stmt = $conn->prepare("INSERT INTO menu_items (item_name, price) VALUES (?, ?)");
            $stmt->bind_param("sd", $item_name, $price);
            if ($stmt->execute()) {
                $message = "Menu item added successfully!";
                $message_type = 'success';
            } else {
                $message = "Error adding menu item: " . $conn->error;
                $message_type = 'error';
            }
            $stmt->close();
        } elseif ($_POST['action'] == 'edit' && isset($_POST['menu_id'])) {
            $menu_id = $_POST['menu_id'];
            $stmt = $conn->prepare("UPDATE menu_items SET item_name = ?, price = ? WHERE menu_id = ?");
            $stmt->bind_param("sdi", $item_name, $price, $menu_id);
            if ($stmt->execute()) {
                $message = "Menu item updated successfully!";
                $message_type = 'success';
            } else {
                $message = "Error updating menu item: " . $conn->error;
                $message_type = 'error';
            }
            $stmt->close();
        }
    }
}

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $menu_id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM menu_items WHERE menu_id = ?");
    $stmt->bind_param("i", $menu_id);
    if ($stmt->execute()) {
        $message = "Menu item deleted successfully!";
        $message_type = 'success';
    } else {
        $message = "Error deleting menu item: " . $conn->error;
        $message_type = 'error';
    }
    $stmt->close();
}

$edit_item = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM menu_items WHERE menu_id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result_edit = $stmt->get_result();
    if ($result_edit->num_rows > 0) {
        $edit_item = $result_edit->fetch_assoc();
    }
    $stmt->close();
}

$sql = "SELECT * FROM menu_items ORDER BY menu_id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Management - Restaurant System</title>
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
            <h2>Menu Management</h2>
            
            <?php if ($message): ?>
                <div class="message <?php echo $message_type == 'success' ? 'message-success' : 'message-error'; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <h3><?php echo $edit_item ? 'Edit Menu Item' : 'Add New Menu Item'; ?></h3>
            <form method="POST" action="menu.php">
                <input type="hidden" name="action" value="<?php echo $edit_item ? 'edit' : 'add'; ?>">
                <?php if ($edit_item): ?>
                    <input type="hidden" name="menu_id" value="<?php echo $edit_item['menu_id']; ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label for="item_name">Item Name:</label>
                    <input type="text" id="item_name" name="item_name" 
                           value="<?php echo $edit_item ? htmlspecialchars($edit_item['item_name']) : ''; ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <label for="price">Price ($):</label>
                    <input type="number" id="price" name="price" step="0.01" min="0"
                           value="<?php echo $edit_item ? htmlspecialchars($edit_item['price']) : ''; ?>" 
                           required>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn">
                        <?php echo $edit_item ? 'Update Item' : 'Add Item'; ?>
                    </button>
                    <?php if ($edit_item): ?>
                        <a href="menu.php" class="btn" style="background-color: #7f8c8d;">Cancel</a>
                    <?php endif; ?>
                </div>
            </form>
            
            <h3>Menu List</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Item Name</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo '<tr>';
                            echo '<td>' . $row['menu_id'] . '</td>';
                            echo '<td>' . htmlspecialchars($row['item_name']) . '</td>';
                            echo '<td>$' . number_format($row['price'], 2) . '</td>';
                            echo '<td class="action-links">';
                            echo '<a href="menu.php?edit=' . $row['menu_id'] . '">Edit</a>';
                            echo '<a href="menu.php?delete=' . $row['menu_id'] . '" class="delete" onclick="return confirm(\'Are you sure you want to delete this menu item?\')">Delete</a>';
                            echo '</td>';
                            echo '</tr>';
                        }
                    } else {
                        echo '<tr><td colspan="4" style="text-align: center;">No menu items found.</td></tr>';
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
