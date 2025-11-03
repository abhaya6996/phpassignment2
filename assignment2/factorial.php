<!DOCTYPE html>
<html>
<head>
    <title>Factorial using do-while loop</title>
</head>
<body>
    <form method="post">
        Enter a positive integer: 
        <input type="number" name="num" min="0" required>
        <input type="submit" value="Calculate">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $num = $_POST["num"];
        $i = 1;
        $factorial = 1;

        if ($num == 0) {
            $factorial = 1; // 0! = 1
        } else {
            do {
                $factorial *= $i;
                $i++;
            } while ($i <= $num);
        }

        echo "<h3>Factorial of $num is: $factorial</h3>";
    }
    ?>
</body>
</html>
