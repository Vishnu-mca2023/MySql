<?php
$servername = "localhost"; 
$username = "root";
$password = "";
$dbname = "my_database";

// Connect to MySQL
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully<br>";

// ------------------ Drop tables if exist (optional) ------------------ //
$conn->query("DROP TABLE IF EXISTS marks");
$conn->query("DROP TABLE IF EXISTS students");

// ------------------ Create Tables ------------------ //
$sql1 = "CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL
)";
$conn->query($sql1);

$sql2 = "CREATE TABLE marks (
    mark_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    subject VARCHAR(50),
    mark INT,
    FOREIGN KEY (student_id) REFERENCES students(student_id)
)";
$conn->query($sql2);

// ------------------ Insert Sample Data ------------------ //
// Students
$conn->query("INSERT INTO students (name) VALUES ('Vishnu')");
$conn->query("INSERT INTO students (name) VALUES ('Abi')");

// Marks
$conn->query("INSERT INTO marks (student_id, subject, mark) VALUES (1, 'Math', 90)");
$conn->query("INSERT INTO marks (student_id, subject, mark) VALUES (1, 'Science', 85)");
$conn->query("INSERT INTO marks (student_id, subject, mark) VALUES (2, 'Math', 75)");

// ------------------ Display Students Table ------------------ //
$result1 = $conn->query("SELECT * FROM students");
echo "<h3>Students Table:</h3>";
if ($result1->num_rows > 0) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Name</th></tr>";
    while($row = $result1->fetch_assoc()) {
        echo "<tr><td>".$row['student_id']."</td><td>".$row['name']."</td></tr>";
    }
    echo "</table>";
} else {
    echo "No students found<br>";
}

// ------------------ Display Marks Table ------------------ //
$result2 = $conn->query("SELECT * FROM marks");
echo "<h3>Marks Table:</h3>";
if ($result2->num_rows > 0) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Student ID</th><th>Subject</th><th>Mark</th></tr>";
    while($row = $result2->fetch_assoc()) {
        echo "<tr><td>".$row['mark_id']."</td><td>".$row['student_id']."</td><td>".$row['subject']."</td><td>".$row['mark']."</td></tr>";
    }
    echo "</table>";
} else {
    echo "No marks found<br>";
}

// ------------------ INNER JOIN Students + Marks ------------------ //
$sql_join = "SELECT students.name, marks.subject, marks.mark
             FROM students 
             INNER JOIN marks ON students.student_id = marks.student_id";

$result3 = $conn->query($sql_join);

echo "<h3>INNER JOIN Result (Student with Marks):</h3>";
if ($result3->num_rows > 0) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Student Name</th><th>Subject</th><th>Mark</th></tr>";
    while($row = $result3->fetch_assoc()) {
        echo "<tr><td>".$row['name']."</td><td>".$row['subject']."</td><td>".$row['mark']."</td></tr>";
    }
    echo "</table>";
} else {
    echo "No joined records found<br>";
}

$conn->close();
?>
