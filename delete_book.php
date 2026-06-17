<?php
require_once "Book.php"; // تضمين كلاس Book

// التحقق من وجود ISBN في رابط URL
if (isset($_GET['isbn'])) {
    $isbn = $_GET['isbn'];

    // إنشاء obj Book مع الـ ISBN
    $book = new Book("", "", "", $isbn, "", "", "", ""); // تمرير الـ ISBN فقط لأننا نحتاجه للحذف

   
    if ($book->deleteBook()) {
        echo "<script>alert('تم حذف الكتاب بنجاح'); window.location.href = 'index.php';</script>";
    } else {
        echo "<script>alert('فشل حذف الكتاب'); window.location.href = 'index.php';</script>";
    }
} else {
    echo "<script>alert('لم يتم تحديد الكتاب للحذف'); window.location.href = 'index.php';</script>";
}
?>
