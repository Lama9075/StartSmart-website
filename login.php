<?php include 'database.php'; session_start(); ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>اتصل بنا - StartSmart</title>
<link rel="stylesheet" href="assets/css/style.css">
<script src="assets/js/script.js" defer></script>
</head>
<body>
<header>
<nav class="nav">
<div class="logo"><a href="index.php">StartSmart</a></div>
<div class="links"><a href="index.php">الرئيسية</a><a href="content.php">المحتوى</a><a href="about.php">من نحن</a></div>
</nav>
</header>
<main class="container">
<div class="section-box">
<h1>اتصل بنا</h1>
<?php
$note = "";
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $n = trim($_POST['name'] ?? '');
  $e = trim($_POST['email'] ?? '');
  $m = trim($_POST['message'] ?? '');
  if($n === '' || $e === '' || $m === ''){
    $note = '<div class="alert error">جميع الحقول مطلوبة.</div>';
  } else {
    $st = mysqli_prepare($conn, "INSERT INTO messages (name,email,message,created_at) VALUES (?,?,?,NOW())");
    mysqli_stmt_bind_param($st, "sss", $n, $e, $m);
    mysqli_stmt_execute($st);
    mysqli_stmt_close($st);
    $note = '<div class="alert success">شكراً! تم استلام رسالتك.</div>';
  }
}
echo $note;
?>
<form method="POST" novalidate>
<label>الاسم
<input type="text" name="name" required>
</label>
<label>البريد الإلكتروني
<input type="email" name="email" required>
</label>
<label>رسالتك
<textarea name="message" rows="6" required></textarea>
</label>
<div style="text-align:center;"><button class="btn" type="submit">إرسال</button></div>
</form>
</div>
</main>
<footer><div class="container">© 2025 StartSmart</div></footer>
</body>
</html>
