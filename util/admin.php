<?php
//Author: Raiyat Haque
//functions for the admin pages

// shows 3 numbers: new listings this week, items sold, open reports

function showStats($db){
    $query = "SELECT COUNT(*) AS n FROM listings WHERE DATEDIFF(NOW(), created_at) <= 7";
    $res = $db->prepare($query);
    $res->execute();
    $row = $res->fetch();
    $newListings = $row['n'];

    $query = "SELECT COUNT(*) AS n FROM listings WHERE status = 'sold'";
    $res = $db->prepare($query);
    $res->execute();
    $row = $res->fetch();
    $sold = $row['n'];

    $query = "SELECT COUNT(*) AS n FROM reports WHERE status = 'open'";
    $res = $db->prepare($query);
    $res->execute();
    $row = $res->fetch();
    $openReports = $row['n'];

    //Design
    print "<h2 class='admin-heading'>Stats</h2>\n";
    print "<div class='stats-row'>\n";

    print "<div class='stat-card'>\n";
    print "<div class='stat-number'>$newListings</div>\n";
    print "<div class='stat-label'>New listings (last 7 days)</div>\n";
    print "</div>\n";

    print "<div class='stat-card'>\n";
    print "<div class='stat-number'>$sold</div>\n";
    print "<div class='stat-label'>Items sold</div>\n";
    print "</div>\n";

    print "<div class='stat-card stat-card-alert'>\n";
    print "<div class='stat-number'>$openReports</div>\n";
    print "<div class='stat-label'>Open reports</div>\n";
    print "</div>\n";

    print "</div>\n";
}
?>