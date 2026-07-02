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

$success = "";
$error = "";

/*
|--------------------------------------------------------------------------
| GET USER INFO
|--------------------------------------------------------------------------
*/

$userQuery = $conn->query("
    SELECT * FROM users
    WHERE user_id='$user_id'
");

$user = $userQuery->fetch_assoc();

/*
|--------------------------------------------------------------------------
| UPDATE PROFILE
|--------------------------------------------------------------------------
*/

if(isset($_POST['update_profile'])){

    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $bio = mysqli_real_escape_string($conn, trim($_POST['bio']));

    /*
    |--------------------------------------------------------------------------
    | PROFILE IMAGE
    |--------------------------------------------------------------------------
    */

    $profile_image = $user['profile_image'] ?? '';

    if(isset($_FILES['profile_image']) && $_FILES['profile_image']['name'] != ''){

        $target_dir = "uploads/profile/";

        // CREATE FOLDER IF NOT EXISTS

        if(!file_exists($target_dir)){
            mkdir($target_dir, 0777, true);
        }

        $image_name = time() . "_" . basename($_FILES["profile_image"]["name"]);
        $target_file = $target_dir . $image_name;

        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $allowed = ['jpg','jpeg','png','webp'];

        if(in_array($imageFileType, $allowed)){

            if(move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file)){

                $profile_image = $target_file;

            }

        } else {

            $error = "Only JPG, PNG and WEBP images are allowed.";

        }
    }

    if(empty($error)){

        $update = "
            UPDATE users
            SET
                name='$name',
                email='$email',
                bio='$bio',
                profile_image='$profile_image'
            WHERE user_id='$user_id'
        ";

        if($conn->query($update)){

            $_SESSION['name'] = $name;

            $success = "Profile updated successfully.";

            // REFRESH USER DATA
            $user = $conn->query("
                SELECT * FROM users
                WHERE user_id='$user_id'
            ")->fetch_assoc();

        } else {

            $error = "Failed to update profile.";

        }
    }
}

/*
|--------------------------------------------------------------------------
| CHANGE PASSWORD
|--------------------------------------------------------------------------
*/

if(isset($_POST['change_password'])){

    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    if(password_verify($current, $user['password_hash'])){

        if($new == $confirm){

            $hashed = password_hash($new, PASSWORD_DEFAULT);

            $conn->query("
                UPDATE users
                SET password_hash='$hashed'
                WHERE user_id='$user_id'
            ");

            $success = "Password changed successfully.";

        } else {

            $error = "New passwords do not match.";

        }

    } else {

        $error = "Current password is incorrect.";

    }
}

/*
|--------------------------------------------------------------------------
| USER STATISTICS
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

$completed_tasks = $conn->query("
    SELECT COUNT(*) as total
    FROM tasks
    WHERE assigned_to='$user_id'
    AND status='Completed'
")->fetch_assoc()['total'];

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Profile | TeamIt</title>

<!-- GOOGLE FONTS -->

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<!-- FONT AWESOME -->

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

/*
|--------------------------------------------------------------------------
| GLOBAL STYLES
|--------------------------------------------------------------------------
*/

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
| TOPBAR
|--------------------------------------------------------------------------
*/

.topbar{
    margin-bottom:35px;
}

.topbar h1{
    font-size:38px;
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
| PROFILE GRID
|--------------------------------------------------------------------------
*/

.profile-grid{
    display:grid;
    grid-template-columns:350px 1fr;
    gap:30px;
}

/*
|--------------------------------------------------------------------------
| PROFILE CARD
|--------------------------------------------------------------------------
*/

.profile-card{
    background:
<?php echo $userTheme == 'dark'
? 'rgba(255,255,255,0.05)'
: 'white'; ?>;
    border:1px solid <?php echo $userTheme == 'dark'
? 'rgba(255,255,255,0.05)'
: 'white'; ?>;
    border-radius:28px;
    padding:35px;
    text-align:center;
    height:fit-content;
}

.avatar{
    width:130px;
    height:130px;
    border-radius:50%;
    overflow:hidden;
    margin:auto;
    margin-bottom:20px;
    border:4px solid #38bdf8;
}

.avatar img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.default-avatar{
    width:100%;
    height:100%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:55px;
    background:linear-gradient(135deg,#0ea5e9,#2563eb);
}

.profile-card h2{
    margin-bottom:10px;
}

.profile-card p{
    color:
<?php echo $userTheme == 'dark'
? '#94a3b8'
: '#475569'; ?>;
    margin-bottom:20px;
}

/*
|--------------------------------------------------------------------------
| STATISTICS
|--------------------------------------------------------------------------
*/

.stats{
    display:grid;
    grid-template-columns:1fr;
    gap:15px;
    margin-top:25px;
}

.stat-box{
    background:
<?php echo $userTheme == 'dark'
? 'rgba(255,255,255,0.05)'
: 'white'; ?>;
    border-radius:18px;
    padding:18px;
}

.stat-box h3{
    font-size:28px;
    color:#38bdf8;
}

.stat-box p{
    margin-top:5px;
    font-size:14px;
}

/*
|--------------------------------------------------------------------------
| FORM CARDS
|--------------------------------------------------------------------------
*/

.card{
    background:
<?php echo $userTheme == 'dark'
? 'rgba(255,255,255,0.05)'
: 'white'; ?>;
    border:1px solid rgba(255,255,255,0.08);
    border-radius:28px;
    padding:35px;
    margin-bottom:30px;
}

.card h2{
    margin-bottom:25px;
}

/*
|--------------------------------------------------------------------------
| FORM STYLES
|--------------------------------------------------------------------------
*/

.form-group{
    margin-bottom:22px;
}

.form-group label{
    display:block;
    margin-bottom:10px;
    color:#e2e8f0;
}

.form-control{
    width:100%;
    padding:16px;
    border:none;
    border-radius:16px;
    background:
<?php echo $userTheme == 'dark'
? 'rgba(255,255,255,0.05)'
: 'white'; ?>;
    color:white;
    outline:none;
    font-size:15px;
}

.form-control:focus{
    border:1px solid #38bdf8;
}

textarea.form-control{
    resize:vertical;
    min-height:120px;
}

/*
|--------------------------------------------------------------------------
| BUTTONS
|--------------------------------------------------------------------------
*/

.btn{
    background:linear-gradient(135deg,#0ea5e9,#2563eb);
    border:none;
    padding:16px 25px;
    border-radius:16px;
    color:white;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

.btn:hover{
    transform:translateY(-3px);
}

/*
|--------------------------------------------------------------------------
| ALERTS
|--------------------------------------------------------------------------
*/

.alert{
    padding:15px;
    border-radius:14px;
    margin-bottom:20px;
}

.success{
    background:rgba(34,197,94,0.15);
    color:#4ade80;
}

.error{
    background:rgba(239,68,68,0.15);
    color:#f87171;
}

/*
|--------------------------------------------------------------------------
| RESPONSIVE DESIGN
|--------------------------------------------------------------------------
*/

@media(max-width:1000px){

    .profile-grid{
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

<a href="activity.php">
<i class="fa-solid fa-clock-rotate-left"></i>
<span>Activity</span>
</a>

<a href="calendar.php">
    <i class="fa-solid fa-calendar-days"></i>
    <span>Calendar</span>
</a>

        <a href="profile.php" class="active">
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

        <h1>My Profile</h1>

        <p>
            Manage your account settings and profile information.
        </p>

    </div>

    <div style="margin-top:15px; margin-bottom:25px;">

    <?php if($userTheme == 'dark'): ?>

        <a href="theme.php?theme=light"
        style="
        display:flex;
        align-items:center;
        gap:12px;
        background:
<?php echo $userTheme == 'dark'
? 'rgba(255,255,255,0.05)'
: 'white'; ?>;
        padding:14px 16px;
        border-radius:16px;
        text-decoration:none;
        color:white;
        ">

            <i class="fa-solid fa-sun"></i>

            <span>
                Light Mode
            </span>

        </a>

    <?php else: ?>

        <a href="theme.php?theme=dark"
        style="
        display:flex;
        align-items:center;
        gap:12px;
        background:#e2e8f0;
        padding:14px 16px;
        border-radius:16px;
        text-decoration:none;
        color:#0f172a;
        ">

            <i class="fa-solid fa-moon"></i>

            <span>
                Dark Mode
            </span>

        </a>

    <?php endif; ?>

</div>

    <!-- ALERTS -->

    <?php if($success): ?>

        <div class="alert success">
            <?php echo $success; ?>
        </div>

    <?php endif; ?>

    <?php if($error): ?>

        <div class="alert error">
            <?php echo $error; ?>
        </div>

    <?php endif; ?>

    <div class="profile-grid">

        <!-- PROFILE CARD -->

        <div class="profile-card">

            <div class="avatar">

                <?php if(!empty($user['profile_image'])): ?>

                    <img src="<?php echo $user['profile_image']; ?>">

                <?php else: ?>

                    <div class="default-avatar">
                        <i class="fa-solid fa-user"></i>
                    </div>

                <?php endif; ?>

            </div>

            <h2>
                <?php echo $user['name']; ?>
            </h2>

            <p>
                <?php echo $user['email']; ?>
            </p>

            <!-- USER STATISTICS -->

            <div class="stats">

                <div class="stat-box">

                    <h3><?php echo $total_projects; ?></h3>

                    <p>Total Projects</p>

                </div>

                <div class="stat-box">

                    <h3><?php echo $total_tasks; ?></h3>

                    <p>Total Tasks</p>

                </div>

                <div class="stat-box">

                    <h3><?php echo $completed_tasks; ?></h3>

                    <p>Completed Tasks</p>

                </div>

            </div>

        </div>

        <!-- RIGHT SIDE -->

        <div>

            <!-- EDIT PROFILE -->

            <div class="card">

                <h2>Edit Profile</h2>

                <form method="POST" enctype="multipart/form-data">

                    <div class="form-group">

                        <label>Full Name</label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               value="<?php echo $user['name']; ?>"
                               required>

                    </div>

                    <div class="form-group">

                        <label>Email Address</label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               value="<?php echo $user['email']; ?>"
                               required>

                    </div>

                    <div class="form-group">

                        <label>Bio</label>

                        <textarea name="bio"
                                  class="form-control"
                                  placeholder="Tell people about yourself..."><?php echo $user['bio'] ?? ''; ?></textarea>

                    </div>

                    <div class="form-group">

                        <label>Profile Image</label>

                        <input type="file"
                               name="profile_image"
                               class="form-control">

                    </div>

                    <button type="submit"
                            name="update_profile"
                            class="btn">

                        Update Profile

                    </button>

                </form>

            </div>

            <!-- CHANGE PASSWORD -->

            <div class="card">

                <h2>Change Password</h2>

                <form method="POST">

                    <div class="form-group">

                        <label>Current Password</label>

                        <input type="password"
                               name="current_password"
                               class="form-control"
                               required>

                    </div>

                    <div class="form-group">

                        <label>New Password</label>

                        <input type="password"
                               name="new_password"
                               class="form-control"
                               required>

                    </div>

                    <div class="form-group">

                        <label>Confirm Password</label>

                        <input type="password"
                               name="confirm_password"
                               class="form-control"
                               required>

                    </div>

                    <button type="submit"
                            name="change_password"
                            class="btn">

                        Change Password

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

</body>
</html>