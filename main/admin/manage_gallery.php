<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}
// مسیر پوشه گالری
$galleryDir = '../assets/iamges/gallery/';
// اگر پوشه وجود ندارد، آن را بساز
if (!is_dir($galleryDir)) {
    mkdir($galleryDir, 0777, true);
}
$images = array_diff(scandir($galleryDir), array('.', '..'));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $target = $galleryDir . basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);
    header('Location: manage_gallery.php');
    exit;
}
if (isset($_GET['delete'])) {
    $file = $galleryDir . basename($_GET['delete']);
    if (file_exists($file)) unlink($file);
    header('Location: manage_gallery.php');
    exit;
}
?>
<?php include 'includes/header.php'; ?>
<main class="admin-main">
    <h1>مدیریت گالری تصاویر</h1>
    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="image" required>
        <button type="submit">آپلود تصویر</button>
    </form>
    <div class="gallery-admin-grid">
        <?php foreach ($images as $img): ?>
            <div class="gallery-admin-item">
                <img src="../assets/iamges/gallery/<?php echo $img; ?>" style="width:120px;">
                <a href="?delete=<?php echo urlencode($img); ?>" onclick="return confirm('حذف شود؟');">حذف</a>
            </div>
        <?php endforeach; ?>
    </div>
</main>
<?php include 'includes/footer.php'; ?>