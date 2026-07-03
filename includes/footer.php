<?php
// Footer Component - To be included after main content
$lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'en';
?>
    </main> <!-- Close main-content wrapper from header.php -->

    <!-- Professional Wave Footer -->
    <footer class="professional-footer">
        <div class="footer-wave">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".25" class="shape-fill"></path>
                <path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-23.89V0Z" opacity=".5" class="shape-fill"></path>
                <path d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z" class="shape-fill"></path>
            </svg>
        </div>

        <div class="container-fluid footer-container">
            <div class="footer-grid">
                <!-- Brand Column -->
                <div class="footer-brand-col">
                    <a href="index.php" class="footer-logo">
                        <div class="logo-icon">
                            <img src="assets/images/logo.png" alt="AidPak Logo" style="width: 100%; height: auto;">
                        </div>
                        <span>AidPak</span>
                    </a>
                    <p class="footer-desc">
                        <?php echo $lang === 'ur' ? 'پاکستان کا جامع پہلی امداد گائیڈ جو تمام شہریوں کو ایمرجنسی میڈیکل امداد اور زندگی بچانے کی معلومات فراہم کرتا ہے۔' : 'Pakistan\'s comprehensive first aid guide providing emergency medical assistance and life-saving information to all citizens.'; ?>
                    </p>
                    <div class="social-links-modern">
                        <a href="#" class="social-icon" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="social-icon" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="social-icon" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="social-icon" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
                
                <!-- Quick Links Column -->
                <div class="footer-links-col">
                    <h4 class="footer-heading"><?php echo $lang === 'ur' ? 'تیز روابط' : 'Quick Links'; ?></h4>
                    <ul class="footer-list">
                        <li><a href="guides.php"><?php echo $lang === 'ur' ? 'پہلی امداد گائیڈز' : 'First Aid Guides'; ?></a></li>
                        <li><a href="emergency.php"><?php echo $lang === 'ur' ? 'ایمرجنسی نمبرز' : 'Emergency Numbers'; ?></a></li>
                        <li><a href="symptom-checker.php"><?php echo $lang === 'ur' ? 'علامے چیکر' : 'Symptom Checker'; ?></a></li>
                        <li><a href="blog.php"><?php echo $lang === 'ur' ? 'صحت کے مشورے' : 'Health Tips'; ?></a></li>
                    </ul>
                </div>
                
                <!-- Emergency Services Column -->
                <div class="footer-links-col">
                    <h4 class="footer-heading"><?php echo $lang === 'ur' ? 'ایمرجنسی سروسز' : 'Emergency Services'; ?></h4>
                    <ul class="footer-list">
                        <li><a href="tel:115" class="emergency-link"><i class="bi bi-truck-front-fill"></i> <?php echo $lang === 'ur' ? 'ایمبولینس: 115' : 'Ambulance: 115'; ?></a></li>
                        <li><a href="tel:16" class="emergency-link"><i class="bi bi-fire"></i> <?php echo $lang === 'ur' ? 'فائر بریگیڈ: 16' : 'Fire Brigade: 16'; ?></a></li>
                        <li><a href="tel:15" class="emergency-link"><i class="bi bi-shield-fill"></i> <?php echo $lang === 'ur' ? 'پولیس: 15' : 'Police: 15'; ?></a></li>
                        <li><a href="tel:1021" class="emergency-link"><i class="bi bi-heart-fill"></i> <?php echo $lang === 'ur' ? 'ادھی: 1021' : 'Edhi: 1021'; ?></a></li>
                    </ul>
                </div>
                
                <!-- Contact Column -->
                <div class="footer-contact-col">
                    <h4 class="footer-heading"><?php echo $lang === 'ur' ? 'رابطہ کی معلومات' : 'Contact Info'; ?></h4>
                    <ul class="footer-contact-list">
                        <li>
                            <i class="bi bi-envelope-fill"></i>
                            <a href="mailto:info@aidpak.com">info@aidpak.com</a>
                        </li>
                        <li>
                            <i class="bi bi-telephone-fill"></i>
                            <a href="tel:0800-AIDPAK"><?php echo $lang === 'ur' ? 'ہیلپ لائن: 0800-AIDPAK' : 'Helpline: 0800-AIDPAK'; ?></a>
                        </li>
                        <li>
                            <i class="bi bi-geo-alt-fill"></i>
                            <span><?php echo $lang === 'ur' ? 'اسلام آباد، پاکستان' : 'Islamabad, Pakistan'; ?></span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- Footer Bottom -->
            <div class="footer-bottom-bar">
                <div class="copyright">
                    &copy; 2026 AidPak. <?php echo $lang === 'ur' ? 'تمام حقوق محفوظ ہیں۔' : 'All rights reserved.'; ?>
                </div>
                <div class="disclaimer">
                    <i class="bi bi-hospital-fill"></i> <strong><?php echo $lang === 'ur' ? 'ڈس کلیمر:' : 'Disclaimer:'; ?></strong> <?php echo $lang === 'ur' ? 'یہ ایک پہلی امداد گائیڈ ہے۔ میڈیکل ایمرجنسی کے لیے ہمیشہ پیشہ ور میڈیکل سروسز کو کال کریں۔' : 'This is a first aid guide. For medical emergencies, always call professional medical services.'; ?>
                </div>
                <div class="legal-links">
                    <a href="privacy-policy.php"><?php echo $lang === 'ur' ? 'رازداری پالیسی' : 'Privacy Policy'; ?></a>
                    <span class="separator">&bull;</span>
                    <a href="terms-of-service.php"><?php echo $lang === 'ur' ? 'خدمات کی شرائط' : 'Terms of Service'; ?></a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="/aidpak/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS Animation Library -->
    <script src="/aidpak/assets/vendor/aos/aos.js"></script>
    
    <!-- Custom JavaScript -->
    <script src="/aidpak/assets/js/main.js?v=2"></script>
    
    <!-- Initialize AOS -->
    <script>
        // Initialize AOS Animation Library
        AOS.init({
            duration: 800,
            once: true,
            offset: 100,
            easing: 'ease-out-cubic'
        });
        
        // Global language variables for JavaScript
        window.AidPakLang = {
            currentLang: '<?php echo $lang; ?>',
            texts: {
                searchPlaceholder: '<?php echo $lang === 'ur' ? 'ڈاکٹر، رہنمائے، علامات، علاج تلاش کریں...' : 'Search doctors, guides, symptoms, treatments...'; ?>',
                loading: '<?php echo $lang === 'ur' ? 'لوڈ ہو رہا ہے...' : 'Loading...'; ?>',
                noResults: '<?php echo $lang === 'ur' ? 'کوئی نتائج نہیں ملے' : 'No results found'; ?>',
                bookmarked: '<?php echo $lang === 'ur' ? 'بک مارک کیا' : 'Bookmarked'; ?>',
                callNow: '<?php echo $lang === 'ur' ? 'ابھی کال کریں' : 'Call Now'; ?>',
                copyNumber: '<?php echo $lang === 'ur' ? 'نمبر کاپی کریں' : 'Copy Number'; ?>',
                copied: '<?php echo $lang === 'ur' ? 'کاپی ہو گیا' : 'Copied'; ?>'
            }
        };
    </script>
</body>
</html>
