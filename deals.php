<?php
// Author: Nick Pinto
// my deals page, has Buying / Selling / Completed tabs at the top
// buying    = listings i made offers on and didn't buy (?view=buy)
// selling   = listings i'm still selling (?view=sell)
// completed = everything i bought or sold (?view=done)
// offers that need my answer are listed above the cards, with Accept, Reject and Counter
// the Make an offer form on a listing's page (views/users/listing_detail.php) posts here too

include_once("database/db_connect.php");
include_once("util/auth.php");     // starts the session, has requireLogin()
include_once("util/offers.php");   // the deal queries
include_once("util/listings.php"); // getListingsById, to check an item is still for sale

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
// anything other than sell or done counts as buy
if ($view == "sell") {
    $buyClass  = "";
    $sellClass = "is-active";
    $doneClass = "";
    $tabHelp   = "Items you have for sale. Sold ones move to Completed.";
}
else if ($view == "done") {
    $buyClass  = "";
    $sellClass = "";
    $doneClass = "is-active";
    $tabHelp   = "Everything you've bought or sold.";
}
else {
    $view      = "buy";
    $buyClass  = "is-active";
    $sellClass = "";
    $doneClass = "";
    $tabHelp   = "Items you've made an offer on. Ones you bought move to Completed.";
}

// $op is the answer to an offer, same as $op in viewTitans.php
// the forms post to deals.php?op=accept (or reject, counter) with the offer_id hidden in the form
// a new offer posts to deals.php?op=offer with the listing_id instead, since there's no offer yet
$op = "view";
if (isset($_GET['op']) && (isset($_POST['offer_id']) || isset($_POST['listing_id']))) {
    $op = $_GET['op'];
}

switch ($op) {
    case "offer":
        // check the offer first, so a mistake can go back to the listing's page
        // there it shows in a red bubble under the Make an offer button, with what was typed still in the boxes
        $listingId = intval($_POST['listing_id']);
        $error = checkOffer($db, $uid, $listingId, $_POST['amount']);

        if ($error == "") {
            $_SESSION['deal_message'] = makeOffer($db, $uid, $listingId, $_POST['amount'], $_POST['note']);
        }
        else if (getListingsById($db, $listingId) == FALSE) {
            // the item sold or was taken down after its page loaded, so there's no page to go back to
            // say so on My Deals instead
            $_SESSION['deal_message'] = $error;
        }
        else {
            // listing_detail.php shows this once, only on this listing's page
            $_SESSION['offer_error'] = array("listing_id" => $listingId,
                                             "message"    => $error,
                                             "amount"     => $_POST['amount'],
                                             "note"       => $_POST['note']);
            header("Location: index.php?id=$listingId");
            exit();
        }
        break;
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


// Author: Nick Pinto
// shows the buy tab, one card for each listing i made an offer on
function showBuyCards($db, $uid) {

    // keep only the newest offer for each listing,
    // then leave out the ones i bought (newest offer accepted), they're on the completed tab
    $rows = [];
    foreach (keepLatestOfferPerListing(getOffersIMade($db, $uid)) as $row) {
        if ($row['status'] != "accepted") {
            $rows[] = $row;
        }
    }

    if (count($rows) == 0) {
        print "<p class='listings-empty'>You don't have any offers going. <a href='index.php'>Browse listings</a></p>\n";
        return;
    }

    // listings-grid is the 3 column grid from the home page
    print "<section class='listings-grid'>\n";

    foreach ($rows as $row) {
        $amount = $row['amount'];
        $status = $row['status'];
        $seller = htmlspecialchars($row['first_name'] . " " . $row['last_name']);

        // one sentence for the card, from the newest offer and the listing status together
        // the newest offer is either mine or a counter from the seller
        // deleted listings stay in the table with status 'deleted', so we can still check them
        $listingStatus = $row['listing_status'];
        $mine = ($row['made_by_id'] == $uid);

        if ($listingStatus == "sold") {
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
        else {
            $cardClass = "deal-past";
            $badge     = "Closed";
        }

        // the bottom of a buying card names the seller
        showDealCard($row, $row['asking_price'], $badge, $cardClass, $statusText, "Seller: $seller", $listingStatus);
    }

    print "</section>\n";
}


// Author: Nick Pinto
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
        print "<p class='listings-empty'>You don't have anything for sale right now. <a href='index.php?action=addListing'>Post an item</a></p>\n";
        return;
    }

    print "<section class='listings-grid'>\n";

    // every listing here is still for sale (sold ones are on the completed tab)
    foreach ($rows as $row) {
        $id     = $row['listing_id'];
        $count  = $row['offer_count'];
        $status = $row['status'];

        // one sentence for the card: needs my answer, waiting on the buyer, or no offers
        if (isset($waitingCount[$id]) && $waitingCount[$id] == 1) {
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

        // red badge: "Negotiating" when an offer or my counter is waiting, "For sale" when nothing is
        if (isset($waitingCount[$id]) || isset($myCounter[$id])) {
            $badge = "Negotiating";
        }
        else {
            $badge = "For sale";
        }

        // the bottom of a selling card has the Edit and Delete buttons
        showDealCard($row, $row['price'], $badge, "deal-current", $statusText, "edit", $status);
    }

    print "</section>\n";
}


// Author: Nick Pinto
// shows the completed tab, one card for each sale i was part of, bought or sold
function showCompletedCards($db, $uid) {

    $rows = getMyCompletedDeals($db, $uid);

    if (count($rows) == 0) {
        print "<p class='listings-empty'>You haven't bought or sold anything yet.</p>\n";
        return;
    }

    print "<section class='listings-grid'>\n";

    foreach ($rows as $row) {
        $price  = $row['final_price'];
        $seller = htmlspecialchars($row['seller_first'] . " " . $row['seller_last']);
        $buyer  = htmlspecialchars($row['buyer_first'] . " " . $row['buyer_last']);

        // if i'm the buyer on the sale i bought it, otherwise i'm the seller and sold it
        // the badge, the sentence and the bottom line all depend on which side i was on
        // a free item is given away, not sold
        if ($row['buyer_id'] == $uid) {
            $badge  = "Bought";
            $bottom = "Seller: $seller";
            if ($price == 0) {
                $statusText = "You got this for free";
            }
            else {
                $statusText = "You bought this for $" . $price;
            }
        }
        else {
            $badge  = "Sold";
            $bottom = "Buyer: $buyer";
            if ($price == 0) {
                $statusText = "You gave this away for free";
            }
            else {
                $statusText = "You sold this for $" . $price;
            }
        }

        // deal-done gives the gray badge without fading the card, every card on this tab is finished
        showDealCard($row, $row['asking_price'], $badge, "deal-done", $statusText, $bottom, $row['listing_status']);
    }

    print "</section>\n";
}


// Author: Nick Pinto
// prints one card, both tabs use it so the html is only written once
// $row has listing_id, title, item_condition and image_url
// $bottom is the last line: "edit" for the Edit and Delete buttons, any other text is printed, "" is nothing
// $listingStatus is the listing's status (active, sold, deleted or removed)
function showDealCard($row, $price, $badge, $cardClass, $statusText, $bottom, $listingStatus) {

    $id        = $row['listing_id'];
    $title     = htmlspecialchars($row['title']);   // so html in a title shows as text
    $condition = str_replace("_", " ", $row['item_condition']);   // like_new -> like new

    // the title links to Abiral's detail page (index.php?id=...)
    // that page only shows listings that are still for sale,
    // so a sold, deleted or removed listing gets a plain title instead of a link that says "Listing not found"
    if ($listingStatus == "active") {
        $heading = "<a href='index.php?id=$id'>$title</a>";
    }
    else {
        $heading = $title;
    }

    // image_url is NULL when the seller didn't upload a photo
    if ($row['image_url'] == NULL) {
        $photo = "No photo attached";
    }
    else {
        $photo = "<img src='" . $row['image_url'] . "' alt=''>";
    }
?>
<article class="listing-card <?php print $cardClass; ?>">
    <figure class="listing-card-image"><?php print $photo; ?></figure>
    <p class="deal-tags">
        <span class="listing-condition"><?php print $condition; ?></span>
        <span class="deal-badge"><?php print $badge; ?></span>
    </p>
    <!-- the title, a link while the listing is for sale (see $heading above) -->
    <h3 class="listing-card-heading">
        <?php print $heading; ?>
        <span class="listing-price">$<?php print $price; ?></span>
    </h3>
    <p class="listing-meta"><?php print $statusText; ?></p>
<?php
    // edit and delete go to Abiral's code in index.php, same as his My Listings page
    if ($bottom == "edit") {
?>
    <footer class="listing-seller deal-actions">
        <a class="nav-button nav-button-outline" href="index.php?action=editListing&listing_id=<?php print $id; ?>">Edit</a>
        <form method="post" action="index.php?action=deleteListing">
            <input type="hidden" name="listing_id" value="<?php print $id; ?>">
            <input class="nav-button nav-button-outline" type="submit" value="Delete">
        </form>
    </footer>
<?php
    }
    else if ($bottom != "") {
        print "    <footer class='listing-seller'>$bottom</footer>\n";
    }

    print "</article>\n";
}


// Author: Nick Pinto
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
        <form method="post" action="deals.php?op=accept&view=<?php print $view; ?>">
            <input type="hidden" name="offer_id" value="<?php print $offerId; ?>">
            <input class="nav-button" type="submit" value="Accept">
        </form>
        <form method="post" action="deals.php?op=reject&view=<?php print $view; ?>">
            <input type="hidden" name="offer_id" value="<?php print $offerId; ?>">
            <input class="nav-button nav-button-outline" type="submit" value="Reject">
        </form>
        <!-- counter: a new amount and an optional note, on its own line
             novalidate: same as the Make an offer form, PHP checks the amount and says what's wrong,
             since the browser's own bubble can show up blank (a Mac in dark mode) -->
        <form class="deal-counter" method="post" action="deals.php?op=counter&view=<?php print $view; ?>" novalidate>
            <input type="hidden" name="offer_id" value="<?php print $offerId; ?>">
            <input class="form-control" type="number" name="amount" min="0.01" max="<?php print $asking; ?>" step="0.01" placeholder="Up to $<?php print $asking; ?>" required>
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
        <li><a class="category-pill <?php print $doneClass; ?>" href="deals.php?view=done">Completed</a></li>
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
// the completed tab has nothing to answer, so it skips the table
if ($view != "done") {
    $waiting = getOffersWaitingOnMe($db, $uid, $view);
    showWaitingOffers($waiting, $view);
}

// same as the switch in dashboard.php, show the cards for the tab we're on
switch ($view) {
    case "sell":
        showSellCards($db, $uid, $waiting);
        break;
    case "done":
        showCompletedCards($db, $uid);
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
