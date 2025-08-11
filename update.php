<?php  

		$id = $_GET['id'];
		$author = $_GET['author'];
		$text = $_GET['text'];
		$txt = $_GET['txt'];
		$img = $_GET['img'];

		$connect = mysqli_connect("localhost", "root", "", "twitter");
		$query = "UPDATE  posts SET author = '$author', text = '$text', img = '$img', txt = '$txt' WHERE id = '$id'";

		$update = mysqli_query($connect, $query);

		header("Location: index.php")
	

?>