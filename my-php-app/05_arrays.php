<?php

// Indexed Array
$fruits = ["Apple", "Banana", "Cherry"];

for($i =0 ;$i<sizeof($fruits); $i++){
    echo $fruits[$i]." ";
}
echo "<br>";
echo "<pre>";
var_dump($fruits);
echo '</pre>';

// Mixed Type Array
$mixedArray = [15, "Apple", true];
echo '<pre>';
var_dump($mixedArray);
echo '</pre>';

// Associative Array => key=>value pair in php
$user = [
   'name' => 'Zura',
   'age' => 32,
   'salary' => '$1200',
   'designation' => 'SWE',
   'hobbies' => ['Coding', 'Running', 'Swimming'],
];
echo "<pre>";
var_dump($user);
echo "</pre>";

echo $user['name'].'<br>';