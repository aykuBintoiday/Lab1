<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Future Value Result</title>
</head>
<body>
    <h1>Future Value Result</h1>
    <?php

    $investment = $_POST['investment'];
    $interest_rate = $_POST['interest_rate'];
    $years = $_POST['years'];

    $error_message = '';

    if (!is_numeric($investment) || $investment <= 0) {
        $error_message = "Investment Amount phải là số dương.";
    } elseif (!is_numeric($interest_rate) || $interest_rate <= 0) {
        $error_message = "Yearly Interest Rate phải là số dương.";
    } elseif ($interest_rate > 15) {
        $error_message = "Interest rate must be less than or equal to 15.";
    } elseif (!is_numeric($years) || $years <= 0) {
        $error_message = "Number of Years phải là số nguyên dương.";
    }

    if ($error_message != '') {
        echo "<p style='color:red;'>$error_message</p>";
        echo "<p><a href='index.php'>Back</a></p>";
    } else {
        $future_value = $investment * pow((1 + $interest_rate / 100), $years);
        $future_value = number_format($future_value, 2);

        echo "<p>Investment Amount: $investment</p>";
        echo "<p>Yearly Interest Rate: $interest_rate %</p>";
        echo "<p>Number of Years: $years</p>";
        echo "<p><strong>Future Value: $future_value</strong></p>";

        $today = date('m/d/Y');
        echo "<p><em>This calculation was done on $today.</em></p>";

        echo "<p><a href='index.php'>Back</a></p>";
    }
    ?>
</body>
</html>
