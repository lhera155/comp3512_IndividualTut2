<?php 

$countries4 = [
    "CA" => ["name"=>"Canada", "capital"=>"Ottawa"],
    "FR" => ["name"=>"France", "capital"=>"Paris"],
    "TR" => ["name"=>"Turkey", "capital"=>"Ankara"]
];

// foreach loop
foreach($countries4 as $ISO => $country) {
    echo "<label>". $country["name"] . "</label>";
    echo " <select>";
    echo "<option value='" . $ISO . "'>". $ISO ."</option>";  
    echo "</select> <br><br>";
}