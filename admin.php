<?php
//Author: Raiyat Haque
//admin pages for Campus Marketplace

include_once("database/db_connect.php");
include_once("util/auth.php");
include_once("util/admin.php");

requireAdmin();

include("views/partials/header.php");
print "<main class='container py-4'>\n";
print "<h1>Admin</h1>\n";

// a report button was clicked
if(isset($_GET['op']) && $_GET['op'] == 'report'){
    handleReport($db);
}

showStats($db);
showReports($db);
print "</main>\n";
include("views/partials/footer.php");
?>