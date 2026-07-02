<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include("config/db.php");

include("includes/activity_logger.php");

include("notification_helper.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/*
|--------------------------------------------------------------------------
| GET USER THEME
|--------------------------------------------------------------------------
*/

$userTheme = $conn->query("
    SELECT theme
    FROM users
    WHERE user_id='$user_id'
")->fetch_assoc()['theme'];

$project_id = $_GET['id'] ?? 0;

if(!$project_id){
    die("Project not found.");
}

/*
|--------------------------------------------------------------------------
| CHECK USER ROLE
|--------------------------------------------------------------------------
*/

$roleQuery = $conn->query("
    SELECT role FROM project_members
    WHERE project_id='$project_id'
    AND user_id='$user_id'
");

if($roleQuery->num_rows == 0){
    die("You are not a member of this project.");
}

$role = $roleQuery->fetch_assoc()['role'];

/*
|--------------------------------------------------------------------------
| GET PROJECT INFO
|--------------------------------------------------------------------------
*/

$project = $conn->query("
    SELECT *
    FROM projects
    WHERE project_id='$project_id'
")->fetch_assoc();

/*
|--------------------------------------------------------------------------
| ADD MEMBER
|--------------------------------------------------------------------------
*/

if(isset($_POST['add_member']) && $role == "Leader"){

    $member_id = $_POST['member_id'];

    if(!empty($member_id)){

        $check = $conn->query("
            SELECT *
            FROM project_members
            WHERE project_id='$project_id'
            AND user_id='$member_id'
        ");

        if($check->num_rows == 0){

            $conn->query("
                INSERT INTO project_members(
                    project_id,
                    user_id,
                    role
                )
                VALUES(
                    '$project_id',
                    '$member_id',
                    'Member'
                )
            ");

            logActivity(

    $conn,

    $user_id,

    "Added a member to project"

);

            createNotification(
                $conn,
                $member_id,
                "You were added to a project.",
                "project.php?id=".$project_id
            );

            echo "<script>alert('Member Added Successfully');</script>";

        } else {

            echo "<script>alert('User already a member');</script>";

        }
    }
}

/*
|--------------------------------------------------------------------------
| PROMOTE MEMBER
|--------------------------------------------------------------------------
*/

if(isset($_GET['promote']) && $role == "Leader"){

    $promote_id = $_GET['promote'];

    $conn->query("
        UPDATE project_members
        SET role='Leader'
        WHERE project_id='$project_id'
        AND user_id='$promote_id'
    ");

    logActivity(

    $conn,

    $user_id,

    "Promoted a member to Leader"

);

}

/*
|--------------------------------------------------------------------------
| ASSIGN TASK
|--------------------------------------------------------------------------
*/

if(isset($_POST['assign_task']) && $role == "Leader"){

    $title = mysqli_real_escape_string(
        $conn,
        $_POST['title']
    );

    $desc = mysqli_real_escape_string(
        $conn,
        $_POST['description']
    );

    $assigned = $_POST['assigned_to'];
    $deadline = $_POST['deadline'];
    $status = $_POST['status'];

    $taskInsert = $conn->query("
        INSERT INTO tasks(
            project_id,
            assigned_to,
            title,
            description,
            deadline,
            status
        )
        VALUES(
            '$project_id',
            '$assigned',
            '$title',
            '$desc',
            '$deadline',
            '$status'
        )
    ");

    logActivity(

    $conn,

    $user_id,

    "Assigned task: ".$title

);

    if($taskInsert){

        createNotification(
            $conn,
            $assigned,
            "A new task has been assigned to you.",
            "project.php?id=".$project_id
        );
    }
}

/*
|--------------------------------------------------------------------------
| UPDATE TASK STATUS
|--------------------------------------------------------------------------
*/

if(isset($_GET['complete'])){

    $task_id = $_GET['complete'];

    $completeTask = $conn->query("
        UPDATE tasks
        SET status='Completed'
        WHERE task_id='$task_id'
        AND assigned_to='$user_id'
    ");

    logActivity(

    $conn,

    $user_id,

    "Completed task #".$task_id

);

    if($completeTask){

        createNotification(
            $conn,
            $user_id,
            "You completed a task successfully.",
            "tasks.php"
        );
    }
}

/*
|--------------------------------------------------------------------------
| SEND MESSAGE
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| SEND MESSAGE + CREATE NOTIFICATIONS
|--------------------------------------------------------------------------
*/

if(isset($_POST['send_message'])){

    $content =
    mysqli_real_escape_string(
        $conn,
        $_POST['content']
    );

    /*
    |--------------------------------------------------------------------------
    | INSERT MESSAGE
    |--------------------------------------------------------------------------
    */

    $conn->query("
        INSERT INTO messages(
            project_id,
            sender_id,
            content
        )
        VALUES(
            '$project_id',
            '$user_id',
            '$content'
        )
    ");

    logActivity(

    $conn,

    $user_id,

    "Sent a project message"

);

    /*
    |--------------------------------------------------------------------------
    | GET PROJECT MEMBERS
    |--------------------------------------------------------------------------
    */

    $members = $conn->query("
        SELECT user_id
        FROM project_members
        WHERE project_id='$project_id'
        AND user_id != '$user_id'
    ");

    /*
    |--------------------------------------------------------------------------
    | CREATE NOTIFICATIONS
    |--------------------------------------------------------------------------
    */

    while($member = $members->fetch_assoc()){

        $receiver_id =
        $member['user_id'];

        $message =
        $_SESSION['name']
        .
        " sent a message in "
        .
        $project['title'];

        $conn->query("
            INSERT INTO notifications(
                user_id,
                message
            )
            VALUES(
                '$receiver_id',
                '$message'
            )
        ");

    }

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
<?php echo $project['title']; ?> | TeamIt
</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Poppins',sans-serif;
    background:
<?php echo $userTheme == 'dark'
? '#0f172a'
: '#f1f5f9'; ?>;

color:
<?php echo $userTheme == 'dark'
? 'white'
: '#0f172a'; ?>;
    display:flex;
}

/*
|--------------------------------------------------------------------------
| SIDEBAR
|--------------------------------------------------------------------------
*/

.sidebar{
    width:280px;
    background:
<?php echo $userTheme == 'dark'
? 'rgba(15,23,42,0.97)'
: 'white'; ?>;
    border-right:1px solid rgba(255,255,255,0.08);
    padding:30px 20px;
    position:fixed;
    height:100vh;
    overflow-y:auto;
    overflow-x:hidden;
}
.sidebar::-webkit-scrollbar{
    width:6px;
}

.sidebar::-webkit-scrollbar-thumb{
    background:#334155;
    border-radius:20px;
}

.logo{
    font-size:30px;
    font-weight:700;
    margin-bottom:15px;
    color:#38bdf8;
}

.logo span{
    color:white;
}

.nav-links{
    display:flex;
    flex-direction:column;
    gap:18px;
    margin-top:25px;
}

.nav-links a{
    text-decoration:none;
    color:#cbd5e1;
    padding:16px;
    border-radius:16px;
    transition:0.3s;
    display:flex;
    align-items:center;
    gap:12px;
}

.nav-links a:hover,
.nav-links a.active{
    background:linear-gradient(135deg,#0ea5e9,#2563eb);
    color:white;
}

/*
|--------------------------------------------------------------------------
| MAIN CONTENT
|--------------------------------------------------------------------------
*/

.main-content{
    margin-left:280px;
    width:calc(100% - 280px);
    padding:40px;
}

/*
|--------------------------------------------------------------------------
| HEADER
|--------------------------------------------------------------------------
*/

.project-header{
    background:linear-gradient(135deg,#0ea5e9,#2563eb);
    border-radius:30px;
    padding:40px;
    margin-bottom:30px;
}

.project-header h1{
    font-size:38px;
    margin-bottom:15px;
}

.project-header p{
    color:#e0f2fe;
    max-width:800px;
}

/*
|--------------------------------------------------------------------------
| GRID
|--------------------------------------------------------------------------
*/

.grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:30px;
}

.card{
    background:
<?php echo $userTheme == 'dark'
? 'rgba(255,255,255,0.05)'
: 'white'; ?>;
    border:1px solid rgba(255,255,255,0.08);
    border-radius:28px;
    padding:30px;
    margin-bottom:30px;
}

.card h2{
    margin-bottom:25px;
}

/*
|--------------------------------------------------------------------------
| FORMS
|--------------------------------------------------------------------------
*/

.form-group{
    margin-bottom:20px;
}

.form-control{
    width:100%;
    padding:15px;
    border:none;
    border-radius:16px;
    background:
<?php echo $userTheme == 'dark'
? 'rgba(255,255,255,0.05)'
: 'white'; ?>;
    color:white;
    outline:none;
}

textarea.form-control{
    min-height:120px;
    resize:vertical;
}

.btn{
    background:linear-gradient(135deg,#0ea5e9,#2563eb);
    border:none;
    padding:15px 25px;
    border-radius:16px;
    color:white;
    cursor:pointer;
    font-weight:600;
    transition:0.3s;
    display:inline-block;
    text-decoration:none;
}

.btn:hover{
    transform:translateY(-2px);
}

/*
|--------------------------------------------------------------------------
| MEMBERS
|--------------------------------------------------------------------------
*/

.member{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px;
    background:rgba(255,255,255,0.04);
    border-radius:16px;
    margin-bottom:12px;
}

.member-role{
    color:#38bdf8;
    font-size:14px;
}

/*
|--------------------------------------------------------------------------
| TASKS
|--------------------------------------------------------------------------
*/

.task{
    background:rgba(255,255,255,0.04);
    border-radius:20px;
    padding:20px;
    margin-bottom:18px;
}

.task-top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:12px;
}

.status{
    padding:8px 14px;
    border-radius:30px;
    font-size:12px;
    font-weight:600;
}

.pending{
    background:rgba(245,158,11,0.15);
    color:#fbbf24;
}

.progress{
    background:rgba(59,130,246,0.15);
    color:#60a5fa;
}

.review{
    background:rgba(168,85,247,0.15);
    color:#c084fc;
}

.completed{
    background:rgba(34,197,94,0.15);
    color:#4ade80;
}

/*
|--------------------------------------------------------------------------
| PROGRESS BAR
|--------------------------------------------------------------------------
*/

.progress-bar{
    width:100%;
    height:10px;
    background:
<?php echo $userTheme == 'dark'
? 'rgba(255,255,255,0.05)'
: 'white'; ?>;
    border-radius:20px;
    overflow:hidden;
    margin:15px 0;
}

.progress-fill{
    height:100%;
    border-radius:20px;
    background:linear-gradient(
        135deg,
        #0ea5e9,
        #2563eb
    );
}

/*
|--------------------------------------------------------------------------
| CHAT
|--------------------------------------------------------------------------
*/

.message{
    padding:15px;
    border-bottom:1px solid rgba(255,255,255,0.06);
}

.message-user{
    color:#38bdf8;
    font-weight:600;
    margin-bottom:5px;
}

.promote-btn{
    color:#38bdf8;
    text-decoration:none;
    font-size:14px;
}

/*
|--------------------------------------------------------------------------
| RESPONSIVE
|--------------------------------------------------------------------------
*/

@media(max-width:1000px){

    .grid{
        grid-template-columns:1fr;
    }

}

@media(max-width:850px){

    .sidebar{
        width:90px;
        padding:20px 10px;
    }

    .logo span{
        display:none;
    }

    .nav-links a span{
        display:none;
    }

    .main-content{
        margin-left:90px;
        width:calc(100% - 90px);
        padding:20px;
    }

}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <div class="logo">
        Team<span>It</span>
    </div>

    <?php include("navbar.php"); ?>

    <div class="nav-links">

        <a href="dashboard.php">
            <i class="fa-solid fa-table-columns"></i>
            <span>Dashboard</span>
        </a>

        <a href="projects.php" class="active">
            <i class="fa-solid fa-folder-open"></i>
            <span>Projects</span>
        </a>

        <a href="tasks.php">
            <i class="fa-solid fa-list-check"></i>
            <span>Tasks</span>
        </a>

        <a href="kanban.php">
    <i class="fa-solid fa-table-columns"></i>
    <span>Kanban</span>
</a>

<a href="analytics.php">
    <i class="fa-solid fa-chart-pie"></i>
    <span>Analytics</span>
</a>
        <a href="create_project.php">
            <i class="fa-solid fa-plus"></i>
            <span>Create Project</span>
        </a>

        <a href="calendar.php">
    <i class="fa-solid fa-calendar-days"></i>
    <span>Calendar</span>
</a>

        <a href="profile.php">
            <i class="fa-solid fa-user"></i>
            <span>Profile</span>
        </a>

        <a href="logout.php">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span>Logout</span>
        </a>

    </div>

</div>

<!-- MAIN -->

<div class="main-content">

    <!-- HEADER -->

    <div class="project-header">

        <h1>
            <?php echo $project['title']; ?>
        </h1>

        <p>
            <?php echo $project['description']; ?>
        </p>

    </div>

    <div class="grid">

        <!-- LEFT -->

        <div>

            <!-- MEMBERS -->

            <div class="card">

                <h2>
                    Team Members
                </h2>

                <?php

                $members = $conn->query("
                    SELECT u.*, pm.role
                    FROM users u
                    JOIN project_members pm
                    ON u.user_id = pm.user_id
                    WHERE pm.project_id='$project_id'
                ");

                while($m = $members->fetch_assoc()){

                    echo "<div class='member'>";

                    echo "<div>";
                    echo "<strong>".$m['name']."</strong><br>";
                    echo "<span class='member-role'>".$m['role']."</span>";
                    echo "</div>";

                    if($role == "Leader" &&
                       $m['role'] == "Member"){

                        echo "
                        <a class='promote-btn'
                        href='?id=$project_id&promote=".$m['user_id']."'>
                        Promote
                        </a>";
                    }

                    echo "</div>";
                }

                ?>

                <?php if($role == "Leader"): ?>

                <hr style="margin:25px 0;border-color:rgba(255,255,255,0.08);">

                <form method="POST">

                    <div class="form-group">

                        <select name="member_id"
                        class="form-control"
                        required>

                            <option value="">
                                Select User
                            </option>

                            <?php

                            $availableUsers = $conn->query("
                                SELECT *
                                FROM users
                                WHERE user_id NOT IN (
                                    SELECT user_id
                                    FROM project_members
                                    WHERE project_id='$project_id'
                                )
                            ");

                            while($u = $availableUsers->fetch_assoc()){

                                echo "
                                <option value='".$u['user_id']."'>
                                ".$u['name']."
                                </option>";

                            }

                            ?>

                        </select>

                    </div>

                    <button type="submit"
                    name="add_member"
                    class="btn">

                        Add Member

                    </button>

                </form>

                <?php endif; ?>

            </div>

            <!-- TASKS -->

            <div class="card">

                <h2>
                    Project Tasks
                </h2>

                <?php if($role == "Leader"): ?>

                <form method="POST">

                    <div class="form-group">

                        <input type="text"
                        name="title"
                        class="form-control"
                        placeholder="Task Title"
                        required>

                    </div>

                    <div class="form-group">

                        <textarea name="description"
                        class="form-control"
                        placeholder="Task Description"></textarea>

                    </div>

                    <div class="form-group">

                        <input type="date"
                        name="deadline"
                        class="form-control"
                        required>

                    </div>

                    <div class="form-group">

                        <select name="status"
                        class="form-control">

                            <option value="Pending">
                                Pending
                            </option>

                            <option value="In Progress">
                                In Progress
                            </option>

                            <option value="Review">
                                Review
                            </option>

                            <option value="Completed">
                                Completed
                            </option>

                        </select>

                    </div>

                    <div class="form-group">

                        <select name="assigned_to"
                        class="form-control"
                        required>

                            <?php

                            $membersList = $conn->query("
                                SELECT u.*
                                FROM users u
                                JOIN project_members pm
                                ON u.user_id = pm.user_id
                                WHERE pm.project_id='$project_id'
                            ");

                            while($m = $membersList->fetch_assoc()){

                                echo "
                                <option value='".$m['user_id']."'>
                                ".$m['name']."
                                </option>";

                            }

                            ?>

                        </select>

                    </div>

                    <button name="assign_task"
                    class="btn">

                        Assign Task

                    </button>

                </form>

                <hr style="margin:30px 0;border-color:rgba(255,255,255,0.08);">

                <?php endif; ?>

                <?php

                if($role == "Leader"){

                    $tasks = $conn->query("
                        SELECT t.*, u.name
                        FROM tasks t
                        JOIN users u
                        ON t.assigned_to = u.user_id
                        WHERE t.project_id='$project_id'
                        ORDER BY t.deadline ASC
                    ");

                } else {

                    $tasks = $conn->query("
                        SELECT t.*, u.name
                        FROM tasks t
                        JOIN users u
                        ON t.assigned_to = u.user_id
                        WHERE t.project_id='$project_id'
                        AND t.assigned_to='$user_id'
                        ORDER BY t.deadline ASC
                    ");

                }

                while($t = $tasks->fetch_assoc()){

                    if($t['status'] == "Pending"){

                        $statusClass = "pending";
                        $progress = 25;

                    } elseif($t['status'] == "In Progress"){

                        $statusClass = "progress";
                        $progress = 50;

                    } elseif($t['status'] == "Review"){

                        $statusClass = "review";
                        $progress = 75;

                    } else {

                        $statusClass = "completed";
                        $progress = 100;
                    }

                    echo "<div class='task'>";

                    echo "<div class='task-top'>";

                    echo "<strong>".$t['title']."</strong>";

                    echo "
                    <div class='status ".$statusClass."'>
                    ".$t['status']."
                    </div>";

                    echo "</div>";

                    echo "<p>".$t['description']."</p>";

                    echo "

                    <div class='progress-bar'>

                        <div class='progress-fill'
                        style='width:".$progress."%'>
                        </div>

                    </div>

                    ";

                    echo "<small>";
                    echo "Assigned to: ".$t['name']."<br>";
                    echo "Deadline: ".$t['deadline'];
                    echo "</small><br><br>";

                    if($role != "Leader" &&
                       $t['status'] != "Completed"){

                        echo "
                        <a class='btn'
                        href='?id=$project_id&complete=".$t['task_id']."'>
                        Mark Completed
                        </a>";
                    }

                    echo "</div>";
                }

                ?>

            </div>

        </div>

        <!-- RIGHT -->

        <div>

        <!-- ===================== -->
<!-- FILE UPLOAD SECTION -->
<!-- ===================== -->

<hr>

<h3>
    Project Files
</h3>

<?php

/*
|--------------------------------------------------------------------------
| FILE UPLOAD
|--------------------------------------------------------------------------
*/

if(isset($_POST['upload_file'])){

    if(isset($_FILES['project_file'])
    && $_FILES['project_file']['error'] == 0){

        $allowed = [

            'pdf',
            'doc',
            'docx',
            'ppt',
            'pptx',
            'xls',
            'xlsx',
            'jpg',
            'jpeg',
            'png',
            'zip'
        ];

        $fileName =
        $_FILES['project_file']['name'];

        $tmpName =
        $_FILES['project_file']['tmp_name'];

        $extension =
        strtolower(pathinfo(
            $fileName,
            PATHINFO_EXTENSION
        ));

        if(in_array($extension,$allowed)){

            $newName =
            time() . "_" .
            rand(1000,9999) . "_" .
            $fileName;

            $destination =
            "uploads/" . $newName;

            if(move_uploaded_file(
                $tmpName,
                $destination
            )){

                $conn->query("
                    INSERT INTO files(
                        project_id,
                        uploaded_by,
                        file_name,
                        original_name
                    )
                    VALUES(
                        '$project_id',
                        '$user_id',
                        '$newName',
                        '$fileName'
                    )
                ");

                echo "
                <div style='
                    background:rgba(34,197,94,0.15);
                    color:#4ade80;
                    padding:14px;
                    border-radius:12px;
                    margin:15px 0;
                '>
                    File uploaded successfully.
                </div>
                ";

            }

        }else{

            echo "
            <div style='
                background:rgba(239,68,68,0.15);
                color:#f87171;
                padding:14px;
                border-radius:12px;
                margin:15px 0;
            '>
                Invalid file type.
            </div>
            ";

        }

    }

}

?>

<!-- FILE UPLOAD FORM -->

<form method="POST"
enctype="multipart/form-data"
style="
margin-top:20px;
margin-bottom:30px;
">

    <input type="file"
    name="project_file"
    required
    style="
    padding:12px;
    background:rgba(255,255,255,0.05);
    border-radius:12px;
    color:white;
    width:100%;
    margin-bottom:15px;
    ">

    <button type="submit"
    name="upload_file"
    style="
    background:linear-gradient(
        135deg,
        #0ea5e9,
        #2563eb
    );
    color:white;
    border:none;
    padding:14px 22px;
    border-radius:12px;
    cursor:pointer;
    ">
        Upload File
    </button>

</form>

<!-- FILE LIST -->

<?php

$files = $conn->query("
    SELECT f.*, u.name
    FROM files f
    JOIN users u
    ON f.uploaded_by = u.user_id
    WHERE f.project_id='$project_id'
    ORDER BY f.uploaded_at DESC
");

if($files->num_rows > 0){

    while($file = $files->fetch_assoc()){

        echo "

        <div style='
            background:rgba(255,255,255,0.04);
            border:1px solid rgba(255,255,255,0.08);
            padding:18px;
            border-radius:18px;
            margin-bottom:15px;
        '>

            <div style='
                display:flex;
                justify-content:space-between;
                align-items:center;
                flex-wrap:wrap;
                gap:15px;
            '>

                <div>

                    <div style='
                        font-weight:600;
                        margin-bottom:6px;
                    '>

                        ".$file['original_name']."

                    </div>

                    <div style='
                        color:#94a3b8;
                        font-size:14px;
                    '>

                        Uploaded by
                        ".$file['name']."

                    </div>

                </div>

                <a href='uploads/".$file['file_name']."'
                target='_blank'
                style='
                background:#2563eb;
                color:white;
                text-decoration:none;
                padding:12px 18px;
                border-radius:12px;
                '>

                    Download

                </a>

            </div>

        </div>

        ";

    }

}else{

    echo "
    <p style='color:#94a3b8'>
        No files uploaded yet.
    </p>
    ";

}

?>
            <!-- CHAT -->

            <!-- ===================== -->
<!-- REAL-TIME CHAT -->
<!-- ===================== -->

<hr>

<h3 style="
margin-bottom:20px;
">
    Team Chat
</h3>

<style>

.chat-container{

    background:rgba(255,255,255,0.04);

    border:1px solid rgba(255,255,255,0.08);

    border-radius:25px;

    overflow:hidden;

    margin-top:20px;
}

.chat-messages{

    height:500px;

    overflow-y:auto;

    padding:25px;

    display:flex;

    flex-direction:column;

    gap:18px;
}

.message-bubble{

    max-width:70%;

    padding:16px;

    border-radius:20px;

    animation:fadeIn 0.3s ease;
}

.mine{

    align-self:flex-end;

    background:linear-gradient(
        135deg,
        #0ea5e9,
        #2563eb
    );

    color:white;

    border-bottom-right-radius:5px;
}

.other{

    align-self:flex-start;

    background:#1e293b;

    color:white;

    border-bottom-left-radius:5px;
}

.message-user{

    font-size:13px;

    font-weight:600;

    margin-bottom:6px;

    opacity:0.8;
}

.message-text{

    line-height:1.6;
}

.message-time{

    font-size:11px;

    margin-top:8px;

    opacity:0.7;
}

.chat-form{

    display:flex;

    gap:15px;

    padding:20px;

    border-top:1px solid rgba(255,255,255,0.08);

    background:rgba(255,255,255,0.02);
}

.chat-input{

    flex:1;

    background:rgba(255,255,255,0.05);

    border:none;

    outline:none;

    padding:16px;

    border-radius:16px;

    color:white;

    font-size:15px;
}

.send-btn{

    background:linear-gradient(
        135deg,
        #0ea5e9,
        #2563eb
    );

    border:none;

    color:white;

    padding:0 24px;

    border-radius:16px;

    cursor:pointer;

    font-weight:600;
}

@keyframes fadeIn{

    from{
        opacity:0;
        transform:translateY(10px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }

}

</style>

<div class="chat-container">

    <!-- CHAT MESSAGES -->

    <div class="chat-messages"
    id="chatMessages">

    </div>

    <!-- CHAT FORM -->

    <form method="POST"
    class="chat-form">

        <input type="text"
        name="content"
        class="chat-input"
        placeholder="Type your message..."
        required>

        <button type="submit"
        name="send_message"
        class="send-btn">

            Send

        </button>

    </form>

</div>

<script>

/*
|--------------------------------------------------------------------------
| LOAD CHAT MESSAGES
|--------------------------------------------------------------------------
*/

function loadMessages(){

    fetch(
        'fetch_messages.php?project_id=<?php echo $project_id; ?>'
    )

    .then(response => response.text())

    .then(data => {

        const chatBox =
        document.getElementById(
            'chatMessages'
        );

        chatBox.innerHTML = data;

        chatBox.scrollTop =
        chatBox.scrollHeight;

    });

}

/*
|--------------------------------------------------------------------------
| AUTO REFRESH
|--------------------------------------------------------------------------
*/

setInterval(loadMessages,2000);

/*
|--------------------------------------------------------------------------
| INITIAL LOAD
|--------------------------------------------------------------------------
*/

loadMessages();

</script>
</body>
</html>