<?php

    echo "variable in php";

    $fristname = "lian";//string
    $email = "lian@GMAIL.COM";
    $age = 11;//integer
    $isstudent= false;//boolean
    $height= 1.75;

    $subject = array("math","222","history");
    $grades = array(90,10,20);//aray variable

    echo "<br>frist name: ".$fristname;
    echo "<br>email: ".$email;
    echo "<br>is student".($isstudent ? "yes":"no");
    echo "<br>subject".implode(",",$subject);
    

?>