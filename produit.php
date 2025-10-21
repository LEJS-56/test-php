<html>
	<?php 
		session_start();
		if ($_SESSION['connect']=="OK"){
			
		}else{
			echo "<center style='margin:60px;'>On ne triche pas ICI</center>";
			header ("refresh:1;index.php");
		}
	?>
	<head><title>Gestion des stocks</title></head>
	<body>
		<?php include "header.php"; ?>
		<h1 style="text-align:center">Liste des produits</h1>
		<form method=POST style="display:flex; justify-content: center; align-items:center">
			<table border=2 style="border-collapse:collapse;text-align:center">
				<tr><td style="padding:10px">Supprimer</td><td style="padding:10px">NOM</td><td style="padding:10px">Date de livraison</td><td style="padding:10px">Prix de vente</td><td style="padding:10px">Fournisseur</td><td style="padding:10px">Quantite en stock</td><td style="padding:10px">Categorie</td></tr>
				<?php
					$req=mysqli_query($conn,"SELECT *,Fournisseur.nomfour,Categorie.nomcat FROM Produit,Fournisseur,Categorie WHERE Produit.idfour=Fournisseur.idfour AND Produit.idcat=Categorie.idcat");
					if (mysqli_num_rows($req)>0){
						while ($row=mysqli_fetch_assoc($req)){
							echo "<tr><td style=padding:10px><button name=sup value='".$row['idprod']."'>Supprimer</button></td><td style='padding:10px'>".$row['nomprod']."</td><td style='padding:10px'>".$row['dateliv']."</td><td style='padding:10px'>".$row['prix']."</td><td style='padding:10px'>".$row['nomfour']."</td><td style='padding:10px'>".$row['stock']."</td><td style='padding:10px'>".$row['nomcat']."</td><td style='padding:10px'><input type=submit value=modifier></td></tr>";
						}
					}else{
						echo "<tr><td style='padding:10px' colspan=5>Aucun produit disponible</td></tr>";
					}
				?>
				<tr><td style='padding:10px' colspan=7><a href=addp.php>Ajouter un produit</a></td></tr>
			</table>
			<?php
			if($_POST['sup']){
				$req6=mysqli_query($conn,"DELETE FROM `Produit` WHERE `Produit`.`idprod` = ".$_POST['sup']."");
				if ($req6){
					echo "<h1>Suppression terminée</h1>";
					header("refresh:1;commande.php");
				}
			}
		?>
		</form>
	</body>
</html>
