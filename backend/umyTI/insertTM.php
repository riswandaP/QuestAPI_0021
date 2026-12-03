<?php
	include_once "koneks.php";

	header('Access-Control-Allow-Origin: *');
	header('Content-Type: application/json');

	$json = file_get_contents('php://input');
	$data = json_decode($json, true);

	$nama   = $data['nama']   ?? '';
	$alamat = $data['alamat'] ?? '';
	$telpon = $data['telpon'] ?? '';

	if (empty($nama) || empty($alamat) || empty($telpon)) {
		http_response_code(400);
		echo json_encode(['error' => 'Data tidak boleh kosong']);
		exit;
	}

	// Prepared statement: mencegah SQL injection
	$stmt = mysqli_prepare($conn, "INSERT INTO teman (nama, alamat, telpon) VALUES (?, ?, ?)");
	mysqli_stmt_bind_param($stmt, "sss", $nama, $alamat, $telpon);
	mysqli_stmt_execute($stmt);

	if (mysqli_stmt_affected_rows($stmt) > 0) {
		echo json_encode(['message' => 'Data berhasil ditambahkan']);
	} else {
		http_response_code(500);
		echo json_encode(['error' => 'Data gagal ditambahkan']);
	}

	mysqli_stmt_close($stmt);
	mysqli_close($conn);
?>
