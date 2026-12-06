<?php
//Author: Raiyat Haque
//admin pages for Campus Marketplace

include_once("database/db_connect.php");
include_once("util/auth.php");

requireAdmin();

include("views/partials/header.php");
print "<main class='container py-4'><h1>Admin</h1></main>\n";
include("views/partials/footer.php");
?>