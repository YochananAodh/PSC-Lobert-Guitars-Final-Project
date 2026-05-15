<?php
session_start();
require 'db.php';

// Optional: Uncomment this block to restrict access to admins only
// if (!isset($_SESSION['admin_logged_in'])) {
//     header("Location: index.php");
//     exit();
// }

// Fetch all users
$users_query = "SELECT * FROM users ORDER BY created_at DESC";
$users_result = $conn->query($users_query);

// Fetch all orders
$orders_query = "SELECT * FROM orders ORDER BY created_at DESC";
$orders_result = $conn->query($orders_query);

// Fetch all tickets — from the DATABASE (not a JSON file)
$tickets_query  = "SELECT * FROM tickets ORDER BY created_at DESC";
$tickets_result = $conn->query($tickets_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Lobert Guitars</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="admin-body">

    <div class="admin-container">
        
        <!-- SIDEBAR -->
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <img src="LobertImages/pictureBrand/brand.png" alt="Lobert Logo">
                <p>ADMIN PANEL</p>
            </div>
            
            <nav class="sidebar-nav">
                <a href="#" class="tab-link active" onclick="switchTab(event, 'section-orders')">ORDERS</a>
                <a href="#" class="tab-link" onclick="switchTab(event, 'section-support')">SUPPORT TICKETS</a>
                <a href="#" class="tab-link" onclick="switchTab(event, 'section-accounts')">ACCOUNTS</a>
                <a href="index.php" class="logout-link">LOGOUT</a>
            </nav>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="admin-main">

            <!-- 1. ORDERS SECTION -->
            <div id="section-orders" class="admin-section">
                <div class="admin-header">
                    <h2>ORDERS</h2>
                    <p>Welcome, Admin</p>
                </div>
                
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ORDER ID</th>
                                <th>CUSTOMER</th>
                                <th>AMOUNT</th>
                                <th>DATE</th>
                                <th>STATUS</th>
                            </tr>
                        </thead>
                        <tbody id="orders-table-body">
                            <?php
                            if ($orders_result && $orders_result->num_rows > 0):
                                while ($order = $orders_result->fetch_assoc()):
                                    $status_class = strtolower($order['status']);
                                    $order_date   = date("M d, Y", strtotime($order['created_at']));
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($order['order_id']); ?></td>
                                    <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                    <td>RM <?php echo number_format($order['total_amount'], 2); ?></td>
                                    <td><?php echo $order_date; ?></td>
                                    <td><span class="status-pill <?php echo $status_class; ?>"><?php echo htmlspecialchars($order['status']); ?></span></td>
                                </tr>
                            <?php
                                endwhile;
                            else:
                            ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; color: #888;">No orders yet.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 2. SUPPORT TICKETS SECTION -->
            <div id="section-support" class="admin-section" style="display: none;">
                <div class="admin-header">
                    <h2>SUPPORT TICKETS</h2>
                    <p>Welcome, Admin</p>
                </div>
                
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>TICKET ID</th>
                                <th>NAME</th>
                                <th>EMAIL</th>
                                <th>ISSUE</th>
                                <th>DATE</th>
                                <th>STATUS</th>
                                <th>ACTION</th>
                            </tr>
                        </thead>
                        <tbody id="support-table-body">
                            <?php
                            // FIX: Read tickets from MySQL, not a tickets.json file
                            if ($tickets_result && $tickets_result->num_rows > 0):
                                while ($ticket = $tickets_result->fetch_assoc()):
                                    $status = $ticket['status'] ?? 'Open';
                                    $pill   = ($status === 'Resolved') ? 'shipped' : 'pending';
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($ticket['ticket_id']); ?></td>
                                    <td><?php echo htmlspecialchars($ticket['name']); ?></td>
                                    <td><?php echo htmlspecialchars($ticket['email']); ?></td>
                                    <td><?php echo htmlspecialchars($ticket['issue']); ?></td>
                                    <td><?php echo htmlspecialchars($ticket['date']); ?></td>
                                    <td><span class="status-pill <?php echo $pill; ?>"><?php echo htmlspecialchars($status); ?></span></td>
                                    <td>
                                        <form method="POST" action="resolve_ticket.php" style="display:inline;">
                                            <input type="hidden" name="ticket_id" value="<?php echo htmlspecialchars($ticket['ticket_id']); ?>">
                                            <button type="submit" class="resolve-btn">Resolve</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php
                                endwhile;
                            else:
                            ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; color: #888;">No support tickets yet.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 3. ACCOUNTS SECTION -->
            <div id="section-accounts" class="admin-section" style="display: none;">
                <div class="admin-header">
                    <h2>ACCOUNTS</h2>
                    <p>Welcome, Admin</p>
                </div>
                
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>USER ID</th>
                                <th>EMAIL ADDRESS</th>
                                <th>JOIN DATE</th>
                                <th>STATUS</th>
                                <th>ACTION</th>
                            </tr>
                        </thead>
                        <tbody id="accounts-table-body">
                            <?php
                            if ($users_result && $users_result->num_rows > 0):
                                while ($row = $users_result->fetch_assoc()):
                                    $join_date = date("M d, Y", strtotime($row['created_at']));
                                    $user_id   = "#USR-" . str_pad($row['id'], 3, '0', STR_PAD_LEFT);
                            ?>
                                <tr>
                                    <td><?php echo $user_id; ?></td>
                                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                                    <td><?php echo $join_date; ?></td>
                                    <td><span class="status-pill shipped">Active</span></td>
                                    <td><button class="resolve-btn">Suspend</button></td>
                                </tr>
                            <?php
                                endwhile;
                            else:
                            ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; color: #888;">No accounts found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

    <script>
        function switchTab(event, sectionId) {
            event.preventDefault();
            
            document.querySelectorAll('.admin-section').forEach(sec => sec.style.display = 'none');
            document.querySelectorAll('.tab-link').forEach(tab => tab.classList.remove('active'));
            
            document.getElementById(sectionId).style.display = 'block';
            event.currentTarget.classList.add('active');
        }
    </script>
</body>
</html>