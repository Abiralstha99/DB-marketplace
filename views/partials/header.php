<?php
// Authors: Abiral Shrestha, Raiyat Haque, Nick Pinto
// nav bar at the top of every page
// Raiyat Haque: added session and the Log In / Log Out link
// Raiyat Haque: added the Admin link, only shown to admins
include_once(__DIR__ . "/../../util/auth.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Candal&family=Fira+Code:wght@300..700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Lora:ital,wght@0,400..700;1,400..700&family=Manrope:wght@200..800&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Tilt+Prism&display=swap" rel="stylesheet">
</head>
<body>
    <header class="site-header border-bottom">
        <nav class="site-nav container-fluid">
            <div class="logo">
                <img src="assets/images/gettysburg-logo.png" alt="Gettysburg Logo">
                <span>Campus Marketplace</span>
            </div>

            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="deals.php">My Deals</a> <!-- Nick Pinto: buy and sell tabs, replaces My Listings and My Offers -->
                <a href="index.php?action=addListing">Sell an Item</a>

                <!-- greeting and Log In / Log Out sit together, set apart from the page links -->
                <div class="nav-account">
                <?php
                    if (isset($_SESSION['uid'])) {
                        if($_SESSION['role'] == 'admin'){
                            print "<a href='admin.php'>Admin</a>\n";
                        }
                        $name = htmlspecialchars($_SESSION['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                        print "<span class='nav-greeting'>Hi, <strong>$name</strong></span>\n";
                        print "<a class='nav-button nav-button-outline' href='logout.php'>Log Out</a>\n";
                    }
                    else {
                        print "<a class='nav-button' href='login.php'>Log In</a>\n";
                    }
                ?>
                </div>
            </div>
        </nav>
    </header>
