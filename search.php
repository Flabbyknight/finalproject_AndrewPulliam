<?php
/*
    search class="php"
    Author: Andrew Pulliam
    Date: 4/29/2026
*/

$conn = new mysqli("localhost", "root", "mysql", "student_directory");
if ($conn->connect_error) {
    die("Connnection failed:" . $conn->connect_error);
}

$lastName = isset($_POST["lastName"]) ? $_POST["lastName"] : "";

$stmt = $conn->prepare("CALL search_students(?)");
$stmt->bind_param("s", $lastName);
$stmt->execute();

$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Directory - Search Results</title>
    <link rel="stylesheet" href="styles/main.css">
    <script src="scripts/main.js"></script>
</head>
<body>
    <h1>Search Results</h1>
    <p><a href="index.php">&larr; Return to Home</a></p>

    <?php if ($result && $result->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">First Name</th>
                <th scope="col">Last Name</th>
                <th scope="col">Email</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row["id"]); ?></td>
                <td><?php echo htmlspecialchars($row["first_name"]); ?></td>
                <td><?php echo htmlspecialchars($row["last_name"]); ?></td>
                <td><?php echo htmlspecialchars($row["email"]); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?> 
    <p class="message">No students found.</p>
<?php endif; ?>

<?php
$stmt->close();
$conn->close();
?>
</body>
</html>
