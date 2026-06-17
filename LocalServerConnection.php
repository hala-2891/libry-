<?php
class LocalServerConnection {
    private $servername = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "library-db"; // 
    public $conn;

    // إنشاء الاتصال
    public function __construct() {
        $this->conn = new mysqli($this->servername, $this->username, $this->password, $this->dbname);
        if ($this->conn->connect_error) {
            die("فشل الاتصال: " . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }

    // إغلاق الاتصال
    public function close() {
        $this->conn->close();
    }
}

?>

