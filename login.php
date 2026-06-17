<?php
session_start(); // بدء الجلسة لحفظ البيانات في الجلسة

// إعداد الاتصال بقاعدة البيانات
$servername = "localhost";
$username = "root"; // اسم المستخدم لقاعدة البيانات
$password = ""; // كلمة مرور قاعدة البيانات
$dbname = "library-db"; // اسم قاعدة البيانات

// الاتصال بقاعدة البيانات
$conn = new mysqli($servername, $username, $password, $dbname);

// التحقق من الاتصال
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // تحقق من البيانات في قاعدة البيانات
    $sql = "SELECT * FROM admins WHERE username = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        
        // تحقق من كلمة المرور
        if ($password == $admin['password']) { // يمكن استخدام دالة hash لمقارنة كلمات المرور المشفرة
            $_SESSION['logged_in'] = true; // حفظ حالة الدخول في الجلسة
            header("Location: index.php"); // التوجيه إلى الواجهة الرئيسية
            exit();
        } else {
            $error_message = "كلمة المرور غير صحيحة";
        }
    } else {
        $error_message = "اسم المستخدم غير صحيح";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>
</head>
<body>
    <h2>تسجيل دخول الأدمن</h2>
    <form method="POST">
        <label for="username">اسم المستخدم:</label>
        <input type="text" name="username" required><br>
        <label for="password">كلمة المرور:</label>
        <input type="password" name="password" required><br>
        <button type="submit">دخول</button>
    </form>

    <?php
    if (isset($error_message)) {
        echo "<p style='color:red;'>$error_message</p>";
    }
    ?>
</body>
</html>
