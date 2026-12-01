<html>
<body bgcolor="#FEEBE7">
<form method="post"
action="http://localhost/phppro/get_example.php">
Name: <input name="name" style="background-color: #FCC6BB;">
<button type="submit" style="background-color: #FCC6BB;">Send</button>
</form>
<?php
$name = $_POST['name'] ?? 'Guest';
$age = (int) ($_POST['age'] ?? 0);
echo "Hello, " . $name;
echo '<a href="get_example.php"><br>Enter another name</a>';
?>
</body>
</html>