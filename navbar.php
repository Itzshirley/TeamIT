<?php

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

include_once("config/db.php");

if(!isset($_SESSION['user_id'])){
    return;
}

$user_id = $_SESSION['user_id'];

/*
|--------------------------------------------------------------------------
| UNREAD NOTIFICATION COUNT
|--------------------------------------------------------------------------
*/

$notificationCount = $conn->query("

    SELECT COUNT(*) as total

    FROM notifications

    WHERE user_id='$user_id'

    AND is_read=0

")->fetch_assoc()['total'];

/*
|--------------------------------------------------------------------------
| GET LATEST NOTIFICATIONS
|--------------------------------------------------------------------------
*/

$notifications = $conn->query("

    SELECT *

    FROM notifications

    WHERE user_id='$user_id'

    ORDER BY created_at DESC

    LIMIT 10

");

?>

<style>

/*
|--------------------------------------------------------------------------
| NAVBAR NOTIFICATIONS
|--------------------------------------------------------------------------
*/

.notification-wrapper{

    position:relative;

    width:100%;

    margin-top:10px;

    margin-bottom:25px;
}

.notification-btn{

    width:100%;

    background:rgba(255,255,255,0.05);

    border:1px solid rgba(255,255,255,0.08);

    color:white;

    padding:14px 18px;

    border-radius:16px;

    cursor:pointer;

    display:flex;

    align-items:center;

    justify-content:space-between;

    transition:0.3s;
}

.notification-btn:hover{

    background:rgba(255,255,255,0.08);
}

.notification-left{

    display:flex;

    align-items:center;

    gap:12px;
}

.notification-count{

    background:#ef4444;

    color:white;

    font-size:12px;

    font-weight:600;

    min-width:22px;

    height:22px;

    border-radius:50%;

    display:flex;

    align-items:center;

    justify-content:center;
}

.notification-dropdown{

    position:absolute;

    top:70px;

    left:0;

    width:100%;

    max-height:420px;

    overflow-y:auto;

    background:#111827;

    border:1px solid rgba(255,255,255,0.08);

    border-radius:22px;

    padding:15px;

    display:none;

    z-index:999;

    box-shadow:0 20px 40px rgba(0,0,0,0.4);
}

.notification-dropdown.show{

    display:block;
}

.notification-item{

    padding:14px;

    border-radius:14px;

    background:rgba(255,255,255,0.04);

    margin-bottom:12px;

    transition:0.3s;
}

.notification-item:hover{

    background:rgba(255,255,255,0.08);
}

.notification-message{

    font-size:14px;

    line-height:1.5;

    margin-bottom:8px;
}

.notification-time{

    font-size:12px;

    color:#94a3b8;
}

.empty-notification{

    text-align:center;

    color:#94a3b8;

    padding:20px;
}

/*
|--------------------------------------------------------------------------
| SCROLLBAR
|--------------------------------------------------------------------------
*/

.notification-dropdown::-webkit-scrollbar{

    width:6px;
}

.notification-dropdown::-webkit-scrollbar-thumb{

    background:#334155;

    border-radius:20px;
}

</style>

<!-- NOTIFICATIONS -->

<div class="notification-wrapper">

    <button class="notification-btn"
    id="notificationToggle">

        <div class="notification-left">

            <i class="fa-solid fa-bell"></i>

            <span>
                Notifications
            </span>

        </div>

        <?php if($notificationCount > 0): ?>

            <div class="notification-count">

                <?php echo $notificationCount; ?>

            </div>

        <?php endif; ?>

    </button>

    <!-- DROPDOWN -->

    <div class="notification-dropdown"
    id="notificationDropdown">

        <?php

        if($notifications->num_rows > 0){

            while($notification =
            $notifications->fetch_assoc()){

        ?>

            <div class="notification-item">

                <div class="notification-message">

                    <?php
                    echo htmlspecialchars(
                        $notification['message']
                    );
                    ?>

                </div>

                <div class="notification-time">

                    <?php
                    echo date(
                        "M d, Y - H:i",
                        strtotime(
                            $notification['created_at']
                        )
                    );
                    ?>

                </div>

            </div>

        <?php

            }

        }else{

            echo "
            <div class='empty-notification'>
                No notifications yet.
            </div>
            ";

        }

        /*
        |--------------------------------------------------------------------------
        | MARK AS READ
        |--------------------------------------------------------------------------
        */

        $conn->query("
            UPDATE notifications
            SET is_read=1
            WHERE user_id='$user_id'
        ");

        ?>

    </div>

</div>

<script>

/*
|--------------------------------------------------------------------------
| TOGGLE NOTIFICATION DROPDOWN
|--------------------------------------------------------------------------
*/

const notificationToggle =
document.getElementById(
    'notificationToggle'
);

const notificationDropdown =
document.getElementById(
    'notificationDropdown'
);

notificationToggle.addEventListener(
    'click',
    () => {

        notificationDropdown.classList.toggle(
            'show'
        );

    }
);

/*
|--------------------------------------------------------------------------
| CLOSE WHEN CLICKING OUTSIDE
|--------------------------------------------------------------------------
*/

document.addEventListener(
    'click',
    function(event){

        if(
            !notificationToggle.contains(event.target)
            &&
            !notificationDropdown.contains(event.target)
        ){

            notificationDropdown.classList.remove(
                'show'
            );

        }

    }
);

</script>