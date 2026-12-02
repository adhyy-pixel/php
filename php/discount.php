<html>
<body>
<form method="post">
    Total Amount: <input type="number" name="amount"><br><br>
    <input type="submit" name="submit" value="Calculate">
</form>

<?php
if(isset($_POST['submit']))
{
    $amount = $_POST['amount'];

    if($amount >= 5000)
        $discount = $amount * 0.20;
    else if($amount >= 2000)
        $discount = $amount * 0.10;
    else if($amount >= 1000)
        $discount = $amount * 0.05;
    else
        $discount = 0;

    $payable = $amount - $discount;

    echo "Total Amount: $amount <br>";
    echo "Discount: $discount <br>";
    echo "Amount to Pay: $payable";
}
?>
</body>
</html>
