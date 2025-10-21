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
		<h1 style="text-align:center">Liste des Fournisseurs</h1>
		<form method=POST style="display:flex; justify-content: center; align-items:center">
			<table border=2 style="border-collapse:collapse;text-align:center">
				<tr><td style="padding:10px">Supprimer</td><td style="padding:10px">NOM</td><td style="padding:10px">Addresse</td><td style="padding:10px">Action</td></tr>
				<?php
					$req=mysqli_query($conn,"SELECT * FROM `Fournisseur`");
					if (mysqli_num_rows($req)>0){
						while ($row=mysqli_fetch_assoc($req)){
							echo "<tr><td style='padding:10px'><button name=sup value=".$row['idfour'].">Supprimer</button></td><td style='padding:10px'>".$row['nomfour']."</td><td style='padding:10px'>".$row['adressefour']."</td><td style='padding:10px'><input type=submit value=modifier></td></tr>";
						}
					}else{
						echo "<tr><td style='padding:10px' colspan=5>Aucun fournisseur disponible</td></tr>";
					}
				?>
				<tr><td style='padding:10px' colspan=5><a href=addf.php>Ajouter un fournisseur</a></td></tr>
			</table>
					<?php
			if($_POST['sup']){
				$req6=mysqli_query($conn,"DELETE FROM `Fournisseur` WHERE `Fournisseur`.`idfour` = ".$_POST['sup']."");
				if ($req6){
					echo "<h1>Suppression terminée</h1>";
					header("refresh:1;commande.php");
				}
			}
		?>
		</form>
	</body>
</html>
