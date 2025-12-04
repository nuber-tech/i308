<?php
try{
$con=mysqli_connect("db.luddy.indiana.edu","i308f25_nuber","radio7384bines", "i308f25_nuber");
// Check connection
if (!$con)
        {die("Failed to connect to MySQL: " . mysqli_connect_error()); }
else
        { echo "<p>Established Database Connection</p>";}
;

$cname = $_POST['form-cname'];
$caddress = $_POST['form-caddress'];
$cphone = $_POST['form-cphone'];


$sql="INSERT INTO customers (name, address, phone)
        VALUES ('$cname', '$caddress', '$cphone')";

if (mysqli_query($con, $sql))
        {echo "<p>1 record added</p>";}
else
        { die('SQL Error: ' . mysqli_error($con)); }

mysqli_close($con);

}
catch(mysqli_sql_exception $e)
{
        echo "Error: " . $e->getMessage() . "<br>";
}

?>


