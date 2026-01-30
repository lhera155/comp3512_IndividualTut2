<?php

function sumFunc($para1, $para2){
    if (($para1 == 50) || ($para2 == 50) || (($para1 + $para2) == 50)){
        return true;
    } else {
        return false;
    }
}

echo sumFunc(5,45) . "<br>";
echo sumFunc(25,25) . "<br>";
echo sumFunc(5,25) . "<br>";
echo sumFunc(50,2) . "<br>";
echo sumFunc(45,45) . "<br>";