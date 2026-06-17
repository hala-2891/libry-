<?php 
require_once "LocalServerConnection.php";

// التحقق من وجود ISBN في رابط URL
if (isset($_GET['isbn'])) {
    $isbn = $_GET['isbn'];

    $serverConnection = new LocalServerConnection();
    $query = "SELECT ISBN, book_name, book_image, author_name, num_of_pages, release_year, category, about_theBook, borrowed FROM books WHERE ISBN = '$isbn'";
    $result = $serverConnection->conn->query($query);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        echo "<p>الكتاب غير موجود.</p>";
        exit;
    }
} else {
    echo "<p>لا يوجد ISBN محدد.</p>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تفاصيل الكتاب</title> 
</head>
<body>
    <div class="book-details-container">
        <!-- عرض صورة الكتاب -->
        <?php
        if (!empty($row['book_image'])) {
            echo "<img src='data:image/jpeg;base64," . base64_encode($row['book_image']) . "' class='book-image'>";
        }
        ?>

        <h3><?php echo htmlspecialchars($row['book_name']); ?></h3>
       
        <p><strong>المؤلف:</strong> <?php echo htmlspecialchars($row['author_name']); ?></p>
        <p><strong>ISBN:</strong> <?php echo htmlspecialchars($row['ISBN']); ?></p>
        <p><strong>عدد الصفحات:</strong> <?php echo htmlspecialchars($row['num_of_pages']); ?></p>
        <p><strong>سنة الإصدار:</strong> <?php echo htmlspecialchars($row['release_year']); ?></p>
        <p><strong>التصنيف:</strong> <?php echo htmlspecialchars($row['category']); ?></p>
        <p><strong>عن الكتاب:</strong> <?php echo htmlspecialchars($row['about_theBook']); ?></p>
        <p><strong>مستعار:</strong> <?php echo $row['borrowed'] == 0 ? 'لا' : ''; ?></p>
      
    </div>
</body>



<style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f8f8;
            text-align: center;
            margin: 20px;
        }
        
        .book-details-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .book-image {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 5px;
        }
        .book-details-container h3 {
            font-size: 24px;
            margin-bottom: 15px;
        }
        .book-details-container p {
            font-size: 16px;
            margin-bottom: 10px;
        }
    </style>

</html>

