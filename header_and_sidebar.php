<?php include'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4D Solution</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <div onclick="drawer()" class="menu">
            <img src="images/4Dlogo.jpeg" alt="" class="none">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <div class="text">
            <marquee class="no" scrollamount="3" behavior="" direction="">
                4D Solution Is Honest and One Of the best Bussiness Sulotion</marquee>
            <button class="none">Home</button>
        </div>
    </div>
    <div class="sidebar">
        <div class="account">
            <img src="images/4Dlogo.jpeg" alt=""class="no">
            <p class="no">4D Solution</p>
            <hr class="no">
        </div>
        <div class="items">
            <div class="sidebar_button">
                <img src="images/home_icon.png" alt="">
                <span> <a href="index.php">Home</a> </span>
            </div>
            <div class="sidebar_button">
                <img src="images/user.png" alt="">
                <span><a href="employee_page.php">Employee</a> </span>
            </div>
            <div onclick="window.location.href='test.php';" class="sidebar_button">
                <img src="images/dashbord.png" alt="">
                <span>Test</span>
            </div>
            <div class="sidebar_button">
                <img src="images/dashbord.png" alt="">
                <span>Test View</span>
            </div>
            <div class="sidebar_button">
                <img src="images/dashbord.png" alt="">
                <span>DashBoard</span>
            </div>
            <div class="sidebar_button">
                <img src="images/call.png" alt="">
                <span>Call Employee</span>
            </div>
            <div class="sidebar_button">
                <img src="images/setting.png" alt="">
                <span>Setting</span>
            </div>
            <div class="sidebar_button">
                <img src="images/about.png" alt="">
                <span>About Us</span>
            </div>

        </div>
    </div>



<script src="script.js"></script>
</body>
</html>