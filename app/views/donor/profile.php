<?php $pageTitle = 'Donor Profile';
require __DIR__ . '/../layout/header.php'; ?>
<div class="page-heading compact"><span class="eyebrow">ACCOUNT SETTINGS</span>
    <h1>Your donor profile</h1>
    <p>Update the contact information connected to your account.</p>
</div>
<div class="form-card profile-card"><?php foreach ($errors as $er): ?>
        <div class="alert error"><?= e($er) ?></div><?php endforeach; ?>
    <form method="post"><?= '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">' ?><label>Full
            name</label><input name="name" required minlength="2" value="<?= e($user['name']) ?>"><label>Email
            address</label><input value="<?= e($user['email']) ?>" disabled><label>Phone</label><input name="phone"
            value="<?= e($user['phone']) ?>"><label>Address</label><textarea name="address"
            rows="3"><?= e($user['address']) ?></textarea><button class="btn">Save changes</button></form>
    <p class="muted tiny">Account created: <?= e(date('d M Y', strtotime($user['created_at']))) ?></p>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>