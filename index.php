<?php
require 'db.php';

// Fetch all applicants from the database
try {
    $stmt = $pdo->query("SELECT * FROM applications ORDER BY application_date DESC");
    $applicants = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Game Developer Applications</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn { padding: 5px 10px; text-decoration: none; color: white; border-radius: 3px; }
        .btn-add { background-color: #28a745; display: inline-block; margin-bottom: 10px; padding: 10px 15px; }
        .btn-edit { background-color: #007bff; }
        .btn-delete { background-color: #dc3545; }
    </style>
</head>
<body>

<h2 style="text-align: center;">Applicant Dashboard</h2>

<a href="create.php" class="btn btn-add"> + Add New Applicant</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Engines & Languages</th>
            <th>Portfolio</th>
            <th>Date Applied</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($applicants): ?>
            <?php foreach ($applicants as $app): ?>
                <tr>
                    <td><?= htmlspecialchars($app['id']) ?></td>
                    <td><?= htmlspecialchars($app['first_name']) ?></td>
                    <td><?= htmlspecialchars($app['last_name']) ?></td>
                    <td><?= htmlspecialchars($app['email']) ?></td>
                    <td><?= htmlspecialchars($app['phone_number']) ?></td>
                    <td><?= htmlspecialchars($app['programming_languages']) ?></td>
                    <td><a href="https://<?= htmlspecialchars($app['portfolio_link']) ?>" target="_blank">View</a></td>
                    <td><?= htmlspecialchars($app['application_date']) ?></td>
                    <td>
                        <a href="update.php?id=<?= $app['id'] ?>" class="btn btn-edit">Edit</a>
                        <a href="delete.php?id=<?= $app['id'] ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this record?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="9" style="text-align: center;">No applications found.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>