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
/*
|--------------------------------------------------------------------------
| TOTAL PROJECTS
|--------------------------------------------------------------------------
*/

$totalProjects = $conn->query("
    SELECT COUNT(*) as total
    FROM project_members
    WHERE user_id='$user_id'
")->fetch_assoc()['total'];

/*
|--------------------------------------------------------------------------
| TOTAL TASKS
|--------------------------------------------------------------------------
*/

$totalTasks = $conn->query("
    SELECT COUNT(*) as total
    FROM tasks t
    JOIN project_members pm
    ON t.project_id = pm.project_id
    WHERE pm.user_id='$user_id'
")->fetch_assoc()['total'];

/*
|--------------------------------------------------------------------------
| COMPLETED TASKS
|--------------------------------------------------------------------------
*/

$completedTasks = $conn->query("
    SELECT COUNT(*) as total
    FROM tasks t
    JOIN project_members pm
    ON t.project_id = pm.project_id
    WHERE pm.user_id='$user_id'
    AND t.status='Completed'
")->fetch_assoc()['total'];

/*
|--------------------------------------------------------------------------
| PENDING TASKS
|--------------------------------------------------------------------------
*/

$pendingTasks = $conn->query("
    SELECT COUNT(*) as total
    FROM tasks t
    JOIN project_members pm
    ON t.project_id = pm.project_id
    WHERE pm.user_id='$user_id'
    AND t.status='Pending'
")->fetch_assoc()['total'];

/*
|--------------------------------------------------------------------------
| IN PROGRESS TASKS
|--------------------------------------------------------------------------
*/

$progressTasks = $conn->query("
    SELECT COUNT(*) as total
    FROM tasks t
    JOIN project_members pm
    ON t.project_id = pm.project_id
    WHERE pm.user_id='$user_id'
    AND t.status='In Progress'
")->fetch_assoc()['total'];

/*
|--------------------------------------------------------------------------
| REVIEW TASKS
|--------------------------------------------------------------------------
*/

$reviewTasks = $conn->query("
    SELECT COUNT(*) as total
    FROM tasks t
    JOIN project_members pm
    ON t.project_id = pm.project_id
    WHERE pm.user_id='$user_id'
    AND t.status='Review'
")->fetch_assoc()['total'];

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
Analytics Dashboard | TeamIt
</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
    color:
<?php echo $userTheme == 'dark'
? '#94a3b8'
: '#475569'; ?>;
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
    color:
<?php echo $userTheme == 'dark'
? '#94a3b8'
: '#475569'; ?>;
}

/*
|--------------------------------------------------------------------------
| STATS
|--------------------------------------------------------------------------
*/

.stats-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:25px;
    margin-bottom:35px;
}

.stat-card{
    background:
<?php echo $userTheme == 'dark'
? 'rgba(255,255,255,0.05)'
: 'white'; ?>;
    border:1px solid rgba(255,255,255,0.08);
    border-radius:28px;
    padding:30px;
}

.stat-card h2{
    font-size:42px;
    margin-bottom:12px;
}

.stat-card p{
   color:
<?php echo $userTheme == 'dark'
? '#94a3b8'
: '#475569'; ?>;
}

/*
|--------------------------------------------------------------------------
| CHARTS
|--------------------------------------------------------------------------
*/

.chart-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:30px;
}

.chart-card{
    background:
<?php echo $userTheme == 'dark'
? 'rgba(255,255,255,0.05)'
: 'white'; ?>;
    border:1px solid rgba(255,255,255,0.08);
    border-radius:28px;
    padding:30px;
}

.chart-card h3{
    margin-bottom:25px;
}

/*
|--------------------------------------------------------------------------
| RESPONSIVE
|--------------------------------------------------------------------------
*/

@media(max-width:1200px){

    .stats-grid{
        grid-template-columns:repeat(2,1fr);
    }

    .chart-grid{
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

    .stats-grid{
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

        <a href="kanban.php">
            <i class="fa-solid fa-table-columns"></i>
            <span>Kanban</span>
        </a>

        <a href="analytics.php" class="active">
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
            Analytics Dashboard
        </h1>

        <p>
            Monitor project performance and productivity insights.
        </p>

    </div>

    <!-- STATS -->

    <div class="stats-grid">

        <div class="stat-card">

            <h2>
                <?php echo $totalProjects; ?>
            </h2>

            <p>
                Total Projects
            </p>

        </div>

        <div class="stat-card">

            <h2>
                <?php echo $totalTasks; ?>
            </h2>

            <p>
                Total Tasks
            </p>

        </div>

        <div class="stat-card">

            <h2>
                <?php echo $completedTasks; ?>
            </h2>

            <p>
                Completed Tasks
            </p>

        </div>

        <div class="stat-card">

            <h2>
                <?php echo $pendingTasks; ?>
            </h2>

            <p>
                Pending Tasks
            </p>

        </div>

    </div>

    <!-- CHARTS -->

    <div class="chart-grid">

        <!-- PIE CHART -->

        <div class="chart-card">

            <h3>
                Task Status Distribution
            </h3>

            <canvas id="pieChart"></canvas>

        </div>

        <!-- BAR CHART -->

        <div class="chart-card">

            <h3>
                Productivity Overview
            </h3>

            <canvas id="barChart"></canvas>

        </div>

    </div>

</div>

<script>

/*
|--------------------------------------------------------------------------
| PIE CHART
|--------------------------------------------------------------------------
*/

const pieChart =
document.getElementById('pieChart');

new Chart(pieChart, {

    type: 'pie',

    data: {

        labels: [
            'Pending',
            'In Progress',
            'Review',
            'Completed'
        ],

        datasets: [{

            data: [
                <?php echo $pendingTasks; ?>,
                <?php echo $progressTasks; ?>,
                <?php echo $reviewTasks; ?>,
                <?php echo $completedTasks; ?>
            ],

            backgroundColor: [
                '#f59e0b',
                '#3b82f6',
                '#a855f7',
                '#22c55e'
            ],

            borderWidth:0

        }]

    }

});

/*
|--------------------------------------------------------------------------
| BAR CHART
|--------------------------------------------------------------------------
*/

const barChart =
document.getElementById('barChart');

new Chart(barChart, {

    type: 'bar',

    data: {

        labels: [
            'Projects',
            'Tasks',
            'Completed'
        ],

        datasets: [{

            label: 'Statistics',

            data: [
                <?php echo $totalProjects; ?>,
                <?php echo $totalTasks; ?>,
                <?php echo $completedTasks; ?>
            ],

            backgroundColor:[
                '#0ea5e9',
                '#2563eb',
                '#22c55e'
            ],

            borderRadius:12

        }]

    },

    options: {

        plugins: {

            legend:{
                display:false
            }

        },

        scales:{

            y:{
                beginAtZero:true
            }

        }

    }

});

</script>

</body>
</html>