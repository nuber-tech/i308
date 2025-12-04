<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$con = mysqli_connect("db.luddy.indiana.edu", "i308f25_nuber", "radio7384bines", "i308f25_nuber");

if (mysqli_connect_errno()) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (!isset($_POST['race_id']) || $_POST['race_id'] == "") {
    die("No race selected.");
}

$race_id = intval($_POST['race_id']);

$q = "
SELECT B_team.tname AS team_name,
       B_results.ev_name AS event_name,
       B_results.finish AS finish_place,
       B_results.fin_time AS finish_time
FROM B_results
JOIN B_team ON B_results.team_id = B_team.id
WHERE B_results.race_id = $race_id;
";

$r = mysqli_query($con, $q);

if (!$r) {
    die("Query failed: " . mysqli_error($con));
}
?>
<html>
<body>
<h2>Race Results</h2>

<table border="1" cellpadding="5">
<tr>
    <th>Team</th>
    <th>Event</th>
    <th>Place</th>
    <th>Time</th>
</tr>

<?php
while ($row = mysqli_fetch_assoc($r)) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['team_name']) . "</td>";
    echo "<td>" . htmlspecialchars($row['event_name']) . "</td>";
    echo "<td>" . htmlspecialchars($row['finish_place']) . "</td>";
    echo "<td>" . htmlspecialchars($row['finish_time']) . "</td>";
    echo "</tr>";
}
?>
</table>

</body>
</html>
<?php mysqli_close($con); ?>
