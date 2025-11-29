<?php

$db_server = "localhost";
$db_user = "root";
$db_password = "";
$db_name = "student_discipline_db";




try {
    $db = mysqli_connect($db_server, $db_user, $db_password, $db_name);

} catch (Exception) {
    echo "Connection Failed - Exception Occured <br>";
}

if (!$db) {
    echo "Db-Connection Failed !!";
}
?>