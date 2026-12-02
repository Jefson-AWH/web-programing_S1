<!DOCTYPE html>
<html>
<head>
    <title>Registration Form</title>
</head>

<body bgcolor="#FEEBE7">
<center>
<h2>Registration Form</h2>

<form method="POST">

    Name:
    <input type="text" name="name" style="background-color: #FCC6BB;">
    <br><br>

    Age:
    <input type="number" name="age" style="background-color: #FCC6BB;">
    <br><br>

    Phone Number:
    <input type="text" name="phone" maxlength="10" style="background-color: #FCC6BB;">
    <br><br>

    Email:
    <input type="text" name="email" style="background-color: #FCC6BB;">
    <br><br>

    Address:
    <textarea name="address" style="background-color: #FCC6BB;"></textarea>
    <br><br>

    Password:
    <input type="password" name="password" style="background-color: #FCC6BB;">
    <br><br>

    <input type="submit" name="submit" value="Register" style="background-color: #FCC6BB;">

</form>

<?php

if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $age = $_POST['age'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $password = $_POST['password'];

    $errors = [];
    if(empty($name))
    {
        $errors[] = "Name is required";
    }
    elseif(!preg_match("/^[a-zA-Z ]+$/", $name))
    {
        $errors[] = "Invalid name";
    }

    if(empty($age))
    {
        $errors[] = "Age is required";
    }
    elseif($age < 1 || $age > 120)
    {
        $errors[] = "Invalid age";
    }

    // Phone number validation
    if(empty($phone))
    {
        $errors[] = "Phone number is required";
    }
    elseif(!preg_match("/^[0-9]{10}$/", $phone))
    {
        $errors[] = "Phone number must contain exactly 10 digits";
    }

    if(empty($email))
    {
        $errors[] = "Email is required";
    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL) ||
           !preg_match("/^[a-zA-Z0-9._%+-]+@gmail\.com$/", $email))
    {
        $errors[] = "Please enter a valid Gmail address";
    }

    if(empty($address))
    {
        $errors[] = "Address is required";
    }
    if(empty($password))
    {
        $errors[] = "Password is required";
    }
    else
   {
    if(strlen($password) < 8)
    {
        $errors[] = "Password must contain at least 8 characters";
    }
    if(!preg_match('/^[A-Z]/', $password))
    {
        $errors[] = "password must start with capital letter";
    }
    if(!preg_match('/[0-9]/', $password))
    {
        $errors[]="password must contain at least one number";
    }
    if(!preg_match('/[\W_]/', $password))
    {
        $errors[]="password must contain at least one special character";
    }
}
    if(!empty($errors))
    {
        $message = implode("\n", $errors);

        echo "<script>
                alert(" . json_encode($message) . ");
              </script>";
    }
    else
    {
        echo "<script>
                alert('Successfully Registered!');
              </script>";
    }
}

?>
</center>
</body>
</html>