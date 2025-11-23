<?php
class Zones extends Controller
{
    function index()
    {
        $this->loadModel("Zone");
        $zones = $this->Zone->getAllZones();
        $this->loadView("index", compact('zones'));
    }
    
    public function getZ($idZ)
    {
        $this->loadModel("Zone");
        $zone = $this->Zone->getOneZone($idZ);
        $this->loadView("oneZ", compact('zone'));
    }

    public function addZ()
    {
        $this->loadView("addZ");
    }

    public function saveZ()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nomZ = $_POST['nomZ'];
            $villeZ = $_POST['villeZ'];
            $services_publics = $_POST['services_publics'];
            
            $this->loadModel("Zone");
            $sql = "INSERT INTO zone (nomZ, villeZ, services_publics) VALUES (?, ?, ?)";
            $query = $this->Zone->conn->prepare($sql);
            $query->execute([$nomZ, $villeZ, $services_publics]);
            
            header('Location: /MVC_FE/Zones/index');
            exit();
        }
    }

    public function deleteZ($idZ)
    {
        $this->loadModel("Zone");
        $sql = "DELETE FROM zone WHERE idZ = ?";
        $query = $this->Zone->conn->prepare($sql);
        $query->execute([$idZ]);
        
        header('Location: /MVC_FE/Zones/index');
        exit();
    }
}