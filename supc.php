<html>
	<?php 
		session_start();
		if ($_SESSION['connect']=="OK"){
			
		}else{
			echo "<center style='margin:60px;'>On ne triche pas ICI</center>";
			header ("refresh:1;index.php");
		}
	?>
	<head><title></title></head>
	<body>
		<?php include "header.php"; ?>
		<form method=POST action=sup.php style=margin:60px>
			<h1>Supression de Categorie</h1>
			<select name=cat>
				<?php
					$req=mysqli_query($conn,"SELECT * FROM `Categorie`");
					if (mysqli_num_rows($req)>0){
						while ($row=mysqli_fetch_assoc($req)){
							echo "<option>".$row['idcat']." ".$row['nomcat']."</option>";
						}
					}
				?>
			</select>
			<button name="sup">Supprimer</button>
		</form>
	</body>
</html>

