<h1>Ajouter un Client</h1>
<form action="/MVC_FE/clients/saveC" method="POST">
    <label>Nom:</label>
    <input type="text" name="nom" required><br><br>
    
    <label>Prenom:</label>
    <input type="text" name="prenom" required><br><br>
    
    <label>Adresse:</label>
    <input type="text" name="adresse" required><br><br>
    
    <button type="submit">Ajouter</button>
</form>