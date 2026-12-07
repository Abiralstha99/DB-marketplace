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

//shows the reports that still need an admin action e.g open or under review
function showReports($db){
    $query = "SELECT r.report_id, r.reason, r.details, r.status, r.created_at, r.reported_listing_id, rep.first_name AS reporter_name,
    u.first_name AS reported_first, u.last_name AS reported_last
            FROM reports AS r JOIN users AS rep ON r.reporter_id = rep.user_id JOIN users AS u ON r.reported_user_id = u.user_id
            WHERE r.status = 'open' OR r.status = 'under_review'
            ORDER BY r.created_at";
    $res = $db->prepare($query);
    $res->execute();
    $rows = $res->fetchAll();

    print "<h2 class='admin-heading'>Report Queue</h2>\n";

    if(count($rows) == 0){
        print "<p>No reports to review.</p>\n";
    }
    else{
        //Design
        print "<div class='admin-card'>\n";
        print "<table class='table admin-table'>\n";
        print "<tr><th>ID</th><th>Date</th><th>Reason</th><th>Details</th><th>Reported user</th><th>Listing</th><th>Reported by</th><th>Status</th></tr>\n";

        foreach($rows as $row){
            $id = $row['report_id'];
            $date = $row['created_at'];
            $reason = $row['reason'];
            $details = htmlspecialchars($row['details']);
            $reported = htmlspecialchars($row['reported_first'] . " " . $row['reported_last']);
            $reporter = htmlspecialchars($row['reporter_name']);
            $status = $row['status'];

            if(isset($row['reported_listing_id'])){
                $listing = "#" . $row['reported_listing_id'];
            }
            else{
                $listing = "-";
            }

            print "<tr><td>$id</td><td>$date</td>";
            print "<td><span class='reason-pill'>$reason</span></td>";
            print "<td>$details</td><td>$reported</td><td>$listing</td><td>$reporter</td>";
            print "<td><span class='status-badge status-$status'>$status</span></td></tr>\n";
        }
        print "</table>\n";
        print "</div>\n";
    }
}
?>