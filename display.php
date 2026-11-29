<?php
require_once __DIR__ . '/config.php';

/*
 * A photo is eligible only if it is approved, enabled for display, and has
 * a current consent record. This application creates one consent row per
 * photo at upload time. Withdrawal is recorded by setting withdrawn_at.
 */
$sql = "
SELECT p.photo_id, p.file_path, v.name
FROM photos p
JOIN visitors v ON v.visitor_id = p.visitor_id
JOIN consent_records c ON c.photo_id = p.photo_id AND c.visitor_id = p.visitor_id
WHERE p.approval_status = 'approved'
  AND p.display_status = 1
  AND c.consent_given = 1
  AND c.withdrawn_at IS NULL
ORDER BY p.uploaded_at ASC
";
$photos = $pdo->query($sql)->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Photo Display - <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="display-page">
<div class="display-header"><span><?= e(APP_NAME) ?></span><a href="index.php">Visitor upload</a></div>
<main class="slideshow" data-duration="<?= SLIDE_DURATION_SECONDS ?>">
    <?php if (!$photos): ?>
        <div class="empty-display">
            <h1>Welcome!</h1>
            <p>Approved visitor photos will appear here.</p>
        </div>
    <?php else: ?>
        <?php foreach ($photos as $index => $photo): ?>
            <figure class="slide <?= $index === 0 ? 'active' : '' ?>">
                <img src="<?= e($photo['file_path']) ?>" alt="Photo shared by <?= e($photo['name']) ?>">
                <figcaption><?= e($photo['name']) ?></figcaption>
            </figure>
        <?php endforeach; ?>
    <?php endif; ?>
</main>
<div class="display-footer">Photos are shown only after approval and while consent remains active.</div>
<script src="assets/slideshow.js"></script>
</body>
</html>
