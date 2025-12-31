<html> 
<body> 
<center> 
<h1>Student List</h1> 
<form method="post" action="<?php echo 
htmlspecialchars($_SERVER["PHP_SELF"]); ?>"> 
<label>Enter student names in format 'Name' separated by 
comma:</label><br><br> 
<input type="text" style="width:300px; height:40px;" name="student_names" 
required><br><br> 
<button type="submit">Submit</button> 
</form> 
<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST") 
{ 
$namesInput = $_POST["student_names"]; 
$students = explode(",", $namesInput); 
$studentNames = []; 
foreach ($students as $student) 
{ 
list($name) = explode(":", $student); 
$studentNames[] = trim($name); 
} 
function print_single_line($arr) 
{ 
foreach ($arr as $name) 
{ 
echo "$name "; 
} 
} 
echo "<h2>Student Names</h2>"; 
print_single_line($studentNames); 
sort($studentNames); 
echo "<h2>Ascending Order</h2>"; 
print_single_line($studentNames); 
rsort($studentNames); 
echo "<h2>Descending Order</h2>"; 
print_single_line($studentNames); 
} 
?> 
</center> 
</body> 
</html>