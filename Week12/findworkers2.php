<style>
th, td {
  border-style:solid;
  border-color: #96D4D4;
}
</style>

<?php

/* Just for a change, we set up login variables */
$server = "db.luddy.indiana.edu";
$user = "i308_data";
$password = "my+sql=i308_data";
$database = "i308_dataset";
$con = mysqli_connect($server, $user, $password, $database);
if (!$con) { die("Connection failed: " . mysqli_connect_error());}

/* At this point we should sanitize the data. We will cover this in Module 6 */
$role = $_POST['form-role'];
$date = $_POST['form-date'];
$time = $_POST['form-time'];

/* The aliasing of the columns in the SELECT statement is important as these are
how we can refer to them in the subsequent PHP code. We'll still echo the SQL
for debugging, but don't forget to remove this in the finished product.

Also, it is sometimes a good idea to include extra columns like role and date
just to make sure we're getting the right output--but don't forget to remove them
when  finished.*/

$sql = "SELECT concat(e.fname, ' ', e.lname) AS name, es.time_in,
            es.time_out
         FROM employee as e JOIN emp_shift AS es ON e.id = es.empid
                 WHERE role = '$role' and wdate = '$date'
                    AND '$time' BETWEEN time_in AND time_out";
// echo $sql . "</br>";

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
} else { echo "0 results"; }
mysqli_close($con);
?>