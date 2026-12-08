<?php
// Author: Nick Pinto
// my deals page, has a Buying / Selling toggle at the top
// buying  = listings i made offers on (?view=buy)
// selling = listings i'm selling (?view=sell)
// offers that need my answer are listed above the cards, with Accept, Reject and Counter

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
    $tabHelp   = "Items you've put up for sale.";
}
else {
    $view      = "buy";
    $buyClass  = "is-active";
    $sellClass = "";
    $tabHelp   = "Items you've made an offer on.";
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

        // one sentence for the card, from the newest offer and the listing status together
        // the newest offer is either mine or a counter from the seller
        // deleted listings stay in the table with status 'deleted', so we can still check them
        $listingStatus = $row['listing_status'];
        $mine = ($row['made_by_id'] == $uid);

        if ($status == "accepted") {
            $statusText = "You bought this for $" . $amount;
        }
        else if ($listingStatus == "sold") {
            $statusText = "Sold to someone else";
        }
        else if ($listingStatus == "deleted") {
            $statusText = "The seller took this listing down";
        }
        else if ($listingStatus == "removed") {
            $statusText = "This listing was removed by an admin";
        }
        else if ($status == "pending" && $mine) {
            $statusText = "You offered $" . $amount . ". Waiting for the seller";
        }
        else if ($status == "pending") {
            $statusText = "The seller countered with $" . $amount . ". Your turn, see above";
        }
        else if ($status == "rejected" && $mine) {
            $statusText = "The seller declined your $" . $amount . " offer";
        }
        else if ($status == "rejected") {
            $statusText = "You declined the seller's $" . $amount . " counter";
        }
        else if ($status == "withdrawn") {
            $statusText = "You withdrew your $" . $amount . " offer";
        }
        else {
            $statusText = "Your $" . $amount . " offer expired";
        }

        // red badge while the deal is still going, gray card once it's over
        // still going = the listing is for sale and the newest offer is waiting for an answer
        if ($listingStatus == "active" && $status == "pending") {
            $cardClass = "deal-current";
            $badge     = "Negotiating";
        }
        else if ($status == "accepted") {
            $cardClass = "deal-past";
            $badge     = "Bought";
        }
        else {
            $cardClass = "deal-past";
            $badge     = "Closed";
        }
?>
        <div class="listing-card <?php print $cardClass; ?>">
            <!-- the top of the card links to the listing page Abiral is making -->
            <a class="deal-card" href="listing.php?id=<?php print $id; ?>">
                <div class="listing-card-image"><?php print $photo; ?></div>
                <div class="listing-condition"><?php print $condition; ?></div>
                <span class="deal-badge"><?php print $badge; ?></span>
                <div class="listing-card-heading">
                    <h3><?php print $title; ?></h3>
                    <span class="listing-price">$<?php print $price; ?></span>
                </div>
            </a>
            <p class="listing-meta"><?php print $statusText; ?></p>
            <div class="listing-seller">Seller: <?php print $seller; ?></div>
        </div>
<?php
    }

    print "</div>\n";
}


// shows the selling tab, one card for each listing i'm selling
// $waiting is the offers that need my answer, from getOffersWaitingOnMe, so it isn't queried twice
function showSellCards($db, $uid, $waiting) {

    $rows = getMySellingListings($db, $uid);

    // how many offers need my answer on each listing: listing_id => count
    $waitingCount = [];
    foreach ($waiting as $offer) {
        $listingId = $offer['listing_id'];
        if (isset($waitingCount[$listingId])) {
            $waitingCount[$listingId] = $waitingCount[$listingId] + 1;
        }
        else {
            $waitingCount[$listingId] = 1;
        }
    }

    // my counters still waiting for the buyer: listing_id => amount
    $myCounter = [];
    foreach (getMyOpenCounters($db, $uid) as $counter) {
        $myCounter[$counter['listing_id']] = $counter['amount'];
    }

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

        // one sentence for the card: sold, needs my answer, waiting on the buyer, or no offers
        if ($status == "sold") {
            $buyer = htmlspecialchars($row['buyer_first'] . " " . $row['buyer_last']);

            // a free item is given away, not sold
            if ($row['final_price'] == 0) {
                $statusText = "Given to $buyer for free";
            }
            else {
                $statusText = "Sold to $buyer for $" . $row['final_price'];
            }
        }
        else if (isset($waitingCount[$id]) && $waitingCount[$id] == 1) {
            $statusText = "1 offer needs your answer, see above";
        }
        else if (isset($waitingCount[$id])) {
            $statusText = $waitingCount[$id] . " offers need your answer, see above";
        }
        else if (isset($myCounter[$id])) {
            $statusText = "Waiting for the buyer to answer your $" . $myCounter[$id] . " counter";
        }
        else if ($count == 0) {
            $statusText = "No offers yet";
        }
        else {
            $statusText = "No open offers";   // every offer was declined, withdrawn or expired
        }

        // red badge while the listing is for sale, gray card once it's sold
        // "Negotiating" when an offer or my counter is waiting, "For sale" when nothing is
        if ($status == "sold") {
            $cardClass = "deal-past";
            $badge     = "Sold";
        }
        else if (isset($waitingCount[$id]) || isset($myCounter[$id])) {
            $cardClass = "deal-current";
            $badge     = "Negotiating";
        }
        else {
            $cardClass = "deal-current";
            $badge     = "For sale";
        }
?>
        <div class="listing-card <?php print $cardClass; ?>">
            <a class="deal-card" href="listing.php?id=<?php print $id; ?>">
                <div class="listing-card-image"><?php print $photo; ?></div>
                <div class="listing-condition"><?php print $condition; ?></div>
                <span class="deal-badge"><?php print $badge; ?></span>
                <div class="listing-card-heading">
                    <h3><?php print $title; ?></h3>
                    <span class="listing-price">$<?php print $price; ?></span>
                </div>
            </a>
            <p class="listing-meta"><?php print $statusText; ?></p>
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


// shows the offers that need my answer as a table, like showInbox in class
// each row has Accept, Reject and Counter forms that post back to this page with an $op
// $rows is from getOffersWaitingOnMe: offers on my listings (sell) or sellers' counters to me (buy)
function showWaitingOffers($rows, $view) {

    // nothing waiting, so no table
    if (count($rows) == 0) {
        return;
    }

    printf("<h2 class='deal-waiting-title'>Needs your answer (%d)</h2>\n", count($rows));
?>

<table class="table deal-waiting">
<tr><th>Offer</th><th>Your answer</th></tr>

<?php
    foreach ($rows as $row) {
        $offerId = $row['offer_id'];
        $title   = htmlspecialchars($row['title']);
        $from    = htmlspecialchars($row['first_name'] . " " . $row['last_name']);
        $asking  = $row['asking_price'];
        $amount  = $row['amount'];

        // one sentence: a buyer's offer on my listing, or the seller's counter to my offer
        if ($view == "sell") {
            $sentence = "$from offered <strong>$" . $amount . "</strong> for your <em>$title</em> (asking $" . $asking . ").";
        }
        else {
            $sentence = "The seller, $from, countered your offer on <em>$title</em> with <strong>$" . $amount . "</strong> (asking $" . $asking . ").";
        }

        // the note is optional, so only show it when there is one
        if ($row['note'] != NULL) {
            $sentence = $sentence . "<br>Note: " . htmlspecialchars($row['note']);
        }
?>
<tr>
    <td><?php print $sentence; ?></td>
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
            <input class="form-control" type="number" name="amount" min="0.01" max="<?php print $asking; ?>" step="0.01" placeholder="Amount" required>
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
        <li><a class="category-pill <?php print $buyClass; ?>" href="deals.php?view=buy">Buying</a></li>
        <li><a class="category-pill <?php print $sellClass; ?>" href="deals.php?view=sell">Selling</a></li>
    </ul>
</nav>

<!-- one line under the tabs that says what this tab is -->
<p class="deal-tab-help"><?php print $tabHelp; ?></p>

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

// offers that need my answer go above the cards
// loaded once here, the selling cards use the same rows for their counts
$waiting = getOffersWaitingOnMe($db, $uid, $view);
showWaitingOffers($waiting, $view);

// same as the switch in dashboard.php, show the cards for the tab we're on
switch ($view) {
    case "sell":
        showSellCards($db, $uid, $waiting);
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
