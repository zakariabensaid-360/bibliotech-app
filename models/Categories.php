<?php
class Categories
{
    private $db = null;
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }


    public function getAll()
    {
        try {
            $sql = "select id, label from categories";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            $categories = $stmt->fetchAll(PDO::FETCH_OBJ);

            return [
                "ok"=> true,
                "data"=> $categories
            ];
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return [
                "ok"=> false,
                "message"=> "error durning getting all the categories"
            ];
        }
    }
}
