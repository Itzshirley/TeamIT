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
| FETCH USER INFO
|--------------------------------------------------------------------------
*/

$user_query = $conn->query("
    SELECT * FROM users 
    WHERE user_id = '$user_id'
");

$user = $user_query->fetch_assoc();

/*
|--------------------------------------------------------------------------
| FETCH PROJECTS
|--------------------------------------------------------------------------
*/

$projects = $conn->query("
    SELECT p.* 
    FROM projects p
    JOIN project_members pm 
    ON p.project_id = pm.project_id
    WHERE pm.user_id = '$user_id'
    ORDER BY p.project_id DESC
");

/*
|--------------------------------------------------------------------------
| DASHBOARD STATS
|--------------------------------------------------------------------------
*/

$total_projects = $conn->query("
    SELECT COUNT(*) as total 
    FROM project_members
    WHERE user_id = '$user_id'
")->fetch_assoc()['total'];

$total_tasks = $conn->query("
    SELECT COUNT(*) as total
    FROM tasks
    WHERE assigned_to = '$user_id'
")->fetch_assoc()['total'];

$completed_tasks = $conn->query("
    SELECT COUNT(*) as total
    FROM tasks
    WHERE assigned_to = '$user_id'
    AND status = 'Completed'
")->fetch_assoc()['total'];

$pending_tasks = $conn->query("
    SELECT COUNT(*) as total
    FROM tasks
    WHERE assigned_to = '$user_id'
    AND status != 'Completed'
")->fetch_assoc()['total'];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | TeamIt</title>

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
            margin-bottom:40px;
            flex-wrap:wrap;
            gap:20px;
        }

        .welcome h1{
            font-size:34px;
            margin-bottom:8px;
        }

        .welcome p{
            color:
<?php echo $userTheme == 'dark'
? '#94a3b8'
: '#475569'; ?>;
        }

        .top-actions{
            display:flex;
            gap:15px;
        }

        .action-btn{
            padding:14px 22px;
            border-radius:14px;
            text-decoration:none;
            color:white;
            font-weight:600;
            transition:0.3s ease;
        }

        .primary-btn{
            background:linear-gradient(135deg,#0ea5e9,#2563eb);
        }

        .secondary-btn{
            background:linear-gradient(135deg,#0ea5e9,#2563eb);
            border:1px solid rgba(255,255,255,0.08);
        }

        .action-btn:hover{
            transform:translateY(-3px);
        }

        /*
        |--------------------------------------------------------------------------
        | STATS CARDS
        |--------------------------------------------------------------------------
        */

        .stats-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:25px;
            margin-bottom:40px;
        }

        .stat-card{
            background:
<?php echo $userTheme == 'dark'
? 'rgba(255,255,255,0.05)'
: 'white'; ?>;
            border-radius:24px;
            padding:30px;
            border:1px solid rgba(255,255,255,0.08);
            backdrop-filter:blur(15px);
            transition:0.3s ease;
        }

        .stat-card:hover{
            transform:translateY(-6px);
            box-shadow:0 20px 45px rgba(0,0,0,0.3);
        }

        .stat-card i{
            font-size:28px;
            margin-bottom:20px;
            color:#38bdf8;
        }

        .stat-card h2{
            font-size:38px;
            margin-bottom:8px;
        }

        .stat-card p{
            color:#94a3b8;
        }

        /*
        |--------------------------------------------------------------------------
        | PROJECTS
        |--------------------------------------------------------------------------
        */

        .section-header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:25px;
            flex-wrap:wrap;
            gap:15px;
        }

        .section-header h2{
            font-size:28px;
        }

        .projects-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
            gap:25px;
        }

        .project-card{
            background:
<?php echo $userTheme == 'dark'
? 'rgba(255,255,255,0.05)'
: 'white'; ?>;
            border-radius:24px;
            padding:28px;
            border:1px solid rgba(255,255,255,0.08);
            transition:0.3s ease;
            backdrop-filter:blur(20px);
        }

        .project-card:hover{
            transform:translateY(-5px);
            box-shadow:0 18px 40px rgba(0,0,0,0.35);
        }

        .project-top{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:18px;
        }

        .project-icon{
            width:55px;
            height:55px;
            border-radius:16px;
            background:linear-gradient(135deg,#0ea5e9,#2563eb);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:22px;
        }

        .badge{
            padding:8px 14px;
            border-radius:30px;
            font-size:12px;
            background:rgba(14,165,233,0.12);
            color:#38bdf8;
            border:1px solid rgba(56,189,248,0.2);
        }

        .project-card h3{
            font-size:22px;
            margin-bottom:12px;
        }

        .project-card p{
            color:
<?php echo $userTheme == 'dark'
? '#94a3b8'
: '#475569'; ?>;
            line-height:1.7;
            margin-bottom:25px;
        }

        .project-footer{
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .view-btn{
            text-decoration:none;
            padding:12px 18px;
            border-radius:12px;
            background:linear-gradient(135deg,#0ea5e9,#2563eb);
            color:white;
            font-weight:600;
            transition:0.3s ease;
        }

        .view-btn:hover{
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
            border:1px dashed rgba(255,255,255,0.15);
            border-radius:25px;
            padding:60px 30px;
            text-align:center;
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
            color:#94a3b8;
            margin-bottom:30px;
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

            .welcome h1{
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

            <a href="dashboard.php" class="active">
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

        <!-- TOPBAR -->

        <div class="topbar">

            <div class="welcome">

                <h1>
                    Welcome back,
                    <?php echo htmlspecialchars($user['name']); ?> 👋
                </h1>

                <p>
                    Manage your projects and team collaboration efficiently.
                </p>

            </div>

            <div class="top-actions">

                <a href="create_project.php" class="action-btn primary-btn">
                    <i class="fa-solid fa-plus"></i>
                    New Project
                </a>

                <a href="tasks.php" class="action-btn secondary-btn">
                    <i class="fa-solid fa-list-check"></i>
                    My Tasks
                </a>

            </div>

        </div>

        <!-- STATS -->

        <div class="stats-grid">

            <div class="stat-card">
                <i class="fa-solid fa-folder"></i>
                <h2><?php echo $total_projects; ?></h2>
                <p>Total Projects</p>
            </div>

            <div class="stat-card">
                <i class="fa-solid fa-list-check"></i>
                <h2><?php echo $total_tasks; ?></h2>
                <p>Total Tasks</p>
            </div>

            <div class="stat-card">
                <i class="fa-solid fa-circle-check"></i>
                <h2><?php echo $completed_tasks; ?></h2>
                <p>Completed Tasks</p>
            </div>

            <div class="stat-card">
                <i class="fa-solid fa-clock"></i>
                <h2><?php echo $pending_tasks; ?></h2>
                <p>Pending Tasks</p>
            </div>

        </div>

        <!-- PROJECTS -->

        <div class="section-header">

            <h2>My Projects</h2>

            <a href="create_project.php" class="view-btn">
                <i class="fa-solid fa-plus"></i>
                Create Project
            </a>

        </div>

        <div class="projects-grid">

            <?php if($projects->num_rows > 0): ?>

                <?php while($row = $projects->fetch_assoc()): ?>

                    <div class="project-card">

                        <div class="project-top">

                            <div class="project-icon">
                                <i class="fa-solid fa-diagram-project"></i>
                            </div>

                            <div class="badge">
                                Active
                            </div>

                        </div>

                        <h3>
                            <?php echo htmlspecialchars($row['title']); ?>
                        </h3>

                        <p>
                            <?php
                            echo !empty($row['description'])
                            ? substr(htmlspecialchars($row['description']),0,120)."..."
                            : "No description available.";
                            ?>
                        </p>

                        <div class="project-footer">

                            <small style="color:#94a3b8;">
                                Team Workspace
                            </small>

                            <a href="project.php?id=<?php echo $row['project_id']; ?>"
                               class="view-btn">
                               Open
                            </a>

                        </div>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="empty-state">

                    <i class="fa-solid fa-folder-open"></i>

                    <h2>No Projects Yet</h2>

                    <p>
                        Start managing your workflow by creating your first project.
                    </p>

                    <a href="create_project.php" class="view-btn">
                        Create First Project
                    </a>

                </div>

            <?php endif; ?>

        </div>

    </div>

</body>
</html>