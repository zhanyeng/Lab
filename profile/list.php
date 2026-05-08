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
    //step2: write sql query
    //insert,update,delete,select
    $query = "SELECT * FROM tablestudent1";
    //step3: execute sql query
    $result = mysqli_query($conn, $query);
    //step4: check if there is any result
    if (mysqli_num_rows($result) > 0) {
        echo mysqli_num_rows($result) . " results found<br>";
        while($row = mysqli_fetch_assoc($result)) {
            //mysql_fetch_assoc() - fetch a result row as an associative array
            //mysql_fetch_array() - fetch a result row as an associative array, a numeric array, or both
            echo $row["studentid"]." - ";
            echo $row["firstname"]." - ";
            echo $row["lastname"]." - ";
            echo $row["email"]." - ";
            echo $row["password"]." - ";
            echo "<br>";
        }
    } else {
        echo "0 results";
    }