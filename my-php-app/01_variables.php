<?php 

$name = "Narendra";
$age = 23;
$isDeveloper = true;
$salary = null;

echo "Hello ". $name . "!<br>";
echo "Your age is ".$age ."<br>";
if($isDeveloper){
    echo "You are a Developer.<br>";
}
else {
    echo "Sorry! You are not a Developer. <br>";
}

/* To get type of variables*/ 
echo gettype($isDeveloper); 
echo "<br>";

/* Prints information about the variable"*/ 
var_dump($name); /*string(8) Narendra */
echo "<br>";
print_r($name); /*Narendra*/
echo "<br>";


$a = array("Durability", "Inspiration", "Stability","Compliance");
print_r($a); /* Array ( [0] => Durability [1] => Inspiration [2] => Stability [3] => Compliance )*/
echo "<br>";
var_dump($a); /*array(4) { [0]=> string(10) "Durability" [1]=> string(11) "Inspiration" [2]=> string(9) "Stability" [3]=> string(10) "Compliance" } */
echo "<br>";

// Variable checking function 
/* is_bool
   is_float
   is_integer
   is_string
*/


// Check if variable is defined
var_dump(isset($name));
echo "<br>";
var_dump(isset($country));
echo "<br>";


