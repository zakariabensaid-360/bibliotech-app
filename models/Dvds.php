<?php
declare(strict_types=1);
require_once __DIR__ . "../../models/Items.php";

class Dvds extends Items
{

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function create(
        string $title,
        string $author,
        string $duration_min,
        string $releaseDate,
        string $categorie_id,
        int $copiesNumber = 1
    ) {
        try {

            $sql = 'INSERT INTO books (title, author, duration_min, realase_date, type, copies_number)
                VALUES (:title, :author, :duration_min, :release_date, :type, :copies_number);
                ';

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':title'         => $title,
                ':author'        => $author,
                ':duration_min'          => $duration_min,
                ':release_date'  => $releaseDate,
                ':type' => "dvd",
                ':copies_number' => $copiesNumber,
            ]);

            $sql = "INSERT INTO catgbook (categorie_id, book_id) VALUES (:categorie_id, :book_id) ";
            $stmt =  $this->db->prepare($sql);
            $book_id = $this->db->lastInsertId();
            $stmt->execute([
                ":categorie_id" => $categorie_id,
                ":book_id" => $book_id
            ]);
            return [
                'ok' => true,
                'id' => (int) $this->db->lastInsertId(),
            ];
        } catch (PDOException $e) {
            error_log('Books::create PDO error [' . $e->getCode() . ']: ' . $e->getMessage());

            return [
                'ok'    => false,
                'error' => 'Database error while saving the book.',
                "error_sql" => $e->getMessage()
            ];
        }
    }


    public function get($id)
    {
        try {
            $sql = "SELECT * FROM books where id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ":id" => $id
            ]);
            $book = $stmt->fetch(PDO::FETCH_ASSOC);
            return [
                'ok' => true,
                'data' => $book === false ? null : $book
            ];
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return [
                'ok' => false,
                'message' => "error durirng fetch for thr book"
            ];
        };
    }
    public function delete($id)
    {
        try {
            $sql = 'DELETE FROM books WHERE id = :id';
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':id' => $id,
            ]);

            return [
                "ok" => $stmt->rowCount() > 0,
                "message" => $id . " has been deleted from the books table"
            ];
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return [
                "ok" => false,
                "message" => "error durning deleting the book with id " . $id
            ];
        }
    }


    public function update($id, $title)
    {
        $sql = "UPDATE books set title = :title where id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ":title" => $title,
            ":id" => $id
        ]);
    }


    public function getAll(): array
    {
        try {
            $sql = "SELECT * FROM books where type = 'dvd' ORDER BY id DESC";

            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            $books = $stmt->fetchAll(PDO::FETCH_OBJ);

            return [
                'ok' => true,
                'data'   => $books,
            ];
        } catch (PDOException $e) {
            error_log('BookRepository::getAll failed: ' . $e->getMessage());

            return [
                'ok'  => false,
                'message' => 'Failed to fetch all books.',
                'data'    => [],
            ];
        }
    }

    public function search($q) {
        try {
            $sql = "SELECT * 
FROM books 
WHERE LOWER(title) LIKE LOWER(:q) 
  AND type = 'dvd'";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ":q" => "%" . $q . "%"
            ]);

            return [
                "ok" => true,
                "data" => $stmt->fetchAll(PDO::FETCH_ASSOC)
            ];
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return [
                "ok" => false,
                "message" => $e->getMessage()
            ];
        }
    }
}
