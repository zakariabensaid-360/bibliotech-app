<?php
abstract class Items
{
    protected PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    abstract public function get($id);
    abstract public function delete($id);
    abstract public function getAll(): array;
    abstract public function search($q);
}
?>