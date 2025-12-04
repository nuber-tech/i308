<?php
$username = $_POST['username'] ?? '';
$afraid   = $_POST['afraid'] ?? '';
$favorite = $_POST['favorite'] ?? '';
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Animal Results</title>
<link rel="stylesheet" href="https://cgi.luddy.indiana.edu/~dpierz/i308.css"></head>
<body>
<h1>Submitted Animal Info</h1>

<p><strong>User name:</strong> <?php echo htmlspecialchars($username); ?></p>
<p><strong>The animal you are most afraid of:</strong> <?php echo htmlspecialchars($afraid); ?></p>
<p><strong>Your favorite animal:</strong> <?php echo htmlspecialchars($favorite); ?></p>

<form action="animals.html">
    <button type="submit">Go back</button>
</form>

</body>
</html>
