<?php 

$countries4 = [
    ["ISO"=>"CA","name"=>"Canada","continent"=>"NA"],
    ["ISO"=>"FR","name"=>"France","continent"=>"EU"],
    ["ISO"=>"AT","name"=>"Austria","continent"=>"EU"]
];

// foreach loop
foreach($countries4 as ["name" => $name]) {
    echo "<li>". $name ."</li>";
}