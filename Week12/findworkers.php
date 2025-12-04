<!doctype html>
<html>
<head><meta charset="utf-8"><title>Find Workers</title>
<link rel="stylesheet" href="https://cgi.luddy.indiana.edu/~kmuehlha/i308.css"></head>
<body>

<?php

$conn = mysqli_connect("db.luddy.indiana.edu","i308_data","my+sql=i308_data","i308_dataset");
if (!$conn) {
   die("Connection failed: " . mysqli_connect_error());}

$role = $_POST['form-role'];
$date = $_POST['form-date'];
$time = $_POST['form-time'];

$sql = "SELECT concat(e.fname, ' ', e.lname) AS Name,
                   es.time_in AS 'In', es.time_out AS 'Out'
       FROM emp_shift as es
                   JOIN employee as e ON es.empid = e.id
           WHERE es.wdate = '$date'
             AND '$time' BETWEEN es.time_in AND es.time_out
             AND es.role = '$role'";


$result = mysqli_query($conn, $sql);


if (mysqli_num_rows($result) > 0) 
{echo "<table>";
echo "<tr> <th>Name</th> <th>Time In</th> <th>Time Out</th> </tr>";
while($row = mysqli_fetch_assoc($result))
{echo "<tr> <td>" . $row['Name']. "</td>
	<td>" . $row['In'] . " </td>
	<td>" . $row['Out'] . "</td> </tr>";}
echo "</table>";}
else { echo "0 results"; }

mysqli_free_result($result);
mysqli_close($conn);
?>

</body>
</html>

