<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Student Information System</h1>
    <?php
    if (isset($_SESSION['fullname'])) {
        echo "<h2>Welcome back, " . $_SESSION['fullname'] . "!</h2>";
        echo "<a href='logout.php'>Logout</a>";
        echo "<a href='manageprofile.php'>Manage Profile</a><br>";
    } else {
        echo "<h2>Welcome Guest</h2>";
        echo "<a href='loginpage.php'>Login</a>";
        echo "<a href='registerpage.php'>Register</a>";
    }
    ?>
    <h2>Welcome back, <?php echo $_SESSION['fullname']; ?>!</h2>
    <h2>Welcome Guest</h2>
    
</body>
</html>