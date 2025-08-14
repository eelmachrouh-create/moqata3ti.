<?php
include('includes/conn.php');
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تسجيل حساب</title>
</head>
<body>
    <h2>تسجيل حساب جديد</h2>
    <form method="POST" action="">
        <label>الاسم الكامل:</label><br>
        <input type="text" name="fullname" required><br><br>
        <label>البريد الإلكتروني:</label><br>
        <input type="email" name="email" required><br><br>
        <label>كلمة المرور:</label><br>
        <input type="password" name="password" required><br><br>
        <button type="submit">تسجيل</button>
    </form>
</body>
</html>
