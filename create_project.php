<?php
session_start();

include("includes/activity_logger.php");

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

$success = "";
$error = "";

/*
|--------------------------------------------------------------------------
| CREATE PROJECT
|--------------------------------------------------------------------------
*/

if (isset($_POST['create'])) {

    $title = mysqli_real_escape_string($conn, trim($_POST['title']));
    $desc = mysqli_real_escape_string($conn, trim($_POST['description']));

    // SAFE VALUES
    $deadline = $_POST['deadline'] ?? NULL;
    $priority = $_POST['priority'] ?? 'Medium';
    $category = mysqli_real_escape_string($conn, trim($_POST['category'] ?? ''));
    $visibility = $_POST['visibility'] ?? 'Private';

    if (empty($title)) {

        $error = "Project title is required.";

    } else {

        /*
        |--------------------------------------------------------------------------
        | INSERT PROJECT
        |--------------------------------------------------------------------------
        */

        $query = "
            INSERT INTO projects
            (
                title,
                description,
                deadline,
                priority,
                category,
                visibility
            )
            VALUES
            (
                '$title',
                '$desc',
                " . ($deadline ? "'$deadline'" : "NULL") . ",
                '$priority',
                '$category',
                '$visibility'
            )
        ";

        if ($conn->query($query)) {

            $project_id = $conn->insert_id;

            /*
            |--------------------------------------------------------------------------
            | MAKE CREATOR LEADER
            |--------------------------------------------------------------------------
            */

            $conn->query("
                INSERT INTO project_members
                (project_id, user_id, role)
                VALUES
                ('$project_id', '$user_id', 'Leader')
            ");

            logActivity(

    $conn,

    $_SESSION['user_id'],

    "Created project: ".$title

);

            $success = "Project created successfully!";

            header("refresh:1;url=project.php?id=" . $project_id);

        } else {

            $error = "Database Error: " . $conn->error;
        }
    }
}

/*
|--------------------------------------------------------------------------
| USER STATS
|--------------------------------------------------------------------------
*/

$total_projects = $conn->query("
    SELECT COUNT(*) as total
    FROM project_members
    WHERE user_id='$user_id'
")->fetch_assoc()['total'];

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Create Project | TeamIt</title>

<!-- GOOGLE FONTS -->

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<!-- FONT AWESOME -->

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

html{
    scroll-behavior:smooth;
}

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
    min-height:100vh;
    display:flex;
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
    font-size:34px;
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
    font-size:40px;
    font-weight:700;
}

.topbar p{
    color:#94a3b8;
    margin-top:6px;
}

.stats-box{
    background:
<?php echo $userTheme == 'dark'
? 'rgba(255,255,255,0.05)'
: 'white'; ?>;
    border:1px solid rgba(255,255,255,0.08);
    padding:18px 24px;
    border-radius:20px;
    text-align:center;
    min-width:180px;
}

.stats-box h2{
    font-size:28px;
    color:#38bdf8;
}

.stats-box p{
    font-size:14px;
    color:
<?php echo $userTheme == 'dark'
? '#94a3b8'
: '#475569'; ?>;
}

/*
|--------------------------------------------------------------------------
| FORM CARD
|--------------------------------------------------------------------------
*/

.project-card{
    background:
<?php echo $userTheme == 'dark'
? 'rgba(255,255,255,0.05)'
: 'white'; ?>;
    border:1px solid rgba(255,255,255,0.08);
    border-radius:30px;
    padding:40px;
    backdrop-filter:blur(20px);
    box-shadow:0 25px 60px rgba(0,0,0,0.35);
}

.form-title{
    font-size:30px;
    margin-bottom:10px;
    font-weight:700;
}

.form-subtitle{
    color:#94a3b8;
    margin-bottom:35px;
}

/*
|--------------------------------------------------------------------------
| ALERTS
|--------------------------------------------------------------------------
*/

.alert{
    padding:16px;
    border-radius:16px;
    margin-bottom:25px;
    font-size:14px;
}

.success{
    background:
<?php echo $userTheme == 'dark'
? 'rgba(255,255,255,0.05)'
: 'white'; ?>;
    border:1px solid rgba(34,197,94,0.4);
    color:#4ade80;
}

.error{
    background:
<?php echo $userTheme == 'dark'
? 'rgba(255,255,255,0.05)'
: 'white'; ?>;
    border:1px solid rgba(239,68,68,0.4);
    color:#f87171;
}

/*
|--------------------------------------------------------------------------
| FORM
|--------------------------------------------------------------------------
*/

.form-group{
    margin-bottom:25px;
}

.form-group label{
    display:block;
    margin-bottom:12px;
    font-weight:500;
    color:#e2e8f0;
}

.form-control{
    width:100%;
    padding:17px;
    border-radius:16px;
    border:1px solid rgba(255,255,255,0.08);
    background:
<?php echo $userTheme == 'dark'
? 'rgba(255,255,255,0.05)'
: 'white'; ?>;
    color:white;
    font-size:15px;
    outline:none;
    transition:0.3s;
}

.form-control:focus{
    border-color:#38bdf8;
    box-shadow:0 0 0 4px rgba(56,189,248,0.18);
}

.form-control::placeholder{
    color:#64748b;
}

textarea.form-control{
    resize:vertical;
    min-height:150px;
}

.row{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:25px;
}

/*
|--------------------------------------------------------------------------
| BUTTON
|--------------------------------------------------------------------------
*/

.btn{
    background:linear-gradient(135deg,#0ea5e9,#2563eb);
    border:none;
    padding:18px 28px;
    border-radius:16px;
    color:white;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s ease;
    width:100%;
}

.btn:hover{
    transform:translateY(-3px);
    box-shadow:0 18px 40px rgba(37,99,235,0.35);
}

/*
|--------------------------------------------------------------------------
| MOBILE
|--------------------------------------------------------------------------
*/

@media(max-width:950px){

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

    .row{
        grid-template-columns:1fr;
    }

    .topbar{
        flex-direction:column;
        align-items:flex-start;
    }

    .topbar h1{
        font-size:32px;
    }

    .project-card{
        padding:25px;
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

    <div class="topbar">

        <div>

            <h1>Create New Project</h1>

            <p>
                Plan and organize collaborative workspaces with TeamIt.
            </p>

        </div>

        <div class="stats-box">

            <h2><?php echo $total_projects; ?></h2>

            <p>Total Projects</p>

        </div>

    </div>

    <!-- FORM CARD -->

    <div class="project-card">

        <div class="form-title">
            Project Workspace Setup
        </div>

        <div class="form-subtitle">
            Create and manage your team collaboration workspace.
        </div>

        <!-- ALERTS -->

        <?php if ($success): ?>

            <div class="alert success">
                <?php echo $success; ?>
            </div>

        <?php endif; ?>

        <?php if ($error): ?>

            <div class="alert error">
                <?php echo $error; ?>
            </div>

        <?php endif; ?>

        <!-- FORM -->

        <form method="POST">

            <!-- TITLE -->

            <div class="form-group">

                <label>
                    Project Title
                </label>

                <input type="text"
                       name="title"
                       class="form-control"
                       placeholder="Enter project title..."
                       required>

            </div>

            <!-- DESCRIPTION -->

            <div class="form-group">

                <label>
                    Project Description
                </label>

                <textarea name="description"
                          class="form-control"
                          placeholder="Describe your project goals and objectives..."></textarea>

            </div>

            <!-- ROW -->

            <div class="row">

                <!-- DEADLINE -->

                <div class="form-group">

                    <label>
                        Deadline
                    </label>

                    <input type="date"
                           name="deadline"
                           class="form-control">

                </div>

                <!-- CATEGORY -->

                <div class="form-group">

                    <label>
                        Project Category
                    </label>

                    <input type="text"
                           name="category"
                           class="form-control"
                           placeholder="e.g Web Development">

                </div>

            </div>

            <!-- ROW -->

            <div class="row">

                <!-- PRIORITY -->

                <div class="form-group">

                    <label>
                        Priority
                    </label>

                    <select name="priority"
                            class="form-control">

                        <option value="Low">
                            Low
                        </option>

                        <option value="Medium" selected>
                            Medium
                        </option>

                        <option value="High">
                            High
                        </option>

                    </select>

                </div>

                <!-- VISIBILITY -->

                <div class="form-group">

                    <label>
                        Visibility
                    </label>

                    <select name="visibility"
                            class="form-control">

                        <option value="Private">
                            Private
                        </option>

                        <option value="Public">
                            Public
                        </option>

                    </select>

                </div>

            </div>

            <!-- BUTTON -->

            <button type="submit"
                    name="create"
                    class="btn">

                <i class="fa-solid fa-plus"></i>
                Create Project Workspace

            </button>

        </form>

    </div>

</div>

</body>
</html>