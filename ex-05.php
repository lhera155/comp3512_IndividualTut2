<?php 

$countries4 = [
    ["ISO"=>"CA","name"=>"Canada","continent"=>"NA"],
    ["ISO"=>"FR","name"=>"France","continent"=>"EU"],
    ["ISO"=>"AT","name"=>"Austria","continent"=>"EU"]
];

function changeFontStyle($countries) {

    foreach($countries as ["name" => $name, "continent" => $continent]) {
        if ($continent == "EU") {
            echo "<li><strong>". $name ."</strong></li>";
        } else {
            echo "<li>". $name ."</li>";
        }
    }
}

changeFontStyle($countries4);