<?php
require "connect.php";

if (isset($_POST['add'])) {

    $petName = $_POST['petName'];
    $species = $_POST['species'];

    $sql = "INSERT INTO students (petName, species)
            VALUES (:name, :species)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':petName' => $petName,
        ':species' => $species,
    ]);

    header("Location: index.php");
    exit();
}

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<h1>Pet Management System</h1>
	<form action="index.php" method= "POST">
		<label>petName</label>
		<input type="text" name="text">

		<label>species</label>
		<select name="species">
			<option value="Dog">Dog</option>
			<option value="Cat">Cat</option>
			<option value="Chicken">Chicken</option>
		</select>
		<button type="submit">Submit</button>
	</form>

</body>
</html>