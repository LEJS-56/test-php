<?php
	include "header.php";
	$req=mysqli_query($conn,"INSERT INTO `Fournisseur` (`idfour`, `nomfour`, `adressefour`) VALUES (NULL, '".$_POST['nf']."', '".$_POST['af']."')");
	if ($req){
		echo "INSERTION REUSSI";
		header ("refresh:1;addf.php");
	}
?>
