<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admen</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="container">
        <aside class="sidebar">
            <ul class="sidebar-menu">
                <li><a href="#">1</a></li>
                <li><a href="#">book mangment</a></li>
                <li><a href="#">3</a></li>
                <li><a href="#">4</a></li>
            </ul>
        </aside>

        <!-- المحتوى الرئيسي -->
        <div class="main-content">
            <header class="header">
                <div class="icon-name">
                    <img src="icon2.png" alt="icon" class="icon">
                    <h1 class="title">Admin Management</h1>
                </div>
            </header>
           
            <!-- مربع البحث وزر الإضافة -->

            <div class="search-container">
    <form method="POST" action="">

    <button type="submit" class="search-button">
    <i class="fas fa-search"></i></button><input type="text" class="search-box" name="search" placeholder="ISBN,ابحث باستخدام العنوان">
        
    </form>
    <a href="add_book.php">
        <button class="add-button">
            <i class="fas fa-plus"></i> 
        </button>
    </a>
</div>      
           </header>
         
            <!-- قسم عرض الكتب -->
            <section class="book-section">
                
            <?php
require_once "LocalServerConnection.php";

class DisplayBooks {
    private $serverConnection;

    public function __construct(LocalServerConnection $serverConnection) {
        $this->serverConnection = $serverConnection;
    }

    public function displayBooks($searchTerm = '') {
        // استخدام الاستعلام لإظهار الكتب التي تحتوي على النص المدخل في اسم الكتاب أو ISBN
        $query = "SELECT ISBN, book_name, book_image, borrowed FROM books WHERE book_name LIKE '%$searchTerm%' OR ISBN LIKE '%$searchTerm%' ORDER BY ISBN DESC";
        $result = $this->serverConnection->conn->query($query);

        if ($result->num_rows > 0) {
            echo "<div class='book-container'>";
            while ($row = $result->fetch_assoc()) {
                echo "<div class='book-card'>";
                echo "<a href='book_details.php?isbn=" . $row['ISBN'] . "'>";
                if (!empty($row['book_image'])) {
                    echo "<img src='data:image/jpeg;base64," . base64_encode($row['book_image']) . "' class='book-image' alt='صورة الكتاب'>";
                }
                echo "</a>";

                // عرض اسم الكتاب
                echo "<div class='book-details'>";
                echo "<h3 class='book-title'>" . htmlspecialchars($row['book_name']) . "</h3>";

                // عرض ISBN
                echo "<p class='book-isbn'>ISBN: " . htmlspecialchars($row['ISBN']) . "</p>";

                // حالة الاستعارة
                echo "<p class='book-status'><strong>مستعار:</strong> " . ($row['borrowed'] == 0 ? 'لا' : 'نعم') . "</p>";
                echo "</div>";

                // عرض الخيارات (تعديل وحذف)
                echo "
                <div class='options'>
                    <a href='edit_book.php?isbn=" . $row['ISBN'] . "'>
                        <i class='fas fa-edit' style='font-size: 18px; color: gray;'></i>
                    </a>
                    <a href='delete_book.php?isbn=" . $row['ISBN'] . "'>
                        <i class='fas fa-trash-alt' style='font-size: 18px; color: gray;'></i>
                    </a>
                </div>";

                echo "</div>";
            }
            echo "</div>";
        } else {
            echo "<p class='no-books'>لا توجد كتب مضافة بعد.</p>";
        }
    }
}

// استدعاء الكود لعرض الكتب بناءً على النص المدخل
$serverConnection = new LocalServerConnection();
$displayBooks = new DisplayBooks($serverConnection);

// الحصول على النص المدخل من نموذج البحث
$searchTerm = isset($_POST['search']) ? $_POST['search'] : '';
$displayBooks->displayBooks($searchTerm);
?>

   
</section>

        </div>
    </div>

    <script>
        function deleteBook(isbn) {
            if (confirm("هل أنت متأكد من أنك تريد حذف هذا الكتاب؟")) {
                window.location.href = "delete_book.php?isbn=" + isbn;
            }
        }
    </script>
</body>






































<style>
.search-container {
    display: flex;                  /* استخدام Flexbox لترتيب العناصر أفقيًا */
    justify-content: space-between;  /* توزيع المسافة بين العناصر بحيث يكون الزر في الجهة اليمنى */
    align-items: center;            /* ضبط المحاذاة عموديًا في المنتصف */
    gap: 10px;                      /* إضافة مسافة بين العناصر */
}

.add-button {
    padding: 10px 15px;             /* إضافة مساحة داخلية للأزرار */
    font-size: 16px;                /* حجم الخط */
    background-color: #fff;         /* الخلفية بيضاء لزر الإضافة */
    color: gray;                    /* لون النص بالرمادي */
    border: 1px solid #ccc;         /* إضافة حدود رفيعة حول الزر */
    border-radius: 50%;             /* جعل الزر دائري */
    cursor: pointer;                /* تغيير شكل المؤشر عند المرور فوق الزر */
    display: flex;                  /* استخدام flex داخل الزر */
    justify-content: center;        /* لتوسيط الأيقونة داخل الزر */
    align-items: center;            /* توسيط الأيقونة عموديًا */
    width: 40px;                    /* تحديد عرض الزر */
    height: 40px;                   /* تحديد ارتفاع الزر */
}

.add-button i {
    font-size: 18px;                /* حجم الأيقونة */
}

.add-button:hover {
    background-color: #f0f0f0;      /* تغيير الخلفية عند التمرير فوق الزر */
}















.no-books {
    display: flex;                /* استخدام Flexbox */
    justify-content: center;      /* توسيط النص أفقيًا */
    align-items: flex-start;      /* جعل النص يبدأ من أعلى الصفحة */
    height: 100vh;                /* جعل ارتفاع العنصر 100% من ارتفاع الصفحة */
    font-size: 18px;              /* تحديد حجم الخط */
    font-weight: bold;            /* جعل النص سميك */
    color: #888;                  /* اللون الرمادي للنص */
    text-align: center;           /* توسيط النص داخليًا */
    margin-top: 50px;             /* المسافة من الأعلى */
}





body {
    margin: 0;
    font-family: Arial, sans-serif;
}

.container {
    display: flex;
    flex-direction: row-reverse;
}

.sidebar {
    width: 250px;
    height: 100vh;
    background-color: #5d4037;
    color: #fff;
    padding: 20px;
    box-shadow: -2px 0 5px rgba(0, 0, 0, 0.1);
    position: fixed;
    right: 0;
    top: 0;
}

.sidebar-title {
    font-size: 24px;
    margin-bottom: 20px;
    border-bottom: 1px solid #7d5a4a;
    padding-bottom: 10px;
}

.sidebar-menu {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar-menu li {
    margin: 10px 0;
    padding: 10px 0;
    border-bottom: 1px solid #7d5a4a;
}

.sidebar-menu li:last-child {
    border-bottom: none;
}

.sidebar-menu a {
    text-decoration: none;
    color: #fff;
    font-size: 18px;
    transition: color 0.3s ease;
}

.sidebar-menu a:hover {
    color: #d3bfa2;
}

.header {
    background-color: #f5ebe0;
    padding: 20px;
    text-align: left;
    border-bottom: 2px solid #d3bfa2;
    margin-right: 1px;
}

.icon-name {
    display: flex;
    align-items: center;
}

.icon {
    width: 40px;
    height: 40px;
    margin-right: 10px;
}

.title {
    font-size: 24px;
    color: #5d4037;
    margin: 0;
}

.main-content {
    flex: 1;
    padding: 1px;
    margin-right: 270px;
}

.book-section {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 80vh;
}

.book-card {
    display: flex;
    justify-content: flex-start;
    align-items: center;
    border: 1px solid #ddd;
    border-radius: 9px;
    padding: 15px;
    width: 928px;
    height: auto;
    background-color: #fff;
}

.book-image {
    width: 100px;
    height: 90px;
    object-fit: cover;
    margin-right: 10px;
}

.book-details {
    display: flex;
    flex-direction: column;
}

.book-title {
    font-size: 28px;
    font-weight: bold;
    color: #5d4037;
    margin: 0;
}

.book-description {
    font-size: 16px;
    color: #5d4037;
    margin-top: 10px;
    text-align: left;
}

.book-isbn {
    font-size: 18px;
    color: #7d5a4a;
    margin-left: auto;
}

.options {
    position: relative;
    display: inline-block;
    margin-left: auto;
    flex-direction: row;
    top: -30px;
}

.options-button {
    background: none;
    border: none;
    color: #542b1e;
    font-size: 20px;
    cursor: pointer;
    writing-mode: vertical-lr;
}

.options-menu {
    display: none;
    position: absolute;
    right: 20px;
    top: 30px;
    background-color: #fff;
    border: 1px solid #ddd;
    border-radius: 20px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);

}

.options-menu.show {
    display: block;
}

.options-menu button {
    background: none;
    border: none;
    color: #5d4037;
    padding: 10px 20px;
    width: 100%;
    text-align: left;
    cursor: pointer;
}

.options-menu button:hover {
    background-color: #f5ebe0;
}

.search-container {
    width: 50%;
    margin: 20px auto;
    padding: 10px;
    background: #f5f5f5;
    border-radius: 8px;
    text-align: center;
}

.search-box {
    width: calc(100% - 60px);
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 5px;
    display: inline-block;
}

.add-button {
    padding: 8px 12px;
    border: none;
    background-color: #856d57;
    color: white;
    font-size: 18px;
    border-radius: 5px;
    cursor: pointer;
    display: inline-block;
}

.add-book {
    padding: 8px 12px;
    border: none;
    background-color: #856d57;
    color: white;
    font-size: 18px;
    border-radius: 5px;
    cursor: pointer;
    display: inline-block;
}

.add-button:hover {
    background-color: #59493b;
}
/* لتنسيق قسم عرض الكتب */
.book-section {
    margin-top: 20px; /* مسافة بين البحث والكروت */
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); /* عرض الكروت في شبكة */
    gap: 20px; /* المسافة بين الكروت */
    padding: 10px; /* مسافة داخلية */
}

/* الكروت */
.book-card {
    background-color: #fff;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 15px;
    text-align: center;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

/* الصورة داخل الكارت */
.book-image {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin-bottom: 10px;
}

/* النص داخل الكارت */
.book-card h3 {
    font-size: 18px;
    margin: 10px 0;
}

.book-card p {
    margin: 5px 0;
    font-size: 14px;
    color: #666;
}


</style>

</html>