<html>
<body>
<form method="post">
    Name: <input type="text" name="name"><br><br>
    Mark 1: <input type="number" name="m1"><br><br>
    Mark 2: <input type="number" name="m2"><br><br>
    Mark 3: <input type="number" name="m3"><br><br>
    <input type="submit" name="submit" value="Calculate">
</form>

<?php
if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $m1 = $_POST['m1'];
    $m2 = $_POST['m2'];
    $m3 = $_POST['m3'];

    $total = $m1 + $m2 + $m3;
    $avg = $total / 3;

    if($avg >= 90)
        $grade = "A";
    else if($avg >= 75)
        $grade = "B";
    else if($avg >= 60)
        $grade = "C";
    else if($avg >= 40)
        $grade = "D";
    else
        $grade = "Fail";

    echo "Name: $name <br>";
    echo "Total Marks: $total <br>";
    echo "Average: $avg <br>";
    echo "Grade: $grade";
}
?>
</body>
</html>
