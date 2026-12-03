<?php
	include_once "koneks.php";

	header('Content-Type: application/json');

	$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

	if ($id <= 0) {
		http_response_code(400);
		echo json_encode(['error' => 'Invalid ID']);
		exit;
	}

	$stmt = mysqli_prepare($conn, "DELETE FROM teman WHERE id = ?");
	mysqli_stmt_bind_param($stmt, "i", $id);
	mysqli_stmt_execute($stmt);

	if (mysqli_stmt_affected_rows($stmt) > 0) {
		echo json_encode(['message' => 'Data berhasil dihapus']);
	} else {
		http_response_code(404);
		echo json_encode(['message' => 'Data tidak ditemukan']);
	}

	mysqli_stmt_close($stmt);
	mysqli_close($conn);
?>
