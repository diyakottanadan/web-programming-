<html><head><center> <title>BOOK</title> 
</head><body> 
<h2>BOOK</h2> 
<form name="book" action="book.php" method="post"> 
BOOK NAME:<input type="text" name="name"><br> 
AUTHOR NAME:<input type="text" name="aname"><br> 
BOOK PRICE:<input type="text" name="price"><br> 
<input type="submit" name="submit" value="submit"> 
</form></center> 
<?php 
$conn = mysqli_connect("localhost","root","","mca"); 
if(!$conn) { 
die("Connection failed: ".mysqli_connect_error());} 
if(isset($_POST['submit'])) { 
$name=$_POST["name"]; 
$aname=$_POST["aname"]; 
$price=$_POST["price"]; 
$i="INSERT INTO book(name, aname, price) 
VALUES('$name','$aname','$price')"; 
if(mysqli_query($conn,$i)) { 
echo "<br>Inserted"; 
} else { 
echo "Error: ".mysqli_error($conn); }}?></body></html> 
 
<?php 
echo "<h3>ALL BOOK DETAILS</h3>"; 
$q = "SELECT * FROM book"; 
$r = mysqli_query($conn, $q) 
if(mysqli_num_rows($r) > 0) { 
echo "<table border='1' cellpadding='5' cellspacing='0'> 
<tr> 
<th>Book Name</th> 
<th>Author Name</th> 
<th>Price</th> 
</tr>"; 
while($row = mysqli_fetch_assoc($r)) { 
echo "<tr> 
<td>".$row['name']."</td> 
<td>".$row['aname']."</td> 
<td>".$row['price']."</td> 
</tr>"; 
} echo "</table>"; 
} else { 
echo "No records in table."; 
}mysqli_close($conn);?>