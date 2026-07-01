<?php
require_once 'db_config.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: view_distributors.php');
    exit();
}

$id = $_GET['id'];

try {
    // Delete distributor
    $sql = "DELETE FROM distributors WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    header('Location: view_distributors.php?success=Distributor deleted successfully');
    exit();
    
} catch(PDOException $e) {
    header('Location: view_distributors.php?error=Error deleting distributor: ' . urlencode($e->getMessage()));
    exit();
}
?>
