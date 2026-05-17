<?php
include "insert.php";

$select = mysqli_query($con, "SELECT * FROM motion_data");

if(mysqli_num_rows($select) > 0){
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ultrasonic Sensor Dashboard</title>

    <style>
        body{
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: #222047;
        }

        .container{
            width: 90%;
            margin: 40px auto;
        }

        h1{
            text-align: center;
            color: #25f5dd;
            margin-bottom: 30px;
        }

        table{
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.2);
            border-radius: 10px;
            overflow: hidden;
        }

        th{
            background: #2563eb;
            color: white;
            padding: 15px;
            font-size: 18px;
        }

        td{
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
            font-size: 16px;
        }

        tr:nth-child(even){
            background: #f9fafb;
        }

        tr:hover{
            background: #dbeafe;
            transition: 0.3s;
        }

        .motion-yes{
            color: green;
            font-weight: bold;
        }

        .motion-no{
            color: red;
            font-weight: bold;
        }

        .nodata{
            text-align: center;
            margin-top: 50px;
            color: red;
            font-size: 22px;
            font-weight: bold;
        }

        footer{
            margin-top: 30px;
            background: #111827;
            color: white;
            text-align: center;
            padding: 18px;
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 1px;
            box-shadow: 0px -2px 10px rgba(0,0,0,0.3);
        }

        footer span{
            color: #25f5dd;
        }
    </style>
</head>

<body>

<div class="container">

    <h1><u>Ultrasonic Sensor Dashboard</u></h1>

    <table>
        <tr>
            <th>ID</th>
            <th>Motion_detected</th>
            <th>Created_at</th>
        </tr>

<?php
while($rows = mysqli_fetch_assoc($select)){
?>

        <tr>
            <td><?php echo $rows['id']; ?></td>

            <td class="<?php echo ($rows['motion_detected'] == 'YES') ? 'motion-yes' : 'motion-no'; ?>">
                <?php echo $rows['motion_detected']; ?>
            </td>

            <td><?php echo $rows['created_at']; ?></td>
        </tr>

<?php
}
?>

    </table>

</div>

<footer>
    © 2026 <span>Ultrasonic Sensor Dashboard</span> | Developed by Kevin
</footer>

</body>
</html>

<?php
}
else{
    echo "<div class='nodata'>No data available in database</div>";
}
?>