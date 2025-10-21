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
		<h1 style="text-align:center">Ajouter un Produit</h1>
		<form method=POST action=adp.php >
			<table align=center>
				<tr><td>Nom du produit</td><td><input type=text name=np required></td></tr>
				<tr><td>Date de livraison</td><td><input type=date name=dl required></td></tr>
				<tr><td>Prix de vente</td><td><input type=number name=pv required></td></tr>
				<tr><td>Nom du Fournisseur</td><td><select name=nf required>
					<?php
						$req=mysqli_query($conn,"SELECT * FROM `Fournisseur` ");
						if (mysqli_num_rows($req)>0){
							while ($row=mysqli_fetch_assoc($req)){
								echo "<option>".$row['idfour']." ".$row['nomfour']."</option>";
							}
						}
					?>
				</select></td></tr>
				<tr><td>Quantité Stocké</td><td><input type=number name=qs required></td></tr>
				<tr><td>Image</td><td><input type=file name=img></td></tr>
				<tr style="text-align:center"><td colspan=2><input type=submit></td></tr>
			</table>
		</form>
	</body>
</html>
