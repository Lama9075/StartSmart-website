<?php
include 'database.php';
session_start();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>المحتوى - StartSmart</title>
<link rel="stylesheet" href="assets/css/style.css">
<script src="assets/js/main.js" defer></script>
</head>
<body>
<header>
<nav class="nav">
<div class="logo"><a href="index.php">StartSmart</a></div>
<div class="links">
<a href="index.php">الرئيسية</a>
<a href="about.php">من نحن</a>
<a href="contact.php">اتصل بنا</a>
<?php if(isset($_SESSION['user_id'])): ?><a href="profile.php" class="btn-outline"><?php echo htmlspecialchars($_SESSION['user_name']); ?></a><a href="logout.php" class="btn">خروج</a><?php else: ?><a href="login.php" class="btn-outline">دخول</a><a href="register.php" class="btn">تسجيل</a><?php endif; ?>
</div>
</nav>
</header>

<main class="container">

<section class="section-box">
<h1>الدروس</h1>
<div class="lesson-list">
<?php
$res = mysqli_query($conn, "SELECT id,title,excerpt,created_at FROM lessons ORDER BY created_at DESC");
if($res && mysqli_num_rows($res) > 0){
  while($r = mysqli_fetch_assoc($res)){
    echo '<article class="section-box lesson">';
    echo '<h2>'.htmlspecialchars($r['title']).'</h2>';
    echo '<p>'.htmlspecialchars($r['excerpt']).'</p>';
    echo '<div class="lesson-meta"><span>'.date("Y-m-d", strtotime($r['created_at'])).'</span></div>';
    echo '<div class="lesson-actions"><a class="btn" href="content.php?lesson='.$r['id'].'">اقرأ أكثر</a> <a class="btn-outline" href="content.php?preview='.$r['id'].'">معاينة سريعة</a></div>';
    echo '</article>';
  }
} else {
  echo '<p>لا توجد دروس حتى الآن.</p>';
}
?>
</div>
</section>

<?php
if(isset($_GET['lesson']) || isset($_GET['preview'])){
  $isPreview = isset($_GET['preview']) && !isset($_GET['lesson']);
  $l = $isPreview ? $_GET['preview'] : $_GET['lesson'];
  echo '<section class="section-box lesson-full">';
  if(is_numeric($l)){
    $st = mysqli_prepare($conn, "SELECT title,content FROM lessons WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($st, "i", $l);
    mysqli_stmt_execute($st);
    mysqli_stmt_bind_result($st, $ltitle, $lcontent);
    if(mysqli_stmt_fetch($st)){
      echo '<h2>'.htmlspecialchars($ltitle).'</h2>';
      if($isPreview){
        $short = mb_substr(strip_tags($lcontent),0,600,'UTF-8');
        echo '<div class="lesson-detail">'.nl2br(htmlspecialchars($short)).'... </div>';
      } else {
        echo '<div class="lesson-detail">'.nl2br(htmlspecialchars($lcontent)).'</div>';
      }
    } else {
      echo '<h2>الدرس غير موجود</h2>';
    }
    mysqli_stmt_close($st);
  } else {
    echo '<h2>محتوى تجريبي</h2>';
  }

  echo '<div class="section-box"><h3>اختبار قصير</h3><div id="quiz-root" data-lesson="'.htmlspecialchars($l).'"></div></div>';

  echo '<div class="section-box"><h3>مصادر ومراجع</h3><ul>';
  echo '<li><a href="https://hbr.org/topic/entrepreneurship" target="_blank" rel="noopener">Harvard Business Review - Entrepreneurship</a></li>';
  echo '<li><a href="https://www.entrepreneur.com/topic/entrepreneurship" target="_blank" rel="noopener">Entrepreneur - Entrepreneurship</a></li>';
  echo '<li><a href="https://www.forbes.com/entrepreneurs/" target="_blank" rel="noopener">Forbes - Entrepreneurs</a></li>';
  echo '</ul></div>';

  echo '<div class="section-box"><h3>قصص نجاح مختارة</h3><div class="cards-row">';
  echo '<div class="card small-card"><h4>Airbnb</h4><p>قصة نمو شركة مشاركة السكن.</p><a class="btn-outline" href="https://en.wikipedia.org/wiki/Airbnb" target="_blank" rel="noopener">اقرأ القصة</a></div>';
  echo '<div class="card small-card"><h4>Uber</h4><p>من فكرة بسيطة إلى منصة نقل عالمية.</p><a class="btn-outline" href="https://en.wikipedia.org/wiki/Uber" target="_blank" rel="noopener">اقرأ القصة</a></div>';
  echo '<div class="card small-card"><h4>Jan Koum</h4><p>مؤسس WhatsApp رحلة نجاح فردية.</p><a class="btn-outline" href="https://en.wikipedia.org/wiki/Jan_Koum" target="_blank" rel="noopener">اقرأ القصة</a></div>';
  echo '<div class="card small-card"><h4>Sara Blakely</h4><p>مؤسِّسة Spanx وقصة رائدة أعمال.</p><a class="btn-outline" href="https://en.wikipedia.org/wiki/Sara_Blakely" target="_blank" rel="noopener">اقرأ القصة</a></div>';
  echo '</div></div>';

  echo '</section>';
}
?>

<section class="section-box">
<h2>مقالات مختارة عن ريادة الأعمال</h2>
<div class="cards-row">
<div class="card">
<h3>Harvard Business Review</h3>
<p>مقالات وبحوث حول الريادة والابتكار.</p>
<a class="btn-outline" href="https://hbr.org/topic/entrepreneurship" target="_blank" rel="noopener">قراءة</a>
</div>

<div class="card">
<h3>Entrepreneur</h3>
<p>مقالات عملية ونصائح لروّاد الأعمال.</p>
<a class="btn-outline" href="https://www.entrepreneur.com/topic/entrepreneurship" target="_blank" rel="noopener">قراءة</a>
</div>

<div class="card">
<h3>Forbes</h3>
<p>قصص وتحليلات عن روّاد أعمال وشركات.</p>
<a class="btn-outline" href="https://www.forbes.com/entrepreneurs/" target="_blank" rel="noopener">قراءة</a>
</div>

<div class="card">
<h3>HubSpot Blog</h3>
<p>مقالات عن التسويق والريادة.</p>
<a class="btn-outline" href="https://blog.hubspot.com/marketing/entrepreneurship" target="_blank" rel="noopener">قراءة</a>
</div>

<div class="card">
<h3>Inc.</h3>
<p>مقالات ونصائح لروّاد الأعمال.</p>
<a class="btn-outline" href="https://www.inc.com/entrepreneurship" target="_blank" rel="noopener">قراءة</a>
</div>
</div>
</section>

<section class="section-box">
<h2>الاختبار النهائي التجميعي</h2>
<div id="final-quiz-root"></div>
</section>

</main>

<footer>
<div class="container">© 2025 StartSmart</div>
</footer>
</body>
</html>
