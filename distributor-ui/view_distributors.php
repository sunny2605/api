<?php
require_once 'db_config.php';

try {
    // Fetch all distributors from database
    $sql = "SELECT * FROM distributors ORDER BY created_at DESC";
    $stmt = $pdo->query($sql);
    $distributors = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Distributors</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .table-container {
            overflow-x: auto;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 5px;
            overflow: hidden;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }

        tr:hover {
            background-color: #f5f5f5;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #999;
            font-style: italic;
        }

        .btn-add {
            display: inline-block;
            margin-bottom: 20px;
        }

        .action-btn {
            padding: 5px 10px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 12px;
            text-decoration: none;
            margin-right: 5px;
        }

        .edit-btn {
            background: #4CAF50;
            color: white;
        }

        .delete-btn {
            background: #f44336;
            color: white;
        }

        h1 {
            margin-bottom: 10px;
        }

        .subtitle {
            color: #666;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-container" style="max-width: 1200px;">
            <h1>Distributor List</h1>
            <p class="subtitle">Total Distributors: <?php echo count($distributors); ?></p>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="message success">
                    <?php echo htmlspecialchars($_GET['success']); ?>
                </div>
            <?php endif; ?>

            <a href="index.html" class="btn-submit btn-add">Add New Distributor</a>

            <div class="table-container">
                <?php if (count($distributors) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Company Name</th>
                                <th>Contact Person</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>City</th>
                                <th>State</th>
                                <th>Category</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($distributors as $dist): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($dist['id']); ?></td>
                                    <td><?php echo htmlspecialchars($dist['company_name']); ?></td>
                                    <td><?php echo htmlspecialchars($dist['contact_person']); ?></td>
                                    <td><?php echo htmlspecialchars($dist['email']); ?></td>
                                    <td><?php echo htmlspecialchars($dist['phone']); ?></td>
                                    <td><?php echo htmlspecialchars($dist['city']); ?></td>
                                    <td><?php echo htmlspecialchars($dist['state']); ?></td>
                                    <td><?php echo htmlspecialchars($dist['product_category'] ?: 'N/A'); ?></td>
                                    <td><?php echo date('d M Y', strtotime($dist['created_at'])); ?></td>
                                    <td>
                                        <a href="edit_distributor.php?id=<?php echo $dist['id']; ?>" class="action-btn edit-btn">Edit</a>
                                        <a href="delete_distributor.php?id=<?php echo $dist['id']; ?>" class="action-btn delete-btn" onclick="return confirm('Are you sure you want to delete this distributor?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="no-data">
                        No distributors found. <a href="index.html">Add your first distributor</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
