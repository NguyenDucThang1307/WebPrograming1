<!DOCTYPE>
<html lang='en'>
<head>
    <meta charset="UTF-8">
    <title>Hello World php</title>
</head>
<body>
<?php
echo "Task 1: <br/ >";
function hello() 
{
    echo "Hello, World!";
}
hello();

echo "<br/ >";
echo "<br/ >";
echo "Task 2: <br/ >";
$myMonth = date('F');
if ($myMonth == 'August') 
{
    echo "It's August, so it's really hot.";
} else {
    echo "Not August, so at least not in the peak of the heat.";
}

echo "<br/ >";
echo "<br/ >";
echo "Task 3: <br/ >";
function calculateArea($width, $height) 
{
    $area = $width * $height;
    return "A rectangle of width $width and height $height has an area of $area.";
}
echo calculateArea(3, 6); 

?>
</body>
</html>