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
		<h1 style="text-align:center">Ajouter un fournisseur</h1>
		<form method=POST action=adf.php>
			<table align=center style="text-align:center">
				<tr><td>Nom du fournisseur</td><td><input type=text name=nf required></td></tr>
				<tr><td>Addresse du fournisseur</td><td><input type=text name=af required></td></tr>
				<tr><td colspan=2><input type=submit></td></tr>
			</table>
		</form>
	</body>
</html>
