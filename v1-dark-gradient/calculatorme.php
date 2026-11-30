<?php
$num1 = "";
$num2 = "";
$answer = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $operation = $_POST["operation"] ?? "";

    if ($operation == "clear") {
        $num1 = "";
        $num2 = "";
        $answer = "";
    } else {
        $num1 = $_POST["num1"] ?? "";
        $num2 = $_POST["num2"] ?? "";

        if (is_numeric($num1) && is_numeric($num2)) {
            if ($operation == "add") {
                $answer = $num1 + $num2;
            } elseif ($operation == "subtract") {
                $answer = $num1 - $num2;
            } elseif ($operation == "multiply") {
                $answer = $num1 * $num2;
            } elseif ($operation == "divide") {
                $answer = ($num2 != 0) ? ($num1 / $num2) : "Cannot divide by zero";
            }
        } else {
            $answer = "Enter valid numbers";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Simple Calculator</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f6;
            background: linear-gradient(to right, black, brown, black);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .calculator {
            background-color: #ffffff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 8px 25px black;
            width: 300px;
        }
        h2 {
            text-align: center;
            color: brown;
            margin-top: 0;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #555555;
            font-weight: bold;
            font-size: 14px;
        }
        input[type="text"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid black;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 16px;
            background: linear-gradient(to right, black, red, black);
            color: white;
        }
        .buttons {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }
        button {
            width: 18%;
            padding: 10px 0;
            background: linear-gradient(to right, black, red, black);
            color: white;
            border: none;
            border-radius: 4px;                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    
            font-size: 18px;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover {
            opacity: 0.50;
        }
        button.reset-btn {
            background: #f8717183;
            color: black;
        }
        input[readonly] {
            background: linear-gradient(to right, black, red, black);
            font-weight: bold;
            color: white;
        }
    </style>
</head>
<body>

<div class="calculator">
    <h2>Simple Calculator</h2>
    
    <form method="POST" action="">
        <label for="num1">Enter First Number:</label>
        <input type="text" id="num1" name="num1" value="<?php echo htmlspecialchars($num1); ?>">

        <label for="num2">Enter Second Number:</label>
        <input type="text" id="num2" name="num2" value="<?php echo htmlspecialchars($num2); ?>">

        <div class="buttons">
            <button type="submit" name="operation" value="add">+</button>
            <button type="submit" name="operation" value="subtract">-</button>
            <button type="submit" name="operation" value="multiply">*</button>
            <button type="submit" name="operation" value="divide">/</button>
            <button type="submit" name="operation" value="clear" class="reset-btn">Reset</button>
        </div>

        <label for="answer">Answer:</label>
        <input type="text" id="answer" value="<?php echo htmlspecialchars($answer); ?>" readonly>
    </form>
</div>

</body>
</html>