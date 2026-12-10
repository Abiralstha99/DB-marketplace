<!-- Author: Abiral Shrestha, Nick Pinto
The file shows the item when looked up by its listing ID -->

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

                <!-- Nick: make an offer
                     the form posts to My Deals, which saves the offer and shows it on the Buying tab
                     no form on your own listing, or on a free item (an offer has to be above $0) -->
                <?php
                // if the last offer on this item had a mistake, deals.php sent it back here
                // the message shows once, in a red bubble under the button, and what was typed goes back in the boxes
                // it's only shown on the listing the offer was for, then removed from the session
                $offerError  = "";
                $typedAmount = "";
                $typedNote   = "";
                if (isset($_SESSION['offer_error'])) {
                    if ($_SESSION['offer_error']['listing_id'] == $listing['listing_id']) {
                        $offerError  = $_SESSION['offer_error']['message'];
                        $typedAmount = $_SESSION['offer_error']['amount'];
                        $typedNote   = $_SESSION['offer_error']['note'];
                    }
                    unset($_SESSION['offer_error']);
                }

                if ($listing['seller_id'] == $_SESSION['uid']) {
                    print "<p>This is your listing. Offers on it are on <a href='deals.php?view=sell'>My Deals</a>.</p>\n";
                }
                else if ($listing['price'] == 0) {
                    print "<p>This item is free, so there's nothing to offer.</p>\n";
                }
                else {
                ?>
                <!-- same boxes as the counter form on My Deals, so it uses the same deal-counter styles
                     novalidate: the browser's own "too high" bubble can show up blank (a Mac in dark mode),
                     so the form always goes to PHP, and checkOffer's message comes back in our own red bubble
                     the placeholder shows the most you can offer before you type -->
                <form class="make-offer" method="post" action="deals.php?op=offer&view=buy" novalidate>
                    <!-- the boxes and the button in one row -->
                    <div class="deal-counter offer-row">
                        <input type="hidden" name="listing_id" value="<?php print $listing['listing_id']; ?>">
                        <input class="form-control" type="number" name="amount" min="0.01" max="<?php print $listing['price']; ?>" step="0.01" placeholder="Up to $<?php print $listing['price']; ?>" value="<?php print htmlspecialchars($typedAmount); ?>" required>
                        <input class="form-control" type="text" name="note" maxlength="500" placeholder="Note (optional)" value="<?php print htmlspecialchars($typedNote); ?>">
                        <input class="nav-button" type="submit" value="Make an offer">
                    </div>
                    <!-- the bubble goes under the row, lined up on the right so it sits under the button -->
                    <?php
                    if ($offerError != "") {
                        print "<p class='offer-error' role='alert'>" . htmlspecialchars($offerError) . "</p>\n";
                    }
                    ?>
                </form>
                <?php
                }
                ?>

                <button class="btn btn-primary" type="button" disabled>
                    Message seller
                </button>
            </div>
        </div>
    </div>
</main>
