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
		<h1 style="text-align:center">Liste des Categories</h1>
		<form method=POST style="display:flex; justify-content: center; align-items:center;" action=modc.php>
			<table border=2 style="border-collapse:collapse; text-align:center">
				<tr><td style="padding:10px">nom de la categorie</td><td style="padding:10px">Action</td></tr>
				<?php
					$req=mysqli_query($conn,"SELECT * FROM `Categorie`");
					if (mysqli_num_rows($req)>0){
						while ($row=mysqli_fetch_assoc($req)){
							echo "<tr><td style=padding:10px><input name=nn value='".$row['idcat']."' type=text style=display:none ><input style=text-align:center name=nc type=text value='".$row['nomcat']."'></td><td style=padding:10px><button>Modifier</button></td></tr>";
						}
					}else{
						echo "<tr><td style='padding:10px' colspan=6>Aucune Categorie existante</td></tr>";
					}
				?>
				<tr><td style='padding:10px'><a href=addcc.php>Ajouter une categorie</a></td><td style='padding:10px'><a href=supc.php>Supprimer une categorie</a></td></tr>
			</table>
		</form>
	</body>
</html>
