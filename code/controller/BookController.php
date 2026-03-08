<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/Database.php';
include_once '../model/Book.php';

$database = new Database();
$db = $database->getConnection();
$book = new Book($db);

$request_method = $_SERVER["REQUEST_METHOD"];

switch($request_method) {
    case 'GET':
        // GET / - Retrieve all books
        $stmt = $book->getAll();
        $books_arr = array();
        
        while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            array_push($books_arr, $row);
        }
        
        echo json_encode(array(
            "success" => true,
            "count" => count($books_arr),
            "data" => $books_arr
        ));
        break;

    case 'POST':
        // POST /book - Add new book
        $data = json_decode(file_get_contents("php://input"));
        
        if(!empty($data->title) && !empty($data->author)) {
            $book->title = $data->title;
            $book->author = $data->author;
            $book->published_year = $data->published_year ?? null;
            $book->isbn = $data->isbn ?? null;
            
            $book_id = $book->create();
            
            if($book_id) {
                http_response_code(201);
                echo json_encode(array(
                    "success" => true,
                    "message" => "Book added successfully",
                    "data" => array(
                        "id" => $book_id,
                        "title" => $book->title,
                        "author" => $book->author,
                        "published_year" => $book->published_year,
                        "isbn" => $book->isbn
                    )
                ));
            } else {
                http_response_code(503);
                echo json_encode(array(
                    "success" => false,
                    "message" => "Unable to add book"
                ));
            }
        } else {
            http_response_code(400);
            echo json_encode(array(
                "success" => false,
                "message" => "Title and author are required"
            ));
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(array(
            "success" => false,
            "message" => "Method not allowed"
        ));
        break;
}
?>