<?php
session_start();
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
    // }else{
    //     echo "Connected successfully";
    // }
    $studentid = $_SESSION['id'];
    $query = "SELECT * FROM tablestudent1 WHERE studentid='$studentid'";
    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result) > 0) {
        // retrieve the first row of the result as an associative array
        $row = mysqli_fetch_assoc($result);
        $fristname = $row['firstname'];
        $lastname = $row['lastname'];   
        $email = $row['email'];
        $gender = $row['gender'];
        $contry = $row['contry'];
        $enrollment_date = $row['enrollment_date'];
    } else {
        echo "0 results or not student id found";
    }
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
    <h2>Manage Profile</h2>
    <form action="#" method="post">
        First Name: <input type="text" name="name" placeholder="enter your name" value="<?php echo $fristname; ?>"><br><br>
        last name: <input type="text" name="lname" placeholder="enter your last name" value="<?php echo $lastname; ?>"><br><br>
        Email: <input type="email" name="email" placeholder="enter your email" disabled value="<?php echo $email; ?>"><br><br>

        gender: <select name="gender" disabled>
            <option value="male" <?php if ($gender == 'male') echo 'selected'; ?>>male</option>
            <option value="female" <?php if ($gender == 'female') echo 'selected'; ?>>female</option>
        </select><br><br>
        contry:<input type="text" name="contry" placeholder="enter your contry"><br><br>
        enrollment date: <input type="date" name="enrollment_date"><br><br>
        <input type="submit" value="Update Profile" name="btnupdate">
    </form>
    <?php
    if(isset($_POST['btnupdate'])){
        $name = $_POST['name'];
        $lname = $_POST['lname'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $gender = $_POST['gender'];
        $contry = $_POST['contry'];
        $enrollment_date = $_POST['enrollment_date'];
        $query = "UPDATE tablestudent1 
                SET firstname='$name', 
                    lastname='$lname', 
                    contry='$contry' 
                WHERE studentid='$studentid'";

        if (mysqli_query($conn, $query)) {
            echo "Profile updated successfully";
        } else {
            echo "Error: " . $query . "<br>" . mysqli_error($conn);
        }
        
    }
    mysqli_close($conn);
    ?>
</body>
</html>