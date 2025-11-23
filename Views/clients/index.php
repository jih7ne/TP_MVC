<h1> Liste des clients </h1>
<table border="1">
<tr>
    <th>Nom</th>
    <th>Prenom</th>
    <th><a href="/MVC_FE/clients/addC">Ajouter Client</a></th>
</tr>
<?php foreach($clients as $client):?>
<tr>
    <td><?= $client['nom'] ?></td>
    <td><?= $client['prenom'] ?></td> 
    <td><a href="/MVC_FE/clients/deleteC/<?=$client['id']?>">Supprimer</a></td>
    <td><a href="/MVC_FE/clients/getC/<?=$client['id']?>">Afficher</a></td>
<tr>
<?php endforeach ?>
</table>