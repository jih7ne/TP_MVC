<?php
class Clients extends Controller
{
    function index()
    {
        $this->loadModel("Client");
        $clients = $this->Client->getAll();
        $this->loadView("index", compact('clients'));
    }
    
    public function getC($id)
    {
        $this->loadModel("Client");
        $client = $this->Client->getOne($id);
        $this->loadView("oneC", compact('client'));
    }

    public function getClientV($ville)
    {
        $this->loadModel("Client");
        $clients = $this->Client->getCity($ville);
        var_dump($clients);
    }

    public function addC()
    {
        $this->loadView("addC");
    }

    public function saveC()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = $_POST['nom'];
            $prenom = $_POST['prenom'];
            $adresse = $_POST['adresse'];
            
            $this->loadModel("Client");
            $sql = "INSERT INTO client (nom, prenom, adresse) VALUES (?, ?, ?)";
            $query = $this->Client->conn->prepare($sql);
            $query->execute([$nom, $prenom, $adresse]);
            
            header('Location: /MVC_FE/Clients/index');
            exit();
        }
    }

    public function deleteC($id)
    {
        $this->loadModel("Client");
        $sql = "DELETE FROM client WHERE id = ?";
        $query = $this->Client->conn->prepare($sql);
        $query->execute([$id]);
        
        header('Location: /MVC_FE/Clients/index');
        exit();
    }
}