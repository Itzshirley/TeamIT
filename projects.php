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
| USER INFO
|--------------------------------------------------------------------------
*/

$user_query = $conn->query("
    SELECT * FROM users
    WHERE user_id='$user_id'
");

$user = $user_query->fetch_assoc();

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
| PROJECTS
|--------------------------------------------------------------------------
*/

$search = $_GET['search'] ?? '';

if(!empty($search)){

    $projects = $conn->query("
        SELECT DISTINCT p.*
        FROM projects p
        JOIN project_members pm
        ON p.project_id = pm.project_id
        WHERE pm.user_id='$user_id'
        AND (
            p.title LIKE '%$search%'
            OR p.description LIKE '%$search%'
        )
        ORDER BY p.project_id DESC
    ");

} else {

    $projects = $conn->query("
        SELECT DISTINCT p.*
        FROM projects p
        JOIN project_members pm
        ON p.project_id = pm.project_id
        WHERE pm.user_id='$user_id'
        ORDER BY p.project_id DESC
    ");
}

/*
|--------------------------------------------------------------------------
| COUNTS
|--------------------------------------------------------------------------
*/

$total_projects = $conn->query("
    SELECT COUNT(*) as total
    FROM project_members
    WHERE user_id='$user_id'
")->fetch_assoc()['total'];

$total_tasks = $conn->query("
    SELECT COUNT(*) as total
    FROM tasks
    WHERE assigned_to='$user_id'
")->fetch_assoc()['total'];

$completed_projects = $conn->query("
    SELECT COUNT(DISTINCT project_id) as total
    FROM tasks
    WHERE status='Completed'
")->fetch_assoc()['total'];

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Projects | TeamIt</title>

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
    font-weight:500;
}

.nav-links a:hover,
.nav-links a.active{
    background:linear-gradient(135deg,#0ea5e9,#2563eb);
    color:white;
    transform:translateX(5px);
}

/*
|--------------------------------------------------------------------------
| MAIN
|--------------------------------------------------------------------------
*/

.main{
    margin-left:280px;
    width:calc(100% - 280px);
    padding:40px;
}

/*
|--------------------------------------------------------------------------
| HEADER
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
    font-size:38px;
    margin-bottom:10px;
}

.topbar p{
    color:
<?php echo $userTheme == 'dark'
? '#94a3b8'
: '#475569'; ?>;
}

.create-btn{
    padding:14px 22px;
    border-radius:14px;
    background:linear-gradient(135deg,#0ea5e9,#2563eb);
    color:white;
    text-decoration:none;
    font-weight:600;
    transition:0.3s ease;
}

.create-btn:hover{
    transform:translateY(-3px);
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
    border-radius:24px;
    padding:28px;
    border:1px solid rgba(255,255,255,0.08);
    transition:0.3s ease;
}

.stat-card:hover{
    transform:translateY(-5px);
    box-shadow:0 18px 40px rgba(0,0,0,0.35);
}

.stat-card i{
    font-size:28px;
    margin-bottom:18px;
    color:#38bdf8;
}

.stat-card h2{
    font-size:36px;
}

.stat-card p{
    color:
<?php echo $userTheme == 'dark'
? '#94a3b8'
: '#475569'; ?>;
}

/*
|--------------------------------------------------------------------------
| SEARCH
|--------------------------------------------------------------------------
*/

.search-box{
    margin-bottom:35px;
}

.search-form{
    display:flex;
    gap:15px;
    flex-wrap:wrap;
}

.search-input{
    flex:1;
    min-width:250px;
    padding:16px;
    border:none;
    border-radius:14px;
    background:
<?php echo $userTheme == 'dark'
? 'rgba(255,255,255,0.05)'
: 'white'; ?>;
    color:white;
    outline:none;
    border:1px solid rgba(255,255,255,0.08);
}

.search-btn{
    padding:16px 24px;
    border:none;
    border-radius:14px;
    background:linear-gradient(135deg,#0ea5e9,#2563eb);
    color:white;
    font-weight:600;
    cursor:pointer;
}

/*
|--------------------------------------------------------------------------
| PROJECT GRID
|--------------------------------------------------------------------------
*/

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
    backdrop-filter:blur(15px);
}

.project-card:hover{
    transform:translateY(-6px);
    box-shadow:0 20px 45px rgba(0,0,0,0.35);
}

.project-top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.project-icon{
    width:60px;
    height:60px;
    border-radius:18px;
    background:linear-gradient(135deg,#0ea5e9,#2563eb);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:24px;
}

.project-badge{
    padding:8px 14px;
    border-radius:30px;
    background:rgba(34,197,94,0.15);
    color:#4ade80;
    font-size:12px;
    font-weight:600;
}

.project-card h3{
    font-size:24px;
    margin-bottom:15px;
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

.open-btn{
    text-decoration:none;
    padding:12px 18px;
    border-radius:12px;
    background:linear-gradient(135deg,#0ea5e9,#2563eb);
    color:white;
    font-weight:600;
    transition:0.3s ease;
}

.open-btn:hover{
    transform:translateY(-2px);
}

/*
|--------------------------------------------------------------------------
| EMPTY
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
    margin-bottom:12px;
}

.empty-state p{
    color:
<?php echo $userTheme == 'dark'
? '#94a3b8'
: '#475569'; ?>;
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

    .main{
        margin-left:90px;
        width:calc(100% - 90px);
        padding:20px;
    }

    .topbar{
        flex-direction:column;
        align-items:flex-start;
    }

    .topbar h1{
        font-size:30px;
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

<div class="main">

    <!-- HEADER -->

    <div class="topbar">

        <div>

            <h1>
                My Projects
            </h1>

            <p>
                Organize, manage and collaborate on all your projects.
            </p>

        </div>

        <a href="create_project.php" class="create-btn">
            <i class="fa-solid fa-plus"></i>
            New Project
        </a>

    </div>

    <!-- STATS -->

    <div class="stats-grid">

        <div class="stat-card">
            <i class="fa-solid fa-folder-open"></i>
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
            <h2><?php echo $completed_projects; ?></h2>
            <p>Completed Projects</p>
        </div>

    </div>

    <!-- SEARCH -->

    <div class="search-box">

        <form method="GET" class="search-form">

            <input type="text"
                   name="search"
                   class="search-input"
                   placeholder="Search projects..."
                   value="<?php echo htmlspecialchars($search); ?>">

            <button class="search-btn">
                <i class="fa-solid fa-magnifying-glass"></i>
                Search
            </button>

        </form>

    </div>

    <!-- PROJECTS -->

    <div class="projects-grid">

        <?php if($projects->num_rows > 0): ?>

            <?php while($row = $projects->fetch_assoc()): ?>

                <div class="project-card">

                    <div class="project-top">

                        <div class="project-icon">
                            <i class="fa-solid fa-diagram-project"></i>
                        </div>

                        <div class="project-badge">
                            Active
                        </div>

                    </div>

                    <h3>
                        <?php echo htmlspecialchars($row['title']); ?>
                    </h3>

                    <p>

                        <?php

                        if(!empty($row['description'])){

                            echo substr(
                                htmlspecialchars($row['description']),
                                0,
                                140
                            )."...";

                        } else {

                            echo "No project description available.";
                        }

                        ?>

                    </p>

                    <div class="project-footer">

                        <small style="color:#94a3b8;">
                            Team Collaboration
                        </small>

                        <a href="project.php?id=<?php echo $row['project_id']; ?>"
                           class="open-btn">

                           Open Project

                        </a>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="empty-state">

                <i class="fa-solid fa-folder-open"></i>

                <h2>No Projects Found</h2>

                <p>
                    Create your first project and start collaborating with your team.
                </p>

                <a href="create_project.php" class="create-btn">
                    Create Project
                </a>

            </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>