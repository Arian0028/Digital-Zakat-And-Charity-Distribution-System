<?php require_once __DIR__ . '/../app/core/helpers.php';
$pageTitle = 'Home';
require __DIR__ . '/../app/views/layout/header.php'; ?>
<section class="hero">
    <div class="hero-copy"><span class="eyebrow">GIVING WITH PURPOSE</span>
        <h1>Small acts.<br><em>Lasting impact.</em></h1>
        <p>A simple and transparent place to record Zakat, Sadaqah and charitable contributions. Manage your giving
            journey from one donor account.</p>
        <div class="hero-actions"><a class="btn" href="<?= e(BASE_URL) ?>/register.php">Become a donor</a><a
                class="btn outline" href="<?= e(BASE_URL) ?>/login.php">Donor login</a></div>
        <div class="trust-line">✦ Secure donor accounts &nbsp; · &nbsp; Personal donation records</div>
    </div>
    <div class="hero-art">
        <div class="art-circle"></div>
        <div class="art-card"><span class="art-symbol">✧</span><b>Give with care.</b><small>Every contribution begins
                with intention.</small></div>
        <div class="art-leaf">❋</div>
    </div>
</section>
<section class="home-bottom">
    <div><span class="eyebrow">HOW IT WORKS</span>
        <h2>A clear path to giving.</h2>
    </div>
    <div class="steps">
        <div><b>01</b>
            <h3>Create an account</h3>
            <p>Register securely as a donor.</p>
        </div>
        <div><b>02</b>
            <h3>Record your donation</h3>
            <p>Choose a category and enter contribution details.</p>
        </div>
        <div><b>03</b>
            <h3>Track its status</h3>
            <p>Review your donation history and updates.</p>
        </div>
    </div>
</section>
<?php require __DIR__ . '/../app/views/layout/footer.php'; ?>