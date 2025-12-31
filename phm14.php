<html> 
<head> 
<title>Indian Cricket Players</title> 
<style> 
table { 
border-collapse: collapse; 
width: 40%; 
margin: 30px auto;} 
th, td { 
border: 1px solid black; 
padding: 8px; 
text-align: center;} 
th { 
background-color: #f2f2f2;} 
</style> 
</head> 
<body> 
<?php 
$players = array("Rohit Sharma", "Virat Kohli", "Jasprit Bumrah", "Hardik Pandya", 
"KL 
Rahul", "Ravindra Jadeja"); 
?> 
<h2 style="text-align:center;">Indian Cricket Players</h2> 
<table> 
<tr> 
<th>Sl No</th> 
<th>Player Name</th> 
</tr> 
<?php 
$i = 1; 
foreach ($players as $p) { 
echo "<tr>"; 
echo "<td>$i</td>"; 
echo "<td>$p</td>"; 
echo "</tr>"; 
$i++;} 
?> 
</table> 
</body> 
</html>