<!DOCTYPE html>
<html>
<head>
    <title>Electricity Bill</title>
</head>
<body>

<h2>Electricity Bill Calculation</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>Units</th>
        <th>Bill Calculation</th>
    </tr>

    <tr>
        <td>Below 100</td>
        <td>Units * 1.5</td>
    </tr>

    <tr>
        <td>101 - 200</td>
        <td>100 * 1.5 + Remaining Units * 2.5</td>
    </tr>

    <tr>
        <td>201 - 300</td>
        <td>100 * 1.5 + 100 * 2.5 + Remaining Units * 4</td>
    </tr>

    <tr>
        <td>Above 300</td>
        <td>100 * 1.5 + 100 * 2.5 + 100 * 4 + Remaining Units * 5</td>
    </tr>
</table>

<br>

<form method="post" action="">

    Name:
    <input type="text" name="name" required>
    <br><br>

    Units:
    <input type="number" name="units" min="0" required>
    <br><br>

    <button type="submit">Calculate</button>

</form>

<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $name = $_POST['name'];
    $units = (int)$_POST['units'];

    echo "<br>Name: " . htmlspecialchars($name);

    if ($units <= 100)
    {
        $bill = $units * 1.50;
    }
    elseif ($units <= 200)
    {
        $bill = 100 * 1.50 + ($units - 100) * 2.50;
    }
    elseif ($units <= 300)
    {
        $bill = 100 * 1.50 + 100 * 2.50 +
                ($units - 200) * 4.00;
    }
    else
    {
        $bill = 100 * 1.50 + 100 * 2.50 +
                100 * 4.00 + ($units - 300) * 5.00;
    }

    echo "<br>Units: " . $units;
    echo "<br>Electricity Bill: Rs. " . number_format($bill, 2);
}

?>

</body>
</html>
