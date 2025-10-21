<?php
	include "header.php";
	$req2=mysqli_query($conn,"SELECT idprod,stock FROM Produit");
	while ($row=mysqli_fetch_assoc($req2)){
		if ($row['stock']>$_POST['qte']){
			$req3=mysqli_query($conn,"UPDATE `Produit` SET `stock` = '".$row['stock']-$_POST['qte']."' WHERE `Produit`.`idprod` = ".$row['idprod']."");	
			if ($req3){
					$req=mysqli_query($conn,"INSERT INTO `Commande` (`idcom`, `libelle`, `datecom`, `qte`, `idprod`) VALUES (NULL, '".$_POST['l']."', '".$_POST['dc']."', '".$_POST['qte']."', '".$_POST["nc"][0]."')");
				if ($req){
					echo "INSERTION REUSSI";
					header ("refresh:1;addc.php");
				}
			}
		}else{
			echo "<h1>La quantité de ".$_POST['nc']." est inssufisante dans les stocks</h1>";
		}
	}
	
?>
