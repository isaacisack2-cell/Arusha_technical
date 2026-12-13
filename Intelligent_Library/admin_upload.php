<?php
session_start();
require 'config/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['cover_image'])) {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $target_program = $_POST['target_program'];
    $category_tag = trim($_POST['category_tag']);
    $copies = (int)$_POST['available_copies'];

    $file = $_FILES['cover_image'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png'];

    if (in_array($ext, $allowed) && $file['error'] === 0) {
        // Tengeneza jina la kipekee ili picha zisigongane
        $newFileName = uniqid('book_', true) . '.' . $ext;
        $destination = 'uploads/' . $newFileName;

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            $stmt = $pdo->prepare("INSERT INTO books (title, author, target_program, category_tag, cover_image, available_copies) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $author, $target_program, $category_tag, $newFileName, $copies]);
            $message = "✅ Kitabu kimepakiwa kikamilifu kwenye mfumo!";
        } else {
            $message = "❌ Imeshindwa kuhifadhi picha kwenye folder la uploads.";
        }
    } else {
        $message = "⚠️ Tafadhali pakia picha ya JPG au PNG pekee!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Upload Book</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">⚡ SmartLib Admin</div>
        <a href="dashboard.php" class="btn btn-primary" style="width: auto; padding: 0.5rem 1rem;">Rudi Dashboard</a>
    </nav>

    <div class="glass-panel">
        <h2 style="margin-bottom: 1.5rem;">📚 Ongeza Kitabu Kipya</h2>
        <?php if ($message): ?>
            <p style="margin-bottom: 1rem; padding: 0.8rem; background: rgba(56,189,248,0.1); border-radius: 8px;"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Jina la Kitabu (Title)</label>
                <input type="text" name="title" class="form-control" placeholder="Mfano: Mastering Kali Linux" required>
            </div>
            <div class="form-group">
                <label>Mwandishi (Author)</label>
                <input type="text" name="author" class="form-control" placeholder="Mfano: Isaac Isack" required>
            </div>
            <div class="form-group">
                <label>Program Husika (Target Program)</label>
                <select name="target_program" class="form-control" required>
                    <option value="ICT">Information Technology (ICT)</option>
                    <option value="Civil">Civil Engineering</option>
                    <option value="Electrical">Electrical Engineering</option>
                    <option value="Business">Business Administration</option>
                </select>
            </div>
            <div class="form-group">
                <label>Course Tag (Kwa ajili ya AI Recommendation)</label>
                <input type="text" name="category_tag" class="form-control" placeholder="Mfano: Programming, Networking, Systems" required>
            </div>
            <div class="form-group">
                <label>Idadi ya Nakala (Available Copies)</label>
                <input type="number" name="available_copies" class="form-control" value="5" min="1" required>
            </div>
            <div class="form-group">
                <label>Picha ya Kitabu (.jpg / .png)</label>
                <input type="file" name="cover_image" class="form-control" accept=".jpg,.jpeg,.png" required>
            </div>
            <button type="submit" class="btn btn-primary">Upload Kitabu 🚀</button>
        </form>
    </div>
</body>
</html>