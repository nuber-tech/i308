<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$con = mysqli_connect("db.luddy.indiana.edu", "i308f25_nuber", "radio7384bines", "i308f25_nuber");

if (mysqli_connect_errno()) {
    die("Database connection failed: " . mysqli_connect_error());
}

$q = "SELECT id, race_year FROM B_race ORDER BY race_year DESC;";
$r = mysqli_query($con, $q);

if (!$r) {
    die("Query failed: " . mysqli_error($con));
}
?>
<html>
<body>
<h2>Select Race</h2>

<form method="POST" action="raceinfo.php">
<select name="race_id" required>
<option value="">Select a race year</option>
<?php
while ($row = mysqli_fetch_assoc($r)) {
    echo "<option value=\"" . $row['id'] . "\">" . $row['race_year'] . "</option>";
}
?>
</select>
<br><br>
<input type="submit" value="Show Details">
</form>

</body>
</html>
<?php mysqli_close($con); ?>
