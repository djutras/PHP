<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Two Numbers</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        input[type="number"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            background-color: #007cba;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }
        button:hover {
            background-color: #005a87;
        }
        .result {
            margin-top: 20px;
            padding: 15px;
            background-color: #e8f5e8;
            border: 1px solid #4caf50;
            border-radius: 4px;
            font-weight: bold;
        }
        .error {
            background-color: #ffe8e8;
            border: 1px solid #f44336;
            color: #d32f2f;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Add Two Numbers</h1>
        
        <form method="POST" action="">
            <label for="num1">First Number:</label>
            <input type="number" id="num1" name="num1" step="any" 
                   value="<?php echo isset($_POST['num1']) ? htmlspecialchars($_POST['num1']) : ''; ?>" 
                   required>
            
            <label for="num2">Second Number:</label>
            <input type="number" id="num2" name="num2" step="any" 
                   value="<?php echo isset($_POST['num2']) ? htmlspecialchars($_POST['num2']) : ''; ?>" 
                   required>
            
            <button type="submit">Add Numbers</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Get the input values
            $num1 = $_POST['num1'] ?? '';
            $num2 = $_POST['num2'] ?? '';
            
            // Validate inputs
            if (is_numeric($num1) && is_numeric($num2)) {
                // Convert to float to handle decimals
                $number1 = floatval($num1);
                $number2 = floatval($num2);
                
                // Calculate the sum
                $result = $number1 + $number2;
                
                // Display the result
                echo '<div class="result">';
                echo '<h3>Result:</h3>';
                echo '<p>' . htmlspecialchars($number1) . ' + ' . htmlspecialchars($number2) . ' = <strong>' . $result . '</strong></p>';
                echo '</div>';
            } else {
                // Display error message
                echo '<div class="result error">';
                echo '<h3>Error:</h3>';
                echo '<p>Please enter valid numbers only.</p>';
                echo '</div>';
            }
        }
        ?>
    </div>
</body>
</html>