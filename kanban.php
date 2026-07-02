<?php

session_start();

include("config/db.php");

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

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
Kanban Board | TeamIt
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
    color:#38bdf8;
    margin-bottom:15px;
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
    display:flex;
    align-items:center;
    gap:12px;
    transition:0.3s;
}

.nav-links a:hover,
.nav-links a.active{
    background:linear-gradient(
        135deg,
        #0ea5e9,
        #2563eb
    );
    color:white;
}

/*
|--------------------------------------------------------------------------
| MAIN
|--------------------------------------------------------------------------
*/

.main-content{
    margin-left:280px;
    width:calc(100% - 280px);
    padding:40px;
}

.page-header{
    margin-bottom:35px;
}

.page-header h1{
    font-size:40px;
    margin-bottom:10px;
}

.page-header p{
    color:#94a3b8;
}

/*
|--------------------------------------------------------------------------
| BOARD
|--------------------------------------------------------------------------
*/

.board{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:25px;
}

.column{
    background:
<?php echo $userTheme == 'dark'
? 'rgba(255,255,255,0.05)'
: 'white'; ?>;
    border:1px solid rgba(255,255,255,0.08);
    border-radius:28px;
    padding:22px;
    min-height:700px;
}

.column-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.column-title{
    font-size:20px;
    font-weight:600;
}

.task-count{
    background:
<?php echo $userTheme == 'dark'
? 'rgba(255,255,255,0.05)'
: 'white'; ?>;
    padding:6px 12px;
    border-radius:20px;
    font-size:13px;
}

/*
|--------------------------------------------------------------------------
| TASK CARD
|--------------------------------------------------------------------------
*/

.task-card{
    background:#111827;
    border-radius:22px;
    padding:20px;
    margin-bottom:18px;
    transition:0.3s;
    border:1px solid rgba(255,255,255,0.06);
}

.task-card:hover{
    transform:translateY(-4px);
}

.task-card h3{
    margin-bottom:12px;
    font-size:18px;
}

.task-card p{
    color:#cbd5e1;
    font-size:14px;
    margin-bottom:18px;
    line-height:1.6;
}

.task-meta{
    font-size:13px;
    color:
<?php echo $userTheme == 'dark'
? '#94a3b8'
: '#475569'; ?>;
    margin-bottom:15px;
}

.task-footer{
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.priority{
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
}

.low{
    background:rgba(34,197,94,0.15);
    color:#4ade80;
}

.medium{
    background:rgba(245,158,11,0.15);
    color:#fbbf24;
}

.high{
    background:rgba(239,68,68,0.15);
    color:#f87171;
}

.move-btn{
    background:linear-gradient(
        135deg,
        #0ea5e9,
        #2563eb
    );
    color:white;
    border:none;
    padding:10px 14px;
    border-radius:12px;
    cursor:pointer;
    text-decoration:none;
    font-size:13px;
}

/*
|--------------------------------------------------------------------------
| COLUMN COLORS
|--------------------------------------------------------------------------
*/

.pending-border{
    border-top:5px solid #f59e0b;
}

.progress-border{
    border-top:5px solid #3b82f6;
}

.review-border{
    border-top:5px solid #a855f7;
}

.completed-border{
    border-top:5px solid #22c55e;
}

/*
|--------------------------------------------------------------------------
| RESPONSIVE
|--------------------------------------------------------------------------
*/

@media(max-width:1400px){

    .board{
        grid-template-columns:repeat(2,1fr);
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

    .board{
        grid-template-columns:1fr;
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

        <a href="projects.php">
            <i class="fa-solid fa-folder-open"></i>
            <span>Projects</span>
        </a>

        <a href="tasks.php">
            <i class="fa-solid fa-list-check"></i>
            <span>Tasks</span>
        </a>

        <a href="kanban.php" class="active">
            <i class="fa-solid fa-table-columns"></i>
            <span>Kanban</span>
        </a>

        <a href="analytics.php">
    <i class="fa-solid fa-chart-pie"></i>
    <span>Analytics</span>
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

    <div class="page-header">

        <h1>
            Kanban Board
        </h1>

        <p>
            Visualize and manage project workflows efficiently.
        </p>

    </div>

    <div class="board">

        <!-- PENDING -->

        <div class="column pending-border">

            <div class="column-header">

                <div class="column-title">
                    Pending
                </div>

                <?php

                $pendingCount = $conn->query("
                    SELECT COUNT(*) as total
                    FROM tasks t
                    JOIN project_members pm
                    ON t.project_id = pm.project_id
                    WHERE pm.user_id='$user_id'
                    AND t.status='Pending'
                ")->fetch_assoc()['total'];

                ?>

                <div class="task-count">
                    <?php echo $pendingCount; ?>
                </div>

            </div>

            <?php

            $pendingTasks = $conn->query("
                SELECT t.*, p.title as project_name
                FROM tasks t
                JOIN projects p
                ON t.project_id = p.project_id
                JOIN project_members pm
                ON t.project_id = pm.project_id
                WHERE pm.user_id='$user_id'
                AND t.status='Pending'
                ORDER BY t.deadline ASC
            ");

            while($task = $pendingTasks->fetch_assoc()){

            ?>

            <div class="task-card">

                <h3>
                    <?php echo $task['title']; ?>
                </h3>

                <p>
                    <?php echo $task['description']; ?>
                </p>

                <div class="task-meta">

                    Project:
                    <?php echo $task['project_name']; ?>

                    <br><br>

                    Deadline:
                    <?php echo $task['deadline']; ?>

                </div>

                <div class="task-footer">

                    <div class="priority medium">
                        Pending
                    </div>

                </div>

            </div>

            <?php } ?>

        </div>

        <!-- IN PROGRESS -->

        <div class="column progress-border">

            <div class="column-header">

                <div class="column-title">
                    In Progress
                </div>

                <?php

                $progressCount = $conn->query("
                    SELECT COUNT(*) as total
                    FROM tasks t
                    JOIN project_members pm
                    ON t.project_id = pm.project_id
                    WHERE pm.user_id='$user_id'
                    AND t.status='In Progress'
                ")->fetch_assoc()['total'];

                ?>

                <div class="task-count">
                    <?php echo $progressCount; ?>
                </div>

            </div>

            <?php

            $progressTasks = $conn->query("
                SELECT t.*, p.title as project_name
                FROM tasks t
                JOIN projects p
                ON t.project_id = p.project_id
                JOIN project_members pm
                ON t.project_id = pm.project_id
                WHERE pm.user_id='$user_id'
                AND t.status='In Progress'
                ORDER BY t.deadline ASC
            ");

            while($task = $progressTasks->fetch_assoc()){

            ?>

            <div class="task-card">

                <h3>
                    <?php echo $task['title']; ?>
                </h3>

                <p>
                    <?php echo $task['description']; ?>
                </p>

                <div class="task-meta">

                    Project:
                    <?php echo $task['project_name']; ?>

                    <br><br>

                    Deadline:
                    <?php echo $task['deadline']; ?>

                </div>

                <div class="task-footer">

                    <div class="priority low">
                        In Progress
                    </div>

                </div>

            </div>

            <?php } ?>

        </div>

        <!-- REVIEW -->

        <div class="column review-border">

            <div class="column-header">

                <div class="column-title">
                    Review
                </div>

                <?php

                $reviewCount = $conn->query("
                    SELECT COUNT(*) as total
                    FROM tasks t
                    JOIN project_members pm
                    ON t.project_id = pm.project_id
                    WHERE pm.user_id='$user_id'
                    AND t.status='Review'
                ")->fetch_assoc()['total'];

                ?>

                <div class="task-count">
                    <?php echo $reviewCount; ?>
                </div>

            </div>

            <?php

            $reviewTasks = $conn->query("
                SELECT t.*, p.title as project_name
                FROM tasks t
                JOIN projects p
                ON t.project_id = p.project_id
                JOIN project_members pm
                ON t.project_id = pm.project_id
                WHERE pm.user_id='$user_id'
                AND t.status='Review'
                ORDER BY t.deadline ASC
            ");

            while($task = $reviewTasks->fetch_assoc()){

            ?>

            <div class="task-card">

                <h3>
                    <?php echo $task['title']; ?>
                </h3>

                <p>
                    <?php echo $task['description']; ?>
                </p>

                <div class="task-meta">

                    Project:
                    <?php echo $task['project_name']; ?>

                    <br><br>

                    Deadline:
                    <?php echo $task['deadline']; ?>

                </div>

                <div class="task-footer">

                    <div class="priority medium">
                        Review
                    </div>

                </div>

            </div>

            <?php } ?>

        </div>

        <!-- COMPLETED -->

        <div class="column completed-border">

            <div class="column-header">

                <div class="column-title">
                    Completed
                </div>

                <?php

                $completedCount = $conn->query("
                    SELECT COUNT(*) as total
                    FROM tasks t
                    JOIN project_members pm
                    ON t.project_id = pm.project_id
                    WHERE pm.user_id='$user_id'
                    AND t.status='Completed'
                ")->fetch_assoc()['total'];

                ?>

                <div class="task-count">
                    <?php echo $completedCount; ?>
                </div>

            </div>

            <?php

            $completedTasks = $conn->query("
                SELECT t.*, p.title as project_name
                FROM tasks t
                JOIN projects p
                ON t.project_id = p.project_id
                JOIN project_members pm
                ON t.project_id = pm.project_id
                WHERE pm.user_id='$user_id'
                AND t.status='Completed'
                ORDER BY t.deadline ASC
            ");

            while($task = $completedTasks->fetch_assoc()){

            ?>

            <div class="task-card">

                <h3>
                    <?php echo $task['title']; ?>
                </h3>

                <p>
                    <?php echo $task['description']; ?>
                </p>

                <div class="task-meta">

                    Project:
                    <?php echo $task['project_name']; ?>

                    <br><br>

                    Deadline:
                    <?php echo $task['deadline']; ?>

                </div>

                <div class="task-footer">

                    <div class="priority low">
                        Completed
                    </div>

                </div>

            </div>

            <?php } ?>

        </div>

    </div>

</div>

</body>
</html>