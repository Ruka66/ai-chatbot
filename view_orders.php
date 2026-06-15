<?php
require __DIR__ . '/vendor/autoload.php';

session_start();

// Connect to MongoDB
$client = new MongoDB\Client("mongodb://localhost:27017");
$collection = $client->xfashion_db->orders;

// Handle form submissions
if (isset($_POST['action']) && isset($_POST['order_id'])) {
    $orderId = $_POST['order_id'];
    try {
        $objectId = new MongoDB\BSON\ObjectId($orderId);
        
        if ($_POST['action'] == 'delete') {
            $collection->deleteOne(['_id' => $objectId]);
        } elseif ($_POST['action'] == 'mark_incomplete') {
            $collection->updateOne(
                ['_id' => $objectId],
                ['$set' => ['status' => 'pending']]
            );
        } elseif ($_POST['action'] == 'mark_complete') {
            $collection->updateOne(
                ['_id' => $objectId],
                ['$set' => ['status' => 'completed']]
            );
        }
        
        // Redirect to avoid form resubmission
        header("Location: view_orders.php");
        exit();
        
    } catch (Exception $e) {
        $error = "Invalid order ID.";
    }
}

// Search functionality
$buyer_name = isset($_GET['buyer_name']) ? trim($_GET['buyer_name']) : '';
$filter = [];
if ($buyer_name !== '') {
    $filter = ['name' => new MongoDB\BSON\Regex($buyer_name, 'i')];
}

$options = ['sort' => ['_id' => -1]];
$orders = $collection->find($filter, $options);

?>

<!DOCTYPE html>
<html>
<head>
    <title>All Orders | XFashion Admin</title>
    <style>
        :root {
            --primary: #030303ff;
            --primary-dark: #121213ff;
            --secondary: #fb1905ff;
            --danger: #ff7675;
            --warning: #fdcb6e;
            --success: #55efc4;
            --light: #f5f6fa;
            --dark: #2d3436;
            --text: #636e72;
            --card-shadow: 0 10px 30px -15px rgba(0, 0, 0, 0.2);
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: var(--dark);
            line-height: 1.6;
            padding: 0;
            margin: 0;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        header {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
            border-radius: 0 0 20px 20px;
            box-shadow: var(--card-shadow);
        }

        h1 {
            text-align: center;
            font-weight: 600;
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            letter-spacing: 1px;
        }

        .subtitle {
            text-align: center;
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
        }

        .search-form {
            display: flex;
            justify-content: center;
            margin: 2rem 0;
        }

        .search-form input[type="text"] {
            padding: 12px 20px;
            width: 400px;
            border: none;
            border-radius: 30px 0 0 30px;
            font-size: 1rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: var(--transition);
        }

        .search-form input[type="text"]:focus {
            outline: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
        }

        .search-form input[type="submit"] {
            padding: 12px 25px;
            background: var(--secondary);
            color: white;
            border: none;
            border-radius: 0 30px 30px 0;
            cursor: pointer;
            font-weight: 600;
            transition: var(--transition);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .search-form input[type="submit"]:hover {
            background: #00b4b1;
            transform: translateY(-2px);
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 2rem 0;
            overflow: hidden;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            background: white;
        }

        th {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            font-weight: 600;
            padding: 18px;
            text-align: left;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            transform: none !important;
            transition: none !important;
        }

        th:hover {
    transform: none !important;
    background-color: inherit !important;
}

        th:first-child {
            border-top-left-radius: 15px;
        }

        th:last-child {
            border-top-right-radius: 15px;
        }

        td {
            padding: 15px 18px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr.completed {
            background-color: rgba(0, 255, 102, 0.1);
            border-left: 4px solid var(--success);
        }

        tr.pending {
            background-color: white;
            border-left: 4px solid var(--warning);
        }

        thead tr {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    transform: none !important; 
    transition: none !important;
}

tbody tr:hover {
    /*background-color: rgba(35, 7, 254, 0.03); */
    transform: translateX(5px);
    transition: var(--transition);
}


.action-btn {
    padding: 6px 12px !important;
    margin-right: 0 !important;
    min-width: 100px;
    font-size: 0.8rem !important;
}

.action-buttons {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

        .action-btn {
    padding: 6px 12px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 0.85rem;
    font-weight: 600;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 100px;
}

        .action-btn i {
            margin-right: 5px;
        }

        .delete-btn {
    background-color: #dc3545;
    color: white;
}

        .delete-btn:hover {
    background-color: #c82333;
    transform: translateY(-1px);
}

        .incomplete-btn {
    background-color: #ffc107;
    color: #000;
}

        .complete-btn:hover {
    background-color: #218838;
    transform: translateY(-1px);
}

        .complete-btn {
    background-color: #28a745;
    color: white;
}

        .complete-btn:hover {
            background-color: #00b894;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(85, 239, 196, 0.3);
        }

        .dashboard-btn {
            display: inline-block;
            padding: 12px 30px;
            background: var(--primary);
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 600;
            margin: 1rem auto;
            transition: var(--transition);
            box-shadow: 0 5px 15px rgba(108, 92, 231, 0.3);
        }

        .dashboard-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(108, 92, 231, 0.4);
        }

        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .status-completed {
            background-color: rgba(85, 239, 196, 0.2);
            color: #049c7eff;
        }

        .status-pending {
            background-color: rgba(253, 203, 110, 0.2);
            color: #e17055;
        }

        .no-orders {
            text-align: center;
            padding: 3rem;
            background: white;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            color: var(--text);
        }

        .no-orders i {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }
            
            table {
                display: block;
                overflow-x: auto;
            }
            
            .search-form input[type="text"] {
                width: 70%;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
<header>
    <div class="container">
        <h1>Order Management</h1>
        <p class="subtitle">View and manage all customer orders</p>
    </div>
</header>

<div class="container">
    <form class="search-form" method="get" action="view_orders.php">
        <input type="text" name="buyer_name" placeholder="Search by buyer name..." 
               value="<?php echo htmlspecialchars($buyer_name); ?>">
        <input type="submit" value="Search">
    </form>

    <?php if ($orders->isDead()): ?>
        <div class="no-orders">
            <i class="fas fa-box-open"></i>
            <h3>No orders found</h3>
            <p>Try adjusting your search query</p>
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th><i class="fas fa-hashtag"></i> ID</th>
                    <th><i class="fas fa-user"></i> Name</th>
                    <th><i class=""></i> Total</th>
                    <th><i class="fas fa-phone"></i> Phone</th>
                    <th><i class="fas fa-map-marker-alt"></i> Address</th>
                    <th><i class="fas fa-shopping-bag"></i> Products</th>
                    <th><i class="fas fa-info-circle"></i> Status</th>
                    <th><i class="fas fa-cog"></i> Actions</th>
                </tr>
            </thead>
            <tbody>
    <?php foreach ($orders as $order): 
        $status = $order['status'] ?? 'pending';
        $rowClass = $status === 'completed' ? 'completed' : 'pending';
    ?>
        <tr class="<?php echo $rowClass; ?>">
            <td><?php echo substr($order['_id'], 0, 8); ?>...</td>
            <td><?php echo htmlspecialchars($order['name'] ?? ''); ?></td>
            <td>$<?php echo number_format($order['total_price'] ?? 0, 2); ?></td>
            <td><?php echo htmlspecialchars($order['number'] ?? ''); ?></td>
            <td>
                <?php 
                echo htmlspecialchars(($order['flat'] ?? '') . ', ' . 
                                    ($order['street'] ?? '') . ', ' . 
                                    ($order['city'] ?? ''));
                ?>
            </td>
            <td><?php echo htmlspecialchars($order['total_products'] ?? ''); ?></td>
            <td>
                <span class="status-badge status-<?php echo $status; ?>">
                    <?php echo ucfirst($status); ?>
                </span>
            </td>
            <td>
                <div class="action-buttons">
                    <form method="post">
                        <input type="hidden" name="order_id" value="<?php echo $order['_id']; ?>">
                        <input type="hidden" name="action" value="delete">
                        <button type="submit" class="action-btn delete-btn" title="Delete Order">
                            <i class="fas fa-trash-alt"></i> Delete
                        </button>
                    </form>
                    
                    <?php if ($status === 'completed'): ?>
                        <form method="post">
                            <input type="hidden" name="order_id" value="<?php echo $order['_id']; ?>">
                            <input type="hidden" name="action" value="mark_incomplete">
                            <button type="submit" class="action-btn incomplete-btn" title="Mark as Incomplete">
                                <i class="fas fa-undo"></i> Incomplete
                            </button>
                        </form>
                    <?php else: ?>
                        <form method="post">
                            <input type="hidden" name="order_id" value="<?php echo $order['_id']; ?>">
                            <input type="hidden" name="action" value="mark_complete">
                            <button type="submit" class="action-btn complete-btn" title="Mark as Complete">
                                <i class="fas fa-check-circle"></i> Complete
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
</tbody>
        </table>
    <?php endif; ?>
    
    <div style="text-align: center;">
        <a href="http://localhost/Project/log/admin_page.php" class="dashboard-btn">
            <i class="fas fa-arrow-left"></i> Back To Dashboard
        </a>
    </div>
</div>
</body>
</html>