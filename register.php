<?php
session_start();
include("config/db.php");

/*
|--------------------------------------------------------------------------
| REDIRECT IF ALREADY LOGGED IN
|--------------------------------------------------------------------------
*/

if(isset($_SESSION['user_id'])){
    header("Location: dashboard.php");
    exit();
}

/*
|--------------------------------------------------------------------------
| REGISTER USER
|--------------------------------------------------------------------------
*/

$error = "";
$success = "";

if(isset($_POST['register'])){

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    /*
    |--------------------------------------------------------------------------
    | VALIDATION
    |--------------------------------------------------------------------------
    */

    if(empty($name) || empty($email) || empty($password) || empty($confirm_password)){

        $error = "Please fill in all fields.";

    } elseif(strlen($password) < 6){

        $error = "Password must be at least 6 characters.";

    } elseif($password !== $confirm_password){

        $error = "Passwords do not match.";

    } else {

        /*
        |--------------------------------------------------------------------------
        | CHECK EXISTING EMAIL
        |--------------------------------------------------------------------------
        */

        $check = $conn->query("
            SELECT * FROM users
            WHERE email='$email'
        ");

        if($check->num_rows > 0){

            $error = "Email already exists.";

        } else {

            /*
            |--------------------------------------------------------------------------
            | CREATE ACCOUNT
            |--------------------------------------------------------------------------
            */

            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $conn->query("
                INSERT INTO users(name,email,password_hash)
                VALUES('$name','$email','$hashed_password')
            ");

            $success = "Account created successfully. Redirecting to login...";

            header("refresh:2;url=login.php");
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register | TeamIt</title>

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
    min-height:100vh;
    background:
    linear-gradient(rgba(15,23,42,0.88),rgba(15,23,42,0.92)),
    url('https://images.unsplash.com/photo-1497366754035-f200968a6e72?q=80&w=2070&auto=format&fit=crop') center/cover;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:20px;
    overflow-y:auto;
}

/*
|--------------------------------------------------------------------------
| BACKGROUND GLOW
|--------------------------------------------------------------------------
*/

.bg-glow{
    position:absolute;
    width:500px;
    height:500px;
    background:rgba(14,165,233,0.15);
    border-radius:50%;
    filter:blur(100px);
    z-index:0;
}

.glow1{
    top:-100px;
    left:-100px;
}

.glow2{
    bottom:-100px;
    right:-100px;
}

/*
|--------------------------------------------------------------------------
| REGISTER CONTAINER
|--------------------------------------------------------------------------
*/

.register-container{
    width:100%;
    max-width:1150px;
    min-height:auto;
    display:grid;
    grid-template-columns:1fr 1fr;
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
    backdrop-filter:blur(20px);
    border-radius:30px;
    overflow:hidden;
    position:relative;
    z-index:2;
    box-shadow:0 25px 60px rgba(0,0,0,0.45);
}

/*
|--------------------------------------------------------------------------
| LEFT PANEL
|--------------------------------------------------------------------------
*/

.left-panel{
    padding:70px;
    display:flex;
    flex-direction:column;
    justify-content:center;
    background:linear-gradient(135deg,#0ea5e9,#2563eb);
    position:relative;
    overflow:hidden;
}

.left-panel::before{
    content:'';
    position:absolute;
    width:400px;
    height:400px;
    background:rgba(255,255,255,0.08);
    border-radius:50%;
    top:-150px;
    right:-120px;
}

.left-panel::after{
    content:'';
    position:absolute;
    width:300px;
    height:300px;
    background:rgba(255,255,255,0.06);
    border-radius:50%;
    bottom:-100px;
    left:-80px;
}

.logo{
    font-size:42px;
    font-weight:700;
    margin-bottom:30px;
    position:relative;
    z-index:2;
}

.logo span{
    color:#dbeafe;
}

.left-panel h1{
    font-size:48px;
    line-height:1.2;
    margin-bottom:20px;
    position:relative;
    z-index:2;
}

.left-panel p{
    font-size:17px;
    line-height:1.8;
    color:#e0f2fe;
    position:relative;
    z-index:2;
}

.features{
    margin-top:40px;
    display:flex;
    flex-direction:column;
    gap:20px;
    position:relative;
    z-index:2;
}

.feature{
    display:flex;
    align-items:center;
    gap:15px;
    font-size:15px;
}

.feature i{
    width:45px;
    height:45px;
    border-radius:12px;
    background:rgba(255,255,255,0.15);
    display:flex;
    align-items:center;
    justify-content:center;
}

/*
|--------------------------------------------------------------------------
| RIGHT PANEL
|--------------------------------------------------------------------------
*/

.right-panel{
    padding:70px;
    display:flex;
    flex-direction:column;
    justify-content:center;
    background:rgba(15,23,42,0.95);
}

.form-header{
    margin-bottom:35px;
}

.form-header h2{
    font-size:38px;
    margin-bottom:10px;
}

.form-header p{
    color:#94a3b8;
}

/*
|--------------------------------------------------------------------------
| ALERTS
|--------------------------------------------------------------------------
*/

.alert{
    padding:15px;
    border-radius:14px;
    margin-bottom:25px;
    border:1px solid transparent;
}

.error{
    background:rgba(239,68,68,0.15);
    color:#f87171;
    border-color:rgba(239,68,68,0.25);
}

.success{
    background:rgba(34,197,94,0.15);
    color:#4ade80;
    border-color:rgba(34,197,94,0.25);
}

/*
|--------------------------------------------------------------------------
| FORM
|--------------------------------------------------------------------------
*/

.form-group{
    margin-bottom:22px;
}

.form-label{
    display:block;
    margin-bottom:10px;
    color:#cbd5e1;
    font-weight:500;
}

.input-box{
    position:relative;
}

.input-box i{
    position:absolute;
    left:18px;
    top:50%;
    transform:translateY(-50%);
    color:#94a3b8;
}

.form-control{
    width:100%;
    padding:17px 18px 17px 52px;
    border:none;
    border-radius:16px;
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
    color:white;
    font-size:15px;
    outline:none;
    transition:0.3s ease;
}

.form-control:focus{
    border-color:#38bdf8;
    box-shadow:0 0 0 4px rgba(56,189,248,0.15);
}

.form-control::placeholder{
    color:#64748b;
}

/*
|--------------------------------------------------------------------------
| PASSWORD RULES
|--------------------------------------------------------------------------
*/

.password-rules{
    margin-top:12px;
    color:#94a3b8;
    font-size:13px;
    line-height:1.8;
}

/*
|--------------------------------------------------------------------------
| BUTTON
|--------------------------------------------------------------------------
*/

.register-btn{
    width:100%;
    padding:17px;
    border:none;
    border-radius:16px;
    background:linear-gradient(135deg,#0ea5e9,#2563eb);
    color:white;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s ease;
    margin-top:10px;
    margin-bottom:25px;
}

.register-btn:hover{
    transform:translateY(-3px);
    box-shadow:0 18px 40px rgba(37,99,235,0.35);
}

/*
|--------------------------------------------------------------------------
| FOOTER
|--------------------------------------------------------------------------
*/

.footer{
    text-align:center;
    color:#94a3b8;
}

.footer a{
    color:#38bdf8;
    text-decoration:none;
    font-weight:600;
}

/*
|--------------------------------------------------------------------------
| MOBILE
|--------------------------------------------------------------------------
*/

@media(max-width:950px){

    .register-container{
        grid-template-columns:1fr;
    }

    .left-panel{
        display:none;
    }

    .right-panel{
        padding:40px 30px;
    }

    .form-header h2{
        font-size:32px;
    }
}

</style>

</head>

<body>

<!-- BACKGROUND GLOW -->

<div class="bg-glow glow1"></div>
<div class="bg-glow glow2"></div>

<!-- REGISTER CONTAINER -->

<div class="register-container">

    <!-- LEFT PANEL -->

    <div class="left-panel">

        <div class="logo">
            Team<span>It</span>
        </div>

        <h1>
            Build Better Projects Together
        </h1>

        <p>
            Join TeamIt and experience a smarter way to manage projects,
            assign tasks, collaborate with teams and monitor progress.
        </p>

        <div class="features">

            <div class="feature">
                <i class="fa-solid fa-folder-open"></i>
                Unlimited project workspaces
            </div>

            <div class="feature">
                <i class="fa-solid fa-users"></i>
                Team collaboration system
            </div>

            <div class="feature">
                <i class="fa-solid fa-list-check"></i>
                Task tracking & deadlines
            </div>

            <div class="feature">
                <i class="fa-solid fa-chart-line"></i>
                Productivity analytics
            </div>

        </div>

    </div>

    <!-- RIGHT PANEL -->

    <div class="right-panel">

        <div class="form-header">

            <h2>
                Create Account 🚀
            </h2>

            <p>
                Register to start collaborating with your team.
            </p>

        </div>

        <!-- ALERTS -->

        <?php if(!empty($error)): ?>

            <div class="alert error">
                <?php echo $error; ?>
            </div>

        <?php endif; ?>

        <?php if(!empty($success)): ?>

            <div class="alert success">
                <?php echo $success; ?>
            </div>

        <?php endif; ?>

        <!-- FORM -->

        <form method="POST">

            <!-- FULL NAME -->

            <div class="form-group">

                <label class="form-label">
                    Full Name
                </label>

                <div class="input-box">

                    <i class="fa-solid fa-user"></i>

                    <input type="text"
                           name="name"
                           class="form-control"
                           placeholder="Enter your full name"
                           required>

                </div>

            </div>

            <!-- EMAIL -->

            <div class="form-group">

                <label class="form-label">
                    Email Address
                </label>

                <div class="input-box">

                    <i class="fa-solid fa-envelope"></i>

                    <input type="email"
                           name="email"
                           class="form-control"
                           placeholder="Enter your email"
                           required>

                </div>

            </div>

            <!-- PASSWORD -->

            <div class="form-group">

                <label class="form-label">
                    Password
                </label>

                <div class="input-box">

                    <i class="fa-solid fa-lock"></i>

                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Create a password"
                           required>

                </div>

                <div class="password-rules">
                    • Minimum 6 characters<br>
                    • Use strong passwords for better security
                </div>

            </div>

            <!-- CONFIRM PASSWORD -->

            <div class="form-group">

                <label class="form-label">
                    Confirm Password
                </label>

                <div class="input-box">

                    <i class="fa-solid fa-shield-halved"></i>

                    <input type="password"
                           name="confirm_password"
                           class="form-control"
                           placeholder="Confirm your password"
                           required>

                </div>

            </div>

            <!-- BUTTON -->

            <button type="submit"
                    name="register"
                    class="register-btn">

                <i class="fa-solid fa-user-plus"></i>
                Create Account

            </button>

        </form>

        <!-- FOOTER -->

        <div class="footer">

            Already have an account?

            <a href="login.php">
                Login Here
            </a>

        </div>

    </div>

</div>

</body>
</html>