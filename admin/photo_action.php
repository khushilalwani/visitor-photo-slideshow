
<?php
require_once __DIR__ . '/../config.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('dashboard.php');
    exit;
}

verify_csrf();

$photoId = filter_input(INPUT_POST, 'photo_id', FILTER_VALIDATE_INT);
$action = (string)($_POST['action'] ?? '');

if (
    !$photoId ||
    !in_array($action, ['approve', 'reject', 'delete'], true)
) {
    set_flash('error', 'Invalid photo ID or action.');
    redirect('dashboard.php');
    exit;
}

try {

    // DELETE PHOTO
    if ($action === 'delete') {

        // Find the photo
        $stmt = $pdo->prepare(
            "SELECT file_path FROM photos WHERE photo_id = ?"
        );
        $stmt->execute([$photoId]);

        $photo = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$photo) {
            set_flash('error', 'Photo not found.');
            redirect('dashboard.php');
            exit;
        }

        // Build the safe upload directory path
        $uploadDirectory = realpath(__DIR__ . '/../uploads');

        if ($uploadDirectory !== false && !empty($photo['file_path'])) {

            $relativePath = str_replace(
                ['/', '\\'],
                DIRECTORY_SEPARATOR,
                $photo['file_path']
            );

            // Only allow deleting files inside uploads/
            if (strpos($relativePath, '..') !== false) {
                throw new RuntimeException('Invalid photo file path.');
            }

            $filePath = realpath(
                __DIR__ . '/../' . ltrim($relativePath, '/\\')
            );

            if (
                $filePath !== false &&
                strpos(
                    $filePath,
                    $uploadDirectory . DIRECTORY_SEPARATOR
                ) === 0 &&
                is_file($filePath)
            ) {
                if (!unlink($filePath)) {
                    throw new RuntimeException(
                        'Could not delete the photo file.'
                    );
                }
            }
        }

        // Delete photo record from database
        $stmt = $pdo->prepare(
            "DELETE FROM photos WHERE photo_id = ?"
        );

        $stmt->execute([$photoId]);

        set_flash('success', 'Photo deleted successfully!');
        redirect('dashboard.php');
        exit;
    }

    // APPROVE OR REJECT PHOTO
    $status = ($action === 'approve') ? 'approved' : 'rejected';

    $stmt = $pdo->prepare(
        "UPDATE photos
         SET approval_status = ?,
             reviewed_by = ?,
             reviewed_at = NOW()
         WHERE photo_id = ?"
    );

    $stmt->execute([
        $status,
        (int)$_SESSION['admin_id'],
        $photoId
    ]);

    if ($stmt->rowCount() > 0) {
        set_flash(
            'success',
            'Photo ' . $status . ' successfully!'
        );
    } else {
        set_flash(
            'error',
            'Photo status was not changed. Check its current status.'
        );
    }

} catch (Throwable $e) {

    set_flash(
        'error',
        'Action failed: ' . $e->getMessage()
    );
}

redirect('dashboard.php');
exit;
?>
