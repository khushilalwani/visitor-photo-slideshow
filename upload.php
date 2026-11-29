<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}
verify_csrf();

$name = trim((string)($_POST['name'] ?? ''));
$email = strtolower(trim((string)($_POST['email'] ?? '')));
$consent = isset($_POST['consent']) && $_POST['consent'] === '1';

$errors = [];
if ($name === '' || mb_strlen($name) > 100) $errors[] = 'Please enter a name (maximum 100 characters).';
if (!valid_email($email) || mb_strlen($email) > 150) $errors[] = 'Please enter a valid email address.';
if (!$consent) $errors[] = 'Public-display consent is required.';
if (!isset($_FILES['photos']) || !is_array($_FILES['photos']['name'])) $errors[] = 'Please choose at least one photo.';

$names = $_FILES['photos']['name'] ?? [];
$count = is_array($names) ? count($names) : 0;
if ($count < 1 || $count > MAX_PHOTOS_PER_SUBMISSION) {
    $errors[] = 'Choose between 1 and ' . MAX_PHOTOS_PER_SUBMISSION . ' photos.';
}
if ($errors) {
    set_flash('error', implode(' ', $errors));
    redirect('index.php');
}

if (!is_dir(UPLOAD_DIR) && !mkdir(UPLOAD_DIR, 0755, true)) {
    set_flash('error', 'Upload folder could not be created. Contact the administrator.');
    redirect('index.php');
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$allowed = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp'
];
$storedPaths = [];

try {
    $pdo->beginTransaction();

    $find = $pdo->prepare('SELECT visitor_id FROM visitors WHERE email = ? LIMIT 1');
    $find->execute([$email]);
    $visitor = $find->fetch();

    if ($visitor) {
        $visitorId = (int)$visitor['visitor_id'];
        $update = $pdo->prepare('UPDATE visitors SET name = ?, last_visit = NOW() WHERE visitor_id = ?');
        $update->execute([$name, $visitorId]);
    } else {
        $insert = $pdo->prepare('INSERT INTO visitors (name, email, last_visit) VALUES (?, ?, NOW())');
        $insert->execute([$name, $email]);
        $visitorId = (int)$pdo->lastInsertId();
    }

    $photoInsert = $pdo->prepare(
        "INSERT INTO photos (visitor_id, file_name, file_path, file_type, file_size, approval_status, display_status)
         VALUES (?, ?, ?, ?, ?, 'pending', 1)"
    );
    $consentInsert = $pdo->prepare(
        'INSERT INTO consent_records (visitor_id, photo_id, consent_given, consent_text_version)
         VALUES (?, ?, 1, ?)'
    );

    for ($i = 0; $i < $count; $i++) {
        $error = $_FILES['photos']['error'][$i] ?? UPLOAD_ERR_NO_FILE;
        if ($error !== UPLOAD_ERR_OK) {
            throw new RuntimeException('One of the photos could not be uploaded.');
        }

        $tmp = $_FILES['photos']['tmp_name'][$i];
        $size = (int)$_FILES['photos']['size'][$i];
        if ($size < 1 || $size > MAX_UPLOAD_BYTES) {
            throw new RuntimeException('Each photo must be smaller than or equal to 5 MB.');
        }

        $mime = $finfo->file($tmp);
        if (!isset($allowed[$mime]) || @getimagesize($tmp) === false) {
            throw new RuntimeException('Only valid JPG, PNG and WEBP image files are allowed.');
        }

        $safeName = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $destination = UPLOAD_DIR . DIRECTORY_SEPARATOR . $safeName;
        if (!move_uploaded_file($tmp, $destination)) {
            throw new RuntimeException('Could not save an uploaded photo. Check folder permissions.');
        }
        $storedPaths[] = $destination;

        $originalName = basename((string)$_FILES['photos']['name'][$i]);
        $relativePath = 'uploads/' . $safeName;
        $photoInsert->execute([$visitorId, $originalName, $relativePath, $mime, $size]);
        $photoId = (int)$pdo->lastInsertId();
        $consentInsert->execute([$visitorId, $photoId, 'v1']);
    }

    $pdo->commit();
    set_flash('success', 'Upload complete. Your photos are waiting for administrator approval. Previously approved photos will remain available for the slideshow.');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    foreach ($storedPaths as $path) {
        if (is_file($path)) @unlink($path);
    }
    set_flash('error', $e instanceof RuntimeException ? $e->getMessage() : 'Upload failed. Please try again or contact the administrator.');
}
redirect('index.php');
