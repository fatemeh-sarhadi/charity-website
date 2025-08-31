<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}
require_once '../models/Project.php';
$projectModel = new Project();
$projects = $projectModel->getAllProjects();
?>
<?php include 'includes/header.php'; ?>
<main class="admin-main">
    <h1>مدیریت پروژه‌ها</h1>
    <a href="add_project.php" class="btn">افزودن پروژه جدید</a>
    <table class="admin-table">
        <thead>
            <tr><th>عنوان</th><th>توضیحات</th><th>هدف (تومان)</th><th>وضعیت</th><th>عملیات</th></tr>
        </thead>
        <tbody>
            <?php foreach ($projects as $project): ?>
            <tr>
                <td><?php echo htmlspecialchars($project['title']); ?></td>
                <td><?php echo htmlspecialchars($project['description']); ?></td>
                <td><?php echo number_format($project['goal_amount']); ?></td>
                <td><?php echo $project['status'] == 'active' ? 'فعال' : 'غیرفعال'; ?></td>
                <td>
                    <a href="edit_project.php?id=<?php echo $project['id']; ?>">ویرایش</a> |
                    <a href="delete_project.php?id=<?php echo $project['id']; ?>" onclick="return confirm('حذف شود؟');">حذف</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>
<?php include 'includes/footer.php'; ?>