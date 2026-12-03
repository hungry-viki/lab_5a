
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 5a Q3</title>
</head>
<body>

<?php
    function calculateArea($width, $length) {
        return $width * $length;
    }

    $width = 5;
    $length = 4;

    $area = calculateArea($width, $length);

    echo "<b>The area of a rectangle with a width of
          $width and a length of $length is $area</b>";
?>

</body>
</html>
