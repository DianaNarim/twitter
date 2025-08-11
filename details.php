<?php  

		$id = $_GET['id']; 

		$connect = mysqli_connect("localhost", "root", "", "twitter");
		$query = "SELECT * FROM posts WHERE id = '$id'" ;


		$query_func = mysqli_query($connect, $query);
		

?>

	<!DOCTYPE html>
	<html>
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
		<title>
			
		</title>
	</head>
	<body>


		<div class="col-12 d-flex" style="">
			<div class="col-3" class="border rounded-3 p-5" style="background-color: white;"></div>
			<div class="col-6 border rounded-3" style="background-color: white; border-radius: 5px;">

				<div class="col-12  border-top border-bottom d-flex" style="padding: 20px;">

					<h4 class="fs-6" style="color: gray;"> автор: <?php
				 	$stroka = mysqli_fetch_assoc($query_func); 
				 	echo $stroka['author'];
				 ?></h4>

				 <a href="index.php" style="margin-left: 500px; text-decoration: none;"> вернуться > </a>

				</div>
				<div class="col-12 border-top border-bottom" style=";">
					
					<h4 class="text-center fs-1"><?php
				 	echo $stroka['text'];
					 ?></h4>



				</div>
				<div class="col-12 border rounded-3 p-3">
					<h6 class="fw-light "> <?php echo $stroka['txt'];?></h6>
				</div>
				<div class="col-12 p-5 border rounded-3">

					<img src="<?php echo $stroka['img'] ?>" class="w-75 rounded mx-auto d-block">

				</div>

				
 				

			


			</div>
			<div class="col-3" class="border rounded-3 p-5" style="background-color: white;"></div>
			

		</div>

	 	

	</body>
	</html>