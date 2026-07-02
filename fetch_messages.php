<?php

session_start();

include("config/db.php");

if(!isset($_SESSION['user_id'])){
    exit();
}

$project_id = $_GET['project_id'] ?? 0;

if(!$project_id){
    exit();
}

$messages = $conn->query("
    SELECT m.*, u.name
    FROM messages m
    JOIN users u
    ON m.sender_id = u.user_id
    WHERE m.project_id='$project_id'
    ORDER BY m.created_at ASC
");

while($msg = $messages->fetch_assoc()){

    $isMine =
    $msg['sender_id']
    ==
    $_SESSION['user_id'];

?>

<div class="
message-bubble
<?php echo $isMine ? 'mine' : 'other'; ?>
">

    <div class="message-user">

        <?php echo $msg['name']; ?>

    </div>

    <div class="message-text">

        <?php echo nl2br(
            htmlspecialchars($msg['content'])
        ); ?>

    </div>

    <div class="message-time">

        <?php echo date(
            "M d, H:i",
            strtotime($msg['created_at'])
        ); ?>

    </div>

</div>

<?php } ?>