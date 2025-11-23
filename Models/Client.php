<?php
class Client extends Model
{
    public $table = "client";

    public function getCity($ville)
    {
        $sql = "SELECT * FROM " . $this->table . " WHERE adresse = ?";
        $query = $this->conn->prepare($sql);
        $query->execute([$ville]);
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }
}