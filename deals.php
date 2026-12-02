<?php
// Author: Nick Pinto
// my deals page, has a Buy / Sell toggle at the top
// buy  = listings i made offers on, with my latest offer or the seller's counter
// sell = listings i'm selling, with how many offers each one has
// the cards use the same html and css classes as the cards on the home page

include_once("database/db_connect.php");
include_once("util/auth.php");     // starts the session, has requireLogin()
include_once("util/offers.php");   // the deal queries

// if nobody is logged in this sends them to login.php
requireLogin();

$uid = $_SESSION['uid'];

// the toggle is two links, deals.php?view=buy and deals.php?view=sell
// no view in the url means buy
$view = "buy";
if (isset($_GET['view'])) {
    $view = $_GET['view'];
}

// get the cards for the tab we're on
// $buyClass and $sellClass mark which toggle link is the selected one
switch ($view) {
    case "sell":
        $cards     = getMySellingListings($db, $uid);
        $buyClass  = "";
        $sellClass = "deal-toggle-on";
        break;
    default:
        // buy, or anything else someone types into the url
        $view      = "buy";
        $cards     = keepLatestOfferPerListing(getOffersIMade($db, $uid));
        $buyClass  = "deal-toggle-on";
        $sellClass = "";
        break;
}


// prints the top half of a card: photo, condition, title and price
// $listing is one row from the queries, $price is the asking price
function showCardTop($listing, $price) {

    $title     = htmlspecialchars($listing['title']);
    $condition = str_replace("_", " ", $listing['item_condition']);   // like_new -> like new

    // image_url is NULL when the seller didn't upload a photo
    print "<div class='listing-card-image'>\n";
    if ($listing['image_url'] == NULL) {
        print "No photo\n";
    }
    else {
        print "<img src='" . htmlspecialchars($listing['image_url']) . "' alt=''>\n";
    }
    print "</div>\n";

    print "<div class='listing-condition'>$condition</div>\n";
    print "<div class='listing-card-heading'>\n";
    print "<h3>$title</h3>\n";
    print "<span class='listing-price'>$" . $price . "</span>\n";
    print "</div>\n";
}


// one card on the buy tab, the whole card is a link to the listing
// listing.php is the listing page Abiral is making, it takes the listing id
function showBuyCard($offer, $uid) {

    $id     = $offer['listing_id'];
    $seller = htmlspecialchars($offer['first_name'] . " " . $offer['last_name']);

    // the newest offer could be mine or a counter from the seller
    if ($offer['made_by_id'] == $uid) {
        $who = "Your offer";
    }
    else {
        $who = "Seller's counter";
    }

    print "<a class='listing-card deal-card' href='listing.php?id=$id'>\n";
    showCardTop($offer, $offer['asking_price']);
    print "<p class='deal-offer'>$who: $" . $offer['amount'] . " (" . $offer['status'] . ")</p>\n";
    print "<div class='listing-seller'>Seller: $seller</div>\n";
    print "</a>\n";
}


// one card on the sell tab
// only the top half is a link, because html doesn't allow buttons inside a link
function showSellCard($listing) {

    $id = $listing['listing_id'];

    print "<div class='listing-card'>\n";

    print "<a class='deal-card' href='listing.php?id=$id'>\n";
    showCardTop($listing, $listing['price']);
    print "</a>\n";

    print "<p class='deal-offer'>Offers: " . $listing['offer_count'] . " (" . $listing['status'] . ")</p>\n";

    // edit and delete go to Abiral's code in index.php, same as on his My Listings page
    // only active listings get them, no point changing something that already sold
    if ($listing['status'] == "active") {
?>
        <div class="listing-seller">
            <a href="index.php?action=editListing&amp;listing_id=<?= $id ?>">Edit</a>
            <form method="post" action="index.php?action=deleteListing">
                <input type="hidden" name="listing_id" value="<?= $id ?>">
                <input type="submit" value="Delete">
            </form>
        </div>
<?php
    }

    print "</div>\n";
}


// page starts here, header.php has the nav bar
include("views/partials/header.php");
?>

<!-- marketplace-dashboard gives the same spacing as the home page -->
<main class="marketplace-dashboard">

<h1>My Deals</h1>

<!-- the toggle is just two links, the one we're on gets the deal-toggle-on class -->
<div class="deal-toggle">
    <a class="<?= $buyClass ?>" href="deals.php?view=buy">Buy</a>
    <a class="<?= $sellClass ?>" href="deals.php?view=sell">Sell</a>
</div>

<?php
// an empty tab gets a message and a link instead of cards
if (count($cards) == 0) {
    if ($view == "buy") {
        print "<p>You haven't made any offers yet. <a href='index.php'>Browse listings</a></p>\n";
    }
    else {
        print "<p>You aren't selling anything yet. <a href='index.php?action=addListing'>Post an item</a></p>\n";
    }
}
else {
    // listings-grid is the 3 column grid from the home page
    print "<div class='listings-grid'>\n";
    foreach ($cards as $card) {
        if ($view == "buy") {
            showBuyCard($card, $uid);
        }
        else {
            showSellCard($card);
        }
    }
    print "</div>\n";
}
?>

</main>

<?php
include("views/partials/footer.php");
?>
