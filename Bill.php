<!DOCTYPE html>
<html>
<head>
    <title>Electricity Bill Calculator</title>
</head>
<body>

<table border="1">
    <tr>
        <th>CONSUMED UNITS</th>
        <th>TARIFF / CALCULATION</th>
    </tr>
    <tr>
        <td>&lt; 100</td>
        <td>Rs. 200</td>
    </tr>
    <tr>
        <td>100 - 149</td>
        <td>200 + (Balance Units * 0.50)</td>
    </tr>
    <tr>
        <td>150 - 200</td>
        <td>200 + (50 * 0.50) + (Balance Units * 0.75)</td>
    </tr>
    <tr>
        <td>&gt; 200</td>
        <td>200 + (50 * 0.50) + (50 * 0.75) + (Balance Units * 1.00)</td>
    </tr>
</table>

<br>

<form method="post" action="">
    Name: <input type="text" name="name" required>
    Consumed Units: <input type="number" name="units" required>
    <button type="submit">Calculate Bill</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = htmlspecialchars($_POST['name'] ?? "");
    $cu = (int)($_POST['units'] ?? 0);
    $bill = 0;

    echo "<br>Name: " . $name;
    echo "<br>Consumed Units: " . $cu;

    if ($cu < 100) {
        $bill = 200;
    } 
    elseif ($cu >= 100 && $cu <= 149) {
        $bu = $cu - 100;
        $bill = 200 + ($bu * 0.50);
    } 
    elseif ($cu >= 150 && $cu <= 200) {
        $bu = $cu - 150;
        $bill = 200 + (50 * 0.50) + ($bu * 0.75);
    } 
    else { // When $cu > 200
        $bu = $cu - 200;
        $bill = 200 + (50 * 0.50) + (50 * 0.75) + ($bu * 1.00);
    }

    echo "<br>Total Electricity Bill = Rs. " . number_format($bill, 2);
}
?>

</body>
</html>
