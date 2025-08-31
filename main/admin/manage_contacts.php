<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}
// فرض: پیام‌ها در جدول contact_messages ذخیره می‌شوند
require_once '../models/Database.php';
$db = Database::getInstance();
$messages = $db->query('SELECT * FROM contact_messages ORDER BY created_at DESC')->fetchAll();
?>
<?php include 'includes/header.php'; ?>
<main class="admin-main">
    <h1>پیام‌های تماس</h1>
    <table class="admin-table">
        <thead>
            <tr><th>نام</th><th>ایمیل</th><th>تلفن</th><th>موضوع</th><th>پیام</th><th>تاریخ</th></tr>
        </thead>
        <tbody>
            <?php foreach ($messages as $msg): ?>
            <tr>
                <td><?php echo htmlspecialchars($msg['name']); ?></td>
                <td><?php echo htmlspecialchars($msg['email']); ?></td>
                <td><?php echo htmlspecialchars($msg['phone']); ?></td>
                <td><?php echo htmlspecialchars($msg['subject']); ?></td>
                <td><?php echo nl2br(htmlspecialchars($msg['message'])); ?></td>
                <td><?php echo $msg['created_at']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>
<?php include 'includes/footer.php'; ?>