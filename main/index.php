<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>خیریه ما - صفحه اصلی</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .hero {
            position: relative;
            text-align: center;
            padding: 90px 0 80px 0;
            background: linear-gradient(rgba(0,123,255,0.25),rgba(0,0,0,0.45)), url('assets/iamges/Rectangle 67.png') no-repeat center center/cover;
            border-radius: 18px;
            margin-bottom: 48px;
            color: #fff;
            overflow: hidden;
        }
        .hero h1 {
            font-size: 2.8em;
            margin-bottom: 18px;
            color: #fff;
            text-shadow: 0 2px 12px rgba(0,0,0,0.18);
        }
        .hero p {
            font-size: 1.3em;
            color: #f1f1f1;
            margin-bottom: 32px;
            text-shadow: 0 1px 8px rgba(0,0,0,0.13);
        }
        .hero .cta-btn {
            padding: 14px 36px;
            border-radius: 30px;
            background: #ff9800;
            color: #fff;
            font-size: 1.1em;
            font-weight: bold;
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.13);
            cursor: pointer;
            transition: background 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        .hero .cta-btn:hover {
            background: #e67c00;
        }
        .goals-grid, .activities-grid {
            gap: 36px;
        }
        .goal-card, .activity-card {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.07);
            padding: 28px 18px 22px 18px;
            text-align: center;
            transition: transform 0.2s, box-shadow 0.2s;
            position: relative;
        }
        .goal-card:hover, .activity-card:hover {
            transform: translateY(-6px) scale(1.03);
            box-shadow: 0 8px 24px rgba(0,0,0,0.13);
        }
        .goal-icon {
            font-size: 2.5em;
            margin-bottom: 12px;
            color: #007bff;
        }
        .activity-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 14px;
        }
        @media (max-width: 600px) {
            .hero { padding: 48px 0 36px 0; }
            .hero h1 { font-size: 1.5em; }
            .goal-card, .activity-card { padding: 16px 8px; }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="container">
        <section class="hero">
            <h1>به خیریه ما خوش آمدید</h1>
            <p>ما برای کمک به نیازمندان و ایجاد تغییر مثبت در جامعه تلاش می‌کنیم</p>
            <a href="donate.php" class="cta-btn">کمک مالی</a>
        </section>

        <section class="goals">
            <h2>اهداف ما</h2>
            <div class="goals-grid">
                <div class="goal-card">
                    <div class="goal-icon">🤝</div>
                    <h3>حمایت از نیازمندان</h3>
                    <p>کمک به خانواده‌های نیازمند و بهبود شرایط زندگی آنها</p>
                </div>
                <div class="goal-card">
                    <div class="goal-icon">📚</div>
                    <h3>آموزش</h3>
                    <p>فراهم کردن امکانات آموزشی برای کودکان و نوجوانان</p>
                </div>
                <div class="goal-card">
                    <div class="goal-icon">🏥</div>
                    <h3>سلامت</h3>
                    <p>ارائه خدمات بهداشتی و درمانی به اقشار کم‌درآمد</p>
                </div>
            </div>
        </section>

        <section class="activities">
            <h2>فعالیت‌های اخیر</h2>
            <div class="activities-grid">
                <div class="activity-card">
                    <img src="assets/iamges/Rectangle 161.png" alt="توزیع غذا">
                    <h3>توزیع غذا</h3>
                    <p>توزیع غذای گرم بین نیازمندان</p>
                </div>
                <div class="activity-card">
                    <img src="assets/iamges/pic5.png" alt="کمک آموزشی">
                    <h3>کمک آموزشی</h3>
                    <p>اهدای لوازم تحصیل به دانش‌آموزان</p>
                </div>
            </div>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>