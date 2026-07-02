<?php

session_start();
include("config/db.php");

$user_id = $_SESSION['user_id'];

$events = [];

$tasks = $conn->query("

SELECT
t.*,
p.title AS project_title

FROM tasks t

JOIN projects p
ON t.project_id=p.project_id

JOIN project_members pm
ON pm.project_id=p.project_id

WHERE pm.user_id='$user_id'

");

while($task = $tasks->fetch_assoc()){

    if($task['status']=="Completed"){

        $color="#22c55e";

    }
    elseif(
        strtotime($task['deadline']) < time()
    ){

        $color="#ef4444";

    }
    else{

        $color="#3b82f6";

    }

    $events[] = [

        "title" =>
        $task['title'],

        "start" =>
        $task['deadline'],

        "color" =>
        $color

    ];

}

header('Content-Type: application/json');

echo json_encode($events);