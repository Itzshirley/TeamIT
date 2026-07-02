<?php

function createNotification($conn, $user_id, $message, $link = null){

    $message = mysqli_real_escape_string($conn, $message);
    $link = mysqli_real_escape_string($conn, $link);

    $conn->query("
        INSERT INTO notifications(user_id, message, link)
        VALUES('$user_id', '$message', '$link')
    ");
}
?>