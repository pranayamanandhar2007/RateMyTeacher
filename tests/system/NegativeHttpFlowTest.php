<?php
use PHPUnit\Framework\TestCase;

/**
 * Negative-path coverage over real HTTP against the dev server
 * (php -S localhost:8000). Skipped automatically when the server is
 * not reachable, so the suite still passes without it.
 *
 * Covers: failed student login (wrong password, non-KMC email),
 * unauthenticated rating submission, and a profane review being
 * auto-reported (stored Pending + Open rating_reports row).
 */
class NegativeHttpFlowTest extends TestCase
{
    private const BASE = 'http://localhost:8000';
    private const EMAIL = 'httpneg@kmcen.edu.np';
    private const PASSWORD = 'CorrectPass123';

    private static $conn;
    private static $studentId;
    private static $serverUp = false;

    public static function setUpBeforeClass(): void
    {
        $context = stream_context_create(['http' => ['timeout' => 3, 'ignore_errors' => true]]);
        self::$serverUp = @file_get_contents(self::BASE . '/pages/login.php', false, $context) !== false;

        self::$conn = mysqli_connect('localhost', 'root', 'Kripa-123', 'RateMyTeacher');
        self::assertNotFalse(self::$conn, 'Could not connect to DB');
        self::$conn->set_charset('utf8mb4');

        $hash = password_hash(self::PASSWORD, PASSWORD_DEFAULT);
        $stmt = self::$conn->prepare("INSERT INTO students (s_course, enrollment_year, s_email, password_hash) VALUES ('BCA', 2024, ?, ?) ON DUPLICATE KEY UPDATE s_email=VALUES(s_email)");
        $email = self::EMAIL; $stmt->bind_param('ss', $email, $hash);
        $stmt->execute();
        $stmt->close();

        $stmt = self::$conn->prepare('SELECT s_id FROM students WHERE s_email = ? LIMIT 1');
        $email = self::EMAIL; $stmt->bind_param('s', $email);
        $stmt->execute();
        self::$studentId = (int) $stmt->get_result()->fetch_assoc()['s_id'];
        $stmt->close();
    }

    public static function tearDownAfterClass(): void
    {
        $stmt = self::$conn->prepare('DELETE rr FROM rating_reports rr INNER JOIN ratings r ON rr.r_id = r.r_id WHERE r.s_id = ?');
        $stmt->bind_param('i', self::$studentId);
        $stmt->execute();
        $stmt->close();

        $stmt = self::$conn->prepare('DELETE FROM ratings WHERE s_id = ?');
        $stmt->bind_param('i', self::$studentId);
        $stmt->execute();
        $stmt->close();

        $stmt = self::$conn->prepare('DELETE FROM students WHERE s_email = ?');
        $email = self::EMAIL; $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->close();

        mysqli_close(self::$conn);
    }

    protected function setUp(): void
    {
        if (!self::$serverUp) {
            $this->markTestSkipped('Dev server not reachable at ' . self::BASE);
        }
    }

    /**
     * @return array{status:int, headers:array<int,string>, body:string}
     */
    private function http(string $method, string $path, array $post = [], ?string $sessionCookie = null): array
    {
        $headers = [];
        if ($sessionCookie !== null) {
            $headers[] = 'Cookie: PHPSESSID=' . $sessionCookie;
        }
        if ($method === 'POST') {
            $headers[] = 'Content-Type: application/x-www-form-urlencoded';
        }

        $context = stream_context_create(['http' => [
            'method' => $method,
            'header' => implode("\r\n", $headers),
            'content' => $method === 'POST' ? http_build_query($post) : '',
            'ignore_errors' => true,
            'follow_location' => 0,
            'timeout' => 10,
        ]]);

        $body = @file_get_contents(self::BASE . $path, false, $context);
        $responseHeaders = $http_response_header ?? [];
        $status = 0;
        if (isset($responseHeaders[0]) && preg_match('/\s(\d{3})\s/', $responseHeaders[0], $m)) {
            $status = (int) $m[1];
        }

        return ['status' => $status, 'headers' => $responseHeaders, 'body' => $body === false ? '' : $body];
    }

    private function sessionCookieFrom(array $response): ?string
    {
        foreach ($response['headers'] as $line) {
            if (preg_match('/PHPSESSID=([^;]+)/', $line, $m)) {
                return $m[1];
            }
        }
        return null;
    }

    private function headerValue(array $response, string $name): ?string
    {
        foreach ($response['headers'] as $line) {
            if (stripos($line, $name . ':') === 0) {
                return trim(substr($line, strlen($name) + 1));
            }
        }
        return null;
    }

    // --- Failed login -----------------------------------------------------

    public function testFailedLoginWrongPasswordShowsErrorAndDoesNotRedirect(): void
    {
        $response = $this->http('POST', '/pages/login.php', [
            's_email' => self::EMAIL,
            'password' => 'WrongPass999',
        ]);

        $this->assertSame(200, $response['status']);
        $this->assertStringContainsString('Use your KMC email (@kmcen.edu.np) and correct password.', $response['body']);
        $location = $this->headerValue($response, 'Location');
        $this->assertTrue($location === null || !str_contains($location, 'search.php'), 'Failed login must not redirect into the app');
    }

    public function testFailedLoginNonKmcenEmailShowsError(): void
    {
        $response = $this->http('POST', '/pages/login.php', [
            's_email' => 'someone@gmail.com',
            'password' => self::PASSWORD,
        ]);

        $this->assertSame(200, $response['status']);
        $this->assertStringContainsString('Use your KMC email (@kmcen.edu.np) and correct password.', $response['body']);
    }

    // --- Review submission failures / auto-report -------------------------

    public function testUnauthenticatedRatingSubmissionCreatesNoRating(): void
    {
        $before = (int) self::$conn->query('SELECT COUNT(*) AS c FROM ratings')->fetch_assoc()['c'];

        $response = $this->http('POST', '/pages/rating.php?t_id=1', [
            'quality_rating' => '5',
            'difficulty_rating' => '3',
            'subject_id' => '1',
            'take_again' => 'yes',
            'review' => 'Unauthenticated negative flow probe review text',
        ]);

        $after = (int) self::$conn->query('SELECT COUNT(*) AS c FROM ratings')->fetch_assoc()['c'];

        $this->assertStringContainsString('href="login.php">sign in</a>', $response['body']);
        $this->assertSame($before, $after, 'Signed-out submission must not store a rating');
    }

    public function testAutoReportedReviewIsPendingWithOpenReport(): void
    {
        $login = $this->http('POST', '/pages/login.php', [
            's_email' => self::EMAIL,
            'password' => self::PASSWORD,
        ]);
        $cookie = $this->sessionCookieFrom($login);
        $this->assertNotNull($cookie, 'Successful login must set a session cookie');
        $this->assertStringContainsString('search.php', (string) $this->headerValue($login, 'Location'));

        $review = 'Negative http flow marker idiot';
        $submit = $this->http('POST', '/pages/rating.php?t_id=1', [
            'quality_rating' => '5',
            'difficulty_rating' => '3',
            'subject_id' => '1',
            'take_again' => 'yes',
            'review' => $review,
        ], $cookie);

        $this->assertStringContainsString('teacher-profile.php?t_id=1', (string) $this->headerValue($submit, 'Location'));

        $stmt = self::$conn->prepare('SELECT r_id, status FROM ratings WHERE s_id = ? AND review = ? ORDER BY r_id DESC LIMIT 1');
        $stmt->bind_param('is', self::$studentId, $review);
        $stmt->execute();
        $rating = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        $this->assertNotNull($rating, 'Flagged review should still be stored');
        $this->assertSame('Pending', $rating['status'], 'Auto-reported review must wait for moderation');

        $stmt = self::$conn->prepare('SELECT reason, status FROM rating_reports WHERE r_id = ? ORDER BY report_id DESC LIMIT 1');
        $stmt->bind_param('i', $rating['r_id']);
        $stmt->execute();
        $report = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        $this->assertNotNull($report, 'Auto-reported review must create a rating_reports row');
        $this->assertSame('Contains restricted or inappropriate language.', $report['reason']);
        $this->assertSame('Open', $report['status']);
    }
}
