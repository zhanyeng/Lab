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
        <h2>List of  rwdd students</h2>
        <table border="1">
            <tr>
                <th>Student ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Password</th>
            </tr>
        
   

    <?php
    //step2: write sql query
    //insert,update,delete,select
    $query = "SELECT * FROM tablestudent1";
    //step3: execute sql query
    $result = mysqli_query($conn, $query);
    //step4: check if there is any result
    if (mysqli_num_rows($result) > 0) {
        echo mysqli_num_rows($result) . " results found<br>";
        while($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            //mysql_fetch_assoc() - fetch a result row as an associative array
            //mysql_fetch_array() - fetch a result row as an associative array, a numeric array, or both
            echo "<td>".$row["studentid"]."</td>";
            echo "<td>".$row["firstname"]."</td>";
            echo "<td>".$row["lastname"]."</td>";
            echo "<td>".$row["email"]."</td>";
            echo "<td>".$row["password"]."</td>";
            echo "</tr>";

        }
    } else {
        echo "0 results";
    }
    mysqli_close($conn);
    ?>
</table>
</body>
</html>