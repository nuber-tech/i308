
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Fountain of Youth</title>
<link rel="stylesheet"
href="https://cgi.luddy.indiana.edu/~dpierz/i308.css">
</head>
<body>
<?php
echo "Hello, " . $_POST["who"] .
". Last year, you were " .
(intval($_POST["age"]) - 1) .
" years old.";?>
</body>
</html>
