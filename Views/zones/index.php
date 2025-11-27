<h1>Liste des Zones</h1>
<table border="1">
<tr>
    <th>Nom Zone</th>
    <th>Ville</th>
    <th>Services Publics</th>
    <th><a href="../zones/addZ/">Ajouter Zone</a></th>
</tr>
<?php foreach($zones as $zone):?>
<tr>
    <td><?= $zone['nomZ'] ?></td>
    <td><?= $zone['VilleZ'] ?></td> 
    <td><?= $zone['Services_publics'] ?></td>
    <td><a href="/MVC_FE/zones/deleteZ/<?=$zone['idZ']?>">Supprimer</a></td>
    <td><a href="/MVC_FE/zones/getZ/<?=$zone['idZ']?>">Afficher</a></td>
<tr>
<?php endforeach ?>
</table>