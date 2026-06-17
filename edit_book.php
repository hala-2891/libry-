
<?php
require_once "Book.php";  // استيراد كلاس Book

// التحقق من وجود ISBN في رابط URL
if (isset($_GET['isbn'])) {
    $isbn = $_GET['isbn'];
    // الاتصال بقاعدة البيانات من خلال كائن Book
    $bookObj = new Book(null, null, null, $isbn, null, null, null, null);

    // استعلام للتحقق إذا كان الكتاب موجودًا
    $book = $bookObj->getBookByISBN($isbn);
    
    if ($book) {
        // الكتاب موجود، إحضار البيانات
        $book_name = $book['book_name'];
        $author_name = $book['author_name'];
        $num_of_pages = $book['num_of_pages'];
        $release_year = $book['release_year'];
        $category = $book['category'];
        $about_theBook = $book['about_theBook'];
        $borrowed = $book['borrowed'];
        $isbn = $book['ISBN'];

    } else {
        echo "<p>الكتاب غير موجود.</p>";
        exit;
    }
} else {
    echo "<p>لم يتم تحديد الكتاب للتعديل.</p>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // استخراج البيانات من الفورم
    $book_name = $_POST['book_name'];
    $author_name = $_POST['author_name'];
    $num_of_pages = $_POST['num_of_pages'];
    $release_year = $_POST['release_year'];
    $category = $_POST['category'];
    $about_theBook = $_POST['about_theBook'];
    $borrowed = $_POST['borrowed'];
    $isbn_new = $_POST['isbn']; // رقم ISBN الجديد

    // تحديد الـ ISBN القديم
    $isbn_old = $_GET['isbn'];

    // تحديث الكتاب من خلال كائن Book
    $bookObj->setBookDetails($book_name, $author_name, $num_of_pages, $release_year, $category, $about_theBook, $borrowed , $isbn_new);

    // استخدام الميثود updateBook لتحديث الكتاب
    if ($bookObj->updateBook($isbn_old, $isbn_new)) { 
        echo "<script>
                alert('تم تحديث الكتاب بنجاح!');
                window.location.href = 'index.php';
              </script>";
        exit;
    } else {
        echo "<script>alert('حدث خطأ أثناء التحديث!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="cs.css">
    <link rel="stylesheet" href="edit.css">
    <title>تعديل الكتاب</title>
</head>
<body>

<div class="main-content">
            <header class="header">
                <div class="icon-name">
                   
                </div>
            </header>


    <h2>تعديل الكتاب</h2>
    <form  id="bookForm" method="POST">
        <label for="book_name">اسم الكتاب:</label><br>
        <input type="text" name="book_name" value="<?php echo $book['book_name']; ?>" required><br><br>

        <label for="author_name">اسم المؤلف:</label><br>
        <input type="text" name="author_name" value="<?php echo $book['author_name']; ?>" required><br><br>
        
        <label for="isbn">رقم الـ ISBN:</label><br>
<input type="text" name="isbn" value="<?php echo $book['ISBN']; ?>" required><br><br>
<input type="hidden" name="isbn_old" value="<?php echo $book['ISBN']; ?>">

        <label for="num_of_pages">عدد الصفحات:</label><br>
        <input type="number" name="num_of_pages" value="<?php echo $book['num_of_pages']; ?>" required><br><br>

        <label for="release_year">سنة الإصدار:</label><br>
        <input type="number" name="release_year" value="<?php echo $book['release_year']; ?>" required><br><br>

        <label for="category">التصنيف:</label><br>
<select name="category" required>
    <option value=" تاريخ وفلسفة " <?php if ($book['category'] == 'تاريخ وفلسفة') echo 'selected'; ?>> تاريخ وفلسفة </option>
    <option value="أدب" <?php if ($book['category'] == 'أدب') echo 'selected'; ?>> أدب</option>
    <option value="علوم" <?php if ($book['category'] == 'علوم') echo 'selected'; ?>>علوم</option>
    <option value="دين" <?php if ($book['category'] == 'دين') echo 'selected'; ?>>دين</option>
    <option value="تكنولوجيا" <?php if ($book['category'] == 'تكنولوجيا') echo 'selected'; ?>>تكنولوجيا </option>
   
</select><br><br>


        <label for="about_theBook">عن الكتاب:</label><br>
        <textarea name="about_theBook" required><?php echo $book['about_theBook']; ?></textarea><br><br>

        <label for="borrowed">هل تم استعارة الكتاب؟</label><br>
        <select name="borrowed" required>
            <option value="0" <?php if ($book['borrowed'] == 0) echo 'selected'; ?>>لا</option>
           
        </select><br><br>


        ///////////////////////////////////////////////////////////////////////////////////
        <label for="book_image">صورة الكتاب:</label><br>
   
    <input type="file" name="book_image"><br><br>

/////////////////////////////////////////////////////////////////////////////////

        <button type="submit">تعديل الكتاب</button>
    </form>



   
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.getElementById("bookForm").addEventListener("submit", function(event) {
                let isValid = true;
                // التحقق من اسم الكتاب (أكثر من 3 أحرف)
                let bookName = document.querySelector("input[name='book_name']").value.trim();
                if (bookName.length < 4) {
                    alert("يجب أن يحتوي اسم الكتاب على 4 أحرف على الأقل.");
                    isValid = false;
                }

                // التحقق من اسم المؤلف (أكثر من 3 أحرف)
                let authorName = document.querySelector("input[name='author_name']").value.trim();
                if (authorName.length < 4) {
                    alert("يجب أن يحتوي اسم المؤلف على 4 أحرف على الأقل.");
                    isValid = false;
                }

                // التحقق من رقم الصفحات (أرقام موجبة فقط)
                let numOfPages = document.querySelector("input[name='num_of_pages']").value.trim();
                if (!/^[1-9]\d*$/.test(numOfPages)) {
                    alert("عدد الصفحات يجب أن يكون رقمًا موجبًا فقط.");
                    isValid = false;
                }

                // التحقق من سنة الإصدار (بين 1000 و2025)
                let releaseYear = parseInt(document.querySelector("input[name='release_year']").value, 10);
                if (isNaN(releaseYear) || releaseYear < 1000 || releaseYear > 2025) {
                    alert("سنة الإصدار يجب أن تكون بين 1000 و2025.");
                    isValid = false;
                }

                // التحقق من اختيار تصنيف للكتاب
                let category = document.querySelector("select[name='category']").value;
                if (category === "") {
                    alert("يرجى اختيار تصنيف للكتاب.");
                    isValid = false;
                }

                // التحقق من تحميل صورة بصيغة PNG أو JPG فقط
                let bookImage = document.querySelector("input[name='book_image']").files[0];
                if (bookImage) {
                    let allowedExtensions = ["image/png", "image/jpeg"];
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
        });
    </script>




</body>
</html>

