<?php

session_start();
include("config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$name = $_SESSION['name'];

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Calendar | TeamIt</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>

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
background:linear-gradient(135deg,#0ea5e9,#2563eb);
color:white;
}

/* MAIN CONTENT */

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

.page-header h1{
font-size:32px;
font-weight:700;
}

/* CALENDAR CARD */

.calendar-card{
background:rgba(255,255,255,.05);
border:1px solid rgba(255,255,255,.08);
border-radius:25px;
padding:25px;
backdrop-filter:blur(20px);
}

/* CALENDAR */

.fc{
background:#fff;
color:#0f172a;
padding:20px;
border-radius:20px;
}

.fc-toolbar-title{
color:#0f172a !important;
font-size:30px !important;
font-weight:700 !important;
}

.fc-button{
background:#2563eb !important;
border:none !important;
font-weight:600 !important;
padding:8px 16px !important;
}

.fc-col-header-cell-cushion{
color:#0f172a !important;
font-size:20px !important;
font-weight:900 !important;
text-decoration:none !important;
padding:14px 0 !important;
}

.fc-daygrid-day-number{
color:#0f172a !important;
font-size:26px !important;
font-weight:900 !important;
text-decoration:none !important;
padding:10px !important;
}

.fc-daygrid-day{
min-height:160px !important;
}

.fc-theme-standard td,
.fc-theme-standard th{
border:1px solid #dbeafe !important;
}

.fc-day-today{
background:#eff6ff !important;
}

.fc-daygrid-day:hover{
background:#f8fafc;
transition:.2s ease;
}

.fc-event{
font-size:13px !important;
font-weight:600 !important;
border:none !important;
border-radius:8px !important;
padding:4px 6px !important;
cursor:pointer;
}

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

.fc-daygrid-day{
min-height:110px !important;
}

.fc-daygrid-day-number{
font-size:18px !important;
}

.fc-col-header-cell-cushion{
font-size:14px !important;
}

}

</style>

</head>

<body>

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

<a href="calendar.php" class="active">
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

<div class="main-content">

<div class="page-header">

<div>
<h1>📅 Project Calendar</h1>
<p style="color:#94a3b8;">
Track deadlines and project schedules
</p>
</div>

</div>

<div class="calendar-card">
<div id="calendar"></div>
</div>

</div>

<script>

document.addEventListener('DOMContentLoaded', function(){

var calendarEl =
document.getElementById('calendar');

var calendar =
new FullCalendar.Calendar(
calendarEl,
{

initialView:'dayGridMonth',

height:'auto',

fixedWeekCount:false,

dayMaxEvents:true,

events:'calendar_events.php',

eventClick:function(info){

alert(
"Task: " +
info.event.title +
"\n\nDeadline: " +
info.event.start.toLocaleDateString()
);

}

}
);

calendar.render();

});

</script>

</body>
</html>