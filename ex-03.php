<?php 

$countries3 = [
    ["India", "New Delhi"], 
    ["Egypt", "Cairo"],
    ["Spain", "Madrid"]
];

// for loop 
echo "Using For Loop:";
for ($i =0; $i < count($countries3); $i++) {
    $country = $countries3[$i][0];
    echo "<li>". $country ."</li>";
}

echo "<br>";

// foreach loop
echo "Using Foreach Loop:";
foreach($countries3 as [$country]) {
    
    echo "<li>". $country ."</li>";
}