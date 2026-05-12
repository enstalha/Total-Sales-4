<?php require 'app/views/layout/header.php'; ?>

<div class="page-section">
    <h2>My Wishlist</h2>

    <?php if (empty($wishlist)): ?>
        <p>You have not added anything yet. <a href="index.php?page=items">Browse listings</a> to find something you like!</p>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Item</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>View</th>
                    <th>Remove</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($wishlist as $row): ?>
                <tr>
                    <td>
                        <?php if (!empty($row['image'])): ?>
                            <img src="public/uploads/<?= htmlspecialchars($row['image']) ?>" alt="" width="60" height="60" style="object-fit:cover; border-radius:3px;">
                        <?php else: ?>
                            &mdash;
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td>$<?= number_format($row['price'], 2) ?></td>
                    <td><?= $row['status'] ?></td>
                    <td>
                        <a href="index.php?page=items&action=detail&id=<?= $row['item_id'] ?>" class="btn btn-secondary">View</a>
                    </td>
                    <td>
                        <form method="POST" action="index.php?page=wishlist&action=remove">
                            <input type="hidden" name="item_id" value="<?= $row['item_id'] ?>">
                            <input type="hidden" name="redirect" value="index.php?page=wishlist">
                            <button type="submit" class="btn btn-danger">Remove</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require 'app/views/layout/footer.php'; ?>
