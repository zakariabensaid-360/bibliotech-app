<?php


class Members  {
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

    public function validate($email, $password) {
        try {
            $sql = "select password, role, first_name, last_name, email from members where email = :email";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([":email" => $email]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            
            $verfied = password_verify($password, $data["password"]);
            if(!$verfied) {
                throw new Exception("Error password not correct");  
            }

            return [
                "ok" => true,
                "data" => $data
            ];

        } catch (PDOException $e) {
            error_log($e->getMessage());
            return [
                "ok" => false,
                "message" => "an error  to verfiy user"
            ];
        }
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