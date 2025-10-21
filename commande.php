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
		<h1 style="text-align:center">Liste des commandes</h1>
		<form method=POST style="display:flex; justify-content: center; align-items:center">
			<table border=2 style="border-collapse:collapse; text-align:center">
				<tr><td style="padding:10px">Supprimer</td><td style="padding:10px">Libelle</td><td style="padding:10px">Date de commande</td><td style="padding:10px">Quantité commandé</td><td style="padding:10px">Produit</td style="padding:10px"><td style="padding:10px">Action</td></tr>
				<?php
					$req=mysqli_query($conn,"SELECT * ,Produit.nomprod FROM Commande,Produit WHERE Produit.idprod=Commande.idprod;");
					if (mysqli_num_rows($req)>0){
						while ($row=mysqli_fetch_assoc($req)){
							echo "<tr><td style=padding:10px><button name=sup value='".$row['idcom']."'>Supprimer</button></td><td style=padding:10px>".$row['libelle']."</td><td style=padding:10px>".$row['datecom']."</td><td style=padding:10px>".$row['qte']."</td><td style=padding:10px>".$row['nomprod']."</td style=padding:10px><td style=padding:10px><input type=submit name=sup value=modifier></td></tr>";
						}
					}else{
						echo "<tr><td style='padding:10px' colspan=6>Aucune commande disponible</td></tr>";
					}
				?>
				<tr><td style='padding:10px' colspan=6><a href=addc.php>Ajouter une commande</a></td></tr>
			</table>
		</form>
		<?php
			if($_POST['sup']){
				$req6=mysqli_query($conn,"DELETE FROM `Commande` WHERE `Commande`.`idcom` = ".$_POST['sup']."");
				if ($req6){
					echo "<h1>Suppression terminée</h1>";
					header("refresh:1;commande.php");
				}
			}
		?>
	</body>
</html>
