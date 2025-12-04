<?php

// Step 1
/*connect server name, username, password, database name */

$con=mysqli_connect("db.luddy.indiana.edu","i308f25_nuber","radio7384bines", "i308f25_nuber");

// Check connection
if (!$con)
	{die("Failed to connect to MySQL: " . mysqli_connect_error()); }
else 
	{ echo "Established Database Connection";}


// Step 2

$cname = $_POST['form-cname'];
$caddress = $_POST['form-caddress'];
$cphone = $_POST['form-cphone'];

// Temporarily add echo statements to check the variables. 
echo "<br>";
echo $cname . "<br>";
echo $caddress . "<br>";
echo $cphone . "<br>";

// Steps 3a and 3b

$sql="INSERT INTO customers (name, address, phone) VALUES
('$cname', '$caddress', '$cphone')";
echo $sql;

// Step 4

if (mysqli_query($con, $sql))
	{echo "1 record added";}
else
	{ die('SQL Error: ' . mysqli_error($con) ); }

mysqli_close($con);

?>