<!-- tester dans le navigateur lien : http://localhost/CRUD-System/index.php -->

<?php

// Connexion à la base de données
include ('include/config.php');
include ('include/header.php');

// Récupérer les données de la table "product"
$sql = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!-- mb-4 fait reference au bootstrap-->
<h1 class="mb-4">Gestion des produits</h1>

<!-- Bouton pour ajouter un produit -->
<a href="create.php" class="btn btn-success mb-3">
    Ajouter un produit 
</a>

<!-- Tableau pour afficher les produits -->
<table class="table table-dark">
    <!-- En-tête du tableau -->
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Description</th>
        <th>Prix</th>
        <th>Actions</th>
    </tr>
    <!-- Corps du tableau -->
    <tbody>
        <!-- Boucle pour afficher chaque produit -->
        <?php while ($row = mysqli_fetch_assoc($result)) 
            { 
                ?>

        <!-- Affichage d'un produit -->
        <tr>
            <!-- <?= $row['id']; ?> est une syntaxe courte pour <?php echo $row['id']; ?> -->

            <td><?= $row['id']; ?></td>
            <!-- htmlspecialchars() est utilisé pour éviter les attaques XSS en échappant les caractères spéciaux -->
            <td><?=htmlspecialchars($row['name']); ?></td>
            <td><?=htmlspecialchars($row['description']); ?></td>
            <td><?= $row['price']; ?></td>
            <!-- Champ created at est affiché en format date -->
            <td><?= $row['created_at']; ?></td>
            
            <!-- Boutons pour modifier et supprimer un produit -->
            <td>
                <!-- Dans les liens edit.php et delete.php, on passe l'ID du produit en paramètre GET pour identifier le produit à modifier ou supprimer -->
                <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-primary">Modifier</a>
                
                <a href="delete.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" 
                onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?');">Supprimer</a>
            </td>
        </tr>
        <!-- Fin de la boucle (il faut re ouvrir une balise php pour fermer la boucle avec l'acolade '}'-->
        <?php } ?>
    </tbody>
 </table>

 <!-- Inclusion du pied de page -->
 <?php include ('include/footer.php'); ?>