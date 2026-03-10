<?php


require_once 'db_connect.php';

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        $customer_name = trim($_POST['customer_name']);
        $contact_number = trim($_POST['contact_number']);
        
        if ($_POST['action'] == 'add') {
            $stmt = $conn->prepare("INSERT INTO customers (customer_name, contact_number) VALUES (?, ?)");
            $stmt->bind_param("ss", $customer_name, $contact_number);
            if ($stmt->execute()) {
                $message = "Customer added successfully!";
                $message_type = 'success';
            } else {
                $message = "Error adding customer: " . $conn->error;
                $message_type = 'error';
            }
            $stmt->close();
        } elseif ($_POST['action'] == 'edit' && isset($_POST['customer_id'])) {
            $customer_id = $_POST['customer_id'];
            $stmt = $conn->prepare("UPDATE customers SET customer_name = ?, contact_number = ? WHERE customer_id = ?");
            $stmt->bind_param("ssi", $customer_name, $contact_number, $customer_id);
            if ($stmt->execute()) {
                $message = "Customer updated successfully!";
                $message_type = 'success';
            } else {
                $message = "Error updating customer: " . $conn->error;
                $message_type = 'error';
            }
            $stmt->close();
        }
    }
}

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $customer_id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM customers WHERE customer_id = ?");
    $stmt->bind_param("i", $customer_id);
    if ($stmt->execute()) {
        $message = "Customer deleted successfully!";
        $message_type = 'success';
    } else {
        $message = "Error deleting customer: " . $conn->error;
        $message_type = 'error';
    }
    $stmt->close();
}

$edit_customer = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM customers WHERE customer_id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result_edit = $stmt->get_result();
    if ($result_edit->num_rows > 0) {
        $edit_customer = $result_edit->fetch_assoc();
    }
    $stmt->close();
}

$sql = "SELECT * FROM customers ORDER BY customer_id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Management - Restaurant System</title>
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
            <h2>Customer Management</h2>
            
            <?php if ($message): ?>
                <div class="message <?php echo $message_type == 'success' ? 'message-success' : 'message-error'; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <h3><?php echo $edit_customer ? 'Edit Customer' : 'Add New Customer'; ?></h3>
            <form method="POST" action="customers.php">
                <input type="hidden" name="action" value="<?php echo $edit_customer ? 'edit' : 'add'; ?>">
                <?php if ($edit_customer): ?>
                    <input type="hidden" name="customer_id" value="<?php echo $edit_customer['customer_id']; ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label for="customer_name">Customer Name:</label>
                    <input type="text" id="customer_name" name="customer_name" 
                           value="<?php echo $edit_customer ? htmlspecialchars($edit_customer['customer_name']) : ''; ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <label for="contact_number">Contact Number:</label>
                    <input type="text" id="contact_number" name="contact_number" 
                           value="<?php echo $edit_customer ? htmlspecialchars($edit_customer['contact_number']) : ''; ?>" 
                           required>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn">
                        <?php echo $edit_customer ? 'Update Customer' : 'Add Customer'; ?>
                    </button>
                    <?php if ($edit_customer): ?>
                        <a href="customers.php" class="btn" style="background-color: #7f8c8d;">Cancel</a>
                    <?php endif; ?>
                </div>
            </form>
            
            <h3>Customer List</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer Name</th>
                        <th>Contact Number</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo '<tr>';
                            echo '<td>' . $row['customer_id'] . '</td>';
                            echo '<td>' . htmlspecialchars($row['customer_name']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['contact_number']) . '</td>';
                            echo '<td class="action-links">';
                            echo '<a href="customers.php?edit=' . $row['customer_id'] . '">Edit</a>';
                            echo '<a href="customers.php?delete=' . $row['customer_id'] . '" class="delete" onclick="return confirm(\'Are you sure you want to delete this customer?\')">Delete</a>';
                            echo '</td>';
                            echo '</tr>';
                        }
                    } else {
                        echo '<tr><td colspan="4" style="text-align: center;">No customers found.</td></tr>';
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
