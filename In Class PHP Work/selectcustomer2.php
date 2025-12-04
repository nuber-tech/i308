<?php

$con=mysqli_connect("db.luddy.indiana.edu","i308f25_nuber","radio7384bines", "i308f25_nuber");

$query = "SELECT * FROM customers";
$result = mysqli_query($con, $query) or die("Query Failed!");
$queryResults = mysqli_fetch_array($result);

echo "Found " . mysqli_num_rows($result) . " customers<br>";
if ($num_rows > 0)
{echo "<table>";
    echo "<tr>
        <th>Name</th>
        <th>Address</th>
        <th>Phone</th>
    </tr>";
echo "</table>";}
else { echo "0 results";}
while($row = mysqli_fetch_assoc($result))
{echo "Name: " . $row['name'] . " | Address: " . $row['address'] . " | Phone: " . $row['phone'] . "<br>";}

mysqli_close($con);
?>