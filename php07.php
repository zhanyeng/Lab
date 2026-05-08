<?php

//function in php
function hello(){
    echo "<h1>hello word</h1>";
}

function greeting($name){
    echo "<h2>hello,".$name."</h2>";
}

function add($a,$b){
    $sum = $a+$b;
    echo "sum is ".$sum."<br>";
}

function compute($num1,$num2){
    return $num1+$num2;
}

//calling function
hello();
greeting("lian");
add(5,3);
$x = compute(5,10);
add($x,4);

?>
