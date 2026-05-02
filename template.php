<?php
$dbuser = 'linnen25';
$dbpass = 'EAi0BHc5uD';
$host   = 'localhost';
$dbname = 'linnen25';

try {
    $dsn  = "pgsql:host=$host;dbname=$dbname";
    $conn = new PDO($dsn, $dbuser, $dbpass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
<nav>
	<a href="index.php">Home</a>
	<a href="about.php">About</a>
</nav>
END;
?>

