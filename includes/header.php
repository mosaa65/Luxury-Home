<?php
if (!isset($pageTitle))       $pageTitle       = "Luxury Home | الرياض";
if (!isset($pageDescription)) $pageDescription = "Luxury Home | الرياض — نُعيد تعريف الفخامة في عالم المقاولات والتشطيبات. حلول معمارية متكاملة من التصميم حتى التسليم، بخامات استثنائية وإشراف هندسي دقيق في قلب المملكة العربية السعودية.";
if (!isset($pageOgImage))     $pageOgImage     = "assets/favicon.png";
if (!isset($pageOgImageAlt))  $pageOgImageAlt  = "Luxury Home | الرياض — مقاولات وتشطيبات فاخرة";
if (!isset($pageExtraCss))    $pageExtraCss    = "";
if (!isset($pageExtraJs))     $pageExtraJs     = "";
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="dark">
<head>
    <meta charset="UTF-8">

    <!-- عنوان الصفحة + اسم الشركة لنتائج البحث -->
    <title>
        <?php echo htmlspecialchars($pageTitle) . ' | Luxury Home'; ?>
    </title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SEO أساسي -->
    <meta name="description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta name="keywords" content="تشطيب فلل, تشطيبات فاخرة, تصميم داخلي, ديكور داخلي, ديكور فلل, تشطيب حمامات فاخرة, تصميم حمامات فندقية, تشطيب غرف نوم, تصميم غرف نوم, تصميم صالات استقبال, تصميم مداخل فلل, تصميم واجهات فلل, تشطيب واجهات حجر, تشطيب واجهات رخام, تصميم مطابخ عصرية, تشطيب مطابخ فاخرة, ترميم فلل, ترميم منازل, ترميم واجهات, إعادة تأهيل مباني, بناء فلل, مقاول بناء, مقاول تشطيب, شركة تشطيب فلل, شركة ديكور, أعمال رخام, أعمال جبس, أعمال دهانات فاخرة, أعمال كهرباء, أعمال سباكة, أعمال عزل, تنفيذ مشاريع سكنية, تنفيذ مشاريع تجارية, تصميم مساحات داخلية, تنسيق داخلي, تصميم خارجي, واجهات مودرن, واجهات كلاسيك, ديكور داخلي فاخر, تصميم داخلي نيو كلاسيك, تشطيب فاخر, تنفيذ مشاريع فاخرة, مقاولات عامة, تنفيذ جدران, تنفيذ أسقف, تنفيذ أرضيات, تركيب سيراميك, تركيب رخام, تركيب باركيه, تصميم حدائق فلل, تصميم جلسات خارجية, تشطيب أسطح, تصميم حوش, تشطيب ملاحق خارجية, تشطيب محلات تجارية, تشطيب مطاعم, تصميم مقاهي, تشطيب كافيهات راقية, تصميم صالونات, تصميم معارض تجارية, تشطيب مكاتب إدارية, تصميم عيادات طبية, تشطيب شاليهات فاخرة, تصميم استراحات, تصميم حدائق منزلية, تصميم مجالس عربية, تصميم مجالس ملكية, معرض صور مشاريع, صور تشطيبات, صور ديكورات, معرض أعمال مقاولات">
    <meta name="robots" content="index, follow, max-image-preview:large">

    <!-- رابط قانوني لكل صفحة (مفيد لمحركات البحث) -->
    <link rel="canonical" href="https://luxuryhomeco.netlify.app<?php echo htmlspecialchars(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)); ?>">

    <!-- أيقونة وشعار الموقع -->

    <link rel="icon" type="image/png" href="assets/favicon.png">
    <link rel="shortcut icon" href="assets/favicon.ico" type="image/x-icon">

    <!-- بيانات المشاركة في السوشيال (OG) -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo htmlspecialchars($pageTitle); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($pageOgImage); ?>">
    <meta property="og:image:alt" content="<?php echo htmlspecialchars($pageOgImageAlt); ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:url" content="https://nasq.gt.tc<?php echo htmlspecialchars(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)); ?>">
    <meta property="og:locale" content="ar_SA">
    <meta property="og:site_name" content="Luxury Home | الرياض">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($pageTitle); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta name="twitter:image" content="<?php echo htmlspecialchars($pageOgImage); ?>">
    <meta name="twitter:image:alt" content="<?php echo htmlspecialchars($pageOgImageAlt); ?>">

    <!-- Google Fonts: Tajawal (الخط الرئيسي للموقع) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
      href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap"
      rel="stylesheet">

    <!-- ملف ستايل رئيسي للموقع -->
    <link rel="stylesheet" href="assets/css/main.css">

    <!-- Font Awesome للأيقونات -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
          crossorigin="anonymous"
          referrerpolicy="no-referrer" />

    <!-- أي CSS إضافي من الصفحات الداخلية -->
    <?php echo $pageExtraCss; ?>

    <!-- سكربت الهيدر (مؤجل لعدم تعطيل تحميل الصفحة) -->
    <script src="assets/js/header-scroll.js" defer></script>

    <!-- أي JS إضافي من الصفحات الداخلية -->
    <?php echo $pageExtraJs; ?>
</head>
<body>
<header class="site-header" role="banner">
    <div class="header-inner">
        <!-- شعار الموقع -->
        <div class="logo">
            <a href="index.php">
                <img src="assets/favicon.png" alt="شعار Luxury Home" class="logo-img">
                <div class="logo-text">
                    <div class="logo-text-main">Luxury Home</div>
                    <div class="logo-text-sub">فخامة التشطيب في كل تفصيلة</div>
                </div>
            </a>
        </div>

        <!-- روابط سطح المكتب -->
        <nav class="nav-desktop" role="navigation" aria-label="القوائم الرئيسية">
            <ul>
                <li><a href="index.php">الرئيسية</a></li>
                <li><a href="about.php">من نحن</a></li>
                <li><a href="services.php">خدماتنا</a></li>
                <li><a href="projects.php">المشاريع</a></li>
                <li><a href="contact.php">تواصل معنا</a></li>
            </ul>
        </nav>

        <!-- أزرار الهيدر (الثيم + القائمة) -->
        <div class="header-actions">
            <button class="theme-toggle-btn" type="button" aria-label="تبديل نمط الألوان">🌓</button>

            <!-- زر القائمة في الموبايل -->
            <button class="menu-toggle" type="button" aria-label="فتح القائمة" aria-controls="mobile-nav" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>

    <!-- قائمة الجوال -->
    <nav id="mobile-nav" class="nav-mobile" role="navigation" aria-label="القائمة الجانبية" aria-hidden="true">
        <ul>
            <li><a href="index.php">الرئيسية</a></li>
            <li><a href="about.php">من نحن</a></li>
            <li><a href="services.php">خدماتنا</a></li>
            <li><a href="projects.php">المشاريع</a></li>
            <li><a href="contact.php">تواصل معنا</a></li>
        </ul>
    </nav>
</header>

<main>
