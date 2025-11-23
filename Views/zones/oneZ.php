<h1>Zone <?=$zone['idZ']?></h1>
<table border="1">
<tr>
    <th>Nom Zone</th>
    <th>Ville</th>
    <th>Services Publics</th>
</tr>
<tr>
    <td><?= isset($zone['nomZ']) ? $zone['nomZ'] : '' ?></td>
    <td><?= isset($zone['VilleZ']) ? $zone['VilleZ'] : '' ?></td>
    <td><?= isset($zone['Services_publics']) ? $zone['Services_publics'] : '' ?></td>
</tr>
</table>