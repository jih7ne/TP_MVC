<?php
class Zones extends Controller
{
    function index()
    {
        $this->loadModel("Zone");
        $zones = $this->Zone->getAll();
        $this->loadView("index", compact('zones'));
    }
    
    public function getZ($idZ)
    {
        $this->loadModel("Zone");
        $zone = $this->Zone->getOne($idZ);
        $this->loadView("oneZ", compact('zone'));
    }

    public function addZ()
    {
        $this->loadView("addZ");
    }

   public function saveZ()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = [
            'nomZ' => $_POST['nomZ'],
            'villeZ' => $_POST['villeZ'],
            'services_publics' => $_POST['services_publics']
        ];
        
        $this->loadModel("Zone");
        $this->Zone->create($data);
        
        header('Location: /MVC_FE/Zones/index');
        exit();
    }
}

public function deleteZ($idZ)
{
    $this->loadModel("Zone");
    $this->Zone->delete($idZ);
    
    header('Location: /MVC_FE/Zones/index');
    exit();
}
}