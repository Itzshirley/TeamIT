<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user_id'])) {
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

/*
|--------------------------------------------------------------------------
| TASK FILTER
|--------------------------------------------------------------------------
*/

$filter = $_GET['filter'] ?? 'all';

/*
|--------------------------------------------------------------------------
| FETCH TASKS
|--------------------------------------------------------------------------
*/

if ($filter == "mine") {

    $tasks = $conn->query("
        SELECT t.*, p.title as project_title, u.name
        FROM tasks t
        JOIN projects p ON t.project_id = p.project_id
        JOIN users u ON t.assigned_to = u.user_id
        WHERE t.assigned_to='$user_id'
        ORDER BY t.deadline ASC
    ");

} else {

    $tasks = $conn->query("
        SELECT DISTINCT t.*, p.title as project_title, u.name
        FROM tasks t
        JOIN projects p ON t.project_id = p.project_id
        JOIN users u ON t.assigned_to = u.user_id
        JOIN project_members pm ON pm.project_id = p.project_id
        WHERE pm.user_id='$user_id'
        ORDER BY t.deadline ASC
    ");
}

/*
|--------------------------------------------------------------------------
| TASK COUNTS
|--------------------------------------------------------------------------
*/

$total_tasks = $conn->query("
    SELECT COUNT(*) as total
    FROM tasks t
    JOIN project_members pm ON t.project_id = pm.project_id
    WHERE pm.user_id='$user_id'
")->fetch_assoc()['total'];

$completed_tasks = $conn->query("
    SELECT COUNT(*) as total
    FROM tasks
    WHERE assigned_to='$user_id'
    AND status='Completed'
")->fetch_assoc()['total'];

$pending_tasks = $conn->query("
    SELECT COUNT(*) as total
    FROM tasks
    WHERE assigned_to='$user_id'
    AND status='Pending'
")->fetch_assoc()['total'];

$progress_tasks = $conn->query("
    SELECT COUNT(*) as total
    FROM tasks
    WHERE assigned_to='$user_id'
    AND status='In Progress'
")->fetch_assoc()['total'];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tasks | TeamIt</title>

    <!-- GOOGLE FONTS -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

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
            min-height:100vh;
            overflow-x:hidden;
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
            font-size:32px;
            font-weight:700;
            margin-bottom:50px;
            color:#38bdf8;
        }

        .logo span{
            color:white;
        }

        .nav-links{
            display:flex;
            flex-direction:column;
            gap:18px;
        }

        .nav-links a{
            text-decoration:none;
            color:#cbd5e1;
            padding:16px;
            border-radius:16px;
            transition:0.3s ease;
            display:flex;
            align-items:center;
            gap:14px;
            font-size:15px;
            font-weight:500;
        }

        .nav-links a:hover,
        .nav-links a.active{
            background:linear-gradient(135deg,#0ea5e9,#2563eb);
            color:white;
            transform:translateX(5px);
            box-shadow:0 10px 25px rgba(37,99,235,0.25);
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
        | TOPBAR
        |--------------------------------------------------------------------------
        */

        .topbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:35px;
            flex-wrap:wrap;
            gap:20px;
        }

        .topbar h1{
            font-size:34px;
            margin-bottom:8px;
        }

        .topbar p{
           color:
<?php echo $userTheme == 'dark'
? '#94a3b8'
: '#475569'; ?>;
        }

        /*
        |--------------------------------------------------------------------------
        | FILTERS
        |--------------------------------------------------------------------------
        */

        .filter-bar{
            display:flex;
            gap:15px;
            margin-bottom:30px;
            flex-wrap:wrap;
        }

        .filter-btn{
            padding:12px 20px;
            border-radius:14px;
            text-decoration:none;
            color:white;
            font-weight:500;
            background:rgba(255,255,255,0.06);
            border:1px solid rgba(255,255,255,0.08);
            transition:0.3s ease;
        }

        .filter-btn:hover,
        .filter-btn.active{
            background:linear-gradient(135deg,#0ea5e9,#2563eb);
            transform:translateY(-2px);
        }

        /*
        |--------------------------------------------------------------------------
        | STATS
        |--------------------------------------------------------------------------
        */

        .stats-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:22px;
            margin-bottom:40px;
        }

        .stat-card{
            background:
<?php echo $userTheme == 'dark'
? 'rgba(255,255,255,0.05)'
: 'white'; ?>;
            border-radius:22px;
            padding:28px;
            border:1px solid rgba(255,255,255,0.08);
            transition:0.3s ease;
        }

        .stat-card:hover{
            transform:translateY(-5px);
            box-shadow:0 15px 35px rgba(0,0,0,0.3);
        }

        .stat-card i{
            font-size:26px;
            margin-bottom:18px;
            color:#38bdf8;
        }

        .stat-card h2{
            font-size:34px;
            margin-bottom:8px;
        }

        .stat-card p{
            color:
<?php echo $userTheme == 'dark'
? '#94a3b8'
: '#475569'; ?>;
        }

        /*
        |--------------------------------------------------------------------------
        | TASK CARDS
        |--------------------------------------------------------------------------
        */

        .tasks-grid{
            display:grid;
            gap:22px;
        }

        .task-card{
            background:
<?php echo $userTheme == 'dark'
? 'rgba(255,255,255,0.05)'
: 'white'; ?>;
            border:1px solid rgba(255,255,255,0.08);
            border-radius:24px;
            padding:28px;
            transition:0.3s ease;
            backdrop-filter:blur(15px);
        }

        .task-card:hover{
            transform:translateY(-4px);
            box-shadow:0 18px 40px rgba(0,0,0,0.35);
        }

        .task-top{
            display:flex;
            justify-content:space-between;
            align-items:center;
            flex-wrap:wrap;
            gap:15px;
            margin-bottom:20px;
        }

        .task-title{
            font-size:24px;
            font-weight:600;
        }

        .status{
            padding:10px 18px;
            border-radius:30px;
            font-size:13px;
            font-weight:600;
        }

        .completed{
            background:rgba(34,197,94,0.15);
            color:#4ade80;
            border:1px solid rgba(34,197,94,0.3);
        }

        .pending{
            background:rgba(239,68,68,0.15);
            color:#f87171;
            border:1px solid rgba(239,68,68,0.3);
        }

        .progress{
            background:rgba(234,179,8,0.15);
            color:#facc15;
            border:1px solid rgba(234,179,8,0.3);
        }

        .task-info{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
            gap:20px;
            margin-bottom:25px;
        }

        .info-box{
            background:
<?php echo $userTheme == 'dark'
? 'rgba(255,255,255,0.05)'
: 'white'; ?>;
            padding:18px;
            border-radius:16px;
        }

        .info-box small{
            color:#94a3b8;
            display:block;
            margin-bottom:8px;
        }

        .info-box span{
            font-weight:500;
        }

        .task-actions{
            display:flex;
            justify-content:flex-end;
            gap:15px;
            flex-wrap:wrap;
        }

        .action-btn{
            padding:12px 20px;
            border-radius:12px;
            text-decoration:none;
            color:white;
            font-weight:600;
            transition:0.3s ease;
        }

        .complete-btn{
            background:linear-gradient(135deg,#22c55e,#16a34a);
        }

        .project-btn{
            background:linear-gradient(135deg,#0ea5e9,#2563eb);
        }

        .action-btn:hover{
            transform:translateY(-2px);
        }

        /*
        |--------------------------------------------------------------------------
        | EMPTY STATE
        |--------------------------------------------------------------------------
        */

        .empty-state{
            background:
<?php echo $userTheme == 'dark'
? 'rgba(255,255,255,0.05)'
: 'white'; ?>;
            border-radius:24px;
            padding:70px 30px;
            text-align:center;
            border:1px dashed rgba(255,255,255,0.15);
        }

        .empty-state i{
            font-size:60px;
            margin-bottom:20px;
            color:#38bdf8;
        }

        .empty-state h2{
            margin-bottom:10px;
        }

        .empty-state p{
            color:
<?php echo $userTheme == 'dark'
? '#94a3b8'
: '#475569'; ?>;
        }

        /*
        |--------------------------------------------------------------------------
        | MOBILE
        |--------------------------------------------------------------------------
        */

        @media(max-width:900px){

            .sidebar{
                width:90px;
                padding:20px 10px;
            }

            .logo{
                font-size:20px;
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

            .topbar{
                flex-direction:column;
                align-items:flex-start;
            }

            .topbar h1{
                font-size:28px;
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

            <a href="tasks.php" class="active">
                <i class="fa-solid fa-list-check"></i>
                <span>Tasks</span>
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

    <!-- MAIN CONTENT -->

    <div class="main-content">

        <!-- TOPBAR -->

        <div class="topbar">

            <div>
                <h1>Task Management</h1>
                <p>
                    Monitor, organize and manage all project tasks efficiently.
                </p>
            </div>

        </div>

        <!-- FILTERS -->

        <div class="filter-bar">

            <a href="tasks.php?filter=all"
               class="filter-btn <?php echo ($filter == 'all') ? 'active' : ''; ?>">
                <i class="fa-solid fa-layer-group"></i>
                All Tasks
            </a>

            <a href="tasks.php?filter=mine"
               class="filter-btn <?php echo ($filter == 'mine') ? 'active' : ''; ?>">
                <i class="fa-solid fa-user-check"></i>
                My Tasks
            </a>

        </div>

        <!-- STATS -->

        <div class="stats-grid">

            <div class="stat-card">
                <i class="fa-solid fa-list-check"></i>
                <h2><?php echo $total_tasks; ?></h2>
                <p>Total Tasks</p>
            </div>

            <div class="stat-card">
                <i class="fa-solid fa-clock"></i>
                <h2><?php echo $pending_tasks; ?></h2>
                <p>Pending Tasks</p>
            </div>

            <div class="stat-card">
                <i class="fa-solid fa-spinner"></i>
                <h2><?php echo $progress_tasks; ?></h2>
                <p>In Progress</p>
            </div>

            <div class="stat-card">
                <i class="fa-solid fa-circle-check"></i>
                <h2><?php echo $completed_tasks; ?></h2>
                <p>Completed Tasks</p>
            </div>

        </div>

        <!-- TASK LIST -->

        <div class="tasks-grid">

            <?php if($tasks->num_rows > 0): ?>

                <?php while($t = $tasks->fetch_assoc()): ?>

                    <?php

                    $status_class = "pending";

                    if($t['status'] == "Completed"){
                        $status_class = "completed";
                    }

                    if($t['status'] == "In Progress"){
                        $status_class = "progress";
                    }

                    ?>

                    <div class="task-card">

                        <div class="task-top">

                            <div class="task-title">
                                <?php echo htmlspecialchars($t['title']); ?>
                            </div>

                            <div class="status <?php echo $status_class; ?>">
                                <?php echo $t['status']; ?>
                            </div>

                        </div>

                        <div class="task-info">

                            <div class="info-box">
                                <small>Project</small>
                                <span>
                                    <?php echo htmlspecialchars($t['project_title']); ?>
                                </span>
                            </div>

                            <div class="info-box">
                                <small>Assigned To</small>
                                <span>
                                    <?php echo htmlspecialchars($t['name']); ?>
                                </span>
                            </div>

                            <div class="info-box">
                                <small>Deadline</small>
                                <span>
                                    <?php echo !empty($t['deadline']) ? $t['deadline'] : 'No Deadline'; ?>
                                </span>
                            </div>

                        </div>

                        <div class="task-actions">

                            <a href="project.php?id=<?php echo $t['project_id']; ?>"
                               class="action-btn project-btn">
                                Open Project
                            </a>

                            <?php if($t['assigned_to'] == $user_id && $t['status'] != "Completed"): ?>

                                <a href="project.php?id=<?php echo $t['project_id']; ?>&complete=<?php echo $t['task_id']; ?>"
                                   class="action-btn complete-btn">
                                    Mark Completed
                                </a>

                            <?php endif; ?>

                        </div>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="empty-state">

                    <i class="fa-solid fa-list-check"></i>

                    <h2>No Tasks Found</h2>

                    <p>
                        There are currently no tasks available for this filter.
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </div>

</body>
</html>