<?php
// Authors: Raiyat Haque, Abiral Shrestha
// functions for the admin pages: stats, report queue and manage users
// Abiral Shrestha: added the transaction to handleReport

// Author: Raiyat Haque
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

// Author: Raiyat Haque
// shows the reports that still need an admin (open or under review)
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
        print "<tr><th>ID</th><th>Date</th><th>Reason</th><th>Details</th><th>Reported user</th><th>Listing</th><th>Reported by</th><th>Status</th><th>Action</th></tr>\n";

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
            print "<td><span class='status-badge status-$status'>$status</span></td>";

            //the action form for this report
            print "<td>\n";
            print "<form class='report-form' method='post' action='admin.php?op=report'>\n";
            print "<input type='hidden' name='report_id' value='$id'>\n";
            print "<input type='text' name='note' placeholder='Note for the record' required>\n";
            print "<input type='submit' name='decision' value='Dismiss'>\n";
            if(isset($row['reported_listing_id'])){
                print "<input type='submit' name='decision' value='Remove listing'>\n";
            }
            print "</form>\n";
            print "</td></tr>\n";
        }
        print "</table>\n";
        print "</div>\n";
    }
}

// Author: Raiyat Haque
// Fixed by: Abiral Shrestha (added a transaction so all the queries happen or none do)
// runs when an admin clicks Dismiss or Remove listing on a report
function handleReport($db){
    $reportId = $_POST['report_id'];
    $note = $_POST['note'];
    $decision = $_POST['decision'];
    $adminId = $_SESSION['uid'];

    $db->beginTransaction();
    try {
        $newStatus = "";
        if($decision == 'Dismiss'){
            $newStatus = 'dismissed';
        }
        else if($decision == 'Remove listing'){
            $newStatus = 'actioned';

            //find the listing this report is about
            $query = "SELECT reported_listing_id FROM reports WHERE report_id = ?";
            $res = $db->prepare($query);
            $res->execute([$reportId]);
            $row = $res->fetch();
            if($row === false || $row['reported_listing_id'] === null){
                throw new RuntimeException('The report does not reference a listing.');
            }
            $listingId = $row['reported_listing_id'];

            //hide the listing from the site
            $query = "UPDATE listings SET status = 'removed', updated_at = NOW() WHERE listing_id = ?";
            $res = $db->prepare($query);
            $res->execute([$listingId]);

            //log what the admin did
            $query = "INSERT INTO moderation_actions(admin_id, target_listing_id, report_id, action_type, reason, created_at)
                      VALUES (?,?,?, 'remove_listing', ?, NOW())";
            $res = $db->prepare($query);
            $res->execute([$adminId, $listingId, $reportId, $note]);
        }

        if($newStatus != ""){
            //close the report with who handled it and why
            $query = "UPDATE reports SET status = ?, reviewed_by = ?, resolution_note = ?, reviewed_at = NOW()
                      WHERE report_id = ? AND status IN ('open', 'under_review')";
            $res = $db->prepare($query);
            $res->execute([$newStatus, $adminId, $note, $reportId]);
            if($res->rowCount() !== 1){
                throw new RuntimeException('The report is no longer open for review.');
            }
        }
        $db->commit();
    } catch (Throwable $error) {
        if($db->inTransaction()){
            $db->rollBack();
        }
        throw $error;
    }
}

// Author: Raiyat Haque
// search box plus a table of users with warn / suspend / ban buttons
function showUsers($db){
    $search = "";
    if(isset($_GET['q'])){
        $search = $_GET['q'];
    }
    $query = "SELECT user_id, first_name, last_name, email, role, account_status
              FROM users
              WHERE first_name LIKE ? OR last_name LIKE ? OR email LIKE ?
              ORDER BY last_name";
    $like = "%$search%";
    $res = $db->prepare($query);
    $res->execute([$like, $like, $like]);
    $rows = $res->fetchAll();

    $safeSearch = htmlspecialchars($search);

    print "<h2 class='admin-heading'>Manage Users</h2>\n";
    print "<form class='user-search' method='get' action='admin.php'>\n";
    print "<input type='text' name='q' value='$safeSearch' placeholder='Search by name or email'>\n";
    print "<input type='submit' value='Search'>\n";
    print "</form>\n";

    if(count($rows) == 0){
        print "<p>No users found.</p>";
    }

    else{
        print "<div class='admin-card'>\n";
        print "<table class='table admin-table'>\n";
        print "<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Action</th></tr>\n";

        foreach($rows as $row){
            $id = $row['user_id'];
            $name = htmlspecialchars($row['first_name'] . " " . $row['last_name']);
            $email = htmlspecialchars($row['email']);
            $role = $row['role'];
            $status = $row['account_status'];

            print "<tr><td>$id</td><td>$name</td><td>$email</td><td>$role</td>";
            print "<td><span class='status-badge status-$status'>$status</span></td>";
            print "<td>\n";

            // no buttons for admins or for users who are already banned
            if($role == 'admin' || $status == 'banned'){
                print "-\n";
            }
            else{
                print "<form class='report-form user-form' method='post' action='admin.php?op=user'>\n";
                print "<input type='hidden' name='user_id' value='$id'>\n";
                print "<input type='text' name='note' placeholder='Reason' required>\n";
                print "<input type='submit' name='decision' value='Warn'>\n";
                print "<input type='submit' name='decision' value='Suspend'>\n";
                print "<input type='submit' name='decision' value='Ban'>\n";
                print "</form>\n";
            }
            print "</td></tr>\n";
        }
        print "</table>\n";
        print "</div>\n";
    }
}

// Author: Raiyat Haque
// runs when an admin clicks Warn, Suspend or Ban on a user
function handleUserAction($db){
    $userId = $_POST['user_id'];
    $note = $_POST['note'];
    $decision = $_POST['decision'];
    $adminId = $_SESSION['uid'];
    
    //only students can be warned, suspended or banned, never an admin
    $query = "SELECT role FROM users WHERE user_id = ?";
    $res = $db->prepare($query);
    $res->execute([$userId]);
    $row = $res->fetch();
    if($row == false || $row['role'] != 'student'){
        return;
    }

    $actionType = "";
    $newStatus = "";

    if($decision == 'Warn'){
        $actionType = 'warn';
    }

    if($decision == 'Suspend'){
        $actionType = 'suspend';
        $newStatus = 'suspended';
    }
    
    else if($decision == 'Ban'){
        $actionType = 'ban';
        $newStatus = 'banned';
    }

    // suspend and ban change the account, warn does not
    if($newStatus != ""){
        $query = "UPDATE users SET account_status = ? WHERE user_id = ?";
        $res = $db->prepare($query);
        $res->execute([$newStatus, $userId]);
    }

    //log every action
    if($actionType != ""){
        $query = "INSERT INTO moderation_actions (admin_id, target_user_id, action_type, reason, created_at)
                   VALUES (?, ?, ?, ?, NOW())";
        $res =  $db->prepare($query);
        $res->execute([$adminId, $userId, $actionType, $note]);
    }
}
?>