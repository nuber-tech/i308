<?php
$con = mysqli_connect("db.luddy.indiana.edu", "i308f25_daveanu", "naive7333isled", "i308f25_daveanu");
if (!$con) {
    die("<p style='color:red;'>Failed to connect to MySQL: " . mysqli_connect_error() . "</p>");
}

$sql = "SELECT studentid, first_name, last_name, email, phone, school, budget_range FROM Student ORDER BY last_name";
$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - Students Info</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">

<h2>Admin Dashboard - Students Information</h2>

<table class="table table-bordered table-striped mt-4">
<thead class="table-light">
<tr>
    <th>Student Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>School</th>
    <th>Budget Range</th>
    <th>Student ID</th>
</tr>
</thead>
<tbody>
<?php if(mysqli_num_rows($result) > 0): ?>
    <?php while($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></td>
        <td><?= htmlspecialchars($row['email'] ?? 'N/A') ?></td>
        <td><?= htmlspecialchars($row['phone'] ?? 'N/A') ?></td>
        <td><?= htmlspecialchars($row['school']) ?></td>
        <td><?= htmlspecialchars($row['budget_range']) ?></td>
        <td><?= htmlspecialchars($row['studentid']) ?></td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr><td colspan="6">No students found.</td></tr>
<?php endif; ?>
</tbody>
</table>

<a href="admin.html" class="btn btn-secondary mt-3">Back to Admin Dashboard</a>

<?php mysqli_close($con); ?>
</body>
</html>
