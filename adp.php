<!--

-->
<?php
	include "header.php";
	$req=mysqli_query($conn,"INSERT INTO `Produit` (`idprod`, `nomprod`, `dateliv`, `prix`, `idfour`, `stock`, `img`) VALUES (NULL, '".$_POST['np']."', '".$_POST['dl']."', '".$_POST['pv']."', '".$_POST['nf'][0]."', '".$_POST['qs']."', '".$_POST['img']."')");
	if ($req){
		echo "INSERTION REUSSI";
		header ("refresh:1;addp.php");
	}
?>
