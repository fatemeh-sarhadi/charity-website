<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>خیریه ما - گالری تصاویر</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .gallery-filters {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        .filter-btn {
            padding: 8px 24px;
            border: none;
            border-radius: 25px;
            background: #f0f0f0;
            color: #333;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.3s, color 0.3s;
        }
        .filter-btn.active {
            background: #007bff;
            color: #fff;
        }
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 24px;
        }
        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            background: #fff;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .gallery-item:hover {
            transform: translateY(-6px) scale(1.03);
            box-shadow: 0 8px 24px rgba(0,0,0,0.13);
        }
        .gallery-item img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
            transition: filter 0.3s;
        }
        .gallery-caption {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            background: rgba(0,0,0,0.55);
            color: #fff;
            padding: 12px 16px 8px 16px;
            opacity: 0;
            transition: opacity 0.3s;
            font-size: 1em;
        }
        .gallery-item:hover .gallery-caption {
            opacity: 1;
        }
        /* Lightbox */
        .lightbox {
            display: none;
            position: fixed;
            z-index: 9999;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.85);
            align-items: center;
            justify-content: center;
        }
        .lightbox.active {
            display: flex;
        }
        .lightbox-content {
            position: relative;
            max-width: 90vw;
            max-height: 90vh;
        }
        .lightbox-content img {
            width: 100%;
            max-height: 80vh;
            border-radius: 12px;
        }
        .lightbox-caption {
            color: #fff;
            margin-top: 12px;
            text-align: center;
        }
        .lightbox-close {
            position: absolute;
            top: -32px;
            left: 0;
            color: #fff;
            font-size: 2em;
            background: none;
            border: none;
            cursor: pointer;
        }
        @media (max-width: 600px) {
            .gallery-item img { height: 140px; }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="container">
        <section class="gallery-section">
            <h1>گالری تصاویر</h1>
            <div class="gallery-filters">
                <button class="filter-btn active" data-filter="all">همه</button>
                <button class="filter-btn" data-filter="team">تیم</button>
                <button class="filter-btn" data-filter="activity">فعالیت‌ها</button>
                <button class="filter-btn" data-filter="other">سایر</button>
            </div>
            <div class="gallery-grid">
                <div class="gallery-item" data-category="team">
                    <img src="assets/iamges/pic3team2.png" alt="اعضای تیم">
                    <div class="gallery-caption">اعضای تیم خیریه</div>
                </div>
                <div class="gallery-item" data-category="team">
                    <img src="assets/iamges/Rectangle 162.png" alt="اعضای تیم">
                    <div class="gallery-caption">تیم اجرایی</div>
                </div>
                <div class="gallery-item" data-category="activity">
                    <img src="assets/iamges/Rectangle 161.png" alt="توزیع غذا">
                    <div class="gallery-caption">توزیع غذای گرم بین نیازمندان</div>
                </div>
                <div class="gallery-item" data-category="activity">
                    <img src="assets/iamges/pic5.png" alt="کلاس آموزشی">
                    <div class="gallery-caption">کلاس آموزشی برای کودکان</div>
                </div>
                <div class="gallery-item" data-category="activity">
                    <img src="assets/iamges/Rectangle 163.png" alt="پزشکی">
                    <div class="gallery-caption">ویزیت رایگان و تجهیزات پزشکی</div>
                </div>
                <div class="gallery-item" data-category="other">
                    <img src="assets/iamges/Rectangle 68.png" alt="تصویر متفرقه">
                    <div class="gallery-caption">لحظات به یادماندنی</div>
                </div>
                <div class="gallery-item" data-category="other">
                    <img src="assets/iamges/Rectangle 68 (1).png" alt="تصویر متفرقه">
                    <div class="gallery-caption">یادگاری از رویدادها</div>
                </div>
                <div class="gallery-item" data-category="other">
                    <img src="assets/iamges/pic4.png" alt="تصویر متفرقه">
                    <div class="gallery-caption">همراهی داوطلبان</div>
                </div>
            </div>
        </section>
    </main>

    <div class="lightbox" id="lightbox">
        <div class="lightbox-content">
            <button class="lightbox-close" id="lightboxClose">×</button>
            <img id="lightboxImg" src="" alt="">
            <div class="lightbox-caption" id="lightboxCaption"></div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script>
    // فیلتر گالری
    document.addEventListener('DOMContentLoaded', function() {
        const filterButtons = document.querySelectorAll('.filter-btn');
        const galleryItems = document.querySelectorAll('.gallery-item');
        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                const filter = this.getAttribute('data-filter');
                filterButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
                galleryItems.forEach(item => {
                    if (filter === 'all' || item.getAttribute('data-category') === filter) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
        // لایت‌باکس
        const lightbox = document.getElementById('lightbox');
        const lightboxImg = document.getElementById('lightboxImg');
        const lightboxCaption = document.getElementById('lightboxCaption');
        const lightboxClose = document.getElementById('lightboxClose');
        document.querySelectorAll('.gallery-item img').forEach(img => {
            img.addEventListener('click', function(e) {
                lightbox.classList.add('active');
                lightboxImg.src = this.src;
                lightboxCaption.textContent = this.parentElement.querySelector('.gallery-caption').textContent;
            });
        });
        lightboxClose.addEventListener('click', function() {
            lightbox.classList.remove('active');
            lightboxImg.src = '';
        });
        lightbox.addEventListener('click', function(e) {
            if (e.target === lightbox) {
                lightbox.classList.remove('active');
                lightboxImg.src = '';
            }
        });
    });
    </script>
</body>
</html>