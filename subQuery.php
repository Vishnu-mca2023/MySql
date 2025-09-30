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
$conn->query("DROP TABLE IF EXISTS marks");
$conn->query("DROP TABLE IF EXISTS students");
$conn->query("
    CREATE TABLE students (
        student_id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50) NOT NULL
    )
");
$conn->query("
    CREATE TABLE marks (
        mark_id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT,
        subject VARCHAR(30) NOT NULL,
        mark INT NOT NULL,
        FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
    )
");


$conn->query("CREATE INDEX idx_student_name ON students(name)");
$conn->query("CREATE INDEX idx_subject ON marks(subject)");
$conn->query("
    INSERT INTO students (name) VALUES 
    ('Vishnu'), ('Abi'), ('Ram'), ('Genash'), ('Kavi')
");
$conn->query("
    INSERT INTO marks (student_id, subject, mark) VALUES
    (1, 'Math', 90),
    (1, 'Science', 85),
    (2, 'Math', 75),
    (3, 'Science', 80)
");


$result1 = $conn->query("SELECT * FROM students");
echo "<h3>Students Table</h3>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>student_id</th><th>name</th></tr>";
while ($row = $result1->fetch_assoc()) {
    echo "<tr><td>".$row['student_id']."</td><td>".$row['name']."</td></tr>";
}
echo "</table><br>";


$result2 = $conn->query("SELECT * FROM marks");
echo "<h3>Marks Table</h3>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>mark_id</th><th>student_id</th><th>subject</th><th>mark</th></tr>";
while ($row = $result2->fetch_assoc()) {
    echo "<tr><td>".$row['mark_id']."</td><td>".$row['student_id']."</td><td>".$row['subject']."</td><td>".$row['mark']."</td></tr>";
}
echo "</table><br>";


$result3 = $conn->query("
    SELECT * FROM marks
    WHERE student_id = (
        SELECT student_id FROM students WHERE name = 'Vishnu'
    )
");

echo "<h3>Marks of Vishnu (Using Subquery)</h3>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>mark_id</th><th>student_id</th><th>subject</th><th>mark</th></tr>";
while ($row = $result3->fetch_assoc()) {
    echo "<tr><td>".$row['mark_id']."</td><td>".$row['student_id']."</td><td>".$row['subject']."</td><td>".$row['mark']."</td></tr>";
}
echo "</table><br>";



$result4 = $conn->query("
    SELECT * FROM students
    WHERE name LIKE '%ish%'
");

echo "<h3>Students 'ish' in Name (Using LIKE)</h3>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>student_id</th><th>name</th></tr>";
while ($row = $result4->fetch_assoc()) {
    echo "<tr><td>".$row['student_id']."</td><td>".$row['name']."</td></tr>";
}
echo "</table>";

$conn->close();

?>
