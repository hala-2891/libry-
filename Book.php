<?php
require_once "LocalServerConnection.php";

class Book {
    private $book_name;
    private $author_name;
    private $book_image;
    public $isbn;
    private $num_of_pages;
    private $release_year;
    private $category;
    private $about_theBook;
    private $serverConnection;

    // تعيين البيانات
    public function __construct($book_name, $author_name, $book_image, $isbn, $num_of_pages, $release_year, $category, $about_theBook) {
        $this->book_name = $book_name;
        $this->author_name = $author_name;
        $this->book_image = $book_image;
        $this->isbn = $isbn;
        $this->num_of_pages = $num_of_pages;
        $this->release_year = $release_year;
        $this->category = $category;
        $this->about_theBook = $about_theBook;
        $this->serverConnection = new LocalServerConnection(); // اتصال DB
    }

    // دالة لإرجاع البيانات
    public function getBookData() {
        return array(
            $this->book_name,
            $this->author_name,
            $this->category,
            $this->release_year,
            $this->num_of_pages,
            $this->isbn,
            $this->about_theBook,
            $this->book_image
        );
    }

////////////////////////////////////////////////////////////////////////////////////////////////////////






//حذف الكتاب
    public function deleteBook() {
        $isbn = $this->isbn;
        $query = "DELETE FROM books WHERE ISBN = '$isbn'";

        if ($this->serverConnection->conn->query($query) === TRUE) {
            return true;
        } else {
            return false;
        }
    }


    //  اضافه الكتاب   
    public function addBook() {

        $bookData = $this->getBookData();
        $stmt = $this->serverConnection->conn->prepare("INSERT INTO books (book_name, author_name, category, release_year, num_of_pages, isbn, about_theBook, book_image) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

        if ($stmt === false) {
            die("فشل في الاستعلام: " . $this->serverConnection->conn->error);
        }

        $stmt->bind_param("ssssiiis", $bookData[0], $bookData[1], $bookData[2], $bookData[3], $bookData[4], $bookData[5], $bookData[6], $bookData[7]);

        if ($stmt->execute()) {
            return true;
        } else {
            return false;}

        }
        
        
        
        ////////////////////////////////////////////


     // ميثود لإحضار الكتاب حسب ISBN
     public function getBookByISBN($isbn) {
        $query = "SELECT * FROM books WHERE ISBN = '$isbn'";
        $result = $this->serverConnection->conn->query($query);
        
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }

    // ميثود لتعيين تفاصيل الكتاب
    public function setBookDetails($book_name, $author_name, $num_of_pages, $release_year, $category, $about_theBook, $borrowed , $isbn) {
        $this->book_name = $book_name;
        $this->author_name = $author_name;
        $this->num_of_pages = $num_of_pages;
        $this->release_year = $release_year;
        $this->category = $category;
        $this->about_theBook = $about_theBook;
        $this->borrowed = $borrowed;
        $this->isbn = $isbn;
    }

    // ميثود لتحديث الكتاب
    public function updateBook($isbn_old, $isbn_new) {
       
        $query = "UPDATE books SET book_name='$this->book_name', author_name='$this->author_name', num_of_pages='$this->num_of_pages', release_year='$this->release_year', category='$this->category', about_theBook='$this->about_theBook', borrowed='$this->borrowed', ISBN = '$isbn_new'
              WHERE ISBN = '$isbn_old'";

        
        // تنفيذ الاستعلام
        return $this->serverConnection->conn->query($query);
    }

    /////////////////////////////////
   
}

?>

