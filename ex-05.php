<?php 

$countries4 = [
    ["ISO"=>"CA","name"=>"Canada","continent"=>"NA"],
    ["ISO"=>"FR","name"=>"France","continent"=>"EU"],
    ["ISO"=>"AT","name"=>"Austria","continent"=>"EU"]
];

function changeFontStyle($countries) {

    if (["continent" => "EU"]) {
        foreach($countries as ["name" => $name]) {
            echo "<li><strong>". $name ."</strong></li>";
        }
    } else {
        foreach($countries as ["name" => $name]) {
            echo "<li>". $name ."</li>";
        }
    }
}

changeFontStyle($countries4);