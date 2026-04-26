<?php
require 'db.php'; // Include the database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $programming_languages = $_POST['programming_languages'];
    $portfolio_link = $_POST['portfolio_link'];

    // Prepare the PDO INSERT statement
    $sql = "INSERT INTO applications (first_name, last_name, email, phone_number, programming_languages, portfolio_link) 
            VALUES (:first_name, :last_name, :email, :phone_number, :programming_languages, :portfolio_link)";
    
    $stmt = $pdo->prepare($sql);

    // Execute the statement with the form data
    try {
        $stmt->execute([
            ':first_name' => $first_name,
            ':last_name' => $last_name,
            ':email' => $email,
            ':phone_number' => $phone_number,
            ':programming_languages' => $programming_languages,
            ':portfolio_link' => $portfolio_link
        ]);
        echo "<script>alert('Application submitted successfully!'); window.location.href='index.php';</script>";
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Game Developer Application</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        form { max-width: 400px; margin: auto; padding: 20px; border: 1px solid #ccc; border-radius: 5px; }
        input[type="text"], input[type="email"] { width: 100%; padding: 8px; margin-bottom: 10px; box-sizing: border-box; }
        input[type="submit"] { width: 100%; padding: 10px; background-color: #28a745; color: white; border: none; cursor: pointer; }
        input[type="submit"]:hover { background-color: #218838; }
    </style>
</head>
<body>

<h2 style="text-align: center;">Game Developer Job Application</h2>

<form action="create.php" method="POST">
    <label for="first_name">First Name:</label>
    <input type="text" id="first_name" name="first_name" required>

    <label for="last_name">Last Name:</label>
    <input type="text" id="last_name" name="last_name" required>

    <label for="email">Email Address:</label>
    <input type="email" id="email" name="email" required>

    <label for="phone_number">Phone Number:</label>
    <input type="text" id="phone_number" name="phone_number">

    <label for="programming_languages">Game Engines & Languages (e.g., Unity, C++, Unreal):</label>
    <input type="text" id="programming_languages" name="programming_languages" required>

    <label for="portfolio_link">Portfolio Link:</label>
    <input type="text" id="portfolio_link" name="portfolio_link">

    <input type="submit" value="Submit Application">
</form>

</body>
</html>