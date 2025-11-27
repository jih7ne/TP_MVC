<?php
class Zone extends Model
{
    public $table = "zone";
    protected $primaryKey = 'idZ';
    public function getByVille($ville)
    {
        $sql = "SELECT * FROM " . $this->table . " WHERE villeZ = ?";
        $query = $this->conn->prepare($sql);
        $query->execute([$ville]);
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }
}