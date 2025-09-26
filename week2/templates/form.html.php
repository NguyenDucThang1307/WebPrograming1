<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 50px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #333;
        }

        label {
            margin-bottom: 8px;
            display: block;
            font-weight: bold;
        }

        input[type="text"] {
            padding: 8px;
            font-size: 14px;
            margin-bottom: 10px;
            width: calc(50% - 20px);
            border-radius: 4px;
            border: 1px solid #ddd;
        }

        .radio-group {
            margin-bottom: 20px;
        }

        input[type="radio"] {
            margin-right: 10px;
        }

        input[type="submit"], input[type="reset"] {
            padding: 10px 15px;
            font-size: 16px;
            cursor: pointer;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            margin-top: 10px;
        }

        input[type="submit"]:hover, input[type="reset"]:hover {
            background-color: #45a049;
        }

        hr {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <form action="" method="post">
    Value 1:<input type="text" name="val1" size=10>
    <Br>
    Value 2:<input type="text" name="val2" size=10>
        <hr />
    Calculation:<br />

    <input type="radio" name="calc" Value="add" checked>Add
    <input type="radio" name="calc" Value="sub">Subtract
    <input type="radio" name="calc" Value="mul">Multiply
    <input type="radio" name="calc" Value="div">Divide
    <br />

    <input type="submit" value="Calculate">
    <input type="reset" value="Clear">

    </form>
</body>
</html>