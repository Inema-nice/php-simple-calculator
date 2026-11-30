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
            background: linear-gradient(to right, #000000, #991b1b, #000000);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .calculator {
            background-color: #ffffff;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
            width: 320px;
        }
        h2 {
            text-align: center;
            color: #991b1b;
            margin-top: 0;
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            color: #374151;
            font-weight: bold;
            font-size: 14px;
        }
        input[type="text"] {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 16px;
            background-color: #f3f4f6;
            color: #111827;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 16px;
        }
        input[type="text"]:focus {
            outline: none;
            border-color: #b91c1c;
            background-color: #ffffff;
        }
        .buttons {
            display: flex;
            gap: 8px;
            margin-bottom: 18px;
        }
        button {
            flex: 1;
            padding: 10px 0;
            background: linear-gradient(to right, #111111, #b91c1c, #111111);
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 20px;
            font-weight: bold;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            transition: transform 0.1s, opacity 0.2s;
        }
        button:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }
        button.clear-btn {
            background: #1e293b;
            font-size: 16px;
        }
        button.clear-btn:hover {
            background: #0f172a;
        }
        input[readonly] {
            background-color: #fef2f2;
            color: #991b1b;
            border: 1px dashed #f87171;
            font-weight: bold;
            font-size: 18px;
            text-align: center;
            cursor: default;
            margin-bottom: 0;
        }
    </style>
</head>
<body>

<div class="calculator">
    <h2>Simple Calculator</h2>
    
    <form method="POST" action="" autocomplete="off">
        <label for="num1">Enter First Number:</label>
        <input type="text" id="num1" name="num1" value="<?php echo htmlspecialchars($num1); ?>">

        <label for="num2">Enter Second Number:</label>
        <input type="text" id="num2" name="num2" value="<?php echo htmlspecialchars($num2); ?>">

        <div class="buttons">
            <button type="submit" name="operation" value="add">+</button>
            <button type="submit" name="operation" value="subtract">−</button>
            <button type="submit" name="operation" value="multiply">×</button>
            <button type="submit" name="operation" value="divide">÷</button>
            <button type="submit" name="operation" value="clear" class="clear-btn">Reset</button>
        </div>

        <label for="answer">Answer:</label>
        <input type="text" id="answer" value="<?php echo htmlspecialchars($answer); ?>" readonly>
    </form>
</div>

</body>
</html>