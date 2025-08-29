<?php

// If-else + comparison operators
// ==
// === check values + types
// != or <>
// !==
// <
// <=
// >
// >=

$age = 18;
if($age < 18){
    echo "You are not allowed to vote";
}
else {
    echo "You are allowed to vote.";
}


echo '<br>';

// Logical Operators
// && - and
// || - or
// ! - not

$age = 18;
$voted = true;

if($age >=18 && !$voted){
    echo "You must vote.";
}
else if($age >=18 && $voted){
    echo "You have already voted.";
}
else {
    echo 'You are not allowed to vote.';
}

echo '<br>';

// Switch
$day = 8;

switch($day){
    case 1:
        echo "Monday";
        break;
    case 2:
        echo "Tuesday";
        break;
    case 3:
        echo "Wednesday";
        break;
    case 4:
        echo "Thursday";
        break;
    case 5:
        echo "Friday";
        break;
    case 6:
        echo "Saturday";
        break;
    case 7:
        echo "Sunday";
        break;
    default:
        echo "Invalid day";
        break;
}