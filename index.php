<?php  

	$connect = mysqli_connect("localhost", "root", "", "twitter");

	if ($connect == true) {
		
	};



	$txt = "SELECT * FROM posts";

	$query = mysqli_query($connect, $txt);

	$rows = mysqli_num_rows($query);


?>




<!DOCTYPE html>
<html>
<head>
	<title>Главная</title>
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta charset="utf-8">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-F3w7mX95PdgyTmZZMECAngseQB83DfGTowi0iMjiWaeVhAn4FJkqJByhZMI3AhiU" crossorigin="anonymous">
</head>
<body class="">
 	<?php  
 	$tweet1 = [
 		"avatars" => "1.jpg",
 		
 	]

 	?>												
	<div class="main mt-3">
		<div class="container">
			<div class="row">

				<!-- левая колонка --> 

				<div class="col-3">
					<div class="mt-3">
						<h4 class="fw-normal">Главная</h4>
					</div>
					<div class="mt-4">
						<h4 class="fw-normal">Обзор</h4>
					</div>
					<div class="mt-4">
						<h4 class="fw-normal">Уведомления</h4>
					</div>
					<div class="mt-4">
						<h4 class="fw-normal">Сообщения</h4>
					</div>
					<div class="mt-4">
						<h4 class="fw-normal">Закладки</h4>
					</div>
					<div class="mt-4">
						<h4 class="fw-normal">Списки</h4>
					</div>
					<div class="mt-4">
						<h4 class="fw-normal">Профиль</h4>
					</div>
					<div class="mt-4">
						<button class="rounded-pill btn btn-primary w-75 py-2">Твитнуть</button>
					</div>
					
				</div>

				<!-- Средняя колонка -->

				<div class="col-6  border rounded-2">

					<!--Добавить твит форма-->

					<div class="pt-2 bg-white">

						<div class="row py-3 border-bottom rounded-2">


							<div class="col-1">
								<img src="<?php echo $tweet1['avatars']; ?>" class="rounded-circle w-100">
							</div>



							<div class="col ">	
									<form action="insert.php" method="GET"> 
										<input name="author" type="text" class="form-control " placeholder="Автор">
										<textarea  name="text" class="form-control mt-2" placeholder="заголовок к тексту"></textarea>
										<textarea  name="txt" class="form-control mt-2" placeholder="текст"></textarea>
										<input name="img" type="file" class="form-control mt-2" placeholder="картинка">

										<button  name="sumbit" type="submit" class="btn btn-primary mt-2">Твитнуть</button>

									</form>																		
							</div>


						</div>											
					</div>


				

					<!--Вывод постов тут-->

					

					
							
								
								<?php  
									for ($i=0; $i < $rows; $i++) { 
										$stroka = mysqli_fetch_assoc($query); 
									
								?>		

								<div  class="col-12 border p-3 rounded-3 row" style="width: 660px;">
									<h6>
								  		<?php
								  			echo $stroka['author'];
								  		?>
								  	</h6>

								  	<a href="details.php?id=<?php echo $stroka['id'];?> " class="fw-normal"    style="text-decoration: none;">
								  		<?php
								  			echo $stroka['text'];
								  		?>

									</a>
									<div><img src="<?php echo $stroka['img']?>" class="w-25 rounded mt-2"></div>
									
								


									<form action="delete.php" method="GET">
										<input type="hidden" name="id" value="<?php echo $stroka['id']?>">
										<button class="btn-sm btn-danger" style=" width: 100px; border: none; margin-top: 10px;">delete</button>
									</form>


									


										<button class="update btn-sm" style="background-color: lightgray; width: 100px; border: none; margin-top: 5px; margin-left: 11px;"> изменить</button>

										<form action="update.php" method="GET" class="upd" style="display: none;">

											

											<input type="hidden" name="id" value="<?php echo $stroka['id']?>" class ="id_update" >
											
											<input type="text" name="author" value="<?php echo $stroka['author']?>" class ="author_update">
											<input type="text" name="text" value="<?php echo $stroka['text']?>" class ="text_update" >
											<input type="text" name="txt" value="<?php echo $stroka['txt']?>" class ="txt" >
											<input type="file" name="img" value="<?php echo $stroka['img']?>" class ="img_update">

											<button class="btn-sm" style="background-color: lightgray; width: 100px; border: none; margin-top: 5px; "> Подтвердить</button>
										
										</form>

								</div>		
								  	
								  	<?php } ?>
		  									 											
					</div>
								
				

				<!--Правая колонка-->

				<div class="col-3">
					Lorem ipsum dolor sit, amet consectetur adipisicing elit. Assumenda magnam ut quos veritatis laborum beatae earum. Facere atque voluptatum ad repudiandae nesciunt! Temporibus inventore repudiandae facilis nulla, cum omnis voluptate.
				</div>
			</div>
		</div>
	</div>

								<script type="text/javascript">

										let btn = document.querySelectorAll(".update") 
										let upd = document.querySelectorAll(".upd") 

										for ( i = 0; i < btn.length; i++) {

											btn[i].onclick = function() {

												for ( i = 0; i < upd.length; i++) { 


												upd[i].style.display = "block"

											 	
											 	btn[i].style.display = "none" 

												}
											}			
										}										
										
										


										 
								</script>
</body>
</html>
