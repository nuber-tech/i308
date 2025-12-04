<?php

$con = mysqli_connect("db.luddy.indiana.edu", "i308f25_nuber", "radio7384bines", "i308f25_nuber");

// Check connection

if (mysqli_connect_errno())
   { die("Failed to connect to MySQL: " . mysqli_connect_error()); }
else
   { echo "Established Database Connection";}

//escape variables for security sql injection

$var_bname = $_POST['form_artistname'];
$var_yearf = $_POST['form_yearf'];

//Insert query to insert form data into the band table
$sql = "INSERT INTO p_band (title, year_formed) VALUES ('$var_bname','$var_yearf')";

//check for error on insert
if (mysqli_query($con,$sql)) {
  echo "1 record added";
} else { die("SQL Error: " . mysqli_error($con)); }
mysqli_close($con);

?>