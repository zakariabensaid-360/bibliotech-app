<?php

class Members {
    private $db = null;
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function create() {
        
    }

    public function findByID($id) {
        
    }

    public function delete($id) {
        
    }

    public function getAll() {
        try {
           $sql = "SELECT * FROM members";
           $stmt = $this->db->query($sql);

           return [
            "ok" => true,
            "data" => $stmt->fetchAll(PDO::FETCH_ASSOC)
           ];
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return [
                "ok" => false,
                "message" => "an error durning getting all the members"
            ];
        }
    }
}
?>