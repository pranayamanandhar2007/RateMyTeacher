<?php
use PHPUnit\Framework\TestCase;

class DatabaseConnectionSystemTest extends TestCase
{
    public function testDatabaseConnectionWorks()
    {
        $servername = "localhost";
        $username = "root";
        $password = "Kripa-123";
        $db = "RateMyTeacher";

        $conn = mysqli_connect($servername, $username, $password, $db);
        $this->assertNotNull($conn, "Database connection should be established");
        $this->assertEquals(0, mysqli_connect_errno(), "Connection should have no errors");

        // Test that we can query the database
        $result = $conn->query("SELECT COUNT(*) as total FROM ratings");
        $this->assertNotFalse($result, "Should be able to execute query");

        mysqli_close($conn);
    }
}