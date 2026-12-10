<!-- Author : Abiral Shrestha 
Retrieves active items listings for the dashboard -->

<?php
// Author: Abiral Shrestha

// This function builds the WHERE conditions and parameters used to filter dashboard listings.
function getDashboardListingFilters($search, $category) {
    $where = "WHERE l.status = 'active'";
    $params = [];

    // Search both the listing title and description
    if ($search !== '') {
        $where .= " AND (l.title LIKE ? OR l.description LIKE ?)";
        $params = ["%$search%", "%$search%"];
    }
    if ($category !== '') {
        $where .= " AND c.name = ?";
        $params[] = $category;
    }
    return [$where, $params];;
}

// This function counts all active listings matching the current search and category filters.
function countDashboardListings($db, $search = '', $category = '') {
    [$where, $params] = getDashboardListingFilters($search, $category);
    $query = "SELECT COUNT(*) FROM listings l";

    // The category name is needed only when a category filter is set.
    if ($category !== '') {
        $query .= " JOIN categories c ON l.category_id = c.category_id";
    }

    $sql = $db->prepare("$query $where");
    $sql->execute($params);

    // fetch column returns first column of the first row, which is the count of listings matching the filters.
    return (int) $sql->fetchColumn();
}

// This function retrieves 12 active listings for the requested dashboard page.
function getDashboardListings($db, $search = '', $category = '', int $offset = 0) {
    [$where, $params] = getDashboardListingFilters($search, $category);
    
    $query = "SELECT l.listing_id, l.title, l.price, l.item_condition, l.pickup_location, l.created_at,
                CONCAT(u.first_name, ' ', u.last_name) AS seller_name, u.class_year, i.file_path AS image_url
            FROM listings l
            JOIN users u
                ON l.seller_id = u.user_id
            LEFT JOIN listing_images i
                ON l.listing_id = i.listing_id";
    
    // Only join the categories table when filtering by category.
    if ($category !== '') {
        $query .= " JOIN categories c ON l.category_id = c.category_id";
    }

    $query .= "
            $where
            ORDER BY l.created_at DESC, l.listing_id DESC
            LIMIT 12 OFFSET ?";
    $sql = $db->prepare($query);

    // Bind each search/category filter value to its corresponding placeholder in the prepared statement.
    foreach ($params as $index => $param) {
        $sql->bindValue($index + 1, $param);
    }

    // PDO::PARAM_INT tells PDO to treat a parameter as an integer
    $sql->bindValue(count($params) + 1, $offset, PDO::PARAM_INT);
    $sql->execute();

    return $sql->fetchAll();
}
