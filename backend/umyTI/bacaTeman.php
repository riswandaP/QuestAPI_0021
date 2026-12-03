<?php
	include_once "koneks.php";

	header('Content-Type: application/json');

	$result = mysqli_query($conn, "SELECT * FROM teman ORDER BY nama");
	$json = array();

	while ($row = mysqli_fetch_assoc($result)) {
		$json[] = $row;
	}

	echo json_encode($json);

	mysqli_close($conn);
?>
