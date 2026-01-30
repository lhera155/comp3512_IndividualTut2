<?php 

$countries4 = [
    "CA" => ["name"=>"Canada", "capital"=>"Ottawa"],
    "FR" => ["name"=>"France", "capital"=>"Paris"],
    "TR" => ["name"=>"Turkey", "capital"=>"Ankara"]
];

// foreach loop
foreach($countries4 as $country) {
    echo "<label>". $country . "</label>";
    echo "<select>";
        echo "<option value='" . $country["name"] . "'>" . $country["name"] . "</option>";  
    echo "</select>";
}