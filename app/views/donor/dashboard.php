<?php $pageTitle = 'Donor Dashboard';
require __DIR__ . '/../layout/header.php'; ?>
<div class="page-heading"><span class="eyebrow">DONOR SPACE</span>
    <h1>Welcome, <?= e($user['name']) ?>.</h1>
    <p>Here is your giving activity at a glance.</p>
</div>
<div class="stats-grid">
    <div class="stat-card"><span>Donation records</span><strong><?= e($count) ?></strong><small>All submitted
            contributions</small></div>
    <div class="stat-card"><span>Verified / completed
            total</span><strong>৳<?= number_format($total, 2) ?></strong><small>Amounts confirmed by the system</small>
    </div>
    <div class="stat-card accent-stat"><span>Ready to contribute?</span><strong>Give today.</strong><a
            href="<?= e(BASE_URL) ?>/donate.php">Make a donation →</a></div>
</div>
<div class="section-head">
    <div><span class="eyebrow">QUICK ACTIONS</span>
        <h2>Manage your giving</h2>
    </div>
</div>
<div class="action-grid"><a class="action-card" href="<?= e(BASE_URL) ?>/donate.php"><b class="action-icon">＋</b>
        <h3>Make a donation</h3>
        <p>Record a new Zakat or charity contribution.</p><span>Start donation →</span>
    </a><a class="action-card" href="<?= e(BASE_URL) ?>/history.php"><b class="action-icon">↗</b>
        <h3>Donation history</h3>
        <p>Search and review your previous contributions.</p><span>View history →</span>
    </a><a class="action-card" href="<?= e(BASE_URL) ?>/profile.php"><b class="action-icon">◎</b>
        <h3>Your profile</h3>
        <p>Keep your donor contact information up to date.</p><span>Manage profile →</span>
    </a></div>
<?php require __DIR__ . '/../layout/footer.php'; ?>