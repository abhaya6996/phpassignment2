<!DOCTYPE html>
<html>
<head>
    <title>Read 10 Numbers - Stop on Negative</title>
</head>
<body>
    <h2>Enter Numbers (Stops when a Negative Number is Entered)</h2>

    <form method="post">
        <?php
        // Create 10 input fields
        for ($i = 1; $i <= 10; $i++) {
            echo "Number $i: <input type='number' name='num[]'><br>";
        }
        ?>
        <input type="submit" value="Submit">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $numbers = $_POST['num'];
        echo "<h3>Numbers entered:</h3>";

        foreach ($numbers as $n) {
            if ($n === "" || !is_numeric($n)) continue; // skip empty inputs
            if ($n < 0) {
                echo "$n (Negative number detected — stopping input)<br>";
                break;
            }
            echo "$n<br>";
        }
    }
    ?>
</body>
</html>
