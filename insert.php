<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "motion_db";
$con = mysqli_connect($host, $user, $pass, $db);
if (!$con) {
    die("Database Connection Failed");
}
$data = json_decode(file_get_contents("php://input"), true);

if ($data) {

    $distance = $data["Distance"];
    $insert = mysqli_query($con,"INSERT INTO motion_data (motion_detected)VALUES ('$distance')");
  if ($insert) {
        echo "Data inserted successfully";
    }
    else {
        echo "Failed to insert data";
    }

}
else {
    echo "No data received";
}

?>