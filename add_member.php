<?php
include("config/db.php");

$search = $_POST['search'];
$project_id = $_POST['project_id'];

$result = $conn->query("SELECT * FROM users WHERE name LIKE '%$search%'");

while($row = $result->fetch_assoc()){
    echo $row['name'];
    echo "<a href='?add=".$row['user_id']."&project=".$project_id."'> Add </a>";
}
?>