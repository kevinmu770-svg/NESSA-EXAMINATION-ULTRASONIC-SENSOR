<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "motion_db";
$con = mysqli_connect($host, $user, $pass, $db);
if (!$con) {
    die("Database connection failed");
}
$select = mysqli_query($con, "SELECT * FROM motion_data ORDER BY id DESC
     LIMIT 5");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ultrasonic Sensor Dashboard</title>
    <meta http-equiv="refresh" content="2">
    <style>
        body{
            font-family: Arial;
            background: #f2f2f2;
            text-align: center;
        }
        table{
            margin: auto;
            border-collapse: collapse;
            width: 70%;
            background: white;
        }
        th{
            background: blue;
            color: white;
            padding: 10px;
        }
        td{
            padding: 10px;
        }
        tr:nth-child(even){
            background: #f2f2f2;
        }
        h1{
            color: blue;
        }
    </style>
</head>
<body>
    <h1><u>Ultrasonic Sensor Dashboard</u></h1>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Motion Detected</th>
            <th>Created At</th>
        </tr>
        <?php
        if (mysqli_num_rows($select) > 0) {
            while ($rows = mysqli_fetch_assoc($select)) {
        ?>
                        <tr>
                    <td><?php echo $rows['id']; ?></td>
                    <td><?php echo $rows['motion_detected']; ?></td>
                    <td><?php echo $rows['created_at']; ?></td>
                </tr>
        <?php
            }
        } else {
           echo "
            <tr>
                <td colspan='3'>
                    No data available in database
                </td>
            </tr>";
        }
        ?>
    </table>
</body>
</html>