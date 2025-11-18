<!DOCTYPE html>
<html>
<head>
    <title>Discriminant of a quadratic equation</title>
    <style>
        body {
            font-family: serif;
            margin: 40px;
        }
        input {
            width: 300px;
            padding: 10px;
            margin-bottom: 15px;
            font-size: 18px;
        }
        label {
            font-size: 22px;
            font-weight: bold;
        }
        button {
            padding: 8px 18px;
            font-size: 18px;
        }
        h1 {
            font-size: 40px;
        }
    </style>
</head>
<body>

<h1>Discriminant of a quadratric equation</h1>

<form action="result.php" method="POST">
    <label>A</label><br>
    <input type="number" name="a" placeholder="Value of a here" required><br>

    <label>B</label><br>
    <input type="number" name="b" placeholder="Value of b here" required><br>

    <label>C</label><br>
    <input type="number" name="c" placeholder="Value of c here" required><br>

    <button type="submit">Submit</button>
</form>

</body>
</html>
