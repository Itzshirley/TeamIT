<?php

session_start();
include("config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$name = $_SESSION['name'];

$logs = $conn->query("
    SELECT
        a.*,
        u.name
    FROM activity_logs a
    LEFT JOIN users u
    ON a.user_id = u.user_id
    ORDER BY a.created_at DESC
");

$totalLogs = $logs->num_rows;

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Activity Logs | TeamIt</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:#0f172a;
color:white;
display:flex;
min-height:100vh;
overflow-x:hidden;
}

/* SIDEBAR */

.sidebar{
width:270px;
background:rgba(15,23,42,.98);
border-right:1px solid rgba(255,255,255,.08);
padding:25px;
position:fixed;
left:0;
top:0;
bottom:0;
overflow-y:auto;
z-index:1000;
}

.logo{
font-size:30px;
font-weight:700;
margin-bottom:20px;
color:#38bdf8;
}

.logo span{
color:white;
}

.nav-links{
display:flex;
flex-direction:column;
gap:12px;
margin-top:15px;
}

.nav-links a{
text-decoration:none;
color:#cbd5e1;
padding:14px 16px;
border-radius:14px;
transition:.3s;
display:flex;
align-items:center;
gap:12px;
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

/* MAIN */

.main-content{
margin-left:270px;
width:calc(100% - 270px);
padding:40px;
}

.page-header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:30px;
}

.page-title{
font-size:32px;
font-weight:700;
}

.page-subtitle{
color:#94a3b8;
margin-top:5px;
}

/* STATS */

.stats-card{
background:rgba(255,255,255,.05);
border:1px solid rgba(255,255,255,.08);
border-radius:20px;
padding:20px;
margin-bottom:25px;
}

.stats-number{
font-size:32px;
font-weight:700;
color:#38bdf8;
}

/* ACTIVITY CARD */

.activity-card{
background:rgba(255,255,255,.05);
border:1px solid rgba(255,255,255,.08);
border-radius:18px;
padding:18px;
margin-bottom:15px;
transition:.3s;
}

.activity-card:hover{
transform:translateY(-2px);
border-color:#38bdf8;
}

.activity-user{
font-weight:600;
font-size:16px;
margin-bottom:8px;
}

.activity-action{
color:#e2e8f0;
margin-bottom:10px;
}

.activity-time{
font-size:12px;
color:#94a3b8;
}

.empty-state{
text-align:center;
padding:60px;
background:rgba(255,255,255,.05);
border-radius:20px;
border:1px solid rgba(255,255,255,.08);
}

.empty-state i{
font-size:60px;
margin-bottom:20px;
color:#38bdf8;
}

.empty-state h3{
margin-bottom:10px;
}

/* MOBILE */

@media(max-width:900px){

.sidebar{
width:90px;
}

.logo span{
display:none;
}

.nav-links span{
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
<i class="fa-solid fa-chart-line"></i>
<span>Analytics</span>
</a>

<a href="calendar.php">
<i class="fa-solid fa-calendar-days"></i>
<span>Calendar</span>
</a>

<a href="activity.php" class="active">
<i class="fa-solid fa-clock-rotate-left"></i>
<span>Activity</span>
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

<div class="page-header">

<div>

<div class="page-title">
📜 Activity Logs
</div>

<div class="page-subtitle">
Track all actions performed across TeamIt
</div>

</div>

</div>

<div class="stats-card">

<div class="stats-number">
<?php echo $totalLogs; ?>
</div>

<div>Total Activities Recorded</div>

</div>

<?php if($totalLogs > 0): ?>

<?php while($log = $logs->fetch_assoc()): ?>

<div class="activity-card">

<div class="activity-user">
👤 <?php echo htmlspecialchars($log['name'] ?? 'Unknown User'); ?>
</div>

<div class="activity-action">
<?php echo htmlspecialchars($log['action']); ?>
</div>

<div class="activity-time">
🕒 <?php echo $log['created_at']; ?>
</div>

</div>

<?php endwhile; ?>

<?php else: ?>

<div class="empty-state">

<i class="fa-solid fa-clock-rotate-left"></i>

<h3>No Activity Yet</h3>

<p>
Activities will appear here when users create projects,
assign tasks, complete work, send messages, and perform other actions.
</p>

</div>

<?php endif; ?>

</div>

</body>
</html>