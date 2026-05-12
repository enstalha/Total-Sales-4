<?php require 'app/views/layout/header.php'; ?>

<div class="page-section">

    <!-- Hot Items — subquery result (items with bids above the average bid amount) -->
    <?php if (!empty($hot_items)): ?>
    <div class="hot-items-section">
        <h3>🔥 Hot Items</h3>
        <p class="section-sub">These auction items have received bids above the site average — they're popular right now.</p>
        <div class="item-grid">
            <?php foreach ($hot_items as $item): ?>
                <div class="item-card item-card--hot">
                    <?php if (!empty($item['image'])): ?>
                        <img src="public/uploads/<?= $item['image'] ?>" alt="<?= htmlspecialchars($item['title']) ?>">
                    <?php endif; ?>
                    <span class="badge-hot">🔥 Hot</span>
                    <h3><?= htmlspecialchars($item['title']) ?></h3>
                    <p class="item-meta">Category: <?= htmlspecialchars($item['category']) ?></p>
                    <p class="item-meta">Seller: <?= htmlspecialchars($item['seller_name']) ?></p>
                    <p class="item-price">Current Bid: $<?= number_format($item['current_bid'], 2) ?></p>
                    <a href="index.php?page=auctions&action=detail&id=<?= $item['auction_id'] ?>" class="btn">Bid Now</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <hr class="section-divider">
    <?php endif; ?>

    <h2>Browse Listings</h2>

    <?php if (empty($items)): ?>
        <p>No items listed yet.</p>
    <?php else: ?>
        <div class="item-grid">
            <?php foreach ($items as $item): ?>
                <div class="item-card">
                    <?php if (!empty($item['image'])): ?>
                        <img src="public/uploads/<?php echo $item['image']; ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                    <?php endif; ?>
                    <h3><?= htmlspecialchars($item['title']) ?></h3>
                    <p class="item-meta">Category: <?= htmlspecialchars($item['category']) ?></p>
                    <p class="item-meta">Seller: <?= htmlspecialchars($item['seller_name']) ?></p>
                    <p class="item-price">$<?= number_format($item['price'], 2) ?></p>

                    <div class="card-actions">
                        <a href="index.php?page=items&action=detail&id=<?= $item['id'] ?>" class="btn">View Details</a>

                        <?php if (isset($_SESSION['user_id'])): ?>
                            <?php $inWishlist = isInWishlist($conn, $_SESSION['user_id'], $item['id']); ?>
                            <?php $wlAction = $inWishlist ? 'remove' : 'add'; ?>
                            <form method="POST" action="index.php?page=wishlist&action=<?= $wlAction ?>" style="display:inline;">
                                <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                                <input type="hidden" name="redirect" value="index.php?page=items">
                                <button type="submit" class="btn-heart" title="<?= $inWishlist ? 'Remove from wishlist' : 'Add to wishlist' ?>">
                                    <?= $inWishlist ? '♥' : '♡' ?>
                                </button>
                            </form>
                        <?php else: ?>
                            <a href="index.php?page=login" class="btn-heart" title="Login to save">♡</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require 'app/views/layout/footer.php'; ?>
