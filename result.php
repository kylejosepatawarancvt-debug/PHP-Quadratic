<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $a = $_POST['a'];
    $b = $_POST['b'];
    $c = $_POST['c'];

    // Discriminant formula
    $discriminant = ($b * $b) - (4 * $a * $c);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Result</title>
    <style>
        body {
            font-family: serif;
            font-size: 40px;
            margin: 40px;
        }
    </style>
</head>
<body>

<?php
    echo $discriminant;
?>

</body>
</html>
