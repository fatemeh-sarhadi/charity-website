<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>خیریه ما - گالری تصاویر</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="container">
        <section class="gallery-section">
            <h1>گالری تصاویر</h1>
            
            <div class="gallery-filters">
                <button class="filter-btn active" data-filter="all">همه</button>
                <button class="filter-btn" data-filter="education">آموزشی</button>
                <button class="filter-btn" data-filter="health">سلامت</button>
                <button class="filter-btn" data-filter="food">توزیع غذا</button>
            </div>

            <div class="gallery-grid">
                <div class="gallery-item" data-category="education">
                    <img src="assets/images/gallery/education1.jpg" alt="تصویر آموزشی 1">
                    <div class="gallery-caption">
                        <h3>توزیع لوازم تحصیل</h3>
                        <p>تاریخ: 1402/06/15</p>
                    </div>
                </div>
                
                <div class="gallery-item" data-category="health">
                    <img src="assets/images/gallery/health1.jpg" alt="تصویر سلامت 1">
                    <div class="gallery-caption">
                        <h3>ویزیت رایگان</h3>
                        <p>تاریخ: 1402/07/20</p>
                    </div>
                </div>
                
                <div class="gallery-item" data-category="food">
                    <img src="assets/images/gallery/food1.jpg" alt="تصویر توزیع غذا 1">
                    <div class="gallery-caption">
                        <h3>توزیع غذای گرم</h3>
                        <p>تاریخ: 1402/08/10</p>
                    </div>
                </div>
                
                <div class="gallery-item" data-category="education">
                    <img src="assets/images/gallery/education2.jpg" alt="تصویر آموزشی 2">
                    <div class="gallery-caption">
                        <h3>کلاس‌های آموزشی</h3>
                        <p>تاریخ: 1402/09/05</p>
                    </div>
                </div>
                
                <div class="gallery-item" data-category="health">
                    <img src="assets/images/gallery/health2.jpg" alt="تصویر سلامت 2">
                    <div class="gallery-caption">
                        <h3>تجهیزات پزشکی</h3>
                        <p>تاریخ: 1402/10/15</p>
                    </div>
                </div>
                
                <div class="gallery-item" data-category="food">
                    <img src="assets/images/gallery/food2.jpg" alt="تصویر توزیع غذا 2">
                    <div class="gallery-caption">
                        <h3>بسته‌های غذایی</h3>
                        <p>تاریخ: 1402/11/20</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>

    <script>
        // Simple gallery filter functionality
        document.addEventListener('DOMContentLoaded', function() {
            const filterButtons = document.querySelectorAll('.filter-btn');
            const galleryItems = document.querySelectorAll('.gallery-item');

            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const filter = this.getAttribute('data-filter');
                    
                    // Update active button
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Filter gallery items
                    galleryItems.forEach(item => {
                        if (filter === 'all' || item.getAttribute('data-category') === filter) {
                            item.style.display = 'block';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            });
        });
    </script>
</body>
</html> 