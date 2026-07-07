<?php
class StudentController {
    public function __construct() {
        require_role('Student');
    }

    public function dashboard() {
        $courseModel = new Course();
        $enrollmentModel = new Enrollment();
        $moduleModel = new Module();
        $lessonModel = new Lesson();
        
        $enrolled_courses = $enrollmentModel->getEnrolledCourses($_SESSION['user_id']);
        
        foreach ($enrolled_courses as &$c) {
            $modules = $moduleModel->getModulesByCourse($c['id']);
            $total = 0;
            foreach ($modules as $m) {
                $total += count($lessonModel->getLessonsByModule($m['id']));
            }
            $c['total_lessons'] = $total;
            $c['completed_lessons'] = count($enrollmentModel->getCompletedLessons($_SESSION['user_id'], $c['id']));
        }
        
        require 'app/views/student/dashboard.php';
    }

    public function courses() {
        $courseModel = new Course();
        $courses = $courseModel->getPublishedCourses();
        require 'app/views/student/courses.php';
    }

    public function courseDetails() {
        $course_id = $_GET['id'] ?? null;
        if (!$course_id) redirect('/student/dashboard');
        
        $courseModel = new Course();
        $course = $courseModel->getCourseById($course_id);
        
        if (!$course || $course['status'] !== 'Published') {
            redirect('/student/dashboard');
        }
        
        $moduleModel = new Module();
        $modules = $moduleModel->getModulesByCourse($course_id);
        
        $lessonModel = new Lesson();
        $modules_with_lessons = [];
        $total_lessons = 0;
        foreach ($modules as $mod) {
            $lessons = $lessonModel->getLessonsByModule($mod['id']);
            $total_lessons += count($lessons);
            $mod['lessons'] = $lessons;
            $modules_with_lessons[] = $mod;
        }
        
        $enrollmentModel = new Enrollment();
        $is_enrolled = $enrollmentModel->isEnrolled($_SESSION['user_id'], $course_id);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enroll'])) {
            verify_csrf_token($_POST['csrf_token']);
            $enrollmentModel->enrollStudent($_SESSION['user_id'], $course_id);
            flash_message('success', 'You have successfully enrolled!');
            redirect('/student/course?id=' . $course_id);
        }
        
        $completed_lessons = [];
        if ($is_enrolled) {
            $completed_lessons = $enrollmentModel->getCompletedLessons($_SESSION['user_id'], $course_id);
        }
        
        require 'app/views/student/course.php';
    }

    public function viewLesson() {
        $lesson_id = $_GET['id'] ?? null;
        if (!$lesson_id) redirect('/student/dashboard');
        
        $lessonModel = new Lesson();
        $lesson = $lessonModel->getLessonById($lesson_id);
        if (!$lesson) redirect('/student/dashboard');
        
        $course_id = $lesson['course_id'];
        
        $enrollmentModel = new Enrollment();
        if (!$enrollmentModel->isEnrolled($_SESSION['user_id'], $course_id)) {
            redirect('/student/course?id=' . $course_id);
        }
        
        $completed_lessons = $enrollmentModel->getCompletedLessons($_SESSION['user_id'], $course_id);
        $is_completed = in_array($lesson_id, $completed_lessons);
        
        require 'app/views/student/lesson.php';
    }

    public function completeLesson() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf_token($_POST['csrf_token']);
            $lesson_id = $_POST['lesson_id'];
            $course_id = $_POST['course_id'];
            
            $enrollmentModel = new Enrollment();
            $enrollmentModel->markLessonCompleted($_SESSION['user_id'], $lesson_id);
            
            redirect('/student/course?id=' . $course_id);
        }
    }
}
