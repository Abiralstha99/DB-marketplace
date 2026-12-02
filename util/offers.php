<?php
// Author: Nick Pinto
// offer functions for the offers page
// $db comes from database/db_connect.php


// get all the offers where i'm the buyer
// counter offers from the seller show up here too since they keep the same buyer_id
// $uid = $_SESSION['uid']
function getOffersIMade($db, $uid) {

    // join listings to get the item, and users on seller_id to get the seller's name
    $query = "SELECT o.offer_id, o.amount, o.note, o.status, o.created_at, o.made_by_id,
                     l.title, l.price AS asking_price,
                     u.first_name, u.last_name
              FROM   offers o
              JOIN   listings l ON o.listing_id = l.listing_id
              JOIN   users u    ON l.seller_id  = u.user_id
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
?>
