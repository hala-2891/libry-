<?php
require_once "Book.php"; // تضمين كلاس Book

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $book_title = $_POST['book_title'];
    $author = $_POST['author'];
    $category = $_POST['category'];
    $year = $_POST['year'];
    $pages = $_POST['pages'];
    $isbn = $_POST['isbn'];
    $about_theBook = $_POST['about_theBook'];

    if (isset($_FILES['book_image']) && $_FILES['book_image']['error'] == 0) {
        $book_image = file_get_contents($_FILES['book_image']['tmp_name']);
    } else {
        $book_image = NULL;
    }

    // إنشاء obj Book
    $book = new Book($book_title, $author, $book_image, $isbn, $pages, $year, $category, $about_theBook);

    // إضافة الكتاب إلى قاعدة البيانات
    if ($book->addBook()) {
        echo "<script>alert('تم إضافة الكتاب بنجاح!'); window.location.href = 'index.php';</script>";
    } else {
        echo "<script>alert('حدث خطأ أثناء إضافة الكتاب.'); window.location.href = 'index.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="cs.css">
    <title>إضافة كتاب جديد</title>
    <link rel="stylesheet" href="edit.css">
</head>


<body>
<div class="main-content">
            <header class="header">
                <div class="icon-name">
                    
                </div>
            </header>

    <h2>إضافة كتاب جديد</h2>
    <form   id="bookForm"  action="add_book.php" method="POST" enctype="multipart/form-data">
        <label>اسم الكتاب:</label>
        <input type="text" name="book_title" required><br>

        <label>اسم المؤلف:</label>
        <input type="text" name="author" required><br>

        <td>
            
        <label>التصنيف:</label>
<select name="category" required  style="width: 150px;">
<option value="تاريخ وفلسفة">تاريخ وفلسفة</option>
                            <option value="أدب">أدب</option>
                            <option value="علوم">علوم</option>
                            <option value="دين">دين</option>
                            <option value="تكنولوجيا">تكنولوجيا</option>
</select><br>


        <label>سنة الإصدار:</label>
        <input type="number" name="year" required min="1000" max="2025"><br>

        <label>عدد الصفحات:</label>
        <input type="number" name="pages" required min="1"><br>

        <label>رقم الـ ISBN:</label>
        <input type="text" name="isbn" required><br>

        <label>وصف الكتاب:</label>
        <textarea name="about_theBook" required></textarea><br>

        <label>تحميل صورة الكتاب:</label><br>
        <img id="preview" src="" alt="غلاف الكتاب" style="width: 200px; height: 250px; border: 1px solid #ccc; display: block; margin-bottom: 10px;">
        <input type="file" id="book_image" name="book_image" accept="image/*">

        <script>
        document.getElementById("book_image").addEventListener("change", function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById("preview").src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
        </script>

        <button type="submit">Save</button>
        
    </form>


    <script>
 document.getElementById("bookForm").addEventListener("submit", function(event) {
    let isValid = true;

    // التحقق من جميع الحقول أن تكون غير فارغة
    let inputs = document.querySelectorAll("#bookForm input");
    inputs.forEach(input => {
        if (input.value.trim() === "") {
            alert("يرجى ملء جميع الحقول.");
            isValid = false;
        }
    });

    // التحقق من اسم الكتاب (يجب أن يبدأ بحرف، لا يحتوي على أرقام أو رموز، ويزيد عن 3 أحرف)
    let bookTitle = document.querySelector("input[name='book_title']").value.trim();
    if (!/^[A-Za-z\u0600-\u06FF][A-Za-z\u0600-\u06FF\s]{2,}$/.test(bookTitle)) {
        alert("يجب أن يبدأ اسم الكتاب بحرف، ويحتوي على 4 أحرف على الأقل، وألا يحتوي على أرقام أو رموز.");
        isValid = false;
    }

    // التحقق من اسم المؤلف (يجب أن يحتوي فقط على حروف ويزيد عن 3 أحرف)
    let author = document.querySelector("input[name='author']").value.trim();
    if (!/^[A-Za-z\u0600-\u06FF\s]{4,}$/.test(author)) {
        alert("يجب أن يحتوي اسم المؤلف على 4 أحرف على الأقل دون أرقام أو رموز.");
        isValid = false;
    }

    // التحقق من رقم ISBN (يجب أن يكون أرقام فقط، على الأقل 7 أرقام، مع التحقق من التكرار)
    let isbn = document.querySelector("input[name='isbn']").value.trim();
    if (!/^\d{10,13}$/.test(isbn)) {
        alert("رقم الـ ISBN يجب أن يكون مكونًا من أرقام فقط، ولا يقل عن 10 أرقام.");
        isValid = false;
    }

    // تحقق من تكرار الـ ISBN عبر قاعدة البيانات
    let existingISBNs = ["1234567890", "9876543210"]; // مثال لأرقام موجودة مسبقًا (يجب جلبها من قاعدة البيانات)
    if (existingISBNs.includes(isbn)) {
        alert("رقم ISBN هذا موجود بالفعل في قاعدة البيانات.");
        isValid = false;
    }

    // التحقق من سنة الإصدار (بين 1000 و2025)
    let year = parseInt(document.querySelector("input[name='year']").value, 10);
    if (isNaN(year) || year < 1000 || year > 2025) {
        alert("سنة الإصدار يجب أن تكون بين 1000 و 2025.");
        isValid = false;
    }

    // التحقق من رقم الصفحات (يجب أن يكون رقمًا موجبًا فقط)
    let pages = document.querySelector("input[name='pages']").value.trim();
    if (!/^[1-9]\d*$/.test(pages)) {
        alert("رقم الصفحات يجب أن يكون رقمًا صحيحًا موجبًا فقط.");
        isValid = false;
    }

    // التحقق من تحميل صورة بصيغة PNG أو JPG فقط
    let bookImage = document.getElementById("book_image").files[0];
    if (!bookImage) {
        alert("يرجى تحميل صورة للكتاب.");
        isValid = false;
    } else {
        let allowedExtensions = ["image/png", "image/jpg  "];
        if (!allowedExtensions.includes(bookImage.type)) {
            alert("يجب أن تكون الصورة بصيغة PNG أو JPG فقط.");
            isValid = false;
        }
    }

    // منع إرسال النموذج إذا كان هناك خطأ
    if (!isValid) {
        event.preventDefault();
    }
});

</script>



</body>
</html>

