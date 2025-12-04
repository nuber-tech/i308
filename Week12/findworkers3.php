<style>
th, td {
  border-style:solid;
  border-color: #96D4D4;
}
</style>

<?php
$server = "db.luddy.indiana.edu";
$user = "i308_data";
$password = "my+sql=i308_data";
$database = "i308_dataset";
$con = mysqli_connect($server, $user, $password, $database);
if (!$con) { die("Connection failed: " . mysqli_connect_error());}

$role = $_POST['form-role'];
$date = $_POST['form-date'];
$time = $_POST['form-time'];

$sql = "SELECT concat(e.fname, ' ', e.lname) AS name, es.time_in,
            es.time_out
         FROM employee as e JOIN emp_shift AS es ON e.id = es.empid
                 WHERE role = '$role' and wdate = '$date'
                    AND '$time' BETWEEN time_in AND time_out";

$result = mysqli_query($con, $sql);
$num_rows = mysqli_num_rows($result);
if ($num_rows > 0) {
        echo "<table>";
        echo "<tr>
                        <th>Name</th>
                        <th>In</th>
                        <th>Out</th>
                </tr>";
        while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                                <td>" . $row["name"]."</td>
                        <td>" . $row["time_in"]."</td>
                                <td>" . $row["time_out"]."</td>
                        </tr>";
        }
        echo "<table>";
} else { 
	echo "No one was working as a " . $role . " on that date at that time."; 
}

echo "<br><br>";

// Second query for most popular items:

$sql = 
	"select m.item_name as item, count(*) as num_sold 
	from order_detail as od
	join menu as m on m.id=od.menuid
	join order_main as om on om.id=od.orderid
	where om.odate = '$date'
	group by m.id
	order by num_sold desc
	limit 5"; 

$result = mysqli_query($con, $sql);

if (mysqli_num_rows($result) > 0) {
	echo "On that day, the 5 most popular items were:<br>";
	$i = 1;
	while($row = mysqli_fetch_assoc($result)) {
		echo $i . ". " .  $row["item"] . ", which sold " .  $row["num_sold"]." times<br>";
		$i += 1;
	}
} else {
	echo "No items were sold that day.";
}
		

mysqli_free_result($result);
mysqli_close($con);
?>