<?php
class AdminController {
    public function __construct() {
        require_role('Admin');
    }

    public function dashboard() {
        $userModel = new User();
        $courseModel = new Course();
        $categoryModel = new Category();
        $enrollmentModel = new Enrollment();
        
        $users = $userModel->getAllUsers();
        $courses = $courseModel->getAllCourses();
        $categories = $categoryModel->getAll();
        $enrollments = $enrollmentModel->getAllEnrollments();
        
        $admin_count = 0;
        $instructor_count = 0;
        $student_count = 0;
        
        foreach($users as $u) {
            if($u['role'] === 'Admin') $admin_count++;
            if($u['role'] === 'Instructor') $instructor_count++;
            if($u['role'] === 'Student') $student_count++;
        }
        
        $recent_enrollments = array_slice($enrollments, 0, 5);
        
        require 'app/views/admin/dashboard.php';
    }

    public function users() {
        $userModel = new User();
        $users = $userModel->getAllUsers();
        require 'app/views/admin/users.php';
    }

    public function createUser() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf_token($_POST['csrf_token']);
            $userModel = new User();
            $userModel->create(
                sanitize($_POST['name']),
                sanitize($_POST['email']),
                $_POST['password'],
                sanitize($_POST['role'])
            );
            flash_message('success', 'User created successfully.');
            redirect('/admin/users');
        }
    }

    public function deleteUser() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf_token($_POST['csrf_token']);
            $userModel = new User();
            $userModel->delete($_POST['id']);
            flash_message('success', 'User deleted successfully.');
            redirect('/admin/users');
        }
    }

    public function courses() {
        $courseModel = new Course();
        $courses = $courseModel->getAllCourses();
        require 'app/views/admin/courses.php';
    }
    
    public function deleteCourse() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf_token($_POST['csrf_token']);
            $courseModel = new Course();
            $courseModel->delete($_POST['id']);
            flash_message('success', 'Course deleted successfully.');
            redirect('/admin/courses');
        }
    }

    public function categories() {
        $categoryModel = new Category();
        $categories = $categoryModel->getAll();
        require 'app/views/admin/categories.php';
    }

    public function createCategory() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf_token($_POST['csrf_token']);
            $categoryModel = new Category();
            $categoryModel->create(sanitize($_POST['name']));
            flash_message('success', 'Category added.');
            redirect('/admin/categories');
        }
    }

    public function deleteCategory() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf_token($_POST['csrf_token']);
            $categoryModel = new Category();
            $categoryModel->delete($_POST['id']);
            flash_message('success', 'Category deleted.');
            redirect('/admin/categories');
        }
    }

    public function settings() {
        $settingModel = new Setting();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf_token($_POST['csrf_token']);
            $settingModel->update('site_name', sanitize($_POST['site_name']));
            $settingModel->update('allow_registration', isset($_POST['allow_registration']) ? '1' : '0');
            flash_message('success', 'Settings updated.');
            redirect('/admin/settings');
        }
        
        $settings = [];
        foreach ($settingModel->getAll() as $s) {
            $settings[$s['setting_key']] = $s['setting_value'];
        }
        
        require 'app/views/admin/settings.php';
    }
    
    public function enrollments() {
        $enrollmentModel = new Enrollment();
        $enrollments = $enrollmentModel->getAllEnrollments();
        require 'app/views/admin/enrollments.php';
    }
}
