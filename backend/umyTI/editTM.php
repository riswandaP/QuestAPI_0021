<?php
	include_once "koneks.php";

	header('Content-Type: application/json');

	$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

	if ($id <= 0) {
		http_response_code(400);
		echo json_encode(['error' => 'Invalid ID']);
		exit;
	}

	$inputData = json_decode(file_get_contents('php://input'), true);

	if ($inputData === null) {
		http_response_code(400);
		echo json_encode(['error' => 'Invalid JSON data']);
		exit;
	}

	$nama   = $inputData['nama']   ?? '';
	$alamat = $inputData['alamat'] ?? '';
	$telpon = $inputData['telpon'] ?? '';

	if (empty($nama) || empty($alamat) || empty($telpon)) {
		http_response_code(400);
		echo json_encode(['error' => 'Data tidak boleh kosong']);
		exit;
	}

	$stmt = mysqli_prepare($conn, "UPDATE teman SET nama = ?, alamat = ?, telpon = ? WHERE id = ?");
	mysqli_stmt_bind_param($stmt, "sssi", $nama, $alamat, $telpon, $id);

	if (!mysqli_stmt_execute($stmt)) {
		http_response_code(500);
		echo json_encode(['error' => 'Data gagal di-update']);
	} elseif (mysqli_stmt_affected_rows($stmt) > 0) {
		echo json_encode(['message' => 'Data berhasil di-update']);
	} else {
		// affected_rows = 0: id tidak ada, atau data yang dikirim sama dengan data lama
		$cek = mysqli_prepare($conn, "SELECT id FROM teman WHERE id = ?");
		mysqli_stmt_bind_param($cek, "i", $id);
		mysqli_stmt_execute($cek);
		mysqli_stmt_store_result($cek);

		if (mysqli_stmt_num_rows($cek) > 0) {
			echo json_encode(['message' => 'Tidak ada perubahan data']);
		} else {
			http_response_code(404);
			echo json_encode(['error' => 'Data tidak ditemukan']);
		}
		mysqli_stmt_close($cek);
	}

	mysqli_stmt_close($stmt);
	mysqli_close($conn);
?>
