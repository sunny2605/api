<?php
require_once 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data and sanitize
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
        header('Location: index.html?error=All required fields must be filled');
        exit();
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('Location: index.html?error=Invalid email format');
        exit();
    }

    // Validate phone number (10 digits)
    if (!preg_match('/^[0-9]{10}$/', $phone)) {
        header('Location: index.html?error=Phone number must be 10 digits');
        exit();
    }

    // Validate pincode (6 digits)
    if (!preg_match('/^[0-9]{6}$/', $pincode)) {
        header('Location: index.html?error=Pincode must be 6 digits');
        exit();
    }

    try {
        // Prepare SQL statement
        $sql = "INSERT INTO distributors (company_name, contact_person, email, phone, address, city, state, pincode, product_category) 
                VALUES (:company_name, :contact_person, :email, :phone, :address, :city, :state, :pincode, :product_category)";
        
        $stmt = $pdo->prepare($sql);
        
        // Bind parameters
        $stmt->bindParam(':company_name', $company_name);
        $stmt->bindParam(':contact_person', $contact_person);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':city', $city);
        $stmt->bindParam(':state', $state);
        $stmt->bindParam(':pincode', $pincode);
        $stmt->bindParam(':product_category', $product_category);
        
        // Execute the statement
        $stmt->execute();
        
        // Redirect to success page
        header('Location: view_distributors.php?success=Distributor added successfully');
        exit();
        
    } catch(PDOException $e) {
        // Check for duplicate email error
        if ($e->getCode() == 23000) {
            header('Location: index.html?error=Email already exists');
        } else {
            header('Location: index.html?error=Database error: ' . urlencode($e->getMessage()));
        }
        exit();
    }
} else {
    // If not POST request, redirect to form
    header('Location: index.html');
    exit();
}
?>
