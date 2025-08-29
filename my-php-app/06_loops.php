<?php

// For loop
for ($i =1; $i<=5; $i++){
    echo $i . " ";
}

echo '<br>';

// while loop
$i=2;
while($i<=10){
    echo $i. " ";
    $i+=2;
}


echo '<br>';

// foreach loop
$fruits = ["Apple", "Banana", "Cherry"];

foreach ($fruits as $fruit){
    echo $fruit." ";
}
echo '<br>';