 <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Odd/Even Checker </title>
</head>

<body>
    <h2>Odd or Even Number</h2>
    <form method="POST" action="">
        <label>Enter a number:</label>
        <input type="number" name="number" required>
        <input type="submit" value="Check">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        function checkOddEven($num)
        {
            if ($num % 2 == 0) {
                echo "The $num is Even.";
            } else {
                echo "The $num is Odd.";
            }
        }

        $input = $_POST["number"];

        if (is_numeric($input)) {
            checkOddEven((int)$input);
        } else {
            echo "Please Enter a Valid number.";
        }
    }

    ?>



</body>

</html>