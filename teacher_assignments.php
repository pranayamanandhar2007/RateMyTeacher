<?php
require 'config/dbconn.php';
$conn = mysqli_connect($servername, $username, $password, $db);

echo "BA subjects and their teachers:\n";
$result = $conn->query("SELECT ts.t_id, t.t_name, s.subject_id, s.subject_name, s.course, s.semester FROM teacher_subjects ts JOIN subjects s ON ts.subject_id = s.subject_id JOIN teachers t ON ts.t_id = t.t_id WHERE s.course = 'BA' ORDER BY t_id, subject_id");
while ($row = $result->fetch_assoc()) {
    echo "Teacher: " . $row['t_name'] . " (t_id=" . $row['t_id'] . ") teaches: " . $row['subject_name'] . " (" . $row['course'] . ", sem=" . $row['semester'] . ")\n";
}

echo "\n\nAll teachers and their subjects:\n";
$result2 = $conn->query("SELECT t.t_id, t.t_name, s.subject_id, s.subject_name, s.course, s.semester FROM teacher_subjects ts JOIN subjects s ON ts.subject_id = s.subject_id JOIN teachers t ON ts.t_id = t.t_id ORDER BY t_id, subject_id");
while ($row2 = $result2->fetch_assoc()) {
    echo "Teacher: " . $row2['t_name'] . " (t_id=" . $row2['t_id'] . ") teaches: " . $row2['subject_name'] . " (" . $row2['course'] . ", sem=" . $row2['semester'] . ")\n";
}

$conn->close();
?>