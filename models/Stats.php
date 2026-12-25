<?php
class Stats
{
    private $db = null;
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }


    public function getStats() {
        try {
            $sql = "SELECT total_books, total_loans, total_books - total_loans AS books_available FROM (SELECT(SELECT SUM(copies_number) FROM books) AS total_books, (SELECT COUNT(id) FROM ready) AS total_loans) AS stats;";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            $stats = $stmt->fetch(PDO::FETCH_OBJ);
            return [
                "ok"=> true,
                "data"=> $stats
            ];
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return [
                "ok" => false,
                "message" => $e->getMessage()
            ];
        }
    }

    public function getLatestLoans() {
        try {
            $sql = " select members.first_name, books.title, ready.realase_date as taken_at, ready.return_date from ready join members on members.id = ready.member_id join books on books.id = ready.book_id ;";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            $data = $stmt->fetchAll(pdo::FETCH_OBJ);
            return [
                "ok"=> true,
                "data"=> $data
            ];

        } catch (PDOException $e) {
            error_log($e->getMessage());
            return [
                "ok" => false,
                "message" => "an error durning getting the latest loans"
            ];
        }
    }
}
