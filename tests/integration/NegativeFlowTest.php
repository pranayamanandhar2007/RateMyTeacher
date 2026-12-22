<?php
use PHPUnit\Framework\TestCase;

/**
 * Negative-path coverage at the function/DB level:
 *  - rating submission guards (sign-in required, invalid ratings)
 *  - review action guards (sign-in required, bad CSRF, invalid action)
 *  - failed-login predicates used by pages/login.php
 *    (isKmcenEmail gate + password_verify against the stored hash)
 *
 * Note: submitRating()/handleReviewAction() read quality/difficulty/
 * subject/r_id via filter_input(INPUT_POST), which is always null under
 * the CLI SAPI, so those guards trip on their invalid-input branch here.
 * The full POST behaviour is covered over HTTP in
 * tests/system/NegativeHttpFlowTest.php.
 */
class NegativeFlowTest extends TestCase
{
    private static $conn;
    private static $studentId;
    private const EMAIL = 'negflow@kmcen.edu.np';
    private const PASSWORD = 'CorrectPass123';

    public static function setUpBeforeClass(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }
        require_once __DIR__ . '/../../includes/rating_submission.php';
        require_once __DIR__ . '/../../includes/review_actions.php';
        require_once __DIR__ . '/../../includes/auth.php';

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
        $_POST = [];
    }

    private function ratingCountForStudent(): int
    {
        $stmt = self::$conn->prepare('SELECT COUNT(*) AS c FROM ratings WHERE s_id = ?');
        $stmt->bind_param('i', self::$studentId);
        $stmt->execute();
        $count = (int) $stmt->get_result()->fetch_assoc()['c'];
        $stmt->close();
        return $count;
    }

    // --- Rating submission failures -------------------------------------

    public function testSubmitRatingRequiresSignIn(): void
    {
        $before = $this->ratingCountForStudent();

        $result = submitRating(self::$conn, 1, null, 'BCA', 1);

        $this->assertSame(['error' => 'Please sign in as a student before submitting a rating.'], $result);
        $this->assertSame($before, $this->ratingCountForStudent(), 'No rating may be stored for a signed-out submission');
    }

    public function testSubmitRatingRejectsInvalidRatings(): void
    {
        $_POST = [
            'quality_rating' => '9',
            'difficulty_rating' => '0',
            'subject_id' => '1',
            'take_again' => 'yes',
            'review' => 'Decent teacher overall and quite helpful in class',
        ];
        $before = $this->ratingCountForStudent();

        $result = submitRating(self::$conn, 1, self::$studentId, 'BCA', 1);

        $this->assertSame(['error' => 'Quality and difficulty must be between 1 and 5.'], $result);
        $this->assertSame($before, $this->ratingCountForStudent(), 'Invalid ratings must not be stored');
    }

    // --- Review action failures ------------------------------------------

    public function testReviewActionRequiresSignIn(): void
    {
        $result = handleReviewAction(self::$conn, 1, null, 'any-token');

        $this->assertSame(['error' => 'Please sign in before using review actions.'], $result);
    }

    public function testReviewActionRejectsBadCsrfToken(): void
    {
        $_POST['csrf_token'] = 'forged-token';

        $result = handleReviewAction(self::$conn, 1, self::$studentId, 'expected-token');

        $this->assertSame(['error' => 'This action could not be verified. Refresh the page and try again.'], $result);
    }

    public function testReviewActionRejectsInvalidAction(): void
    {
        $_POST['csrf_token'] = 'tok';
        $_POST['review_action'] = 'delete-everything';

        $result = handleReviewAction(self::$conn, 1, self::$studentId, 'tok');

        $this->assertSame(['error' => 'Invalid review action.'], $result);
    }

    // --- Failed login predicates (same checks pages/login.php performs) --

    public function testLoginRejectsWrongPassword(): void
    {
        $stmt = self::$conn->prepare('SELECT password_hash FROM students WHERE s_email = ? LIMIT 1');
        $email = self::EMAIL; $stmt->bind_param('s', $email);
        $stmt->execute();
        $hash = $stmt->get_result()->fetch_assoc()['password_hash'];
        $stmt->close();

        $this->assertFalse(password_verify('WrongPass999', $hash), 'Wrong password must fail verification');
        $this->assertTrue(password_verify(self::PASSWORD, $hash), 'Control: correct password must verify');
    }

    public function testLoginRejectsUnknownEmail(): void
    {
        $stmt = self::$conn->prepare('SELECT s_id FROM students WHERE s_email = ? LIMIT 1');
        $ghost = 'ghost@kmcen.edu.np';
        $stmt->bind_param('s', $ghost);
        $stmt->execute();
        $student = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        $this->assertNull($student, 'Unknown KMC email must find no student, so login.php falls through to its error message');
    }

    public function testLoginRejectsNonKmcenEmails(): void
    {
        $this->assertTrue(isKmcenEmail('student@kmcen.edu.np'), 'Control: institutional email accepted');
        $this->assertFalse(isKmcenEmail('student@gmail.com'));
        $this->assertFalse(isKmcenEmail('student@sub.kmcen.edu.np'));
        $this->assertFalse(isKmcenEmail('student@kmcen.edu.np.evil.example'));
        $this->assertFalse(isKmcenEmail('not-an-email'));
        $this->assertFalse(isKmcenEmail(''));
    }
}
