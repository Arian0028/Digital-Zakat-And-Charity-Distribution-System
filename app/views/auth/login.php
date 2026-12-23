<?php $pageTitle = 'Donor Login';
require __DIR__ . '/../layout/header.php'; ?>
<section class="auth-wrap login-wrap">
    <div class="auth-intro"><span class="eyebrow">WELCOME BACK</span>
        <h1>Your giving,<br><em>all in one place.</em></h1>
        <p>Sign in to manage your donor profile and view your donation records.</p>
    </div>
    <div class="form-card">
        <h2>Donor login</h2>
        <p class="muted">Enter your registered email and password.</p><?php foreach ($errors as $er): ?>
            <div class="alert error"><?= e($er) ?></div><?php endforeach; ?>
        <form method="post"><?= '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">' ?><label>Email
                address</label><input type="email" name="email" value="<?= e($email) ?>"
                required><label>Password</label><input type="password" name="password" required minlength="8"><button
                class="btn full">Log in</button></form>
        <p class="form-bottom">New here? <a href="<?= e(BASE_URL) ?>/register.php">Register as donor</a></p>
    </div>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>