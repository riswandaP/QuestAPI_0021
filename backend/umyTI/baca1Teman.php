<?php
	include_once "koneks.php";

	header('Content-Type: application/json');

	$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

	if ($id <= 0) {
		http_response_code(400);
		echo json_encode(['error' => 'Invalid ID']);
		exit;
	}

	$stmt = mysqli_prepare($conn, "SELECT id, nama, alamat, telpon FROM teman WHERE id = ?");
	mysqli_stmt_bind_param($stmt, "i", $id);
	mysqli_stmt_execute($stmt);
	$siswa = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

	if ($siswa) {
		echo json_encode($siswa);
	} else {
		http_response_code(404);
		echo json_encode(['error' => 'Data tidak ditemukan']);
	}

	mysqli_stmt_close($stmt);
	mysqli_close($conn);
?>
