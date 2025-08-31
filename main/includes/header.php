<header class="main-header">
    <div class="container">
        <div class="logo">
            <a href="index.php">
                <img src="assets/iamges/Rectangle 69.png" alt="لوگوی خیریه">
            </a>
        </div>
        
        <nav class="main-nav">
            <ul>
                <li><a href="index.php">صفحه اصلی</a></li>
                <li><a href="about.php">درباره ما</a></li>
                <li><a href="gallery.php">گالری تصاویر</a></li>
                <li><a href="contact.php">تماس با ما</a></li>
            </ul>
        </nav>

        <div class="donate-button">
            <a href="#" class="btn btn-primary">کمک مالی</a>
            <?php if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true): ?>
            <a href="admin/index.php" class="btn btn-admin-login">ورود ادمین</a>
            <?php endif; ?>
        </div>
    </div>
</header> 
<style>
.btn-admin-login {
    background: #fff;
    color: #007bff;
    border: 1px solid #007bff;
    margin-right: 10px;
    font-weight: 500;
    transition: background 0.3s, color 0.3s;
}
.btn-admin-login:hover {
    background: #007bff;
    color: #fff;
}
</style> 