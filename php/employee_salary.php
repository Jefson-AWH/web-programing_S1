<html>
<body bgcolor="#FEEBE7">

<form method="post">
    Enter Basic Salary:
    <input type="number" name="salary" style="background-color: #FCC6BB;">
    <input type="submit" name="submit" value="Calculate" style="background-color: #FCC6BB;">
</form>

<?php
if(isset($_POST['submit']))
{
    $salary = $_POST['salary'];

    $hra = $salary * 10 / 100;
    $da = $salary * 20 / 100;
    $pf = $salary * 12 / 100;

    $total = $salary + $hra + $da - $pf;

    echo "Basic Salary: Rs. $salary <br>";
    echo "HRA: Rs. $hra <br>";
    echo "DA: Rs. $da <br>";
    echo "PF: Rs. $pf <br>";
    echo "Final Salary: Rs. $total";
}
?>

</body>
</html>