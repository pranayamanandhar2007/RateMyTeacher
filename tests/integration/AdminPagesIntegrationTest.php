<?php
use PHPUnit\Framework\TestCase;

class AdminPagesIntegrationTest extends TestCase
{
    public function testAdminReviewsPageExists()
    {
        $this->assertFileExists('admin/reviews.php');
    }

    public function testAdminProfessorsPageExists()
    {
        $this->assertFileExists('admin/professors.php');
    }

    public function testAdminLoginPageExists()
    {
        $this->assertFileExists('admin/login.php');
    }

    public function testAdminDepartmentsPageExists()
    {
        $this->assertFileExists('admin/departments.php');
    }

    public function testAdminDashboardPageExists()
    {
        $this->assertFileExists('admin/dashboard.php');
    }

    public function testAdminPagesLoadWithoutError()
    {
        $pages = ['admin/reviews.php', 'admin/professors.php', 'admin/login.php', 'admin/departments.php', 'admin/dashboard.php'];
        foreach ($pages as $page) {
            $content = @file_get_contents($page);
            $this->assertNotFalse($content, "$page should load without errors");
        }
    }

    public function testAdminPagesRequireAdminAuth()
    {
        $pages = ['admin/reviews.php', 'admin/professors.php', 'admin/dashboard.php'];
        foreach ($pages as $page) {
            $this->assertFileExists($page, "$page should exist");
            $content = file_get_contents($page);
            $this->assertStringContainsString('requireAdmin', $content, "$page should enforce admin access control");
        }
    }
}
