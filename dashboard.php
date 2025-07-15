<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IMS Dashboard - Inventory Management System</title>
    <link rel="stylesheet" type="text/css" href="css/login.css">
    <script src="https://use.fontawesome.com/0c7a3095b5.js"></script>
</head>
<body>
 <div id="dashboardmaincontainer">
    <div class="dashboard_sidebar" id="dashboard_sidebar">
        <h3 class="dashboard_logo" id="dashboard_logo">IMS</h3>
        <div class="dashboard_sidebar_user">
            <img src="images/3.jpg" alt="User image." id="userimage"/>
            <span><?= htmlspecialchars($user['name']); ?></span>  <!-- Dynamically display user's name -->
        </div>

        <div class="dashboard_sidebar_menus">
            <ul class="dashboard_menu_lists">
                <li class="menuactive">
                    <a href="" ><i class="fa fa-dashboard"></i><span class="menutext">Dashboard</span></a>
                </li>
                <li>
                    <a href="" ><i class="fa fa-bullhorn"></i><span class="menutext">Campaigns</span></a>
                </li>
                <li>
                    <a href=""><i class="fa fa-dollar"></i><span class="menutext">Revenue Management</span></a>
                </li>
                <li>
                    <a href=""><i class="fa fa-book"></i><span class="menutext">Accounts Receivable</span></a>
                </li>
                <li>
                    <a href=""><i class="fa fa-gears"></i><span class="menutext">Configuration</span></a>
                </li>
                <li>
                    <a href=""><i class="fa fa-line-chart"></i><span class="menutext">Stats</span></a>
                </li>
            </ul>
        </div>
    </div>

    <div class="dashboard_content_container" id="dashboard_content_container">
        <div class="dashboard_content_topnav">
            <div class="topnav-left">
                <a href="#" id="togglebtn"><i class="fa fa-navicon"></i></a>
            </div>
            <div class="topnav-right">
                <a href="/database/logout.php" id="logoutbtn"><i class="fa fa-power-off"></i> Log-out</a>
            </div>
        </div>
        <div class="dashboard_content">
            <div class="dashboard_content_main">
                <!-- Your dashboard content goes here -->
            </div>
        </div>
    </div>
</div>

<script>
    const togglebtn = document.getElementById('togglebtn');
    const dashboard_sidebar = document.getElementById('dashboard_sidebar');
    const dashboard_content_container = document.getElementById('dashboard_content_container');
    const dashboard_logo = document.getElementById('dashboard_logo');
    const userimage = document.getElementById('userimage');

    let sidebarisopen = true;

    togglebtn.addEventListener('click', (event) => {
        event.preventDefault();

        const menuicons = document.getElementsByClassName('menutext');
        const menuList = document.getElementsByClassName('dashboard_menu_lists')[0];

        if (sidebarisopen) {
            dashboard_sidebar.style.width = '10%';
            dashboard_sidebar.style.transition = '0.5s all';
            dashboard_content_container.style.width = '90%';
            dashboard_logo.style.fontSize = '60px';
            userimage.style.width = '60px';
            dashboard_sidebar.classList.toggle('collapsed');

            for (let i = 0; i < menuicons.length; i++) {
                menuicons[i].style.display = 'none';
            }

            menuList.style.textAlign = 'center';
            sidebarisopen = false;
        } else {
            dashboard_sidebar.style.width = '20%';
            dashboard_content_container.style.width = '80%';
            dashboard_logo.style.fontSize = '80px';
            userimage.style.width = '80px';
            dashboard_sidebar.classList.toggle('collapsed');

            for (let i = 0; i < menuicons.length; i++) {
                menuicons[i].style.display = 'inline-block';
            }

            menuList.style.textAlign = 'left';
            sidebarisopen = true;
        }
    });
</script>
</body>
</html>
