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
} else {
    // Automatically ensure the database schema matches the expected columns
    $res = mysqli_query($db, "SHOW COLUMNS FROM `regular_discipline` LIKE 'unlocked_at'");
    if ($res && mysqli_num_rows($res) === 0) {
        mysqli_query($db, "ALTER TABLE `regular_discipline` ADD COLUMN `unlocked_at` DATETIME NULL DEFAULT NULL AFTER `close_date`");
    }
    
    $res = mysqli_query($db, "SHOW COLUMNS FROM `regular_discipline` LIKE 'previous_status'");
    if ($res && mysqli_num_rows($res) === 0) {
        mysqli_query($db, "ALTER TABLE `regular_discipline` ADD COLUMN `previous_status` VARCHAR(50) NULL DEFAULT NULL AFTER `unlocked_at`");
    }
    
    $res = mysqli_query($db, "SHOW COLUMNS FROM `regular_discipline` LIKE 'feedback'");
    if ($res && mysqli_num_rows($res) === 0) {
        mysqli_query($db, "ALTER TABLE `regular_discipline` ADD COLUMN `feedback` TEXT NULL DEFAULT NULL AFTER `previous_status`");
    }
    
    $res = mysqli_query($db, "SHOW COLUMNS FROM `regular_discipline` LIKE 'rejection_feedback'");
    if ($res && mysqli_num_rows($res) === 0) {
        mysqli_query($db, "ALTER TABLE `regular_discipline` ADD COLUMN `rejection_feedback` TEXT NULL DEFAULT NULL AFTER `feedback`");
    }

    // Expand status enum to support Locked/rejected values used by unlock workflow
    $res = mysqli_query($db, "SHOW COLUMNS FROM `regular_discipline` LIKE 'status'");
    if ($res) {
        $col = mysqli_fetch_assoc($res);
        if ($col && strpos($col['Type'], 'Locked') === false) {
            mysqli_query($db, "ALTER TABLE `regular_discipline` MODIFY COLUMN `status` VARCHAR(20) DEFAULT 'Pending'");
        }
    }
}
?>