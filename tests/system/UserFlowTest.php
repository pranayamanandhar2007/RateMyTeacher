<?php
use PHPUnit\Framework\TestCase;

class UserFlowTest extends TestCase
{
    private static $conn;

    public static function setUpBeforeClass(): void
    {
        $servername = "localhost";
        $username = "root";
        $password = "Kripa-123";
        $db = "RateMyTeacher";

        self::$conn = mysqli_connect($servername, $username, $password, $db);
        self::$conn->set_charset('utf8mb4');
        self::assertNotFalse(self::$conn, 'Could not connect to DB');

        // Insert test student with required s_course and enrollment_year
        $email = 'testuser@kmcen.edu.np';
        $hash = password_hash('TestPass123', PASSWORD_DEFAULT);
        $stmt = self::$conn->prepare("INSERT INTO students (s_course, enrollment_year, s_email, password_hash) VALUES ('BCA', 2024, ?, ?) ON DUPLICATE KEY UPDATE s_email=VALUES(s_email)");
        $stmt->bind_param('ss', $email, $hash);
        $stmt->execute();
        $stmt->close();
    }

    public function testFullStudentToAdminFlow()
    {
        if (session_status() == PHP_SESSION_NONE) {
            @session_start();
        }

        // 1. Simulate student login data
        $email = 'testuser@kmcen.edu.np';
        $password = 'TestPass123';

        // 2. Fetch the student manually to simulate login success
        $stmt = self::$conn->prepare('SELECT s_id, s_email, password_hash FROM students WHERE s_email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $student = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        $this->assertNotFalse($student, 'Student should exist in database');
        $this->assertTrue(password_verify($password, $student['password_hash']), 'Password should be valid');

        // 3. Set session variables
        $_SESSION['s_id'] = (int) $student['s_id'];
        $_SESSION['s_email'] = $student['s_email'];
        
        $this->assertNotEmpty($_SESSION['s_id'], 'Student should be logged in via session');

        // 4. Directly insert a test rating into DB
        $stmt = self::$conn->prepare("INSERT INTO ratings (quality_rating, difficulty_rating, take_again, review, review_date, status, semester, s_id, t_id, subject_id) VALUES (5, 3, 'yes', 'Automated test review', CURDATE(), 'Pending', '1', ?, 1, 1)");
        $stmt->bind_param('i', $_SESSION['s_id']);
        $stmt->execute();
        $rating_id = self::$conn->insert_id;
        $stmt->close();

        $this->assertGreaterThan(0, $rating_id, 'Rating should be inserted successfully');

        // 5. Admin login simulation
        $_SESSION['admin_id'] = 1; 
        $this->assertNotEmpty($_SESSION['admin_id'], 'Admin session should be set');

        // 6. Admin approves rating
        $stmt = self::$conn->prepare("UPDATE ratings SET status='Approved', admin_id=? WHERE r_id=?");
        $stmt->bind_param('ii', $_SESSION['admin_id'], $rating_id);
        $stmt->execute();
        $stmt->close();

        // 7. Verify admin action
        $stmt = self::$conn->prepare("SELECT status FROM ratings WHERE r_id=?");
        $stmt->bind_param('i', $rating_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $updatedRow = $result->fetch_assoc();
        $stmt->close();
        
        $this->assertEquals('Approved', $updatedRow['status'], 'Rating status should be updated to Approved by admin');
    }

    public static function tearDownAfterClass(): void
    {
        $email = 'testuser@kmcen.edu.np';
        self::$conn->query("DELETE FROM ratings WHERE review='Automated test review'");
        $stmt = self::$conn->prepare("DELETE FROM students WHERE s_email=?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->close();
        mysqli_close(self::$conn);
    }
}
