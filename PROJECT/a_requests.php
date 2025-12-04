<?php
$con = mysqli_connect("db.luddy.indiana.edu", "i308f25_daveanu", "naive7333isled", "i308f25_daveanu");
if (!$con) {
    die("<p style='color:red;'>Failed to connect to MySQL: " . mysqli_connect_error() . "</p>");
}

$sql = "
SELECT 
    R.studentid, R.courseid, S.first_name, S.last_name, S.email, S.phone,
    C.coursename, C.coursenumber,
    R.topic_description, R.payment_type
FROM Requests R
JOIN Student S ON R.studentid = S.studentid
JOIN Course C ON R.courseid = C.courseid
WHERE R.request_status='Unmatched'
ORDER BY C.coursenumber, S.last_name
";
$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - Unmatched Requests</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">

<h2>Admin Dashboard - Unmatched Student Requests</h2>

<table class="table table-bordered table-striped mt-4">
<thead class="table-light">
<tr>
    <th>Student Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Course Code</th>
    <th>Course Name</th>
    <th>Topic Description</th>
    <th>Payment Type</th>
</tr>
</thead>
<tbody>
<?php if(mysqli_num_rows($result) > 0): ?>
    <?php while($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= htmlspecialchars($row['phone']) ?></td>
        <td><?= htmlspecialchars($row['coursenumber']) ?></td>
        <td><?= htmlspecialchars($row['coursename']) ?></td>
        <td><?= htmlspecialchars($row['topic_description']) ?></td>
        <td><?= htmlspecialchars($row['payment_type']) ?></td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr><td colspan="7">No unmatched requests.</td></tr>
<?php endif; ?>
</tbody>
</table>

<a href="admin.html" class="btn btn-secondary mt-3">Back to Admin Dashboard</a>

<?php mysqli_close($con); ?>
</body>
</html>

