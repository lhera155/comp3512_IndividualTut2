<?php 

$countries2 = ["China", "Ethiopia", "Brazil"];

// for loop 
for ($i =0; $i < count($countries2); $i++) {
    $country = isset($countries2[$i]);
    echo "<li>". $country ."</li>";
}

// while loop 
$count2 =0;
while ($count2 < count($countries2)) {
    $country = isset($countries2[$count2]);
    echo "<li>". $country ."</li>";
}

// foreach loop
foreach($countries2 as $country) {
    echo "<li>". $country ."</li>";
}