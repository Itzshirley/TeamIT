<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>TeamIt | Project Management System</title>

<!-- GOOGLE FONTS -->

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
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

html{
    scroll-behavior:smooth;
}

body{
    font-family:'Poppins',sans-serif;
    background:#0f172a;
    color:white;
    overflow-x:hidden;
}

/*
|--------------------------------------------------------------------------
| BACKGROUND EFFECTS
|--------------------------------------------------------------------------
*/

.bg-glow{
    position:absolute;
    width:500px;
    height:500px;
    border-radius:50%;
    filter:blur(120px);
    z-index:0;
}

.glow1{
    background:rgba(14,165,233,0.18);
    top:-150px;
    left:-120px;
}

.glow2{
    background:rgba(37,99,235,0.18);
    top:300px;
    right:-150px;
}

.glow3{
    background:rgba(168,85,247,0.14);
    bottom:-150px;
    left:40%;
}

/*
|--------------------------------------------------------------------------
| NAVBAR
|--------------------------------------------------------------------------
*/

.navbar{
    width:100%;
    padding:22px 7%;
    display:flex;
    justify-content:space-between;
    align-items:center;
    position:fixed;
    top:0;
    z-index:1000;
    background:rgba(15,23,42,0.75);
    backdrop-filter:blur(18px);
    border-bottom:1px solid rgba(255,255,255,0.05);
}

.logo{
    font-size:34px;
    font-weight:800;
    color:#38bdf8;
}

.logo span{
    color:white;
}

.nav-links{
    display:flex;
    gap:30px;
    align-items:center;
}

.nav-links a{
    text-decoration:none;
    color:#cbd5e1;
    font-size:15px;
    transition:0.3s;
}

.nav-links a:hover{
    color:#38bdf8;
}

.nav-btn{
    background:linear-gradient(135deg,#0ea5e9,#2563eb);
    padding:12px 22px;
    border-radius:14px;
    color:white !important;
    font-weight:600;
}

.nav-btn:hover{
    transform:translateY(-2px);
}

/*
|--------------------------------------------------------------------------
| HERO SECTION
|--------------------------------------------------------------------------
*/

.hero{
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:120px 7% 80px;
    position:relative;
    z-index:2;
}

.hero-container{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:70px;
    align-items:center;
}

.hero-text h4{
    display:inline-block;
    padding:10px 18px;
    border-radius:30px;
    background:rgba(14,165,233,0.12);
    border:1px solid rgba(56,189,248,0.18);
    color:#38bdf8;
    margin-bottom:25px;
    font-size:14px;
}

.hero-text h1{
    font-size:68px;
    line-height:1.1;
    margin-bottom:25px;
    font-weight:800;
}

.hero-text p{
    color:#94a3b8;
    font-size:18px;
    line-height:1.9;
    margin-bottom:40px;
}

.hero-buttons{
    display:flex;
    gap:20px;
    flex-wrap:wrap;
}

.btn{
    padding:16px 28px;
    border-radius:16px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s ease;
    display:inline-flex;
    align-items:center;
    gap:10px;
}

.btn-primary{
    background:linear-gradient(135deg,#0ea5e9,#2563eb);
    color:white;
}

.btn-primary:hover{
    transform:translateY(-4px);
    box-shadow:0 18px 40px rgba(37,99,235,0.35);
}

.btn-secondary{
    border:1px solid rgba(255,255,255,0.08);
    background:rgba(255,255,255,0.04);
    color:white;
}

.btn-secondary:hover{
    background:rgba(255,255,255,0.08);
}

/*
|--------------------------------------------------------------------------
| HERO IMAGE
|--------------------------------------------------------------------------
*/

.hero-image{
    position:relative;
}

.dashboard-preview{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
    backdrop-filter:blur(20px);
    border-radius:30px;
    padding:30px;
    box-shadow:0 25px 60px rgba(0,0,0,0.45);
}

.preview-top{
    display:flex;
    justify-content:space-between;
    margin-bottom:25px;
}

.preview-card{
    background:rgba(255,255,255,0.04);
    border-radius:20px;
    padding:20px;
    margin-bottom:20px;
}

.preview-card h3{
    margin-bottom:10px;
}

.preview-card p{
    color:#94a3b8;
    font-size:14px;
}

.progress{
    width:100%;
    height:10px;
    background:rgba(255,255,255,0.08);
    border-radius:30px;
    overflow:hidden;
    margin-top:15px;
}

.progress-bar{
    width:78%;
    height:100%;
    background:linear-gradient(90deg,#0ea5e9,#2563eb);
}

/*
|--------------------------------------------------------------------------
| STATS
|--------------------------------------------------------------------------
*/

.stats{
    padding:40px 7% 80px;
    position:relative;
    z-index:2;
}

.stats-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:25px;
}

.stat-card{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
    border-radius:24px;
    padding:35px;
    text-align:center;
    transition:0.3s ease;
}

.stat-card:hover{
    transform:translateY(-8px);
}

.stat-card i{
    font-size:32px;
    margin-bottom:20px;
    color:#38bdf8;
}

.stat-card h2{
    font-size:42px;
    margin-bottom:10px;
}

.stat-card p{
    color:#94a3b8;
}

/*
|--------------------------------------------------------------------------
| FEATURES
|--------------------------------------------------------------------------
*/

.features{
    padding:100px 7%;
    position:relative;
    z-index:2;
}

.section-title{
    text-align:center;
    margin-bottom:70px;
}

.section-title h2{
    font-size:52px;
    margin-bottom:20px;
}

.section-title p{
    color:#94a3b8;
    max-width:700px;
    margin:auto;
    line-height:1.8;
}

.features-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:30px;
}

.feature-card{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
    border-radius:28px;
    padding:35px;
    transition:0.35s ease;
}

.feature-card:hover{
    transform:translateY(-10px);
    border-color:rgba(56,189,248,0.35);
}

.feature-icon{
    width:75px;
    height:75px;
    border-radius:20px;
    background:linear-gradient(135deg,#0ea5e9,#2563eb);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:28px;
    margin-bottom:25px;
}

.feature-card h3{
    font-size:24px;
    margin-bottom:15px;
}

.feature-card p{
    color:#94a3b8;
    line-height:1.8;
}

/*
|--------------------------------------------------------------------------
| SHOWCASE
|--------------------------------------------------------------------------
*/

.showcase{
    padding:100px 7%;
}

.showcase-box{
    background:linear-gradient(135deg,#0ea5e9,#2563eb);
    border-radius:35px;
    padding:70px;
    text-align:center;
    position:relative;
    overflow:hidden;
}

.showcase-box h2{
    font-size:54px;
    margin-bottom:20px;
}

.showcase-box p{
    max-width:800px;
    margin:auto;
    line-height:1.9;
    color:#e0f2fe;
    margin-bottom:35px;
}

.showcase-btn{
    background:white;
    color:#2563eb;
    padding:16px 30px;
    border-radius:16px;
    text-decoration:none;
    font-weight:700;
    display:inline-flex;
    align-items:center;
    gap:10px;
    transition:0.3s;
}

.showcase-btn:hover{
    transform:translateY(-4px);
}

/*
|--------------------------------------------------------------------------
| FOOTER
|--------------------------------------------------------------------------
*/

.footer{
    padding:50px 7%;
    border-top:1px solid rgba(255,255,255,0.08);
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:20px;
}

.footer p{
    color:#94a3b8;
}

.footer-links{
    display:flex;
    gap:20px;
}

.footer-links a{
    color:#94a3b8;
    text-decoration:none;
}

.footer-links a:hover{
    color:#38bdf8;
}

/*
|--------------------------------------------------------------------------
| MOBILE
|--------------------------------------------------------------------------
*/

@media(max-width:1100px){

    .hero-container{
        grid-template-columns:1fr;
    }

    .hero-text{
        text-align:center;
    }

    .hero-buttons{
        justify-content:center;
    }

    .features-grid{
        grid-template-columns:1fr 1fr;
    }

    .stats-grid{
        grid-template-columns:1fr 1fr;
    }
}

@media(max-width:750px){

    .nav-links{
        display:none;
    }

    .hero{
        padding:130px 5% 80px;
    }

    .hero-text h1{
        font-size:46px;
    }

    .section-title h2{
        font-size:38px;
    }

    .features-grid{
        grid-template-columns:1fr;
    }

    .stats-grid{
        grid-template-columns:1fr;
    }

    .showcase-box{
        padding:40px 25px;
    }

    .showcase-box h2{
        font-size:36px;
    }

    .footer{
        flex-direction:column;
        text-align:center;
    }
}

</style>

</head>

<body>

<!-- BACKGROUND EFFECTS -->

<div class="bg-glow glow1"></div>
<div class="bg-glow glow2"></div>
<div class="bg-glow glow3"></div>

<!-- NAVBAR -->

<nav class="navbar">

    <div class="logo">
        Team<span>It</span>
    </div>

    <div class="nav-links">

        <a href="#features">Features</a>
        <a href="#stats">Statistics</a>
        <a href="#showcase">About</a>

        <a href="login.php" class="nav-btn">
            Login
        </a>

    </div>

</nav>

<!-- HERO -->

<section class="hero">

    <div class="hero-container">

        <div class="hero-text">

            <h4>
                🚀 Smart Team Collaboration Platform
            </h4>

            <h1>
                Manage Projects Smarter With TeamIt
            </h1>

            <p>
                TeamIt helps teams organize projects, manage tasks,
                collaborate effectively, track deadlines and boost
                productivity using a modern project management platform.
            </p>

            <div class="hero-buttons">

                <a href="login.php" class="btn btn-primary">

                    <i class="fa-solid fa-right-to-bracket"></i>

                    Login

                </a>

                <a href="register.php"
                   class="btn btn-secondary">

                    <i class="fa-solid fa-user-plus"></i>

                    Create Account

                </a>

            </div>

        </div>

        <div class="hero-image">

            <div class="dashboard-preview">

                <div class="preview-top">

                    <h2>Project Analytics</h2>

                    <i class="fa-solid fa-chart-pie"></i>

                </div>

                <div class="preview-card">

                    <h3>Website Redesign</h3>

                    <p>
                        Team collaboration project with deadline tracking.
                    </p>

                    <div class="progress">
                        <div class="progress-bar"></div>
                    </div>

                </div>

                <div class="preview-card">

                    <h3>Task Completion</h3>

                    <p>
                        78% of tasks completed successfully this month.
                    </p>

                </div>

                <div class="preview-card">

                    <h3>Team Productivity</h3>

                    <p>
                        Improve collaboration with smart workflow management.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- STATS -->

<section class="stats" id="stats">

    <div class="stats-grid">

        <div class="stat-card">

            <i class="fa-solid fa-folder-open"></i>

            <h2>500+</h2>

            <p>Projects Managed</p>

        </div>

        <div class="stat-card">

            <i class="fa-solid fa-users"></i>

            <h2>1K+</h2>

            <p>Team Collaborations</p>

        </div>

        <div class="stat-card">

            <i class="fa-solid fa-list-check"></i>

            <h2>10K+</h2>

            <p>Tasks Completed</p>

        </div>

        <div class="stat-card">

            <i class="fa-solid fa-chart-line"></i>

            <h2>95%</h2>

            <p>Productivity Growth</p>

        </div>

    </div>

</section>

<!-- FEATURES -->

<section class="features" id="features">

    <div class="section-title">

        <h2>
            Powerful Features
        </h2>

        <p>
            TeamIt provides all the tools teams need
            to manage projects efficiently and collaborate effectively.
        </p>

    </div>

    <div class="features-grid">

        <div class="feature-card">

            <div class="feature-icon">
                <i class="fa-solid fa-diagram-project"></i>
            </div>

            <h3>
                Project Management
            </h3>

            <p>
                Create and manage multiple collaborative projects
                with advanced organization and workflow tracking.
            </p>

        </div>

        <div class="feature-card">

            <div class="feature-icon">
                <i class="fa-solid fa-list-check"></i>
            </div>

            <h3>
                Smart Task Tracking
            </h3>

            <p>
                Assign tasks, monitor deadlines and track progress easily.
            </p>

        </div>

        <div class="feature-card">

            <div class="feature-icon">
                <i class="fa-solid fa-users"></i>
            </div>

            <h3>
                Team Collaboration
            </h3>

            <p>
                Communicate effectively with project members
                and collaborate seamlessly.
            </p>

        </div>

        <div class="feature-card">

            <div class="feature-icon">
                <i class="fa-solid fa-chart-pie"></i>
            </div>

            <h3>
                Analytics Dashboard
            </h3>

            <p>
                Monitor project progress and team productivity visually.
            </p>

        </div>

        <div class="feature-card">

            <div class="feature-icon">
                <i class="fa-solid fa-message"></i>
            </div>

            <h3>
                Real-Time Messaging
            </h3>

            <p>
                Keep teams connected with built-in communication tools.
            </p>

        </div>

        <div class="feature-card">

            <div class="feature-icon">
                <i class="fa-solid fa-shield-halved"></i>
            </div>

            <h3>
                Secure Access
            </h3>

            <p>
                Protect user data with secure authentication and permissions.
            </p>

        </div>

    </div>

</section>

<!-- SHOWCASE -->

<section class="showcase" id="showcase">

    <div class="showcase-box">

        <h2>
            The Future of Team Productivity
        </h2>

        <p>
            TeamIt simplifies collaboration and helps organizations
            complete projects faster using a modern digital workspace.
        </p>

        <a href="login.php" class="showcase-btn">

            <i class="fa-solid fa-arrow-right"></i>

            Login to Continue

        </a>

    </div>

</section>

<!-- FOOTER -->

<footer class="footer">

    <p>
        © 2026 TeamIt Project Management System. All Rights Reserved.
    </p>

    <div class="footer-links">

        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
        <a href="#features">Features</a>

    </div>

</footer>

</body>
</html>