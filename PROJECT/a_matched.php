<?php
$con = mysqli_connect("db.luddy.indiana.edu", "i308f25_daveanu", "naive7333isled", "i308f25_daveanu");
if (!$con) {
    die("<p style='color:red;'>Failed to connect to MySQL: " . mysqli_connect_error() . "</p>");
}

$sql = "SELECT 
    M.studentid, M.tutorid, M.courseid, M.match_status, M.payment_status,
    S.first_name AS student_first, S.last_name AS student_last, S.email AS student_email, S.phone AS student_phone,
    T.first_name AS tutor_first, T.last_name AS tutor_last, T.email AS tutor_email, T.phone AS tutor_phone,
    C.coursename, C.coursenumber
FROM Match_info M
JOIN Student S ON M.studentid = S.studentid
JOIN Tutor T ON M.tutorid = T.tutorid
JOIN Course C ON M.courseid = C.courseid
ORDER BY C.coursenumber, S.last_name
";
$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - Matched Pairs</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">

<h2>Admin Dashboard - Matched Pairs</h2>

<table class="table table-bordered table-striped mt-4">
<thead class="table-light">
<tr>
    <th>Student Name</th>
    <th>Student Email</th>
    <th>Student Phone</th>
    <th>Tutor Name</th>
    <th>Tutor Email</th>
    <th>Tutor Phone</th>
    <th>Course Code</th>
    <th>Course Name</th>
    <th>Match Status</th>
    <th>Payment Status</th>
</tr>
</thead>
<tbody>
<?php if(mysqli_num_rows($result) > 0): ?>
    <?php while($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?= ($row['student_first'] . ' ' . $row['student_last']) ?></td>
        <td><?= ($row['student_email'] ?? 'N/A') ?></td>
        <td><?= ($row['student_phone'] ?? 'N/A') ?></td>
        <td><?= ($row['tutor_first'] . ' ' . $row['tutor_last']) ?></td>
        <td><?= ($row['tutor_email'] ?? 'N/A') ?></td>
        <td><?= ($row['tutor_phone'] ?? 'N/A') ?></td>
        <td><?= ($row['coursenumber']) ?></td>
        <td><?= ($row['coursename']) ?></td>
        <td><?= ($row['match_status']) ?></td>
        <td><?= ($row['payment_status']) ?></td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr><td colspan="10">No matched pairs found.</td></tr>
<?php endif; ?>
</tbody>
</table>

<a href="admin.html" class="btn btn-secondary mt-3">Back to Admin Dashboard</a>

<?php mysqli_close($con); ?>
</body>
</html>
