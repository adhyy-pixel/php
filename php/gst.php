<html>
<body>
<form method="post">
    Amount: <input type="number" name="amount"><br><br>
    GST %: <input type="number" name="gst"><br><br>
    <input type="submit" name="submit" value="Calculate">
</form>

<?php
if(isset($_POST['submit']))
{
    $amount = $_POST['amount'];
    $gst = $_POST['gst'];

    $gstAmount = $amount * $gst / 100;
    $final = $amount + $gstAmount;

    echo "Original Amount: $amount <br>";
    echo "GST Amount: $gstAmount <br>";
    echo "Final Amount: $final";
}
?>
</body>
</html>
