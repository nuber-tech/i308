<?php
$con = mysqli_connect("db.luddy.indiana.edu", "i308f25_daveanu", "naive7333isled", "i308f25_daveanu");
if (!$con) {
    die("<p class='text-danger'>Failed to connect to MySQL: " . mysqli_connect_error() . "</p>");
}

$sql = "
SELECT 
    R.request_status AS Status, 
    CONCAT(S.first_name, ' ', S.last_name) AS Student_Name, 
    S.email AS Student_Email,
    C.coursenumber AS Course_Code,
    C.coursename AS Course_Title,
    R.topic_description AS Request_Topic
FROM 
    Requests R
JOIN 
    Student S ON R.studentid = S.studentid
JOIN 
    Course C ON R.courseid = C.courseid 
ORDER BY 
    Course_Code, Student_Name;
";

$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - Tutoring Requests</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">

<h2>Admin Dashboard - Current Unmatched / In-Progress Tutoring Requests</h2>

<?php if ($result && mysqli_num_rows($result) > 0): ?>
<table class="table table-bordered table-striped mt-4">
    <thead class="table-light">
        <tr>
            <th>Status</th>
            <th>Student Name</th>
            <th>Student Email</th>
            <th>Course Code</th>
            <th>Course Title</th>
            <th>Request Topic</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= htmlspecialchars($row['Status']) ?></td>
            <td><?= htmlspecialchars($row['Student_Name']) ?></td>
            <td><?= htmlspecialchars($row['Student_Email'] ?? 'N/A') ?></td>
            <td><?= htmlspecialchars($row['Course_Code']) ?></td>
            <td><?= htmlspecialchars($row['Course_Title']) ?></td>
            <td><?= htmlspecialchars($row['Request_Topic']) ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<?php else: ?>
    <p>No current unmatched or in-progress tutoring requests found.</p>
<?php endif; ?>

<a href="admin.html" class="btn btn-secondary mt-3">Back to Admin Dashboard</a>

<?php mysqli_close($con); ?>
</body>
</html>
