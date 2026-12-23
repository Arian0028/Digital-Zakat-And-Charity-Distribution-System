<?php $pageTitle = 'Edit Donation';
require __DIR__ . '/../layout/header.php'; ?>
<div class="page-heading compact"><span class="eyebrow">UPDATE RECORD</span>
    <h1>Edit donation</h1>
    <p>Only pending donations can be edited.</p>
</div>
<div class="form-card wide-card"><?php foreach ($errors as $er): ?>
        <div class="alert error"><?= e($er) ?></div><?php endforeach; ?>
    <form method="post"><?= '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">' ?>
        <div class="form-grid">
            <div><label>Amount (BDT ৳)</label><input type="number" name="amount" min="1" step="0.01"
                    value="<?= e($data['amount']) ?>" required></div>
            <div><label>Category</label><select
                    name="category"><?php foreach (['Zakat', 'Sadaqah', 'Fitrana', 'General Charity'] as $v): ?>
                        <option <?= $data['category'] === $v ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?>
                </select></div>
            <div><label>Payment method</label><select
                    name="payment_method"><?php foreach (['Cash', 'Bank Transfer', 'Mobile Banking', 'Other'] as $v): ?>
                        <option <?= $data['payment_method'] === $v ? 'selected' : '' ?>><?= e($v) ?></option>
                    <?php endforeach; ?>
                </select></div>
            <div><label>Reference</label><input name="reference" value="<?= e($data['reference']) ?>"></div>
        </div><label>Note</label><textarea name="note"><?= e($data['note']) ?></textarea><label class="check"><input
                type="checkbox" name="anonymous" value="1" <?= $data['anonymous'] ? 'checked' : '' ?>>
            Anonymous</label><button class="btn">Update donation</button>
    </form>
</div><?php require __DIR__ . '/../layout/footer.php'; ?>