<?php
	include "header.php";
	$req=mysqli_query($conn,"INSERT INTO `Categorie` (`idcat`, `nomcat`) VALUES (NULL, '".$_POST['nc']."')");
	if ($req){
		echo "INSERTION REUSSI";
		header ("refresh:1;addcc.php");
	}
?>
