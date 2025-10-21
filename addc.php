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
		<h1 style="text-align:center">Ajouter une Commande</h1>
		<form method=POST action=adc.php>
			<table align=center>
				<tr><td>libelle</td><td><input type=text name=l required></td></tr>
				<tr><td>Date de commande</td><td><input type=date name=dc required></td></tr>
				<tr><td>Quantité commandé</td><td><input type=number name=qte required></td></tr>
				<tr><td>Nom du Fournisseur</td><td><select name=nc required>
				<?php
					$req=mysqli_query($conn,"SELECT * FROM `Produit` ");
					if (mysqli_num_rows($req)>0){
						while ($row=mysqli_fetch_assoc($req)){
							echo "<option>".$row['idprod']." ".$row['nomprod']."</option>";
						}
					}
				?>
				</select></td></tr>
				<tr style="text-align:center"><td colspan=2><input type=submit></td></tr>
			</table>
		</form>
	</body>
</html>
