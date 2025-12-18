<?php
session_start();
if(!isset($_SESSION['id'])) header('location: login.php');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    <link rel="stylesheet" type="text/css" href="assets/style.css">
</head>
<body>
    <?php include 'topbar.php'; ?>
    <div class="container wide">
        <h2>Bonjour <?php echo htmlspecialchars($_SESSION['nom'] ?? ''); ?></h2>
        <h3>Ajouter un article</h3>
        <form action="product_add.php" method="post" enctype="multipart/form-data" class="form">
            <select name="categorie">
                <option value="Ordinateur">Ordinateur</option>
                <option value="Téléphone">Téléphone</option>
                <option value="Tablette">Tablette</option>
                <option value="Accessoire">Accessoire</option>
            </select>
            <input type="text" name="ref" placeholder="Reference">
            <input type="text" name="nompro" placeholder="Nom produit">
            <input type="text" name="marque" placeholder="Marque">
            <input type="text" name="prix" placeholder="Prix">
            <input type="file" name="photo">
            <button type="submit" name="ajouter">Ajouter</button>
        </form>
        <h2 class="mt-4">recherche articles</h2>
		<form action="actionRecherche.php" method="post" class="search-form mb-3">
			<div style="display:flex; gap:10px; flex-wrap:wrap;">
				<input
					type="text"
					name="search"
					placeholder="Rechercher (nom, référence, marque)"
					value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>"
				>
				<select name="categorie">
					<option value="all">Toutes les catégories</option>
					<option value="Ordinateur">Ordinateur</option>
					<option value="Téléphone">Téléphone</option>
					<option value="Tablette">Tablette</option>
					<option value="Accessoire">Accessoire</option>
				</select>
				<button type="submit" class="btn btn-primary">Rechercher</button>
				<a href="accueil.php" class="btn btn-secondary">Réinitialiser</a>
			</div>
		</form>
        <div class="err">
			<?php
				if(isset($_GET['err'])){
					if($_GET['err'] == 1)
						echo '<p>Article bien ajouté</p>';
					else if($_GET['err'] == 2)
						echo '<p>Merci de renseigner toutes les info</p>';
					else
						echo '<p>Veuillez charger une photo en png, jpg ou jpeg</p>';
				}
			?>
		</div>
        <h3 class="mt-4">Mes articles</h3>
        <div class="table-wrap">
        <table class="table table-striped articles-table">
            <thead>
                <tr>
                    <th>Categorie</th>
                    <th>Reference</th>
                    <th>Nom produit</th>
                    <th>Marque</th>
                    <th>Prix</th>
                    <th>Photo</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include 'config/db.php';
					$where = [];
					$params = [];

					$where[] = 'id_vendeur = ?';
					$params[] = $_SESSION['id'];

					if (!empty($_GET['search'])) {
						$where[] = '(nompro LIKE ? OR ref LIKE ? OR marque LIKE ?)';
						$searchTerm = '%' . $_GET['search'] . '%';
						$params[] = $searchTerm;
						$params[] = $searchTerm;
						$params[] = $searchTerm;
					}

					if (!empty($_GET['categorie'])) {
						$where[] = 'categorie = ?';
						$params[] = $_GET['categorie'];
					}

					$sql = 'SELECT * FROM articles WHERE ' . implode(' AND ', $where) . ' ORDER BY id DESC';
					$stmt = $pdo->prepare($sql);
					$stmt->execute($params);
					$articles = $stmt->fetchAll();// on récupère les articles du Vdr connecté
                if(empty($articles)){
                    echo '<tr><td colspan="7">Aucun article trouvé.</td></tr>';
                } else {
                    foreach($articles as $article){
                        echo '<tr>';
                        echo '<td>'.htmlspecialchars($article['categorie']).'</td>';
                        echo '<td>'.htmlspecialchars($article['ref']).'</td>';
                        echo '<td>'.htmlspecialchars($article['nompro']).'</td>';
                        echo '<td>'.htmlspecialchars($article['marque']).'</td>';
                        echo '<td>'.htmlspecialchars($article['prix']).' DH</td>';
                        echo '<td><img class="thumb" src="assets/images/'.htmlspecialchars($article['photo']).'" alt="photo"></td>';
                        echo '<td class="actions"><a class="btn-action btn-delete" href="product_delete.php?id='.urlencode($article['id']).'" onclick="return confirm(\'êtes vous sûr?\');">Supprimer</a> <a class="btn-action btn-edit" href="product_edit.php?id='.urlencode($article['id']).'">Modifier</a></td>';
                        echo '</tr>';
                    }
                }
                ?>
            </tbody>
        </table>
        </div>
    </div>
    <script src="assets/theme.js"></script>
</body>
</html>
