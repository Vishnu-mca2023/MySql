<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "my_database";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) 
    {
    die("Connection Error: " . $conn->connect_error);
}
echo "Connected Successfully<br>";


$conn->query("DROP TABLE IF EXISTS marks");
$conn->query("DROP TABLE IF EXISTS students");

$sql = "CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL
)";
$conn->query($sql);


$sql2 = "CREATE TABLE marks (
    mark_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    subject VARCHAR(30) NOT NULL,
    mark INT NOT NULL,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE  
)";
$conn->query($sql2);


$conn->query("INSERT INTO students (name) VALUES ('Vishnu')");
$conn->query("INSERT INTO students (name) VALUES ('Abi')");
$conn->query("INSERT INTO students (name) VALUES ('Ram')");
$conn->query("INSERT INTO students (name) VALUES ('Genash')");
$conn->query("INSERT INTO students (name) VALUES ('Kavi')");


$conn->query("INSERT INTO marks (student_id, subject, mark) VALUES (1, 'Math', 90)");
$conn->query("INSERT INTO marks (student_id, subject, mark) VALUES (1, 'Science', 85)");
$conn->query("INSERT INTO marks (student_id, subject, mark) VALUES (2, 'Math', 75)");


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
echo "</table>";

//Sub Query

$result = $conn->query("
    SELECT * FROM marks 
    WHERE student_id = (
        SELECT student_id FROM students WHERE name = 'Vishnu'
    )
");


echo "<h3>Marks of Vishnu</h3>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>mark_id</th><th>student_id</th><th>subject</th><th>mark</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr><td>".$row['mark_id']."</td><td>".$row['student_id']."</td><td>".$row['subject']."</td><td>".$row['mark']."</td></tr>";
}

echo "</table>";


// Avg()


$sql3 = $conn->query("SELECT AVG(mark) AS average_marks FROM marks");

$row = $sql3->fetch_assoc(); 

echo "<h3>Average Marks of All Students</h3>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Average Marks</th></tr>";
echo "<tr><td>".$row['average_marks']."</td></tr>";
echo "</table>";

//Inner join

$sql4 = $conn->query("
    SELECT students.name, marks.subject, marks.mark
    FROM students
    INNER JOIN marks ON students.student_id = marks.student_id
");


echo "<h3>Marks of Students</h3>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Student Name</th><th>Subject</th><th>Marks</th></tr>";

while ($row = $sql4->fetch_assoc()) {
    echo "<tr><td>".$row['name']."</td><td>".$row['subject']."</td><td>".$row['mark']."</td></tr>";
}

echo "</table>";


//Like()

$sql5 = $conn->query("
    SELECT * FROM students
    WHERE name LIKE '%ish%'
");

echo "<h3>Marks of Students with 'ish' in Name</h3>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Name</th><th>Subject</th><th>Mark</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr><td>".$row['name']."</td><td>".$row['subject']."</td><td>".$row['mark']."</td></tr>";
}

echo "</table>";



$conn->close();

?>
