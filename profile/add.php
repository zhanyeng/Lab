<?php
 //step1: connect to database
 $servername = "localhost";//127.0.0.1
 $username = "root";
    $password = "";
    $dbname = "rwdd2411";
    //establish connection
    //using mysql_connect function
    $conn = mysqli_connect($servername, $username, $password, $dbname);
    //check connection
    if (!$conn) {
        //my sql connection failed
        //return  a string describing of the last error
        die("Connection failed: " . mysqli_connect_error());
    }else{
        echo "Connected successfully";
    }
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>register page</h2>
    <form action="#" method="post">
        First Name: <input type="text" name="name" placeholder="enter your name"><br><br>
        last name: <input type="text" name="lname" placeholder="enter your last name"><br><br>
        Email: <input type="email" name="email" placeholder="enter your email"><br><br>
    
        Password: <input type="password" name="password" placeholder="enter your password"><br><br>
        gender: <select name="gender">
            <option value="male">male</option>
            <option value="female">female</option>
        </select><br><br>
        contry:<input type="text" name="contry" placeholder="enter your contry"><br><br>
        enrollment date: <input type="date" name="enrollment_date"><br><br>
        <input type="submit" value="register" name="btnregister">
    </form>
    <?php
    if(isset($_POST['btnregister'])){
        $name = $_POST['name'];
        $lname = $_POST['lname'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $gender = $_POST['gender'];
        $contry = $_POST['contry'];
        $enrollment_date = $_POST['enrollment_date'];
        $query = "INSERT INTO tablestudent1 (firstname,lastname ,email,password,gender,contry,enrollment_date) VALUES ('$name','$lname','$email','$password','$gender','$contry','$enrollment_date')";
        if (mysqli_query($conn, $query)) {
            echo "New record created successfully";
        } else {
            echo "Error: " . $query . "<br>" . mysqli_error($conn);
        }
        
    }
    mysqli_close($conn);
    ?>
</body>
</html>