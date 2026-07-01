<?php
require_once 'db_config.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: view_distributors.php');
    exit();
}

$id = $_GET['id'];

try {
    // Fetch distributor data
    $sql = "SELECT * FROM distributors WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $distributor = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$distributor) {
        header('Location: view_distributors.php?error=Distributor not found');
        exit();
    }
} catch(PDOException $e) {
    die("Error: " . $e->getMessage());
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company_name = trim($_POST['company_name']);
    $contact_person = trim($_POST['contact_person']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $city = trim($_POST['city']);
    $state = trim($_POST['state']);
    $pincode = trim($_POST['pincode']);
    $product_category = trim($_POST['product_category']);

    // Validate required fields
    if (empty($company_name) || empty($contact_person) || empty($email) || 
        empty($phone) || empty($address) || empty($city) || 
        empty($state) || empty($pincode)) {
        $error = "All required fields must be filled";
    } else {
        try {
            $sql = "UPDATE distributors SET 
                    company_name = :company_name,
                    contact_person = :contact_person,
                    email = :email,
                    phone = :phone,
                    address = :address,
                    city = :city,
                    state = :state,
                    pincode = :pincode,
                    product_category = :product_category
                    WHERE id = :id";
            
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':company_name', $company_name);
            $stmt->bindParam(':contact_person', $contact_person);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':phone', $phone);
            $stmt->bindParam(':address', $address);
            $stmt->bindParam(':city', $city);
            $stmt->bindParam(':state', $state);
            $stmt->bindParam(':pincode', $pincode);
            $stmt->bindParam(':product_category', $product_category);
            $stmt->bindParam(':id', $id);
            
            $stmt->execute();
            
            header('Location: view_distributors.php?success=Distributor updated successfully');
            exit();
        } catch(PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = "Email already exists";
            } else {
                $error = "Database error: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Distributor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h1>Edit Distributor</h1>
            
            <?php if (isset($error)): ?>
                <div class="message error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form action="" method="POST" id="distributorForm">
                <div class="form-group">
                    <label for="company_name">Company Name *</label>
                    <input type="text" id="company_name" name="company_name" value="<?php echo htmlspecialchars($distributor['company_name']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="contact_person">Contact Person *</label>
                    <input type="text" id="contact_person" name="contact_person" value="<?php echo htmlspecialchars($distributor['contact_person']); ?>" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($distributor['email']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone *</label>
                        <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($distributor['phone']); ?>" required pattern="[0-9]{10}">
                    </div>
                </div>

                <div class="form-group">
                    <label for="address">Address *</label>
                    <textarea id="address" name="address" rows="3" required><?php echo htmlspecialchars($distributor['address']); ?></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="city">City *</label>
                        <input type="text" id="city" name="city" value="<?php echo htmlspecialchars($distributor['city']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="state">State *</label>
                        <input type="text" id="state" name="state" value="<?php echo htmlspecialchars($distributor['state']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="pincode">Pincode *</label>
                        <input type="text" id="pincode" name="pincode" value="<?php echo htmlspecialchars($distributor['pincode']); ?>" required pattern="[0-9]{6}">
                    </div>
                </div>

                <div class="form-group">
                    <label for="product_category">Product Category</label>
                    <select id="product_category" name="product_category">
                        <option value="">Select Category</option>
                        <option value="Electronics" <?php echo ($distributor['product_category'] == 'Electronics') ? 'selected' : ''; ?>>Electronics</option>
                        <option value="FMCG" <?php echo ($distributor['product_category'] == 'FMCG') ? 'selected' : ''; ?>>FMCG</option>
                        <option value="Pharmaceuticals" <?php echo ($distributor['product_category'] == 'Pharmaceuticals') ? 'selected' : ''; ?>>Pharmaceuticals</option>
                        <option value="Automotive" <?php echo ($distributor['product_category'] == 'Automotive') ? 'selected' : ''; ?>>Automotive</option>
                        <option value="Textiles" <?php echo ($distributor['product_category'] == 'Textiles') ? 'selected' : ''; ?>>Textiles</option>
                        <option value="Food & Beverages" <?php echo ($distributor['product_category'] == 'Food & Beverages') ? 'selected' : ''; ?>>Food & Beverages</option>
                        <option value="Industrial" <?php echo ($distributor['product_category'] == 'Industrial') ? 'selected' : ''; ?>>Industrial</option>
                        <option value="Other" <?php echo ($distributor['product_category'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-submit">Update Distributor</button>
                    <a href="view_distributors.php" class="btn-view">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
