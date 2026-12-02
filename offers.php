<?php
// Author: Nick Pinto
// offers page: shows the status of every offer the user made as a buyer,
// and every offer made on the listings the user is selling

include_once("database/db_connect.php");
include_once("util/auth.php");     // starts the session, has requireLogin()
include_once("util/offers.php");   // getOffersIMade() and getOffersOnMyListings()

// only logged in users can see their offers
requireLogin();

$uid = $_SESSION['uid'];

// one query for each table on the page
$offersIMade      = getOffersIMade($db, $uid);
$offersOnListings = getOffersOnMyListings($db, $uid);


// prints one table of offers
// $offers is the returned array of rows from one of the functions in util/offers.php
// $otherPerson is the column heading for the other person: "Seller" or "Buyer"
function showOfferTable($offers, $uid, $otherPerson) {

    if (count($offers) == 0) {
        print "<p>No offers yet.</p>\n";
        return;
    }
?>
    <table border="1">
    <tr>
        <th>Item</th>
        <th><?= $otherPerson ?></th>
        <th>Asking</th>
        <th>Offer</th>
        <th>Made by</th>
        <th>Note</th>
        <th>Status</th>
        <th>Date</th>
    </tr>
<?php
    foreach ($offers as $offer) {

        // htmlspecialchars stops text typed by users from being read as HTML
        $title = htmlspecialchars($offer['title']);
        $name  = htmlspecialchars($offer['first_name'] . " " . $offer['last_name']);
        $note  = htmlspecialchars($offer['note'] ?? "");   // note can be NULL

        // a counter offer is made by the seller, so this is not always the buyer
        if ($offer['made_by_id'] == $uid) {
            $madeBy = "You";
        }
        else {
            $madeBy = $otherPerson;
        }

        print "<tr>\n";
        print "<td>$title</td>\n";
        print "<td>$name</td>\n";
        print "<td>$" . $offer['asking_price'] . "</td>\n";
        print "<td>$" . $offer['amount'] . "</td>\n";
        print "<td>$madeBy</td>\n";
        print "<td>$note</td>\n";
        print "<td>" . $offer['status'] . "</td>\n";
        print "<td>" . $offer['created_at'] . "</td>\n";
        print "</tr>\n";
    }

    print "</table>\n";
}


include("views/partials/header.php");
?>


<h1>My Offers</h1>

<h2>Offers I made</h2>
<?php showOfferTable($offersIMade, $uid, "Seller"); ?>

<h2>Offers on my listings</h2>
<?php showOfferTable($offersOnListings, $uid, "Buyer"); ?>


<?php
include("views/partials/footer.php");
?>
