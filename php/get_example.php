<html>
<body bgcolor="#e8d3c3">
<form method="get" action="">
Name: <input name="name" style="background-color: #c8ad98;">
<button type="submit" style="background-color: #c8ad98;">Send</button>
</form>
<?php
$name = $_GET['name'] ?? 'Guest';
$age = (int) ($_GET['age'] ?? 0);
echo "Hello, " . htmlspecialchars($name);
?></body>
</html>