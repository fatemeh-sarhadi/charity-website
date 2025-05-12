<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>خیریه ما - تماس با ما</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="container">
        <section class="contact-section">
            <h1>تماس با ما</h1>
            
            <div class="contact-grid">
                <div class="contact-info">
                    <h2>اطلاعات تماس</h2>
                    <div class="info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <p>آدرس: [آدرس خیریه]</p>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-phone"></i>
                        <p>تلفن: [شماره تماس]</p>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-envelope"></i>
                        <p>ایمیل: info@charity.com</p>
                    </div>
                    
                    <div class="social-media">
                        <h3>ما را در شبکه‌های اجتماعی دنبال کنید</h3>
                        <div class="social-links">
                            <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-telegram"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>

                <div class="contact-form">
                    <h2>فرم تماس</h2>
                    <form action="process_contact.php" method="POST">
                        <div class="form-group">
                            <label for="name">نام و نام خانوادگی:</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">ایمیل:</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">تلفن:</label>
                            <input type="tel" id="phone" name="phone">
                        </div>
                        
                        <div class="form-group">
                            <label for="subject">موضوع:</label>
                            <input type="text" id="subject" name="subject" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="message">پیام:</label>
                            <textarea id="message" name="message" rows="5" required></textarea>
                        </div>
                        
                        <button type="submit" class="submit-btn">ارسال پیام</button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html> 