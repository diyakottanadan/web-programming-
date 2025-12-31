<html> 
<head> 
<title>Electricity Bill Calculator</title> 
</head> 
<body> 
<h2>Electricity Bill Calculator</h2> 
<?php 
$name = $number = $units = ""; 
$bill = 0; 
$errors = []; 
if($_SERVER["REQUEST_METHOD"] == "POST") { 
if(empty($_POST["name"])) { 
$errors["name"] = "Enter consumer name"; 
} else { 
$name = $_POST["name"]; 
} 
if(empty($_POST["number"])) { 
$errors["number"] = "Enter consumer number"; 
} else { 
$number = $_POST["number"]; 
if(empty($_POST["units"])) { 
 
$errors["units"] = "Enter units used"; 
} else { 
$units = $_POST["units"]; 
} 
if(empty($errors)) { 
if ($units <= 100) { 
$bill = $units * 5; 
} 
else if ($units <= 200) { 
$bill = (100 * 5) + (($units - 100) * 7.5); 
} 
else { 
$bill = (100 * 5) + (100 * 7.5) + (($units - 200) * 10); 
} 
} 
} 
?> 
<form method="post"> 
Consumer Name:<br> 
<input type="text" name="name" value="<?php echo $name; ?>"><br> 
<span style="color:red;"><?php echo $errors["name"] ?? ""; ?></span><br> 
Consumer Number:<br> 
<input type="text" name="number" value="<?php echo $number; ?>"><br> 
<span style="color:red;"><?php echo $errors["number"] ?? ""; ?></span><br> 
Units Used:<br> 
<input type="text" name="units" value="<?php echo $units; ?>"><br> 
<span style="color:red;"><?php echo $errors["units"] ?? ""; ?></span><br><br> 
<input type="submit" value="Calculate Bill"> 
</form> 
<?php 
if($_SERVER["REQUEST_METHOD"] == "POST" && empty($errors)) { 
echo "<h3>Bill Details</h3>"; 
echo "Consumer Name: $name <br>"; 
echo "Consumer Number: $number <br>"; 
echo "Units Used: $units <br>"; 
echo "Total Bill Amount: Rs. $bill"; 
} 
?> 
</body> 
</html>