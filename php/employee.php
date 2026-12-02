<html>
<body>
<form method="post">
    Name: <input type="text" name="name"><br><br>
    Basic Salary: <input type="number" name="basic"><br><br>
    <input type="submit" name="submit" value="Calculate">
</form>

<?php
if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $basic = $_POST['basic'];

    $da = $basic * 0.40;
    $hra = $basic * 0.20;
    $gross = $basic + $da + $hra;

    $pf = $basic * 0.12;
    $tax = $gross * 0.05;
    $deduction = $pf + $tax;

    $net = $gross - $deduction;

    echo "Name: $name <br>";
    echo "Basic: $basic <br>";
    echo "DA (40%): $da <br>";
    echo "HRA (20%): $hra <br>";
    echo "Gross Salary: $gross <br>";
    echo "PF (12%): $pf <br>";
    echo "Tax (5%): $tax <br>";
    echo "Net Salary: $net";
}
?>
</body>
</html>
