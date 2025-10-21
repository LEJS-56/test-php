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
		<form style="margin: 50px; text-align:center;">
			<h1>Liste des produits en stock</h1>
			<?php
				$req=mysqli_query($conn,"SELECT * FROM `Produit`");
				if (mysqli_num_rows($req)>0){
					while($row=mysqli_fetch_assoc($req)){
						echo"<div style='display:inline-block;width: 20%; margin: 40px;'>
					<div style=height:25%><img style=height:100% src=img/".$row['img']."></div>
					<p>Nom produit: ".$row['nomprod']."</p>
					<p>Prix: ".$row['prix']." FCFA</p>
					<p>".$row['stock']." Articles en Stock</p>
				</div>";
					}
				}else{
					echo "<h1>Aucun produit Disponible</h1>";
				}
			?>
				
		</form>
	</body>
</html>
