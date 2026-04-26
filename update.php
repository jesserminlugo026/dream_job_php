<?php
require 'db.php';

// Check if an ID was passed in the URL
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// Fetch the existing record
$stmt = $pdo->prepare("SELECT * FROM applications WHERE id = :id");
$stmt->execute([':id' => $id]);
$applicant = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$applicant) {
    echo "Applicant not found!";
    exit;
}

// Handle the form submission to update the record
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $programming_languages = $_POST['programming_languages'];
    $portfolio_link = $_POST['portfolio_link'];

    $sql = "UPDATE applications SET 
            first_name = :first_name, 
            last_name = :last_name, 
            email = :email, 
            phone_number = :phone_number, 
            programming_languages = :programming_languages, 
            portfolio_link = :portfolio_link 
            WHERE id = :id";
            
    $stmt = $pdo->prepare($sql);

    try {
        $stmt->execute([
            ':first_name' => $first_name,
            ':last_name' => $last_name,
            ':email' => $email,
            ':phone_number' => $phone_number,
            ':programming_languages' => $programming_languages,
            ':portfolio_link' => $portfolio_link,
            ':id' => $id
        ]);
        echo "<script>alert('Record updated successfully!'); window.location.href='index.php';</script>";
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Application</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        form { max-width: 400px; margin: auto; padding: 20px; border: 1px solid #ccc; border-radius: 5px; }
        input[type="text"], input[type="email"] { width: 100%; padding: 8px; margin-bottom: 10px; box-sizing: border-box; }
        input[type="submit"] { width: 100%; padding: 10px; background-color: #007bff; color: white; border: none; cursor: pointer; }
        input[type="submit"]:hover { background-color: #0056b3; }
        .back-link { display: block; text-align: center; margin-top: 15px; }
    </style>
</head>
<body>

<h2 style="text-align: center;">Edit Application</h2>

<form action="update.php?id=<?= $applicant['id'] ?>" method="POST">
    <label for="first_name">First Name:</label>
    <input type="text" id="first_name" name="first_name" value="<?= htmlspecialchars($applicant['first_name']) ?>" required>

    <label for="last_name">Last Name:</label>
    <input type="text" id="last_name" name="last_name" value="<?= htmlspecialchars($applicant['last_name']) ?>" required>

    <label for="email">Email Address:</label>
    <input type="email" id="email" name="email" value="<?= htmlspecialchars($applicant['email']) ?>" required>

    <label for="phone_number">Phone Number:</label>
    <input type="text" id="phone_number" name="phone_number" value="<?= htmlspecialchars($applicant['phone_number']) ?>">

    <label for="programming_languages">Game Engines & Languages:</label>
    <input type="text" id="programming_languages" name="programming_languages" value="<?= htmlspecialchars($applicant['programming_languages']) ?>" required>

    <label for="portfolio_link">Portfolio Link:</label>
    <input type="text" id="portfolio_link" name="portfolio_link" value="<?= htmlspecialchars($applicant['portfolio_link']) ?>">

    <input type="submit" value="Update Application">
    <a href="index.php" class="back-link">Cancel</a>
</form>

</body>
</html>