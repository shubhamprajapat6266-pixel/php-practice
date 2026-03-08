<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Practice</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Success</h1>
    <h1>Welcome to PHP Practice Project</h1>

    <?php
        $name = "Shubham";
        echo "<p>Hello $name 👋</p>";
    ?>

    <button onclick="showMessage()">Click Me</button>
</div>

<script src="script.js"></script>

</body>
</html>