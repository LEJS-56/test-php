	<?php
		include "header.php";
		$req6=mysqli_query($conn,"DELETE FROM `Categorie` WHERE `Categorie`.`idcat` = ".$_POST['cat'][0]."");
		if ($req6){
			echo "<h1>Suppression terminée</h1>";
			header("refresh:1;supx.php");
		}
	?>
