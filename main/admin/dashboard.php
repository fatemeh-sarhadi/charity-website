<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}
require_once '../models/Project.php';
require_once '../models/User.php';
require_once '../models/Database.php';
$projectModel = new Project();
$userModel = new User();
$db = Database::getInstance();
$projectCount = $projectModel->getAllProjects() ? count($projectModel->getAllProjects()) : 0;
$userCount = $userModel->getAllUsers() ? count($userModel->getAllUsers()) : 0;
$contactCount = $db->query('SELECT COUNT(*) as c FROM contact_messages')->fetch()['c'] ?? 0;
$galleryDir = '../assets/iamges/gallery/';
$galleryCount = is_dir($galleryDir) ? count(array_diff(scandir($galleryDir), array('.', '..'))) : 0;
?>
<?php include 'includes/header.php'; ?>
<main class="admin-dashboard-main">
    <aside class="admin-sidebar">
        <h2>مدیریت سایت</h2>
        <ul>
            <li><a href="dashboard.php" class="active"><span class="side-icon">🏠</span> داشبورد</a></li>
            <li><a href="manage_projects.php"><span class="side-icon">📁</span> پروژه‌ها</a></li>
            <li><a href="manage_gallery.php"><span class="side-icon">🖼️</span> گالری</a></li>
            <li><a href="manage_users.php"><span class="side-icon">👤</span> کاربران</a></li>
            <li><a href="manage_contacts.php"><span class="side-icon">✉️</span> پیام‌ها</a></li>
            <li><a href="#" class="disabled"><span class="side-icon">📰</span> اخبار (به‌زودی)</a></li>
            <li><a href="#" class="disabled"><span class="side-icon">⚙️</span> تنظیمات (به‌زودی)</a></li>
            <li><a href="logout.php"><span class="side-icon">🚪</span> خروج</a></li>
        </ul>
    </aside>
    <section class="admin-dashboard-content">
        <h1>داشبورد مدیریت</h1>
        <div class="dashboard-cards upgraded">
            <div class="dashboard-card stat1">
                <div class="card-icon">📁</div>
                <div class="card-info">
                    <h3>پروژه‌ها</h3>
                    <span><?php echo $projectCount; ?></span>
                </div>
            </div>
            <div class="dashboard-card stat2">
                <div class="card-icon">🖼️</div>
                <div class="card-info">
                    <h3>تصاویر گالری</h3>
                    <span><?php echo $galleryCount; ?></span>
                </div>
            </div>
            <div class="dashboard-card stat3">
                <div class="card-icon">👤</div>
                <div class="card-info">
                    <h3>کاربران</h3>
                    <span><?php echo $userCount; ?></span>
                </div>
            </div>
            <div class="dashboard-card stat4">
                <div class="card-icon">✉️</div>
                <div class="card-info">
                    <h3>پیام‌ها</h3>
                    <span><?php echo $contactCount; ?></span>
                </div>
            </div>
            <div class="dashboard-card stat5 chart-card">
                <canvas id="statsChart" width="120" height="120"></canvas>
                <div class="chart-label">آمار کلی</div>
            </div>
        </div>
        <div class="dashboard-quicklinks">
            <a href="manage_projects.php">مدیریت پروژه‌ها</a>
            <a href="manage_gallery.php">مدیریت گالری</a>
            <a href="manage_users.php">مدیریت کاربران</a>
            <a href="manage_contacts.php">پیام‌های تماس</a>
        </div>
    </section>
</main>
<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('statsChart').getContext('2d');
const statsChart = new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['پروژه', 'گالری', 'کاربر', 'پیام'],
        datasets: [{
            data: [<?php echo $projectCount; ?>, <?php echo $galleryCount; ?>, <?php echo $userCount; ?>, <?php echo $contactCount; ?>],
            backgroundColor: [
                '#007bff', '#00bcd4', '#ff9800', '#4caf50'
            ],
            borderWidth: 1
        }]
    },
    options: {
        plugins: {
            legend: { display: false }
        },
        cutout: '70%',
        responsive: false
    }
});
</script>
<style>
.admin-dashboard-main {
    display: flex;
    min-height: 80vh;
    background: #f7fafd;
}
.admin-sidebar {
    width: 210px;
    background: linear-gradient(120deg, #e3f0ff 0%, #b6eaff 100%);
    padding: 32px 12px 0 12px;
    border-radius: 12px;
    margin: 24px 0 24px 24px;
    box-shadow: 0 2px 8px #e3f0ff;
    height: fit-content;
}
.admin-sidebar h2 {
    font-size: 1.1em;
    color: #007bff;
    margin-bottom: 18px;
    text-align: center;
}
.admin-sidebar ul {
    list-style: none;
    padding: 0;
}
.admin-sidebar ul li {
    margin-bottom: 14px;
}
.admin-sidebar ul li a {
    color: #234;
    text-decoration: none;
    font-weight: 500;
    padding: 8px 12px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    transition: background 0.2s;
}
.admin-sidebar ul li a .side-icon {
    margin-left: 8px;
    font-size: 1.2em;
}
.admin-sidebar ul li a.active, .admin-sidebar ul li a:hover {
    background: #b6eaff;
    color: #007bff;
}
.admin-sidebar ul li a.disabled {
    opacity: 0.5;
    pointer-events: none;
}
.admin-dashboard-content {
    flex: 1;
    padding: 36px 24px;
}
.admin-dashboard-content h1 {
    font-size: 1.5em;
    margin-bottom: 28px;
    color: #007bff;
}
.dashboard-cards.upgraded {
    display: flex;
    gap: 24px;
    margin-bottom: 32px;
    flex-wrap: wrap;
    justify-content: flex-start;
}
.dashboard-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 8px #e3f0ff;
    padding: 24px 32px;
    display: flex;
    align-items: center;
    min-width: 180px;
    flex: 1 1 180px;
    max-width: 220px;
    transition: transform 0.2s, box-shadow 0.2s;
    position: relative;
}
.dashboard-card:hover {
    transform: translateY(-4px) scale(1.03);
    box-shadow: 0 8px 24px #b6eaff;
}
.dashboard-card .card-icon {
    font-size: 2.2em;
    margin-left: 16px;
}
.dashboard-card .card-info h3 {
    font-size: 1.1em;
    margin-bottom: 6px;
    color: #234;
}
.dashboard-card .card-info span {
    font-size: 1.5em;
    font-weight: bold;
    color: #007bff;
}
.dashboard-card.chart-card {
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-width: 160px;
    max-width: 180px;
    padding: 18px 10px 10px 10px;
}
.chart-label {
    margin-top: 8px;
    color: #888;
    font-size: 0.98em;
}
.dashboard-quicklinks {
    margin-top: 18px;
    display: flex;
    gap: 18px;
    flex-wrap: wrap;
}
.dashboard-quicklinks a {
    background: #007bff;
    color: #fff;
    padding: 10px 22px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 500;
    transition: background 0.2s;
}
.dashboard-quicklinks a:hover {
    background: #0056b3;
}
@media (max-width: 900px) {
    .admin-dashboard-main { flex-direction: column; }
    .admin-sidebar { width: 100%; margin: 0 0 18px 0; }
    .dashboard-cards.upgraded { flex-direction: column; gap: 16px; }
}
</style>
<?php include 'includes/footer.php'; ?>