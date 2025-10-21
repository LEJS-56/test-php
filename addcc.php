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
		<h1 style="text-align:center">Ajouter une Categorie</h1>
		<form method=POST action=adcc.php>
			<table align=center>
				<tr><td>Nom de la categorie</td><td><input type=text name=nc></td></tr>
				<tr style=text-align:center><td colspan=2><input type=submit></td></tr>
			</table>
		</form>
	</body>
</html>
