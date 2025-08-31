<footer class="main-footer redesigned-footer">
    <div class="container">
        <div class="footer-grid minimal-footer-grid">
            <div class="footer-section">
                <h3>درباره ما</h3>
                <p>خیریه ما با هدف کمک به نیازمندان و ایجاد تغییر مثبت در جامعه فعالیت می‌کند.</p>
                <ul class="contact-list minimal-contact">
                    <li><span class="footer-icon">📍</span> [آدرس خیریه]</li>
                    <li><span class="footer-icon">☎️</span> [شماره تماس]</li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>شبکه‌های اجتماعی</h3>
                <div class="social-links modern-social">
                    <a href="#" class="social-link instagram" title="اینستاگرام"><span>📸</span></a>
                    <a href="#" class="social-link telegram" title="تلگرام"><span>✈️</span></a>
                    <a href="#" class="social-link twitter" title="توییتر"><span>🐦</span></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> تمامی حقوق محفوظ است.</p>
        </div>
    </div>
    <style>
    .redesigned-footer {
        background: linear-gradient(120deg, #e3f0ff 0%, #b6eaff 100%);
        color: #234;
        padding-top: 18px;
        border-radius: 14px 14px 0 0;
        box-shadow: 0 -2px 8px rgba(0,0,0,0.04);
        margin-top: 32px;
    }
    .minimal-footer-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 18px;
        margin-bottom: 4px;
        align-items: center;
    }
    .redesigned-footer .footer-section h3 {
        margin-bottom: 8px;
        font-size: 1.08em;
        color: #007bff;
        font-weight: bold;
    }
    .redesigned-footer .footer-section p, .redesigned-footer .footer-section li, .redesigned-footer .footer-section a {
        color: #234;
        font-size: 0.97em;
    }
    .redesigned-footer .footer-icon {
        font-size: 1.1em;
        margin-left: 6px;
        vertical-align: middle;
    }
    .minimal-contact {
        margin-top: 8px;
        padding: 0;
        list-style: none;
    }
    .minimal-contact li {
        margin-bottom: 2px;
    }
    .redesigned-footer .modern-social {
        display: flex;
        gap: 8px;
        margin-top: 8px;
    }
    .redesigned-footer .social-link {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1em;
        background: #fff;
        color: #00bcd4;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        transition: background 0.3s, color 0.3s, transform 0.2s;
        text-decoration: none;
    }
    .redesigned-footer .social-link.instagram { color: #e1306c; }
    .redesigned-footer .social-link.telegram { color: #229ed9; }
    .redesigned-footer .social-link.twitter { color: #1da1f2; }
    .redesigned-footer .social-link:hover {
        background: #7fd6e8;
        color: #fff;
        transform: scale(1.1);
    }
    .redesigned-footer .footer-bottom {
        text-align: center;
        padding-top: 6px;
        border-top: 1px solid #b6eaff;
        color: #234;
        font-size: 0.95em;
        opacity: 0.85;
    }
    @media (max-width: 700px) {
        .minimal-footer-grid {
            grid-template-columns: 1fr;
            gap: 8px;
        }
    }
    </style>
</footer> 