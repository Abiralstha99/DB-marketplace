<?php
// Author: Nick Pinto
// offer functions for the my deals page
// $db comes from database/db_connect.php


// Author: Nick Pinto
// get all the offers where i'm the buyer
// counter offers from the seller show up here too since they keep the same buyer_id
// listing_status is there so the page can tell if the item sold or was deleted after the offer
// $uid = $_SESSION['uid']
function getOffersIMade($db, $uid) {

    // join listings to get the item, and users on seller_id to get the seller's name
    // LEFT JOIN on listing_images so listings with no photo still show up (image_url is NULL)
    $query = "SELECT o.offer_id, o.amount, o.note, o.status, o.created_at, o.made_by_id,
                     l.listing_id, l.title, l.price AS asking_price, l.item_condition, l.status AS listing_status,
                     u.first_name, u.last_name,
                     i.file_path AS image_url
              FROM   offers o
              JOIN   listings l ON o.listing_id = l.listing_id
              JOIN   users u    ON l.seller_id  = u.user_id
              LEFT JOIN listing_images i ON l.listing_id = i.listing_id
              WHERE  o.buyer_id = ?
              ORDER BY l.status, o.created_at DESC, o.offer_id DESC";   // 'active' listings first, then newest offer first
              // offer_id breaks a tie when an offer and its counter are made in the same second (the counter has the bigger id)

    // ? gets filled in with $uid
    $sql = $db->prepare($query);
    $sql->execute([$uid]);

    return $sql->fetchAll();   // all the rows, empty array if none
}


// Author: Nick Pinto
// the buying tab only needs one card per listing, so this keeps the newest offer for each one
// $offers is from getOffersIMade, which is newest first within each listing,
// so the first offer we see for a listing is the latest one
function keepLatestOfferPerListing($offers) {

    $latest = [];   // listing_id => offer

    foreach ($offers as $offer) {
        $id = $offer['listing_id'];

        // already have a newer offer for this listing, skip the older one
        if (!isset($latest[$id])) {
            $latest[$id] = $offer;
        }
    }

    return $latest;
}


// Author: Nick Pinto
// get the listings i'm still selling, for the cards on the selling tab
// offer_count is how many offers (counters too) each listing has
// sold listings are on the completed tab instead (getMyCompletedDeals)
// $uid = $_SESSION['uid']
function getMySellingListings($db, $uid) {

    // LEFT JOIN offers so a listing with no offers still shows up, with a count of 0
    // (COUNT(o.offer_id) skips the NULLs, COUNT(*) would say 1)
    // only active listings: sold ones are on the completed tab, deleted and removed ones are left out
    $query = "SELECT l.listing_id, l.title, l.price, l.item_condition, l.status,
                     i.file_path AS image_url,
                     COUNT(o.offer_id) AS offer_count
              FROM   listings l
              LEFT JOIN listing_images i ON l.listing_id = i.listing_id
              LEFT JOIN offers o         ON l.listing_id = o.listing_id
              WHERE  l.seller_id = ? AND l.status = 'active'
              GROUP BY l.listing_id, l.title, l.price, l.item_condition, l.status, i.file_path
              ORDER BY l.listing_id DESC";   // newest first

    $sql = $db->prepare($query);
    $sql->execute([$uid]);

    return $sql->fetchAll();
}


// Author: Nick Pinto
// get every sale i was part of, as the buyer or the seller, for the completed tab
// one row per transaction, newest sale first
// both names come back (seller_ and buyer_), and the page shows the other person's
// $uid = $_SESSION['uid']
function getMyCompletedDeals($db, $uid) {

    // users is joined twice: s is the seller (from the listing), b is the buyer (from the transaction)
    // LEFT JOIN on listing_images so listings with no photo still show up (image_url is NULL)
    $query = "SELECT t.final_price, t.buyer_id,
                     l.listing_id, l.title, l.price AS asking_price, l.item_condition, l.status AS listing_status,
                     s.first_name AS seller_first, s.last_name AS seller_last,
                     b.first_name AS buyer_first,  b.last_name AS buyer_last,
                     i.file_path AS image_url
              FROM   transactions t
              JOIN   listings l ON t.listing_id = l.listing_id
              JOIN   users s    ON l.seller_id  = s.user_id
              JOIN   users b    ON t.buyer_id   = b.user_id
              LEFT JOIN listing_images i ON l.listing_id = i.listing_id
              WHERE  t.buyer_id = ? OR l.seller_id = ?
              ORDER BY t.completed_at DESC";

    $sql = $db->prepare($query);
    $sql->execute([$uid, $uid]);

    return $sql->fetchAll();
}


// Author: Nick Pinto
// get the pending offers that are waiting for me to answer
// an offer waits on whoever did NOT make it:
//   the seller answers the buyer's offers, the buyer answers the seller's counters
// $view = "sell" gives offers on my listings, "buy" gives counters on things i offered on
function getOffersWaitingOnMe($db, $uid, $view) {

    // sell tab: i'm the seller of the listing
    if ($view == "sell") {
        $myRole = "l.seller_id = ?";
    }
    else { // buy tab: i'm the buyer in the deal
        $myRole = "o.buyer_id = ?";
    }

    // users is joined on made_by_id to get the name of the person who made the offer
    // only active listings, you can't answer an offer on something that sold or was deleted
    $query = "SELECT o.offer_id, o.amount, o.note, o.created_at,
                     l.listing_id, l.title, l.price AS asking_price,
                     u.first_name, u.last_name
              FROM   offers o
              JOIN   listings l ON o.listing_id = l.listing_id
              JOIN   users u    ON o.made_by_id = u.user_id
              WHERE  o.status = 'pending' AND l.status = 'active'
                     AND o.made_by_id <> ? AND $myRole
              ORDER BY o.created_at";     // oldest first, it has waited the longest

    $sql = $db->prepare($query);
    $sql->execute([$uid, $uid]);

    return $sql->fetchAll();
}


// Author: Nick Pinto
// get my counters that are still waiting for the buyer, on listings i'm selling
// the selling tab uses this to say "waiting for the buyer to answer your $55 counter"
function getMyOpenCounters($db, $uid) {

    $query = "SELECT o.listing_id, o.amount
              FROM   offers o
              JOIN   listings l ON o.listing_id = l.listing_id
              WHERE  o.status = 'pending' AND l.status = 'active'
                     AND o.made_by_id = ? AND l.seller_id = ?";

    $sql = $db->prepare($query);
    $sql->execute([$uid, $uid]);

    return $sql->fetchAll();
}


// Author: Nick Pinto
// get one offer, but only if it is pending, on an active listing, and waiting on me
// returns FALSE otherwise, so someone can't answer an offer by typing a different offer_id
function getOfferWaitingOnMe($db, $uid, $offerId) {

    $query = "SELECT o.offer_id, o.listing_id, o.buyer_id, o.amount, l.title, l.price AS asking_price
              FROM   offers o
              JOIN   listings l ON o.listing_id = l.listing_id
              WHERE  o.offer_id = ? AND o.status = 'pending' AND l.status = 'active'
                     AND o.made_by_id <> ? AND (l.seller_id = ? OR o.buyer_id = ?)";

    $sql = $db->prepare($query);
    $sql->execute([$offerId, $uid, $uid, $uid]);

    return $sql->fetch();   // FALSE if no row matched
}


// Author: Nick Pinto
// accept an offer: the item is sold at the offer amount
// 1. the offer becomes accepted
// 2. a transaction row records the sale
// 3. the listing becomes sold
// 4. any other pending offers on the listing expire
// returns a message for the page
function acceptOffer($db, $uid, $offerId) {

    $offer = getOfferWaitingOnMe($db, $uid, $offerId);

    if ($offer == FALSE) {
        return "That offer can't be accepted anymore.";
    }

    $listingId = $offer['listing_id'];

    // the four changes happen together or not at all
    // if a query fails, PDO throws an error and the database undoes the unfinished changes
    $db->beginTransaction();

    // 1. accept the offer
    $query = "UPDATE offers SET status = 'accepted', responded_at = NOW() WHERE offer_id = ?";
    $sql = $db->prepare($query);
    $sql->execute([$offerId]);

    // 2. record the sale
    $query = "INSERT INTO transactions(listing_id, buyer_id, offer_id, final_price, completed_at)
                                 VALUES(?,          ?,        ?,        ?,           NOW())";
    $sql = $db->prepare($query);
    $sql->execute([$listingId, $offer['buyer_id'], $offerId, $offer['amount']]);

    // 3. mark the listing sold
    $query = "UPDATE listings SET status = 'sold', sold_at = NOW(), updated_at = NOW() WHERE listing_id = ?";
    $sql = $db->prepare($query);
    $sql->execute([$listingId]);

    // 4. the other offers on this listing can't be accepted now
    $query = "UPDATE offers SET status = 'expired' WHERE listing_id = ? AND status = 'pending'";
    $sql = $db->prepare($query);
    $sql->execute([$listingId]);
    $closed = $sql->rowCount();   // how many other offers were closed

    $db->commit();

    // the message says what happened, including the offers that were closed
    $title   = htmlspecialchars($offer['title']);
    $message = "Deal done: $title sold for $" . $offer['amount'] . ".";

    if ($closed == 1) {
        $message = $message . " The 1 other offer on it was closed.";
    }
    else if ($closed > 1) {
        $message = $message . " The $closed other offers on it were closed.";
    }

    // the card leaves this tab, so say where it went
    $message = $message . " It's on your Completed tab now.";

    return $message;
}


// Author: Nick Pinto
// reject an offer, the listing stays active
// returns a message for the page
function rejectOffer($db, $uid, $offerId) {

    $offer = getOfferWaitingOnMe($db, $uid, $offerId);

    if ($offer == FALSE) {
        return "That offer can't be rejected anymore.";
    }

    $query = "UPDATE offers SET status = 'rejected', responded_at = NOW() WHERE offer_id = ?";
    $sql = $db->prepare($query);
    $sql->execute([$offerId]);

    $title = htmlspecialchars($offer['title']);
    // the title goes first, so a title ending in a period doesn't print ".."
    return "$title: you declined the $" . $offer['amount'] . " offer.";
}


// Author: Nick Pinto
// counter an offer with a new amount
// 1. the old offer becomes countered
// 2. a new pending offer from me points back to it with parent_offer_id
// $amount and $note come from the counter form ($_POST)
// returns a message for the page
function counterOffer($db, $uid, $offerId, $amount, $note) {

    $offer = getOfferWaitingOnMe($db, $uid, $offerId);

    if ($offer == FALSE) {
        return "That offer can't be countered anymore.";
    }

    // the amount has to be a number above 0 (the table has no CHECK, so PHP checks it)
    if (!is_numeric($amount) || $amount <= 0) {
        return "Enter a counter amount above $0.";
    }

    // a counter can't be more than the asking price, or the buyer would pay more than the listing says
    if ($amount > $offer['asking_price']) {
        return "A counter can't be more than the asking price of $" . $offer['asking_price'] . ".";
    }

    // an empty note is saved as NULL
    $note = trim($note);
    if ($note == "") {
        $note = NULL;
    }

    // both changes happen together or not at all, same as acceptOffer
    $db->beginTransaction();

    // 1. close the old offer
    $query = "UPDATE offers SET status = 'countered', responded_at = NOW() WHERE offer_id = ?";
    $sql = $db->prepare($query);
    $sql->execute([$offerId]);

    // 2. add my counter, it keeps the same listing and buyer as the old offer
    $query = "INSERT INTO offers(listing_id, buyer_id, made_by_id, parent_offer_id, amount, note, status,    created_at)
                          VALUES(?,          ?,        ?,          ?,               ?,      ?,    'pending', NOW())";
    $sql = $db->prepare($query);
    $sql->execute([$offer['listing_id'], $offer['buyer_id'], $uid, $offerId, $amount, $note]);

    $db->commit();

    $title = htmlspecialchars($offer['title']);
    // number_format shows 33 as 33.00, the same way the database stores money
    return "$title: you countered with $" . number_format($amount, 2) . ".";
}


// Author: Nick Pinto
// check a new offer before it's saved, from the Make an offer form on the listing's page
// deals.php calls this first, so a mistake can go back to the listing's page in a red bubble
// $listingId and $amount come from the offer form ($_POST)
// returns "" if the offer is OK, or a message that says what's wrong
function checkOffer($db, $uid, $listingId, $amount) {

    // get the listing, but only if it is still for sale
    $query = "SELECT listing_id, seller_id, price
              FROM   listings
              WHERE  listing_id = ? AND status = 'active'";
    $sql = $db->prepare($query);
    $sql->execute([$listingId]);
    $listing = $sql->fetch();   // FALSE if no row matched

    if ($listing == FALSE) {
        return "That item isn't for sale anymore.";
    }

    // the page hides the form on my own listing, but check here too in case someone sends the form anyway
    if ($listing['seller_id'] == $uid) {
        return "You can't make an offer on your own listing.";
    }

    // same amount checks as counterOffer: a number above 0, and not more than the asking price
    if (!is_numeric($amount) || $amount <= 0) {
        return "Enter an offer above $0.";
    }

    if ($amount > $listing['price']) {
        return "An offer can't be more than the asking price of $" . $listing['price'] . ".";
    }

    // only one open offer per buyer on a listing
    // a pending row here is either my offer waiting for the seller, or the seller's counter waiting for me
    // either way the answer happens on My Deals, so don't start a second offer
    $query = "SELECT offer_id
              FROM   offers
              WHERE  listing_id = ? AND buyer_id = ? AND status = 'pending'";
    $sql = $db->prepare($query);
    $sql->execute([$listingId, $uid]);

    if ($sql->fetch() != FALSE) {
        return "You already have an open offer on this item. It's on your Buying tab in My Deals.";
    }

    return "";
}


// Author: Nick Pinto
// make a new offer on a listing, from the Make an offer form on the listing's page
// i'm the buyer, and made_by_id is me too since i'm the one making it
// parent_offer_id is NULL because this is the first offer, not a counter
// $listingId, $amount and $note come from the offer form ($_POST)
// returns a message for the page
function makeOffer($db, $uid, $listingId, $amount, $note) {

    // deals.php already called checkOffer, but check again so an offer is never saved without the checks
    $error = checkOffer($db, $uid, $listingId, $amount);
    if ($error != "") {
        return $error;
    }

    // the listing's title, for the message
    $query = "SELECT title
              FROM   listings
              WHERE  listing_id = ?";
    $sql = $db->prepare($query);
    $sql->execute([$listingId]);
    $title = htmlspecialchars($sql->fetch()['title']);

    // an empty note is saved as NULL, same as counterOffer
    $note = trim($note);
    if ($note == "") {
        $note = NULL;
    }

    // add the offer, it waits for the seller to answer
    $query = "INSERT INTO offers(listing_id, buyer_id, made_by_id, parent_offer_id, amount, note, status,    created_at)
                          VALUES(?,          ?,        ?,          NULL,            ?,      ?,    'pending', NOW())";
    $sql = $db->prepare($query);
    $sql->execute([$listingId, $uid, $uid, $amount, $note]);

    return "$title: you offered $" . number_format($amount, 2) . ". It's waiting for the seller.";
}
?>
