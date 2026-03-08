<?php
class Book {
    private $conn;
    private $table = "books";

    public $id;
    public $title;
    public $author;
    public $published_year;
    public $isbn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // GET all books
    public function getAll() {
        $query = "SELECT * FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // POST create book
    public function create() {
        $query = "INSERT INTO " . $this->table . "
                SET title=:title, author=:author, 
                    published_year=:published_year, isbn=:isbn";
        
        $stmt = $this->conn->prepare($query);

        // Clean data
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->author = htmlspecialchars(strip_tags($this->author));
        $this->published_year = htmlspecialchars(strip_tags($this->published_year));
        $this->isbn = htmlspecialchars(strip_tags($this->isbn));

        // Bind data
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":author", $this->author);
        $stmt->bindParam(":published_year", $this->published_year);
        $stmt->bindParam(":isbn", $this->isbn);

        if($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }
}
?>