<?php 

// Simple function
function sayHello(){
    echo "Hello, World!";
}
sayHello();

echo '<br>';

// With Parameter
function greet($name){
    echo "Hello, $name!";
}
greet("Alice");
echo '<br>';
greet("Bob");


echo '<br>';

// Parameter Default Value
function welcome($name = 'Guest'){
   echo "Welcome, $name!";
}
welcome();
echo '<br>';
welcome("Member");

echo '<br>';

// Return from function
function multiply($a, $b){
    return $a * $b; 
}
$result = multiply(4,3);
echo $result;





