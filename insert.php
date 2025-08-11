<?php  

		$author = $_GET['author'];
		$text = $_GET['text'];
		$txt = $_GET['txt'];
		$img = $_GET['img'];

		$connect = mysqli_connect("localhost", "root", "", "twitter");
		$query = "INSERT INTO posts(author, text, img, txt) VALUES ('$author', '$text', '$img', '$txt')";

		$insert = mysqli_query($connect, $query);

		header("Location:index.php")

?>