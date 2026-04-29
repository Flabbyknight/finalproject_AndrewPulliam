<?php
/*
    index.php
    Author: Andrew Pulliam  
    Date:4/29/2026
*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Directory - Home</title>
    <link rel="stylesheet" href="styles/main.css">
    <script src="scripts/main.js"></script>
</head>
<body>
    <h1>Student Directory</h1>
    <p>Created by: Andrew Pullliam</p>
    <p>Date: 4/29/2026</p>

    <form method="POST" action="search.php">
        <label for="lastName">Search by Last Name;</label>
        <input type="text" id="lastName" name="lastName" required>
        <input type="submit" value="Search">
    </form>
</body>
</html>