<?php 

$countries2 = ["China", "Ethiopia", "Brazil"];

// for loop 
echo "Using For Loop:";
for ($i =0; $i < count($countries2); $i++) {
    $country = $countries2[$i];

    echo "<li>". $country ."</li>";
}
echo "<br>";

// while loop 
echo "Using While Loop:";
$count2 = 0;
while ($count2 < count($countries2)) {
    $country = $countries2[$count2];
    echo "<li>". $country ."</li>";
    $count2++;
}

echo "<br>";

// foreach loop
echo "Using Foreach Loop:";
foreach($countries2 as $country) {
    echo "<li>". $country ."</li>";
}