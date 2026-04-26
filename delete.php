<?php
require 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM applications WHERE id = :id";
    $stmt = $pdo->prepare($sql);

    try {
        $stmt->execute([':id' => $id]);
    } catch(PDOException $e) {
        echo "Error deleting record: " . $e->getMessage();
        exit;
    }
}

// Redirect back to the dashboard after deletion
header("Location: index.php");
exit;
?>