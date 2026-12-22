<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../../includes/safety_filter.php';

/**
 * Negative-path coverage for the automated safety check that decides
 * whether a review is auto-reported (see submitRating() in
 * includes/rating_submission.php). Each unsafe case must return the
 * exact reason that gets stored in rating_reports.
 */
class SafetyFilterTest extends TestCase
{
    public function testProfanityIsAutoReported(): void
    {
        $result = checkReviewSafety('The lecturer is an idiot and cannot explain anything clearly');

        $this->assertFalse($result['is_safe']);
        $this->assertSame('Contains restricted or inappropriate language.', $result['reason']);
    }

    public function testPersonalEmailIsAutoReported(): void
    {
        $result = checkReviewSafety('You can reach the teacher at teacher.private@gmail.com for help');

        $this->assertFalse($result['is_safe']);
        $this->assertSame('Contains potential personal email addresses.', $result['reason']);
    }

    public function testPhoneNumberIsAutoReported(): void
    {
        $result = checkReviewSafety('Call the teacher personally on 9812345678 after class');

        $this->assertFalse($result['is_safe']);
        $this->assertSame('Contains potential phone numbers or sensitive personal info.', $result['reason']);
    }

    public function testExcessiveCapsIsAutoReported(): void
    {
        $result = checkReviewSafety('THIS TEACHER EXPLAINS NOTHING AND IGNORES EVERY STUDENT QUESTION');

        $this->assertFalse($result['is_safe']);
        $this->assertSame('Contains excessive uppercase letters (shouting/spam).', $result['reason']);
    }

    public function testRepetitiveSpamIsAutoReported(): void
    {
        $result = checkReviewSafety('The lectures are great!!!!!! always enjoyable');

        $this->assertFalse($result['is_safe']);
        $this->assertSame('Contains repetitive character patterns (spam).', $result['reason']);
    }

    public function testSafeReviewPasses(): void
    {
        $result = checkReviewSafety('Clear explanations, fair exams, and helpful during office hours.');

        $this->assertTrue($result['is_safe']);
        $this->assertNull($result['reason']);
    }
}
