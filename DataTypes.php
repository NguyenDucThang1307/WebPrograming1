<!DOCTYPE>
<html lang='en'>
<head>
    <meta charset="UTF-8">
    <title>Data Types php</title>
</head>
<body>
<?php
$myString = "This is a string";
$myInt = 56;
$myNull = NULL;
$myFloat = 6.23;

echo "String data is: $myString <br/ >";
echo "Interger data is: $myInt <br/ >";
echo "Null data is: $myNull <br/ >";
echo "Floating data is: $myFloat <br/ >";

$price = 20;
echo "$price";
echo "<br />";
echo '$price <br/ >';

echo "she said, \"how are you?\" <br/ >";

function tester()
{
    echo "This is my first function which I am going to call twice";
}
tester(); ?>
<p> ********** Here is some HTML **********</p>
<p> *** And now  I will use PHP function again ***</p>
<?php tester(); ?>









</body>
</html>