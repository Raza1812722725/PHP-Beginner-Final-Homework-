<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Simple Calculator</title>
</head>
<body>

    <h2>PHP Calculator</h2>

    <form method="post">
        <label>First Number:</label>
        <input type="number" name="num1" required>

        <label>Second Number:</label>
        <input type="number" name="num2" required>

        <label>Operator:</label>
        <select name="operator" required>
            <option value="+">+</option>
            <option value="-">-</option>
            <option value="*">*</option>
            <option value="/">/</option>
        </select>

        <button type="submit" name="calculate">Calculate</button>
    </form>

    <?php
    function calculate($a, $b, $operator) {
        switch ($operator) {
            case '+':
                return "$a + $b = " . ($a + $b);
            case '-':
                return "$a - $b = " . ($a - $b);
            case '*':
                return "$a * $b = " . ($a * $b);
            case '/':
                if ($b == 0) {
                    return "Error: Division by zero is not allowed!";
                } else {
                    return "$a / $b = " . ($a / $b);
                }
            default:
                return "Error: Invalid operator!";
        }
    }

    if (isset($_POST['calculate'])) {
        $num1 = $_POST['num1'];
        $num2 = $_POST['num2'];
        $operator = $_POST['operator'];

        $result = calculate($num1, $num2, $operator);

        if (strpos($result, "Error") !== false) {
            echo "<div class='error'>$result</div>";
        } else {
            echo "<div class='result'>$result</div>";
        }
    }
    ?>

</body>
</html>
