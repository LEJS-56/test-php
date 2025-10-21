<html>
	<?php 
		session_start();
		if ($_SESSION['connect']=="OK"){
			
		}else{
			echo "<center style='margin:60px;'>On ne triche pas ICI</center>";
			header ("refresh:1;index.php");
		}
	?>
<?php
	include "header.php"; 
	$req=mysqli_query($conn,"UPDATE `Categorie` SET `nomcat` = '".$_POST['nc']."' WHERE `Categorie`.`idcat` = ".$_POST['nn']."");
	if ($req){
		echo "Modification Terminée";
		header ("refresh:1;categorie.php");
	}
?>
