<?php
// Author: Nick Pinto
// my deals page, has a Buy / Sell toggle at the top
// buy  = listings i made offers on
// sell = listings i'm selling

include_once("database/db_connect.php");
include_once("util/auth.php");     // starts the session, has requireLogin()
include_once("util/offers.php");   // the deal queries

// if nobody is logged in this sends them to login.php
requireLogin();

$uid = $_SESSION['uid'];

// same idea as $op in viewTitans.php
// buy by default, unless the url says deals.php?view=sell
$view = "buy";
if (isset($_GET['view'])) {
    $view = $_GET['view'];
}

// the tab we're on gets is-active, that's the class that makes a pill dark on the home page
// anything other than sell counts as buy
if ($view == "sell") {
    $buyClass  = "";
    $sellClass = "is-active";
}
else {
    $view      = "buy";
    $buyClass  = "is-active";
    $sellClass = "";
}

// $op is the answer to an offer, same as $op in viewTitans.php
// the forms post to deals.php?op=accept (or reject, counter) with the offer_id hidden in the form
$op = "view";
if (isset($_GET['op']) && isset($_POST['offer_id'])) {
    $op = $_GET['op'];
}

switch ($op) {
    case "accept":
        $_SESSION['deal_message'] = acceptOffer($db, $uid, $_POST['offer_id']);
        break;
    case "reject":
        $_SESSION['deal_message'] = rejectOffer($db, $uid, $_POST['offer_id']);
        break;
    case "counter":
        $_SESSION['deal_message'] = counterOffer($db, $uid, $_POST['offer_id'], $_POST['amount'], $_POST['note']);
        break;
    default:
        break;
}

// after an answer, reload the tab with a GET so refreshing the page doesn't send the form again
// the message is saved in the session and printed once below
if ($op != "view") {
    header("Location: deals.php?view=$view");
    exit();
}


// shows the buy tab, one card for each listing i made an offer on
function showBuyCards($db, $uid) {

    // keep only the newest offer for each listing 
    $rows = keepLatestOfferPerListing(getOffersIMade($db, $uid));

    if (count($rows) == 0) {
        print "<p class='listings-empty'>You haven't made any offers yet. <a href='index.php'>Browse listings</a></p>\n";
        return;
    }

    // listings-grid is the 3 column grid from the home page
    print "<div class='listings-grid'>\n";

    foreach ($rows as $row) {
        $id     = $row['listing_id'];
        $title  = htmlspecialchars($row['title']);   // so html in a title shows as text
        $price  = $row['asking_price'];
        $condition = str_replace("_", " ", $row['item_condition']);   // like_new -> like new
        $amount = $row['amount'];
        $status = $row['status'];
        $seller = htmlspecialchars($row['first_name'] . " " . $row['last_name']);

        // image_url is NULL when the seller didn't upload a photo
        if ($row['image_url'] == NULL) {
            $photo = "No photo attached";
        }
        else {
            $photo = "<img src='" . $row['image_url'] . "' alt=''>";
        }

        // the newest offer could be mine or a counter from the seller
        if ($row['made_by_id'] == $uid) {
            $who = "Your offer";
        }
        else {
            $who = "Seller's counter";
        }

        // what the card says, from the offer status and the listing status together
        // deleted listings stay in the table with status 'deleted', so we can still check them
        $listingStatus = $row['listing_status'];

        if ($status == "accepted") {
            $statusText = "Offer accepted";
        }
        else if ($listingStatus == "sold") {
            $statusText = "Item already sold";
        }
        else if ($listingStatus == "deleted" || $listingStatus == "removed") {
            $statusText = "Listing no longer available";
        }
        else if ($status == "rejected") {
            $statusText = "Offer declined";
        }
        else if ($status == "pending") {
            $statusText = "Pending";
        }
        else {
            $statusText = $status;   // withdrawn or expired
        }
?>
        <div class="listing-card">
            <!-- the top of the card links to the listing page Abiral is making -->
            <a class="deal-card" href="listing.php?id=<?php print $id; ?>">
                <div class="listing-card-image"><?php print $photo; ?></div>
                <div class="listing-condition"><?php print $condition; ?></div>
                <div class="listing-card-heading">
                    <h3><?php print $title; ?></h3>
                    <span class="listing-price">$<?php print $price; ?></span>
                </div>
            </a>
            <p class="listing-meta"><?php print $who; ?>: $<?php print $amount; ?> (<?php print $statusText; ?>)</p>
            <div class="listing-seller">Seller: <?php print $seller; ?></div>
        </div>
<?php
    }

    print "</div>\n";
}


// shows the sell tab, one card for each listing i'm selling
function showSellCards($db, $uid) {

    $rows = getMySellingListings($db, $uid);

    if (count($rows) == 0) {
        print "<p class='listings-empty'>You aren't selling anything yet. <a href='index.php?action=addListing'>Post an item</a></p>\n";
        return;
    }

    print "<div class='listings-grid'>\n";

    foreach ($rows as $row) {
        $id     = $row['listing_id'];
        $title  = htmlspecialchars($row['title']);
        $price  = $row['price'];
        $condition = str_replace("_", " ", $row['item_condition']);
        $count  = $row['offer_count'];
        $status = $row['status'];

        if ($row['image_url'] == NULL) {
            $photo = "No photo attached";
        }
        else {
            $photo = "<img src='" . $row['image_url'] . "' alt=''>";
        }
?>
        <div class="listing-card">
            <a class="deal-card" href="listing.php?id=<?php print $id; ?>">
                <div class="listing-card-image"><?php print $photo; ?></div>
                <div class="listing-condition"><?php print $condition; ?></div>
                <div class="listing-card-heading">
                    <h3><?php print $title; ?></h3>
                    <span class="listing-price">$<?php print $price; ?></span>
                </div>
            </a>
            <p class="listing-meta">Offers: <?php print $count; ?> (<?php print $status; ?>)</p>
<?php
        // edit and delete go to Abiral's code in index.php, same as his My Listings page
        // only active listings get them, no point changing something that already sold
        // the buttons use Abiral's nav-button style, same look as the Log Out button
        if ($status == "active") {
?>
            <div class="listing-seller deal-actions">
                <a class="nav-button nav-button-outline" href="index.php?action=editListing&listing_id=<?php print $id; ?>">Edit</a>
                <form method="post" action="index.php?action=deleteListing">
                    <input type="hidden" name="listing_id" value="<?php print $id; ?>">
                    <input class="nav-button nav-button-outline" type="submit" value="Delete">
                </form>
            </div>
<?php
        }

        print "</div>\n";
    }

    print "</div>\n";
}


// shows the offers waiting for my answer as a table, like showInbox in class
// each row has Accept, Reject and Counter forms that post back to this page with an $op
// $view picks the tab: offers on my listings (sell) or sellers' counters to me (buy)
function showWaitingOffers($db, $uid, $view) {

    $rows = getOffersWaitingOnMe($db, $uid, $view);

    // nothing waiting, so no table
    if (count($rows) == 0) {
        return;
    }

    printf("<h2 class='deal-waiting-title'>Waiting on you (%d)</h2>\n", count($rows));
?>

<table class="table deal-waiting">
<tr><th>Item</th><th>From</th><th>Asking</th><th>Offer</th><th>Note</th><th>Your answer</th></tr>

<?php
    foreach ($rows as $row) {
        $offerId = $row['offer_id'];
        $title   = htmlspecialchars($row['title']);
        $from    = htmlspecialchars($row['first_name'] . " " . $row['last_name']);
        $asking  = $row['asking_price'];
        $amount  = $row['amount'];
        $note    = htmlspecialchars($row['note'] ?? "");   // NULL note shows as empty
?>
<tr>
    <td><?php print $title; ?></td>
    <td><?php print $from; ?></td>
    <td>$<?php print $asking; ?></td>
    <td>$<?php print $amount; ?></td>
    <td><?php print $note; ?></td>
    <td>
        <div class="deal-actions">
            <form method="post" action="deals.php?op=accept&view=<?php print $view; ?>">
                <input type="hidden" name="offer_id" value="<?php print $offerId; ?>">
                <input class="nav-button" type="submit" value="Accept">
            </form>
            <form method="post" action="deals.php?op=reject&view=<?php print $view; ?>">
                <input type="hidden" name="offer_id" value="<?php print $offerId; ?>">
                <input class="nav-button nav-button-outline" type="submit" value="Reject">
            </form>
        </div>
        <!-- counter: a new amount and an optional note -->
        <form class="deal-actions deal-counter" method="post" action="deals.php?op=counter&view=<?php print $view; ?>">
            <input type="hidden" name="offer_id" value="<?php print $offerId; ?>">
            <input class="form-control" type="number" name="amount" min="0.01" step="0.01" placeholder="Amount" required>
            <input class="form-control" type="text" name="note" maxlength="500" placeholder="Note (optional)">
            <input class="nav-button nav-button-outline" type="submit" value="Counter">
        </form>
    </td>
</tr>
<?php
    }

    print "</table>\n";
}


// page starts here, header.php has the nav bar
include("views/partials/header.php");
?>

<main class="marketplace-dashboard">

<h1>My Deals</h1>

<!-- the toggle is just two links back to this page, styled like the category pills on the home page -->
<nav class="marketplace-categories">
    <ul class="category-row">
        <li><a class="category-pill <?php print $buyClass; ?>" href="deals.php?view=buy">Buy</a></li>
        <li><a class="category-pill <?php print $sellClass; ?>" href="deals.php?view=sell">Sell</a></li>
    </ul>
</nav>

<?php
// after an edit or delete, Abiral's code in index.php leaves a message in the session
// and sends the user here, so print it once and unset it so it's gone on refresh
if (isset($_SESSION['listing_management_success'])) {
    print "<p>" . $_SESSION['listing_management_success'] . "</p>\n";
    unset($_SESSION['listing_management_success']);
}

// same idea for the message from accepting, rejecting or countering an offer
if (isset($_SESSION['deal_message'])) {
    print "<p>" . $_SESSION['deal_message'] . "</p>\n";
    unset($_SESSION['deal_message']);
}

// offers waiting for my answer go above the cards
showWaitingOffers($db, $uid, $view);

// same as the switch in dashboard.php, show the cards for the tab we're on
switch ($view) {
    case "sell":
        showSellCards($db, $uid);
        break;
    default:
        showBuyCards($db, $uid);
        break;
}
?>

</main>

<?php
include("views/partials/footer.php");
?>
