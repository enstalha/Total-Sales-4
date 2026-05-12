<?php require 'app/views/layout/header.php'; ?>

<div class="page-section">
    <h2>🏆 Top Sellers Leaderboard</h2>
    <p class="section-sub">Rankings based on total earnings from completed transactions.</p>

    <?php if (empty($sellers)): ?>
        <p>No sales recorded yet.</p>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Seller</th>
                    <th>Items Sold</th>
                    <th>Total Earnings</th>
                    <th>Avg Sale Price</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($sellers as $i => $row): ?>
                <tr>
                    <td>
                        <?php if ($i === 0): ?>🥇
                        <?php elseif ($i === 1): ?>🥈
                        <?php elseif ($i === 2): ?>🥉
                        <?php else: ?>#<?= $i + 1 ?>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($row['username']) ?></td>
                    <td><?= $row['total_sales'] ?></td>
                    <td>$<?= number_format($row['total_earnings'], 2) ?></td>
                    <td>$<?= number_format($row['avg_sale_price'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require 'app/views/layout/footer.php'; ?>
