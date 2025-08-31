<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}
require_once '../models/User.php';
$userModel = new User();
$users = $userModel->getAllUsers();
?>
<?php include 'includes/header.php'; ?>
<main class="admin-main">
    <h1>مدیریت کاربران</h1>
    <table class="admin-table">
        <thead>
            <tr><th>نام</th><th>ایمیل</th><th>نقش</th><th>عملیات</th></tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?php echo htmlspecialchars($user['name']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td><?php echo $user['role'] == 'admin' ? 'ادمین' : 'کاربر'; ?></td>
                <td>
                    <a href="edit_user.php?id=<?php echo $user['id']; ?>">ویرایش</a> |
                    <a href="delete_user.php?id=<?php echo $user['id']; ?>" onclick="return confirm('حذف شود؟');">حذف</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>
<?php include 'includes/footer.php'; ?>