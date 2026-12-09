<?php
// Authors: Abiral Shrestha, Nick Pinto
// home page and listing pages, picked with ?action=...

require_once __DIR__ . '/util/auth.php';
requireLogin();

// an item ID opens its detail page, otherwise the dashboard is the default
$action = isset($_GET['id']) ? 'listingDetail' : ($_GET['action'] ?? 'dashboard');
if (!is_string($action)) {
    http_response_code(404);
    exit('Page not found.');
}

$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($action === 'deleteListing' && !$isPost) {
    header('Allow: POST');
    http_response_code(405);
    exit('Method not allowed.');
}

require_once __DIR__ . '/util/listings.php';

$sellerId = $_SESSION['uid'];
if ($action === 'editListing' || $action === 'deleteListing' || $action === 'listingDetail') {
    // delete gets the listing ID from the form, and edit and details get it from the URL
    $input = $action === 'deleteListing' ? $_POST : $_GET;
    $query = $action === 'listingDetail' ? 'id' : 'listing_id';
    $listingId = filter_var($input[$query] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($listingId === false) {
        http_response_code(404);
        exit('Listing not found.');
    }
}

require __DIR__ . '/database/db_connect.php';

// Allow access to view files only through the main router file.
define('MARKETPLACE_ROUTED', true);

require __DIR__ . '/views/partials/header.php';

switch ($action) {
    case 'dashboard':
        require_once __DIR__ . '/util/dashboard.php';
        $search = is_string($_GET['search_bar'] ?? null) ? trim($_GET['search_bar']) : '';
        $category = is_string($_GET['category'] ?? null) ? trim($_GET['category']) : '';
        $categories = getListingCategories($db);
        $listings = getDashboardListings($db, $search, $category);
        // show the posted message once, then clear it so it goes away on refresh
        $listingSuccess = $_SESSION['listing_success'] ?? null;
        unset($_SESSION['listing_success']);
        require __DIR__ . '/views/users/dashboard.php';
        break;

    case 'addListing':
        $data = [];
        $errors = [];
        if ($isPost) {
            $data = $_POST;
            $photo = $_FILES['image'] ?? null;
            $errors = validateListing($db, $data, $photo);
            if ($errors === []) {
                $errors = createListing($db, $data, $sellerId, $photo);
            }
            if ($errors === []) {
                $_SESSION['listing_success'] = 'Your item has been posted.';
                header('Location: index.php');
                exit;
            }
        }
        $categories = getListingCategories($db);
        require __DIR__ . '/views/users/listings.php';
        createListingForm($categories, $data, $errors);
        break;

    case 'editListing':
        $data = getOwnedListing($db, $listingId, $sellerId);
        if ($data === false) {
            http_response_code(404);
            exit('Listing not found.');
        }

        $errors = [];
        if ($isPost) {
            $data = $_POST;
            $errors = validateListing($db, $data);
            if ($errors === []) {
                $updated = updateOwnedListing($db, $listingId, $sellerId, $data);
                if ($updated === 0 && getOwnedListing($db, $listingId, $sellerId) === false) {
                    http_response_code(404);
                    exit('Listing not found.');
                }
                $_SESSION['listing_management_success'] = 'Your listing has been updated.';
                header('Location: deals.php?view=sell', true, 303);   // Nick: back to the sell tab on My Deals
                exit;
            }
        }
        $categories = getListingCategories($db);
        require __DIR__ . '/views/users/listings.php';
        createListingForm($categories, $data, $errors, "index.php?action=editListing&listing_id=$listingId", 'Edit Listing', 'Save changes');
        break;

    case 'deleteListing':
        // soft delete marks the listing as deleted and keeps the row in the database
        if (!softDeleteOwnedListing($db, $listingId, $sellerId)) {
            http_response_code(404);
            exit('Listing not found.');
        }
        $_SESSION['listing_management_success'] = 'Your listing has been deleted.';
        header('Location: deals.php?view=sell', true, 303);   // Nick: back to the sell tab on My Deals
        exit;

    case 'listingDetail':
        // the detail page only shows active listings
        $listing = getListingsById($db, $listingId);
        if ($listing === false) {
            http_response_code(404);
            exit('Listing not found.');
        }
        require __DIR__ . '/views/users/listing_detail.php';
        break;

    default:
        http_response_code(404);
        exit('Page not found.');
}

require __DIR__ . '/views/partials/footer.php';
