<?php
//Author: Raiyat Haque
//admin pages for Campus Marketplace

include_once("database/db_connect.php");
include_once("util/auth.php");
include_once("util/admin.php");

requireAdmin();

// a report button was clicked: do it, then reload the page
// so that refreshing the page does not run the action again
if(isset($_GET['op']) && $_GET['op'] == 'report'){
    handleReport($db);
    header("Location: admin.php?msg=updated");
    exit();
}

// a warn / suspend / ban button was clicked, same idea
if(isset($_GET['op']) && $_GET['op'] == 'user'){
    handleUserAction($db);
    header("Location: admin.php?msg=user");
    exit();
}

include("views/partials/header.php");
print "<main class='container py-4'>\n";
print "<h1>Admin</h1>\n";

if(isset($_GET['msg'])){
    if($_GET['msg'] == 'user'){
        print "<p class='admin-message'>User updated.</p>\n";
    }
    else{
        print "<p class='admin-message'>Report updated.</p>\n";
    }
}

showStats($db);
showReports($db);
showUsers($db);
print "</main>\n";
include("views/partials/footer.php");
?>