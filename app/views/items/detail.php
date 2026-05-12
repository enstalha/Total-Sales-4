<?php require 'app/views/layout/header.php'; ?>

<div class="page-section detail-page">
    <a href="index.php?page=items" class="back-link">&larr; Back to Listings</a>

    <div class="detail-title-row">
        <h2><?= htmlspecialchars($item['title']) ?></h2>

        <!-- Heart wishlist toggle -->
        <?php if (isset($_SESSION['user_id'])): ?>
            <?php $inWishlist = isInWishlist($conn, $_SESSION['user_id'], $item['id']); ?>
            <?php $wlAction = $inWishlist ? 'remove' : 'add'; ?>
            <form method="POST" action="index.php?page=wishlist&action=<?= $wlAction ?>">
                <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                <input type="hidden" name="redirect" value="index.php?page=items&action=detail&id=<?= $item['id'] ?>">
                <button type="submit" class="btn-heart btn-heart--large" title="<?= $inWishlist ? 'Remove from wishlist' : 'Save to wishlist' ?>">
                    <?= $inWishlist ? '♥' : '♡' ?> <?= $inWishlist ? 'Saved' : 'Save' ?>
                </button>
            </form>
        <?php else: ?>
            <a href="index.php?page=login" class="btn-heart btn-heart--large" title="Login to save">♡ Save</a>
        <?php endif; ?>
    </div>

    <?php if (!empty($item['image'])): ?>
        <img src="public/uploads/<?php echo $item['image']; ?>" width="300">
    <?php endif; ?>

    <table class="detail-table">
        <tr><th>Category</th><td><?= htmlspecialchars($item['category']) ?></td></tr>
        <tr><th>Seller</th><td><?= htmlspecialchars($item['seller_name']) ?></td></tr>
        <tr><th>Price</th><td>$<?= number_format($item['price'], 2) ?></td></tr>
        <tr><th>Status</th><td><?= $item['status'] ?></td></tr>
    </table>

    <div class="item-description">
        <h4>Description</h4>
        <p><?= nl2br(htmlspecialchars($item['description'])) ?></p>
    </div>

    <?php if ($item['status'] === 'available'): ?>
        <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'buyer'): ?>
            <a href="index.php?page=items&action=buy&id=<?= $item['id'] ?>" class="btn"
               onclick="return confirm('Confirm purchase for $<?= number_format($item['price'], 2) ?>?')">
                Buy Now
            </a>
        <?php elseif (!isset($_SESSION['user_id'])): ?>
            <p><a href="index.php?page=login">Login</a> to purchase this item.</p>
        <?php endif; ?>
    <?php else: ?>
        <p class="msg error">This item has been sold.</p>
    <?php endif; ?>

    <!-- messages / comments section -->
    <hr style="margin: 28px 0;">
    <h3>Messages</h3>

    <?php if (empty($messages)): ?>
        <p style="color:#666; font-size:14px;">No messages yet. Be the first!</p>
    <?php else: ?>
        <?php foreach ($messages as $msg): ?>
            <div class="message-item">
                <span class="msg-author"><?= htmlspecialchars($msg['username']) ?></span>
                <span class="msg-date"><?= $msg['created_at'] ?></span>
                <p class="msg-text"><?= nl2br(htmlspecialchars($msg['message'])) ?></p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['user_id'])): ?>
        <form method="POST" action="index.php?page=messages&item_id=<?= $item['id'] ?>" style="margin-top:16px;">
            <div class="form-group">
                <label for="message">Leave a message</label>
                <textarea id="message" name="message" rows="3" placeholder="Write something..." required></textarea>
            </div>
            <button type="submit" class="btn">Post Message</button>
        </form>
    <?php else: ?>
        <p style="margin-top:16px; font-size:14px;"><a href="index.php?page=login">Login</a> to leave a message.</p>
    <?php endif; ?>

</div>

<?php require 'app/views/layout/footer.php'; ?>
