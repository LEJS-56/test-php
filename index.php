<html>
	<head>
		<?php session_start(); ?>
		<title></title>
	</head>
	<body style="justify-content:center; display:flex; align-items:center; margin: 40px; padding:50px;">
		<center >
			<form method=POST >
				<h1>Veuillez entrer le mot de passe administrateur</h1>
				<input style="margin:50px; border-radius: 50px 0;" type=password name=pw><br>
				<input style="margin:50px;border-radius: 50px 0;" type=submit name=sub><br>
			</form>
			<?php 
			if ($_POST['sub']){
				if ($_POST['pw']=="8080"){
					$_SESSION['connect']="OK";
					header("refresh:1;stock.php");
				}else{
					echo "Mauvais mot de passe";
				}
			}
		?>
		</center>
	</body>
</html>
