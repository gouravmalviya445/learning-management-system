<?php
class InstructorController {
    public function __construct() {
        require_role('Instructor');
    }

    public function dashboard() {
        $courseModel = new Course();
        $enrollmentModel = new Enrollment();
        $courses = $courseModel->getCoursesByInstructor($_SESSION['user_id']);
        
        $total_students = 0;
        foreach ($courses as &$c) {
            $c['enrolled_students_count'] = count($enrollmentModel->getStudentsInCourse($c['id']));
            $total_students += $c['enrolled_students_count'];
        }
        
        require 'app/views/instructor/dashboard.php';
    }

    public function courses() {
        $courseModel = new Course();
        $enrollmentModel = new Enrollment();
        $courses = $courseModel->getCoursesByInstructor($_SESSION['user_id']);
        
        foreach ($courses as &$c) {
            $c['enrolled_students_count'] = count($enrollmentModel->getStudentsInCourse($c['id']));
        }
        
        $categoryModel = new Category();
        $categories = $categoryModel->getAll();
        
        require 'app/views/instructor/courses.php';
    }

    public function createCourse() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf_token($_POST['csrf_token']);
            $title = sanitize($_POST['title']);
            $description = sanitize($_POST['description']);
            $status = sanitize($_POST['status']);
            $category_id = !empty($_POST['category_id']) ? sanitize($_POST['category_id']) : null;
            $instructor_id = $_SESSION['user_id'];
            
            $thumbnail = 'default.jpg';
            if (!empty($_FILES['thumbnail']['name'])) {
                $target_dir = "uploads/";
                $thumbnail = time() . '_' . basename($_FILES["thumbnail"]["name"]);
                move_uploaded_file($_FILES["thumbnail"]["tmp_name"], $target_dir . $thumbnail);
            }
            
            $courseModel = new Course();
            $courseModel->create($title, $description, $thumbnail, $instructor_id, $category_id, $status);
            flash_message('success', 'Course created successfully.');
            redirect('/instructor/courses');
        }
    }

    public function deleteCourse() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf_token($_POST['csrf_token']);
            $courseModel = new Course();
            $course = $courseModel->getCourseById($_POST['id']);
            if ($course && $course['instructor_id'] == $_SESSION['user_id']) {
                $courseModel->delete($_POST['id']);
                flash_message('success', 'Course deleted.');
            }
            redirect('/instructor/courses');
        }
    }

    public function modules() {
        $course_id = $_GET['course_id'] ?? null;
        if (!$course_id) redirect('/instructor/courses');
        
        $courseModel = new Course();
        $course = $courseModel->getCourseById($course_id);
        if (!$course || $course['instructor_id'] != $_SESSION['user_id']) {
            redirect('/instructor/courses');
        }
        
        $moduleModel = new Module();
        $modules = $moduleModel->getModulesByCourse($course_id);
        
        require 'app/views/instructor/modules.php';
    }

    public function createModule() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf_token($_POST['csrf_token']);
            $course_id = $_POST['course_id'];
            
            $courseModel = new Course();
            $course = $courseModel->getCourseById($course_id);
            if ($course && $course['instructor_id'] == $_SESSION['user_id']) {
                $moduleModel = new Module();
                $moduleModel->create($course_id, sanitize($_POST['title']), sanitize($_POST['module_order']));
                flash_message('success', 'Module created.');
            }
            redirect('/instructor/modules?course_id=' . $course_id);
        }
    }

    public function deleteModule() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf_token($_POST['csrf_token']);
            $module_id = $_POST['id'];
            $course_id = $_POST['course_id'];
            $moduleModel = new Module();
            $moduleModel->delete($module_id);
            flash_message('success', 'Module deleted.');
            redirect('/instructor/modules?course_id=' . $course_id);
        }
    }

    public function lessons() {
        $module_id = $_GET['module_id'] ?? null;
        if (!$module_id) redirect('/instructor/courses');
        
        $moduleModel = new Module();
        $module = $moduleModel->getModuleById($module_id);
        if (!$module) redirect('/instructor/courses');
        
        $courseModel = new Course();
        $course = $courseModel->getCourseById($module['course_id']);
        if (!$course || $course['instructor_id'] != $_SESSION['user_id']) {
            redirect('/instructor/courses');
        }
        
        $lessonModel = new Lesson();
        $lessons = $lessonModel->getLessonsByModule($module_id);
        
        require 'app/views/instructor/lessons.php';
    }

    public function createLesson() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf_token($_POST['csrf_token']);
            $module_id = $_POST['module_id'];
            $title = sanitize($_POST['title']);
            $content = $_POST['content']; 
            $lesson_order = (int)$_POST['lesson_order'];
            
            $pdf_resource = null;
            if (!empty($_FILES['pdf_resource']['name'])) {
                $target_dir = "uploads/";
                $pdf_resource = time() . '_pdf_' . basename($_FILES["pdf_resource"]["name"]);
                move_uploaded_file($_FILES["pdf_resource"]["tmp_name"], $target_dir . $pdf_resource);
            }
            
            $video_resource = null;
            if (!empty($_FILES['video_resource']['name'])) {
                $target_dir = "uploads/";
                $video_resource = time() . '_video_' . basename($_FILES["video_resource"]["name"]);
                move_uploaded_file($_FILES["video_resource"]["tmp_name"], $target_dir . $video_resource);
            }
            
            $lessonModel = new Lesson();
            $lessonModel->create($module_id, $title, $content, $pdf_resource, $video_resource, $lesson_order);
            flash_message('success', 'Lesson created successfully.');
            redirect('/instructor/lessons?module_id=' . $module_id);
        }
    }

    public function deleteLesson() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf_token($_POST['csrf_token']);
            $lesson_id = $_POST['id'];
            $module_id = $_POST['module_id'];
            $lessonModel = new Lesson();
            $lessonModel->delete($lesson_id);
            flash_message('success', 'Lesson deleted.');
            redirect('/instructor/lessons?module_id=' . $module_id);
        }
    }
}
