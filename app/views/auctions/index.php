<?php require 'app/views/layout/header.php'; ?>

<div class="page-section">

    <!-- Ending Soon — date function query (NOW / DATE_ADD / DATEDIFF) -->
    <?php if (!empty($ending_soon)): ?>
    <div class="ending-soon-section">
        <h3>⏰ Ending Soon</h3>
        <p class="section-sub">Active auctions that close within the next 7 days. Don't miss out!</p>
        <div class="item-grid">
            <?php foreach ($ending_soon as $auc): ?>
                <div class="item-card item-card--urgent">
                    <span class="badge-urgent">
                        <?= $auc['days_remaining'] == 0 ? 'Ends today!' : 'Ends in ' . $auc['days_remaining'] . 'd' ?>
                    </span>
                    <h3><?= htmlspecialchars($auc['title']) ?></h3>
                    <p class="item-meta">Category: <?= htmlspecialchars($auc['category']) ?></p>
                    <p class="item-meta">Seller: <?= htmlspecialchars($auc['seller_name']) ?></p>
                    <p class="item-meta">Ends: <?= $auc['end_time'] ?></p>
                    <p class="item-price">
                        <?php if ($auc['current_bid']): ?>
                            Current Bid: $<?= number_format($auc['current_bid'], 2) ?>
                        <?php else: ?>
                            Starting at $<?= number_format($auc['start_price'], 2) ?>
                        <?php endif; ?>
                    </p>
                    <a href="index.php?page=auctions&action=detail&id=<?= $auc['id'] ?>" class="btn">Bid Now</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <hr class="section-divider">
    <?php endif; ?>

    <h2>Live Auctions</h2>

    <?php if (empty($auction_list)): ?>
        <p>No active auctions right now.</p>
    <?php else: ?>
        <div class="item-grid">
            <?php foreach ($auction_list as $auc): ?>
                <div class="item-card">
                    <h3><?= htmlspecialchars($auc['title']) ?></h3>
                    <p class="item-meta">Category: <?= htmlspecialchars($auc['category']) ?></p>
                    <p class="item-meta">Seller: <?= htmlspecialchars($auc['seller_name']) ?></p>
                    <p class="item-meta">Ends: <?= $auc['end_time'] ?></p>
                    <p class="item-price">
                        Current Bid:
                        <?php if ($auc['current_bid']): ?>
                            $<?= number_format($auc['current_bid'], 2) ?>
                        <?php else: ?>
                            Starting at $<?= number_format($auc['start_price'], 2) ?>
                        <?php endif; ?>
                    </p>
                    <a href="index.php?page=auctions&action=detail&id=<?= $auc['id'] ?>" class="btn">View Auction</a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require 'app/views/layout/footer.php'; ?>
