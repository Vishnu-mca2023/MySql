<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "my_database";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection Error: " . $conn->connect_error);
}
echo "Connected Successfully<br>";

// Average Marks
$sql_avg = $conn->query("SELECT AVG(mark) AS average_marks FROM marks");
$row = $sql_avg->fetch_assoc();
echo "<h3>Average Marks</h3>";
echo $row['average_marks'] . "<br>";

// Total Marks (SUM)
$sql_sum = $conn->query("SELECT SUM(mark) AS total_marks FROM marks");
$row = $sql_sum->fetch_assoc();
echo "<h3>Total Marks</h3>";
echo $row['total_marks'] . "<br>";

// Maximum Marks
$sql_max = $conn->query("SELECT MAX(mark) AS max_marks FROM marks");
$row = $sql_max->fetch_assoc();
echo "<h3>Maximum Marks</h3>";
echo $row['max_marks'] . "<br>";

// Minimum Marks
$sql_min = $conn->query("SELECT MIN(mark) AS min_marks FROM marks");
$row = $sql_min->fetch_assoc();
echo "<h3>Minimum Marks</h3>";
echo $row['min_marks'] . "<br>";

// Count of Marks
$sql_count = $conn->query("SELECT COUNT(*) AS total_entries FROM marks");
$row = $sql_count->fetch_assoc();
echo "<h3>Total Number of Marks Entries</h3>";
echo $row['total_entries'] . "<br>";

$conn->close();

?>
