<?php
class Zone extends Model
{
    public $table = "zone";

    public function getOneZone($idZ)
    {
        $sql = "SELECT * FROM " . $this->table . " WHERE idZ = ?";
        $query = $this->conn->prepare($sql);
        $query->execute([$idZ]);
        return $query->fetch(PDO::FETCH_ASSOC);
    }

    public function getAllZones()
    {
        $sql = "SELECT * FROM " . $this->table;
        $query = $this->conn->prepare($sql);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }
}