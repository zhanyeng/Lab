
<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "rwdd2411";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
} else {
    echo "Connected successfully";
}

if (isset($_POST['btnLogin'])) {
    $username = $_POST['txtUsername'];
    $password = $_POST['txtPassword'];

    $query = "SELECT * FROM tblstudents WHERE email='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        // retrieve the first row of the result as an associative array
        $row = mysqli_fetch_assoc($result);

        echo "login successful";

        $_SESSION['id'] = $row['studentid'];
        $_SESSION['email'] = $row['email'];
        header("Location: index.php"); // Redirect to index.php after successful login
    } else {
        echo "<script>alert('Invalid username or password');</script>";
    }

    // if($username == "user" && $password == "user"){
    //     echo "login successful";
    //     header("Location: index.php"); // Redirect to index.php after successful login
    // } else {
    //     echo "<script>alert('Invalid username or password');</script>";
    // }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h2 {
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }

        form {
            margin-bottom: 20px;
        }
        input[type="text"], input[type="password"] {
            padding: 8px;
            width: 300px;
            margin-right: 10px;
        }
        input[type="submit"] {
            padding: 8px 16px;
        }
    </style>
</head>
<body>
    <h2>Login Page</h2>
    <form action="#" method="post">
        <table>
            <tr>
                <td><label for="username">Username:</label></td>
                <td><input type="text" name="txtUsername" required></td>
            </tr>
            <tr>
                <td><label for="password">Password:</label></td>
                <td><input type="password" name="txtPassword" required></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Login" name="btnLogin"></td>
            </tr>
        </table>
    </form>
</body>
</html>
</tr>
 </table>
 </form>
 </body>
 </html>