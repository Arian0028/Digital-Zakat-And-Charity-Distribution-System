<?php $pageTitle = 'Donation History';
require __DIR__ . '/../layout/header.php'; ?>
<div class="page-heading compact"><span class="eyebrow">YOUR RECORDS</span>
    <h1>Donation history</h1>
    <p>Review your contributions and their current status.</p>
</div>
<form class="searchbar" method="get" action="<?= e(BASE_URL) ?>/history.php"><input id="donationSearch" name="q"
        value="<?= e($q) ?>" placeholder="Search category, status or reference..."><button
        class="btn small">Search</button><a class="text-link" href="<?= e(BASE_URL) ?>/history.php">Clear</a></form>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Donation</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="donationRows"><?php if (!$rows): ?>
                <tr>
                    <td colspan="6" class="empty">No donation records found.</td>
                </tr><?php endif;
        foreach ($rows as $r): ?>
                <tr>
                    <td><b><?= e($r['category']) ?></b><small><?= e($r['reference'] ?: 'No reference') ?></small></td>
                    <td>৳<?= number_format((float) $r['amount'], 2) ?></td>
                    <td><?= e($r['payment_method']) ?></td>
                    <td><?= e(date('d M Y', strtotime($r['created_at']))) ?></td>
                    <td><span class="status <?= strtolower(e($r['status'])) ?>"><?= e($r['status']) ?></span></td>
                    <td><?php if ($r['status'] === 'Pending'): ?><a
                                href="<?= e(BASE_URL) ?>/edit_donation.php?id=<?= (int) $r['id'] ?>">Edit</a>
                            <form class="inline-form" method="post" action="<?= e(BASE_URL) ?>/delete_donation.php"
                                onsubmit="return confirm('Delete this pending donation?')"><input type="hidden"
                                    name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id"
                                    value="<?= (int) $r['id'] ?>"><button class="link-danger">Delete</button></form>
                        <?php else: ?>—<?php endif; ?>
                    </td>
                </tr><?php endforeach; ?>
        </tbody>
    </table>
</div>
<p class="muted tiny">Only Pending donations can be edited or deleted.</p>
<?php require __DIR__ . '/../layout/footer.php'; ?>