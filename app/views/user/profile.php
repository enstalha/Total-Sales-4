<?php require 'app/views/layout/header.php'; ?>

<div class="page-section">
    <h2>My Profile</h2>

    <div class="profile-card">
        <!-- username_upper comes from UPPER() in the SQL query -->
        <h3 class="profile-username"><?= htmlspecialchars($profile['username_upper']) ?></h3>
        <p class="item-meta">Email: <?= htmlspecialchars($profile['email']) ?></p>
        <p class="item-meta">Role: <?= ucfirst($profile['role']) ?></p>
        <p class="item-meta">Member since: <?= date('d M Y', strtotime($profile['created_at'])) ?></p>

        <?php if ($profile['role'] === 'seller'): ?>
            <div class="profile-rating">
                <?php if ($profile['total_ratings'] > 0): ?>
                    <p>⭐ Average Rating: <strong><?= $profile['avg_rating'] ?> / 5</strong>
                       (<?= $profile['total_ratings'] ?> review<?= $profile['total_ratings'] != 1 ? 's' : '' ?>)</p>
                <?php else: ?>
                    <p>No ratings yet.</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="profile-links">
            <a href="index.php?page=transactions" class="btn">My Transactions</a>
            <?php if ($profile['role'] === 'seller'): ?>
                <a href="index.php?page=items&action=my_listings" class="btn btn-secondary">My Listings</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require 'app/views/layout/footer.php'; ?>
