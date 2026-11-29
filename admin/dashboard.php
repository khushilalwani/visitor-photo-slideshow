
<?php
require_once __DIR__ . '/../config.php';

require_admin();

date_default_timezone_set('Asia/Kolkata');

$flash = get_flash();

// Fetch all uploaded photos
$sql = "SELECT
            p.photo_id,
            p.file_name,
            p.file_path,
            p.file_type,
            p.file_size,
            p.uploaded_at,
            p.approval_status,
            p.display_status,
            v.name AS visitor_name,
            v.email AS visitor_email,
            a.username AS reviewer
        FROM photos p
        INNER JOIN visitors v ON p.visitor_id = v.visitor_id
        LEFT JOIN admins a ON p.reviewed_by = a.admin_id
        ORDER BY p.uploaded_at DESC";

$stmt = $pdo->query($sql);
$photos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Statistics
$totalPhotos = count($photos);
$pendingPhotos = 0;
$approvedPhotos = 0;
$rejectedPhotos = 0;

foreach ($photos as $photo) {
    if ($photo['approval_status'] === 'pending') {
        $pendingPhotos++;
    } elseif ($photo['approval_status'] === 'approved') {
        $approvedPhotos++;
    } elseif ($photo['approval_status'] === 'rejected') {
        $rejectedPhotos++;
    }
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Visitor Photo Slideshow</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f5fa;
            color: #222;
        }

        header {
            background: #5146d8;
            color: white;
            padding: 22px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        header h1 {
            font-size: 25px;
        }

        .header-buttons {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .visitor-link,
        .logout {
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 7px;
            font-weight: bold;
        }

        .visitor-link {
            background: white;
            color: #198754;
        }

        .visitor-link:hover {
            background: #e8f5ed;
        }

        .logout {
            background: #fff;
            color: #5146d8;
        }

        .container {
            max-width: 1250px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .section-title {
            margin-bottom: 20px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        .stat-card h3 {
            color: #666;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .stat-card p {
            font-size: 28px;
            font-weight: bold;
            color: #5146d8;
        }

        .photo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 22px;
        }

        .photo-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 15px rgba(0,0,0,.07);
        }

        .photo-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
            background: #eee;
        }

        .photo-details {
            padding: 18px;
        }

        .photo-details h3 {
            margin-bottom: 12px;
            color: #333;
        }

        .detail {
            font-size: 14px;
            color: #555;
            margin-bottom: 9px;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .pending {
            background: #fff1c9;
            color: #946200;
        }

        .approved {
            background: #d9f7e5;
            color: #16733c;
        }

        .rejected {
            background: #ffe0e0;
            color: #b42318;
        }

        .action-buttons {
            display: flex;
            gap: 7px;
            margin-top: 18px;
            flex-wrap: wrap;
        }

        .action-buttons form {
            flex: 1;
            min-width: 75px;
        }

        .action-buttons button {
            width: 100%;
            padding: 10px 5px;
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
        }

        .approve-btn {
            background: #198754;
        }

        .approve-btn:hover {
            background: #146c43;
        }

        .reject-btn {
            background: #dc3545;
        }

        .reject-btn:hover {
            background: #b02a37;
        }

        .delete-btn {
            background: #343a40;
        }

        .delete-btn:hover {
            background: #212529;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 7px;
            margin-bottom: 22px;
        }

        .alert.success {
            background: #d9f7e5;
            color: #16733c;
        }

        .alert.error {
            background: #ffe0e0;
            color: #b42318;
        }

        .empty {
            background: white;
            padding: 40px;
            text-align: center;
            border-radius: 12px;
            color: #777;
        }

        @media(max-width: 750px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 450px) {
            .stats {
                grid-template-columns: 1fr;
            }

            header {
                padding: 18px;
            }

            header h1 {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>

<header>
    <h1>Visitor Photo Slideshow - Admin</h1>

    <div class="header-buttons">
        <a class="visitor-link" href="../index.php">
            &larr; Visitor Upload Page
        </a>

        <a class="logout" href="logout.php">
            Logout
        </a>
    </div>
</header>

<div class="container">

    <h2 class="section-title">Dashboard Overview</h2>

    <?php if ($flash): ?>
        <div class="alert <?= h($flash['type']) ?>">
            <?= h($flash['message']) ?>
        </div>
    <?php endif; ?>

    <div class="stats">
        <div class="stat-card">
            <h3>Total Uploaded Photos</h3>
            <p><?= $totalPhotos ?></p>
        </div>

        <div class="stat-card">
            <h3>Pending Approval</h3>
            <p><?= $pendingPhotos ?></p>
        </div>

        <div class="stat-card">
            <h3>Approved Photos</h3>
            <p><?= $approvedPhotos ?></p>
        </div>

        <div class="stat-card">
            <h3>Rejected Photos</h3>
            <p><?= $rejectedPhotos ?></p>
        </div>
    </div>

    <h2 class="section-title">All Uploaded Photos</h2>

    <?php if (empty($photos)): ?>

        <div class="empty">
            <h3>No photos uploaded yet.</h3>
            <p>Uploaded visitor photos will appear here.</p>
        </div>

    <?php else: ?>

        <div class="photo-grid">

            <?php foreach ($photos as $photo): ?>

                <div class="photo-card">

                    <img
                        src="../<?= h($photo['file_path']) ?>"
                        alt="Photo uploaded by <?= h($photo['visitor_name']) ?>"
                    >

                    <div class="photo-details">

                        <h3>Photo #<?= (int)$photo['photo_id'] ?></h3>

                        <p class="detail">
                            <strong>Visitor Name:</strong>
                            <?= h($photo['visitor_name']) ?>
                        </p>

                        <p class="detail">
                            <strong>Email:</strong>
                            <?= h($photo['visitor_email']) ?>
                        </p>

                        <p class="detail">
                            <strong>File Name:</strong>
                            <?= h($photo['file_name']) ?>
                        </p>

                        <p class="detail">
                            <strong>Upload Date:</strong>
                            <?= date('d-m-Y', strtotime($photo['uploaded_at'])) ?>
                        </p>

                        <p class="detail">
                            <strong>Upload Time:</strong>
                            <?= date('h:i:s A', strtotime($photo['uploaded_at'])) ?>
                        </p>

                        <p class="detail">
                            <strong>File Type:</strong>
                            <?= h($photo['file_type']) ?>
                        </p>

                        <p class="detail">
                            <strong>File Size:</strong>
                            <?= number_format($photo['file_size'] / 1024, 2) ?> KB
                        </p>

                        <p class="detail">
                            <strong>Approval Status:</strong>
                            <span class="status <?= h($photo['approval_status']) ?>">
                                <?= h($photo['approval_status']) ?>
                            </span>
                        </p>

                        <p class="detail">
                            <strong>Display Status:</strong>
                            <?= $photo['display_status'] ? 'Visible' : 'Hidden' ?>
                        </p>

                        <p class="detail">
                            <strong>Reviewed By:</strong>
                            <?= h($photo['reviewer'] ?? 'Not reviewed yet') ?>
                        </p>

                        <div class="action-buttons">

                            <!-- Approve -->
                            <form method="POST" action="photo_action.php">
                                <input type="hidden" name="csrf_token"
                                    value="<?= h(csrf_token()) ?>">
                                <input type="hidden" name="photo_id"
                                    value="<?= (int)$photo['photo_id'] ?>">
                                <input type="hidden" name="action" value="approve">

                                <button type="submit" class="approve-btn">
                                    Approve
                                </button>
                            </form>

                            <!-- Reject -->
                            <form method="POST" action="photo_action.php">
                                <input type="hidden" name="csrf_token"
                                    value="<?= h(csrf_token()) ?>">
                                <input type="hidden" name="photo_id"
                                    value="<?= (int)$photo['photo_id'] ?>">
                                <input type="hidden" name="action" value="reject">

                                <button type="submit" class="reject-btn">
                                    Reject
                                </button>
                            </form>

                            <!-- Delete -->
                            <form method="POST"
                                  action="photo_action.php"
                                  onsubmit="return confirm('Are you sure you want to permanently delete this photo?');">

                                <input type="hidden" name="csrf_token"
                                    value="<?= h(csrf_token()) ?>">
                                <input type="hidden" name="photo_id"
                                    value="<?= (int)$photo['photo_id'] ?>">
                                <input type="hidden" name="action" value="delete">

                                <button type="submit" class="delete-btn">
                                    Delete
                                </button>
                            </form>

                        </div>

                    </div>
                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>

</body>
</html>
