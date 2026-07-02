<?php
session_start();
include("config/db.php");

/*
|--------------------------------------------------------------------------
| REDIRECT IF LOGGED IN
|--------------------------------------------------------------------------
*/

if(isset($_SESSION['user_id'])){
    header("Location: dashboard.php");
    exit();
}

/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

$error = "";

if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if(empty($email) || empty($password)){

        $error = "Please fill in all fields.";

    } else {

        $result = $conn->query("
            SELECT * FROM users
            WHERE email='$email'
        ");

        if($result->num_rows > 0){

            $user = $result->fetch_assoc();

            if(password_verify($password, $user['password_hash'])){

                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['role'] = $user['role'];

                header("Location: dashboard.php");
                exit();

            } else {

                $error = "Incorrect password.";
            }

        } else {

            $error = "Account not found.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login | TeamIt</title>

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
    url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=2071&auto=format&fit=crop') center/cover;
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
| LOGIN CONTAINER
|--------------------------------------------------------------------------
*/

.login-container{
    width:100%;
    max-width:1100px;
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
| ALERT
|--------------------------------------------------------------------------
*/

.alert{
    padding:15px;
    border-radius:14px;
    margin-bottom:25px;
    background:rgba(239,68,68,0.15);
    color:#f87171;
    border:1px solid rgba(239,68,68,0.25);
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
| OPTIONS
|--------------------------------------------------------------------------
*/

.options{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
    flex-wrap:wrap;
    gap:15px;
}

.remember{
    display:flex;
    align-items:center;
    gap:10px;
    color:#cbd5e1;
    font-size:14px;
}

.forgot{
    color:#38bdf8;
    text-decoration:none;
    font-size:14px;
}

/*
|--------------------------------------------------------------------------
| BUTTON
|--------------------------------------------------------------------------
*/

.login-btn{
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
    margin-bottom:25px;
}

.login-btn:hover{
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

    .login-container{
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

<!-- BACKGROUND EFFECT -->

<div class="bg-glow glow1"></div>
<div class="bg-glow glow2"></div>

<!-- LOGIN CONTAINER -->

<div class="login-container">

    <!-- LEFT -->

    <div class="left-panel">

        <div class="logo">
            Team<span>It</span>
        </div>

        <h1>
            Project Management Made Smarter
        </h1>

        <p>
            Collaborate with your team, manage tasks efficiently,
            track project progress and boost productivity with TeamIt.
        </p>

        <div class="features">

            <div class="feature">
                <i class="fa-solid fa-diagram-project"></i>
                Manage unlimited projects
            </div>

            <div class="feature">
                <i class="fa-solid fa-users"></i>
                Collaborate with teams
            </div>

            <div class="feature">
                <i class="fa-solid fa-list-check"></i>
                Track tasks & deadlines
            </div>

            <div class="feature">
                <i class="fa-solid fa-comments"></i>
                Real-time project discussions
            </div>

        </div>

    </div>

    <!-- RIGHT -->

    <div class="right-panel">

        <div class="form-header">

            <h2>
                Welcome Back 👋
            </h2>

            <p>
                Login to continue managing your projects.
            </p>

        </div>

        <!-- ERROR -->

        <?php if(!empty($error)): ?>

            <div class="alert">
                <?php echo $error; ?>
            </div>

        <?php endif; ?>

        <!-- FORM -->

        <form method="POST">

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

            <div class="form-group">

                <label class="form-label">
                    Password
                </label>

                <div class="input-box">

                    <i class="fa-solid fa-lock"></i>

                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Enter your password"
                           required>

                </div>

            </div>

            <div class="options">

                <label class="remember">

                    <input type="checkbox">

                    Remember Me

                </label>

                <a href="#" class="forgot">
                    Forgot Password?
                </a>

            </div>

            <button type="submit"
                    name="login"
                    class="login-btn">

                <i class="fa-solid fa-right-to-bracket"></i>
                Login to TeamIt

            </button>

        </form>

        <!-- FOOTER -->

        <div class="footer">

            Don't have an account?

            <a href="register.php">
                Create Account
            </a>

        </div>

    </div>

</div>

</body>
</html>