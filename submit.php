<!DOCTYPE html>
<html lang="en">
<head>
	<title>Form Submission</title>
	<link rel="stylesheet" type="text/css" href="form_proc.css" />
</head>
<body>
<?php
	// Connect to MySQL database
	$db = mysqli_connect(
		getenv('DB_HOST')     ?: 'studentdb-maria.gl.umbc.edu',
		getenv('DB_USER')     ?: '',
		getenv('DB_PASSWORD') ?: '',
		getenv('DB_NAME')     ?: ''
	);

	if (mysqli_connect_errno()) {
		exit("Error - could not connect to MySQL");
	}

	// Check if name, email, and campusid are submitted
	if (isset($_POST['name']) && isset($_POST['email']) && isset($_POST['campusid']) &&
	    !empty($_POST['name']) && !empty($_POST['email']) && !empty($_POST['campusid'])) {

		$name = $_POST['name'];
		$email = $_POST['email'];
		$campusID = $_POST['campusid'];
		$grade = $_POST['grade'];
		$comment = $_POST['comment'];
		$article = $_POST['article'];

		// Sanitize input
		$name = mysqli_real_escape_string($db, $name);
		$email = mysqli_real_escape_string($db, $email);
		$campusID = mysqli_real_escape_string($db, $campusID);
		$grade = mysqli_real_escape_string($db, $grade);
		$comment = mysqli_real_escape_string($db, $comment);
		$article = mysqli_real_escape_string($db, $article);

		if (!empty($article)) {
			$query = "INSERT INTO articleSubmission (name, email, campus_id, grade, article) 
					  VALUES ('$name', '$email', '$campusID', '$grade', '$article')";
		} else {
			$query = "INSERT INTO contactForm (name, email, campus_id, grade, comment) 
					  VALUES ('$name', '$email', '$campusID', '$grade', '$comment')";
		}

		if (mysqli_query($db, $query)) {
			echo "<div style='font-family:Times New Roman; font-size:20pt; color:black; text-align:center; margin-top:100px;'>Thank you for contacting us!</div>";
		} else {
			echo "<p>Error - query could not be executed</p>";
			echo "<p>" . mysqli_error($db) . "</p>";
		}
	} else {
		echo "<p>You must enter name, email, and campus ID. Go back and complete the form!</p>";
	}
?>
</body>
</html>


