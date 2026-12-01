<?php
// Author: Nick Pinto
// database functions for offers (Offers & Transactions)
// every function takes $db, the PDO connection made in database/db_connect.php


// gets every offer where the logged in user is the buyer
// this includes the seller's counter offers, because a counter keeps the same buyer_id
// $uid is the logged in user's id, $_SESSION['uid']
// returns an array of rows, newest offer first
function getOffersIMade($db, $uid) {

    // listings tells us which item the offer is for
    // users is joined on the listing's seller_id, so we can show the seller's name
    $query = "SELECT o.offer_id, o.amount, o.note, o.status, o.created_at, o.made_by_id,
                     l.title, l.price AS asking_price,
                     u.first_name, u.last_name
              FROM   offers o
              JOIN   listings l ON o.listing_id = l.listing_id
              JOIN   users u    ON l.seller_id  = u.user_id
              WHERE  o.buyer_id = ?
              ORDER BY o.created_at DESC";

    $sql = $db->prepare($query);
    $sql->execute([$uid]);

    return $sql->fetchAll();
}


// gets every offer made on a listing that the logged in user is selling
// $uid is the logged in user's id, $_SESSION['uid']
// returns an array of rows, newest offer first
function getOffersOnMyListings($db, $uid) {

    // same idea as getOffersIMade, but from the seller's side:
    // users is joined on the offer's buyer_id, so we can show the buyer's name,
    // and we keep only the listings whose seller is the logged in user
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
