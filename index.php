<?php
require_once __DIR__ . '/config.php';
$flash = get_flash();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="index.php"><?= e(APP_NAME) ?></a>
    <nav><a href="display.php">Open slideshow</a><a href="admin/login.php">Admin</a></nav>
</header>
<main class="container">
    <section class="hero">
        <div>
            <span class="eyebrow">SHARE YOUR MOMENTS</span>
            <h1>Your photos, on the big screen.</h1>
            <p>Enter your details, choose your photos and give permission for approved photos to appear on the public display.</p>
        </div>
        <div class="hero-mark" aria-hidden="true">✦</div>
    </section>

    <?php if ($flash): ?>
        <div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <section class="panel">
        <h2>Upload your photos</h2>
        <p class="muted">Use the same email address on future visits so your previous approved photos can be included.</p>
        <form action="upload.php" method="post" enctype="multipart/form-data" class="form-grid">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <label>Your name
                <input type="text" name="name" maxlength="100" required placeholder="Enter your full name">
            </label>
            <label>Email address
                <input type="email" name="email" maxlength="150" required placeholder="you@example.com">
            </label>
            <label class="full">Choose photos (up to <?= MAX_PHOTOS_PER_SUBMISSION ?> photos, 5 MB each)
                <input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple required>
            </label>
            <label class="consent full">
                <input type="checkbox" name="consent" value="1" required>
                I confirm that I have the right to share these photos and give permission for them to be displayed publicly after admin approval. I understand that I can contact the event administrator to request removal.
            </label>
            <div class="full"><button class="button" type="submit">Upload photos</button></div>
        </form>
        <p class="small muted">Accepted formats: JPG, PNG and WEBP. Maximum size: 5 MB per photo.</p>
    </section>
    <section class="info-grid">
        <article class="info-card"><h3>Returning visitor?</h3><p>Use your existing email address. Your previous approved photos remain associated with your visitor profile.</p></article>
        <article class="info-card"><h3>Privacy first</h3><p>Photos are not shown immediately. An administrator reviews each photo before it appears in the slideshow.</p></article>
    </section>
</main>
<footer>© <?= date('Y') ?> <?= e(APP_NAME) ?></footer>
</body>
</html>
