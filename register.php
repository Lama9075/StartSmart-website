<?php include 'database.php'; session_start(); ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>StartSmart — الصفحة الرئيسية</title>
<link rel="stylesheet" href="assets/css/style.css">
<script src="assets/js/script.js" defer></script>
</head>
<body>
<header>
<nav class="nav">
<div class="logo"><a href="index.php">StartSmart</a></div>
<div class="links">
<a href="index.php">الرئيسية</a>
<a href="content.php">المحتوى</a>
<a href="about.php">من نحن</a>
<a href="contact.php">اتصل بنا</a>
<?php if(isset($_SESSION['user_id'])): ?>
<a href="profile.php" class="btn-outline"><?php echo htmlspecialchars($_SESSION['user_name']); ?></a>
<a href="logout.php" class="btn">خروج</a>
<?php else: ?>
<a href="login.php" class="btn-outline">دخول</a>
<a href="register.php" class="btn">تسجيل</a>
<?php endif; ?>
</div>
</nav>
</header>
<main class="container">
<section class="section-box hero">
<div class="hero-left">
<h1>ابدأ رحلتك في ريادة الأعمال</h1>
<p class="lead">StartSmart منصة تعليمية مبسطة تساعد المبتدئين في تعلم أساسيات إدارة المشاريع وريادة الأعمال بخطوات عملية.</p>
<a href="content.php" class="btn btn-lg">ابدأ التعلم</a>
</div>
<div class="hero-right hero-cards">
<div class="card"><h3>دروس قصيرة</h3><p>دروس مركزة ومباشرة.</p></div>
<div class="card"><h3>اختبارات تفاعلية</h3><p>اختبارات قصيرة لتحسين التعلم.</p></div>
<div class="card"><h3>قصص نجاح</h3><p>تعلم من تجارب روّاد حقيقية.</p></div>
</div>
</section>
<section class="grid-3">
<div class="section-box card"><h3>لماذا StartSmart؟</h3><p>محتوى عملي، مبسّط، ومناسب للمبتدئين.</p></div>
<div class="section-box card"><h3>منهج منظّم</h3><p>مقسّم إلى دروس واختبارات قصيرة.</p></div>
<div class="section-box card"><h3>جاهز للتطبيق</h3><p>تمارين بسيطة تساعدك على التطبيق الحقيقي.</p></div>
</section>
</main>
<footer><div class="container">© 2025 StartSmart</div></footer>
</body>
</html>
