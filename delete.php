<?php  

		$id = $_GET['id'];

		$connect = mysqli_connect("localhost", "root", "", "twitter");
		$query = "DELETE FROM posts WHERE id = '$id'";

		$delete = mysqli_query($connect, $query);

		header("Location: index.php")
	

?>