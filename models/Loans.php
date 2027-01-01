<?php
class Loans
{
    private $db = null;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }


    public function getAllLoans()
    {
        try {
            $sql = "select ready.id, members.first_name, members.last_name, books.title, ready.realase_date as taken_at, ready.return_date from ready join members on members.id = ready.member_id join books on books.id = ready.book_id";
            $stmt = $this->db->query($sql);

            return [
                "ok" => true,
                "data" => $stmt->fetchAll(PDO::FETCH_ASSOC)
            ];
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return [
                "ok" => false,
                "message" => "an error durning getting all the loans"
            ];
        }
    }

    
    public function getAllDvdLoans()
    {
        try {
            $sql = "select ready.id, members.first_name, members.last_name, books.title, ready.realase_date as taken_at, ready.return_date from ready join members on members.id = ready.member_id join books on books.id = ready.book_id where books.type = 'dvd'";
            $stmt = $this->db->query($sql);

            return [
                "ok" => true,
                "data" => $stmt->fetchAll(PDO::FETCH_ASSOC)
            ];
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return [
                "ok" => false,
                "message" => "an error durning getting all the loans"
            ];
        }
    }

    public function createLoan($memberID, $bookID, $realase_date, $return_date)
    {
        try {
            $sql = "INSERT INTO ready (member_id, book_id, realase_date, return_date ) VALUES (:memberID, :bookID, :realase_date, :return_date )";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ":memberID" => $memberID,
                ":bookID" => $bookID,
                ":realase_date" => $realase_date,
                ":return_date" => $return_date
            ]);


            return [
                "ok" => true,
                "data" =>  $this->db->lastInsertId()
            ];
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return [
                "ok" => false,
                "message" => "An error durning creating a loan"
            ];
        }
    }


    public function delete($id) {
        try {
            $sql = "DELETE FROM ready WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ":id" => $id
            ]);

            return [
                "ok" => true,
                "succses" => "the item was deleted succsefulyy from the database"
            ];
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return [
                "ok" => false,
                "message" => "error durning deleteing the laon"
            ];
        }
    }
}
