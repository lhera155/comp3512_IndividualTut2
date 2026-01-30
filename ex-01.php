<?php

function sumFunc($para1, $para2){
    if (($para1 == 50) || ($para2 == 50) || (($para1 + $para2) == 50)){
        return "Value 1 = " . $para1 . " and Value 2 = " . $para2 . ", therefore it is true";
    } else {
        return "Value 1 = " . $para1 . " and Value 2 = " . $para2 . " therefore it is false";
    }
}

echo sumFunc(5,45) . "<br><br>";
echo sumFunc(25,25) . "<br><br>";
echo sumFunc(5,25) . "<br><br>";
echo sumFunc(50,2) . "<br><br>";
echo sumFunc(45,45) . "<br><br>";