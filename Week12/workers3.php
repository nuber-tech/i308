<DOCTYPE html>
<html>
<body>
    <h2>Working Shifts</h2><br>
    <form action = "findworkers3.php" method ="post">
        Order Date: <input type = "date" name = "form-date" min="2003-01-01"><br><br>
        Time of Order: <input type = "time" name = "form-time" required><br><br>
        <select name = "form-role">
                <?php
                        $con = mysqli_connect("db.luddy.indiana.edu","i308_data","my+sql=i308_data","i308_dataset");
                        if (!$con) { die("Connection failed: " . mysqli_connect_error());}
                        $sql = "SELECT DISTINCT role FROM emp_shift";
                        $result = mysqli_query($con, $sql);
                        while ($row = mysqli_fetch_assoc($result)) {
                                echo  "<option>" . $row['role'] . "</option>";
                        }
                ?>
        </select>
		<br><br>
		<input type="submit">
    </form>
</body>
</html>