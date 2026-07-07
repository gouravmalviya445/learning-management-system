<?php
class Enrollment extends Model {
    public function enrollStudent($student_id, $course_id) {
        try {
            $stmt = $this->db->prepare("INSERT IGNORE INTO enrollments (student_id, course_id) VALUES (?, ?)");
            return $stmt->execute([$student_id, $course_id]);
        } catch(PDOException $e) {
            return false;
        }
    }

    public function getEnrolledCourses($student_id) {
        $stmt = $this->db->prepare("
            SELECT courses.*, users.name as instructor_name 
            FROM enrollments 
            JOIN courses ON enrollments.course_id = courses.id 
            JOIN users ON courses.instructor_id = users.id 
            WHERE enrollments.student_id = ?
        ");
        $stmt->execute([$student_id]);
        return $stmt->fetchAll();
    }

    public function isEnrolled($student_id, $course_id) {
        $stmt = $this->db->prepare("SELECT id FROM enrollments WHERE student_id = ? AND course_id = ?");
        $stmt->execute([$student_id, $course_id]);
        return $stmt->fetch() !== false;
    }

    public function markLessonCompleted($student_id, $lesson_id) {
        try {
            $stmt = $this->db->prepare("INSERT IGNORE INTO lesson_progress (student_id, lesson_id) VALUES (?, ?)");
            return $stmt->execute([$student_id, $lesson_id]);
        } catch(PDOException $e) {
            return false;
        }
    }

    public function getCompletedLessons($student_id, $course_id) {
        $stmt = $this->db->prepare("
            SELECT lesson_progress.lesson_id 
            FROM lesson_progress 
            JOIN lessons ON lesson_progress.lesson_id = lessons.id 
            JOIN modules ON lessons.module_id = modules.id
            WHERE lesson_progress.student_id = ? AND modules.course_id = ?
        ");
        $stmt->execute([$student_id, $course_id]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    
    public function getStudentsInCourse($course_id) {
        $stmt = $this->db->prepare("SELECT users.*, enrollments.enrolled_at FROM enrollments JOIN users ON enrollments.student_id = users.id WHERE enrollments.course_id = ?");
        $stmt->execute([$course_id]);
        return $stmt->fetchAll();
    }
    
    public function getAllEnrollments() {
        $stmt = $this->db->query("
            SELECT enrollments.id, users.name as student_name, courses.title as course_title, enrollments.enrolled_at 
            FROM enrollments 
            JOIN users ON enrollments.student_id = users.id 
            JOIN courses ON enrollments.course_id = courses.id
            ORDER BY enrollments.enrolled_at DESC
        ");
        return $stmt->fetchAll();
    }
}
