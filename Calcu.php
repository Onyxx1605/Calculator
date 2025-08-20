<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator</title>
    <link rel="stylesheet" href="calcu.css">
</head>
<body>
    <div class="calculator">
        <h2>Calculator</h2>

        <?php
        // Functions for Each Operation
        function add($num1, $num2) {
            return $num1 + $num2;
        }

        function subtract($num1, $num2) {
            return $num1 - $num2;
        }

        function multiply($num1, $num2) {
            return $num1 * $num2;
        }

        function divide($num1, $num2) {
            if ($num2 == 0) {
                return "Division by zero is not allowed!";
            } else {
                return $num1 / $num2;
            }
        }

        // Main calculation function
        function perform_calculation($num1, $num2, $operation) {
            if ($operation == 'add') {
                return add($num1, $num2);
            } elseif ($operation == 'subtract') {
                return subtract($num1, $num2);
            } elseif ($operation == 'multiply') {
                return multiply($num1, $num2);
            } elseif ($operation == 'divide') {
                return divide($num1, $num2);
            } else {
                return "Invalid operation.";
            }
        }

        // Initialize result as an empty string
        $result = '';

        // Check if the form is submitted
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Get form data
            $num1 = $_POST['num1'];
            $num2 = $_POST['num2'];
            $operation = $_POST['operation'];

            // Perform the calculation based on the form input
            $result = perform_calculation($num1, $num2, $operation);
        }
        ?>

        <!-- The Form for Inputs -->
        <form method="POST">
            <input type="number" name="num1" placeholder="Enter number" required>
            <input type="number" name="num2" placeholder="Enter number" required>
            <br>
            <button type="submit" name="operation" value="add">+</button>
            <button type="submit" name="operation" value="subtract">-</button>
            <button type="submit" name="operation" value="multiply">*</button>
            <button type="submit" name="operation" value="divide">/</button>
        </form>

        <!-- Display the result if there is one -->
        <?php if ($result !== ''): ?>
            <div class="result">Result: <?php echo $result; ?></div>
        <?php endif; ?>
    </div>
</body>
</html>
