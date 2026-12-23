<?php $pageTitle = 'Donor Registration';
require __DIR__ . '/../layout/header.php'; ?>
<section class="auth-wrap">
    <div class="auth-intro"><span class="eyebrow">JOIN THE COMMUNITY</span>
        <h1>Make your giving<br><em>meaningful.</em></h1>
        <p>Create your donor account to record contributions and follow their progress.</p>
        <div class="mini-stat">Secure account <b>·</b> Personal donation history</div>
    </div>
    <div class="form-card">
        <h2>Create donor account</h2>
        <p class="muted">Fill in your details to get started.</p><?php foreach ($errors as $er): ?>
            <div class="alert error"><?= e($er) ?></div><?php endforeach; ?>
        <form method="post" novalidate><?= '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">' ?>
            <label>Full name</label><input name="name" value="<?= e($data['name']) ?>" required maxlength="100"
                placeholder="Your full name">
            <label>Email address</label><input type="email" name="email" value="<?= e($data['email']) ?>" required
                placeholder="you@example.com">
            <label>Phone (optional)</label><input name="phone" value="<?= e($data['phone']) ?>" placeholder="+880...">
            <label>Address (optional)</label><input name="address" value="<?= e($data['address']) ?>"
                placeholder="Your address">
            <label>Password</label><input type="password" name="password" minlength="8" required
                placeholder="At least 8 characters and a number">
            <label>Confirm password</label><input type="password" name="confirm_password" minlength="8" required
                placeholder="Enter password again">
            <button class="btn full">Create account</button>
        </form>
        <p class="form-bottom">Already registered? <a href="<?= e(BASE_URL) ?>/login.php">Log in</a></p>
    </div>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>