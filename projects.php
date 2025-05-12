<?php
require_once 'models/Project.php';
require_once 'models/Donation.php';

session_start();

$projectModel = new Project();
$donationModel = new Donation();

// دریافت پروژه‌های فعال
$activeProjects = $projectModel->getActiveProjects();

// دریافت آمار کلی پروژه‌ها
$projectStats = $projectModel->getProjectStats();

// دریافت کمک‌های مالی اخیر
$recentDonations = $donationModel->getRecentDonations(5);
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پروژه‌های خیریه</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="container">
        <section class="projects-stats">
            <h2>آمار کلی پروژه‌ها</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>کل پروژه‌ها</h3>
                    <p><?php echo number_format($projectStats['total_projects']); ?></p>
                </div>
                <div class="stat-card">
                    <h3>پروژه‌های فعال</h3>
                    <p><?php echo number_format($projectStats['active_projects']); ?></p>
                </div>
                <div class="stat-card">
                    <h3>مبلغ جمع‌آوری شده</h3>
                    <p><?php echo number_format($projectStats['total_raised']); ?> تومان</p>
                </div>
            </div>
        </section>

        <section class="active-projects">
            <h2>پروژه‌های فعال</h2>
            <div class="projects-grid">
                <?php foreach ($activeProjects as $project): ?>
                    <div class="project-card">
                        <h3><?php echo htmlspecialchars($project['title']); ?></h3>
                        <p><?php echo htmlspecialchars($project['description']); ?></p>
                        
                        <div class="progress-bar">
                            <div class="progress" style="width: <?php echo min(100, $project['progress_percentage']); ?>%"></div>
                        </div>
                        
                        <div class="project-stats">
                            <span>هدف: <?php echo number_format($project['goal_amount']); ?> تومان</span>
                            <span>جمع‌آوری شده: <?php echo number_format($project['current_amount']); ?> تومان</span>
                        </div>
                        
                        <a href="donate.php?project_id=<?php echo $project['id']; ?>" class="btn btn-primary">حمایت از این پروژه</a>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="recent-donations">
            <h2>حامیان اخیر</h2>
            <div class="donations-list">
                <?php foreach ($recentDonations as $donation): ?>
                    <div class="donation-item">
                        <p class="donor-name"><?php echo htmlspecialchars($donation['donor_name']); ?></p>
                        <p class="donation-amount"><?php echo number_format($donation['amount']); ?> تومان</p>
                        <p class="project-title">برای پروژه: <?php echo htmlspecialchars($donation['project_title']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html> 