<?php $pageTitle = 'Make a Donation';
require __DIR__ . '/../layout/header.php'; ?>
<div class="page-heading compact"><span class="eyebrow">YOUR CONTRIBUTION</span>
    <h1>Make a donation</h1>
    <p>Submit your contribution details. Your record will be marked Pending until reviewed.</p>
</div>
<div class="form-card wide-card"><?php foreach ($errors as $er): ?>
        <div class="alert error"><?= e($er) ?></div><?php endforeach; ?>
    <form method="post"><?= '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">' ?>
        <div class="form-grid">
            <div><label>Amount (BDT ৳)</label><input type="number" name="amount" min="1" step="0.01"
                    value="<?= e($data['amount']) ?>" required placeholder="e.g. 2500"></div>
            <div><label>Donation category</label><select name="category"
                    required><?php foreach (['Zakat', 'Sadaqah', 'Fitrana', 'General Charity'] as $v): ?>
                        <option <?= $data['category'] === $v ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?>
                </select></div>
            <div><label>Payment method</label><select name="payment_method"
                    required><?php foreach (['Cash', 'Bank Transfer', 'Mobile Banking', 'Other'] as $v): ?>
                        <option <?= $data['payment_method'] === $v ? 'selected' : '' ?>><?= e($v) ?></option>
                    <?php endforeach; ?>
                </select></div>
            <div><label>Transaction/reference (optional)</label><input name="reference" maxlength="100"
                    value="<?= e($data['reference']) ?>" placeholder="Transaction ID or receipt no."></div>
        </div><label>Note (optional)</label><textarea name="note" rows="3" maxlength="500"
            placeholder="Any additional information"><?= e($data['note']) ?></textarea><label class="check"><input
                type="checkbox" name="anonymous" value="1" <?= $data['anonymous'] ? 'checked' : '' ?>> Keep my name
            anonymous
            in public donor listings</label>
        <div class="notice">This prototype records your donation details only. It does not collect banking PINs,
            passwords, or process online payments.</div><button class="btn">Submit donation</button> <a
            class="text-link" href="<?= e(BASE_URL) ?>/dashboard.php">Cancel</a>
    </form>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>