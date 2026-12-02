<?php
// Author: Nick Pinto
// offer functions for the offers and deals pages
// $db comes from database/db_connect.php


// get all the offers where i'm the buyer
// counter offers from the seller show up here too since they keep the same buyer_id
// $uid = $_SESSION['uid']
function getOffersIMade($db, $uid) {

    // join listings to get the item, and users on seller_id to get the seller's name
    // LEFT JOIN on listing_images so listings with no photo still show up (image_url is NULL)
    $query = "SELECT o.offer_id, o.amount, o.note, o.status, o.created_at, o.made_by_id,
                     l.listing_id, l.title, l.price AS asking_price, l.item_condition,
                     u.first_name, u.last_name,
                     i.file_path AS image_url
              FROM   offers o
              JOIN   listings l ON o.listing_id = l.listing_id
              JOIN   users u    ON l.seller_id  = u.user_id
              LEFT JOIN listing_images i ON l.listing_id = i.listing_id
              WHERE  o.buyer_id = ?
              ORDER BY o.created_at DESC";     // newest first

    // ? gets filled in with $uid
    $sql = $db->prepare($query);
    $sql->execute([$uid]);

    return $sql->fetchAll();   // all the rows, empty array if none
}


// get all the offers people made on stuff i'm selling
// $uid = $_SESSION['uid']
function getOffersOnMyListings($db, $uid) {

    // same as above but users is joined on buyer_id this time (want the buyer's name)
    // and we only keep listings where i'm the seller
    $query = "SELECT o.offer_id, o.amount, o.note, o.status, o.created_at, o.made_by_id,
                     l.title, l.price AS asking_price,
                     u.first_name, u.last_name
              FROM   offers o
              JOIN   listings l ON o.listing_id = l.listing_id
              JOIN   users u    ON o.buyer_id   = u.user_id
              WHERE  l.seller_id = ?
              ORDER BY o.created_at DESC";

    $sql = $db->prepare($query);
    $sql->execute([$uid]);

    return $sql->fetchAll();
}


// the buy tab only needs one card per listing, so this keeps the newest offer for each one
// $offers is from getOffersIMade, which is already newest first,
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


// get the listings i'm selling, for the cards on the sell tab
// offer_count is how many offers (counters too) each listing has
// $uid = $_SESSION['uid']
function getMySellingListings($db, $uid) {

    // LEFT JOIN offers so a listing with no offers still shows up, with a count of 0
    // (COUNT(o.offer_id) skips the NULLs, COUNT(*) would say 1)
    // deleted and removed listings are left out
    $query = "SELECT l.listing_id, l.title, l.price, l.item_condition, l.status,
                     i.file_path AS image_url,
                     COUNT(o.offer_id) AS offer_count
              FROM   listings l
              LEFT JOIN listing_images i ON l.listing_id = i.listing_id
              LEFT JOIN offers o         ON l.listing_id = o.listing_id
              WHERE  l.seller_id = ? AND l.status IN ('active', 'sold')
              GROUP BY l.listing_id, l.title, l.price, l.item_condition, l.status, i.file_path
              ORDER BY l.listing_id DESC";     // newest listing first

    $sql = $db->prepare($query);
    $sql->execute([$uid]);

    return $sql->fetchAll();
}
?>
