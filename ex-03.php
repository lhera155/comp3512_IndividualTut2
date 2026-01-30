<?php 

$countries3 = [
    ["India", "New Delhi"], 
    ["Egypt", "Cairo"],
    ["Spain", "Madrid"]
];

// for loop 
for ($i =0; $i < count($countries3); $i++) {
    $country = isset($countries3[$i][0]);
    echo "<li>". $country ."</li>";
}

// foreach loop
foreach($countries3 as [$country]) {
    echo "<li>". $country ."</li>";
}