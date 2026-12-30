<?php

	$servername = "localhost";
	$username = "root";
	$password = "";
	$dbname = "Indian_bank";

	mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

	try {
		$conn = mysqli_connect($servername, $username, $password, $dbname);
		mysqli_set_charset($conn, "utf8mb4");
	} catch (mysqli_sql_exception $error) {
		error_log($error->getMessage());
		die("Could not connect to the database. Check the settings in config.php.");
	}

?>
