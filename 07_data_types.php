<?php
$name = "harry";
$income = 200;

/* php data types

1.string
2.integer
3.float
4.boolean
5.object
6.array
7.null

*/

//string - sequence of characters 
$name = "harry";
$friend = "rohan";
echo "$name ka friend is $friend";

//integer - non decimal number
$income = 455;
$debts = -655;
echo "<br>";
echo $income;
echo "<br>";
echo $debts;
echo "<br>";

// float - decimal point number
$income = 344.5;
$debts = -45.5;
echo $income;
echo "<br>";
echo $debts;
echo "<br>";

// boolean - can be either true or false
$x = true;
$is_friend = false;
echo var_dump($x);
echo "<br>";
echo var_dump($is_friend);
echo "<br>";

// object - instances of classes
// employee is a class ---> harry can be one object

// array - used to store multiple values in a single variable
$friends = array("rohan","shubham","skillf","larry");
echo var_dump($friends);
echo $friends[0];
echo $friends[1];
echo $friends[2];
echo $friends[3];


?>