<?php
use PHPUnit\Framework\TestCase;

class PageFunctionalitySystemTest extends TestCase
{
    public function testIndexPageHasHero()
    {
        $this->assertFileExists('index.php');
        $content = file_get_contents('index.php');
        $this->assertStringContainsString('<section class="hero">', $content);
        $this->assertStringContainsString('Bring transparency', $content);
    }

    public function testIndexPageHasCourses()
    {
        $this->assertFileExists('index.php');
        $content = file_get_contents('index.php');
        $this->assertStringContainsString('Popular Courses', $content);
        $this->assertStringContainsString('BCA', $content);
        $this->assertStringContainsString('BBA', $content);
        $this->assertStringContainsString('BBM', $content);
        $this->assertStringContainsString('BA', $content);
    }

    public function testLoginPageHasForm()
    {
        $this->assertFileExists('pages/login.php');
        $content = file_get_contents('pages/login.php');
        $this->assertStringContainsString('<form', $content);
        $this->assertStringContainsString('email', strtolower($content));
        $this->assertStringContainsString('password', strtolower($content));
    }

    public function testRegisterPageHasForm()
    {
        $this->assertFileExists('pages/register.php');
        $content = file_get_contents('pages/register.php');
        $this->assertStringContainsString('<form', $content);
        $this->assertStringContainsString('email', strtolower($content));
    }

    public function testSearchPageHasInput()
    {
        $this->assertFileExists('pages/search.php');
        $content = file_get_contents('pages/search.php');
        $this->assertStringContainsString('<input', $content);
        $this->assertStringContainsString('name="q"', $content);
    }

    public function testRatingsPageRedirects()
    {
        $this->assertFileExists('pages/ratings.php');
        $content = file_get_contents('pages/ratings.php');
        $this->assertStringContainsString("header('Location: '", $content);
        $this->assertStringContainsString('rating.php?t_id=', $content);
        $this->assertStringContainsString('search.php', $content);
    }

    public function testTeacherProfilePageExists()
    {
        $this->assertFileExists('pages/teacher-profile.php');
        $content = file_get_contents('pages/teacher-profile.php');
        $this->assertStringContainsString('<h2', $content);
    }

    public function testRatingPageExists()
    {
        $this->assertFileExists('pages/rating.php');
    }
}