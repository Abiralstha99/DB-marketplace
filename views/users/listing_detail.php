<!-- Author: Abiral Shrestha
shows the item when looked up by its listing ID -->

<?php
if (!defined('MARKETPLACE_ROUTED')) {
    http_response_code(403);
    exit;
}
?>
<main class="listing-detail">
    <div class="container">
        <div class="row g-4 md:g-5">
            <div class="md:col-7">
                <!-- file_path is null when the seller did not upload a photo -->
                <div class="detail-image">
                    <?php if ($listing['file_path'] !== null): ?>
                        <img
                            src="<?= htmlspecialchars($listing['file_path']) ?>"
                            alt="<?= htmlspecialchars($listing['title']) ?>"
                        >
                    <?php else: ?>
                        <span>No photo</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="md:col-5 text-break">
                <h1><?= htmlspecialchars($listing['title']) ?></h1>
                <p>
                    <?= nl2br(htmlspecialchars($listing['description'])) ?>
                </p>

                <!-- show Free when the price is zero -->
                <h2 class="listing-price">
                    <?= (float) $listing['price'] == 0
                        ? 'Free'
                        : '$' . number_format((float) $listing['price'], 2) ?>
                </h2>

                <div class="listing-info">
                    <p>
                        <strong>Condition:</strong>
                        <?= htmlspecialchars(ucwords(str_replace('_', ' ', $listing['item_condition']))) ?>
                    </p>
                    <p>
                        <strong>Category:</strong>
                        <?= htmlspecialchars($listing['category_name']) ?>
                    </p>
                    <p>
                        <strong>Pickup location:</strong>
                        <?= htmlspecialchars($listing['pickup_location'] ?: 'Not specified') ?>
                    </p>
                    <p>
                        <strong>Seller:</strong>
                        <?= htmlspecialchars($listing['first_name'] . ' ' . $listing['last_name']) ?>
                        (Class of <?= htmlspecialchars((string) $listing['class_year']) ?>)
                    </p>
                    <p>
                        <strong>Posted:</strong>
                        <?= date('M j, Y', strtotime($listing['created_at'])) ?>
                    </p>
                </div>

                <button class="btn btn-primary" type="button" disabled>
                    Message seller
                </button>
            </div>
        </div>
    </div>
</main>
