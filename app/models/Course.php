<?php
class Course extends Model {
    public function getAllCourses() {
        $stmt = $this->db->query("
            SELECT c.*, u.name as instructor_name, cat.name as category_name 
            FROM courses c
            JOIN users u ON c.instructor_id = u.id
            LEFT JOIN categories cat ON c.category_id = cat.id
            ORDER BY c.created_at DESC
        ");
        return $stmt->fetchAll();
    }

    public function getPublishedCourses() {
        $stmt = $this->db->query("
            SELECT c.*, u.name as instructor_name, cat.name as category_name 
            FROM courses c
            JOIN users u ON c.instructor_id = u.id
            LEFT JOIN categories cat ON c.category_id = cat.id
            WHERE c.status = 'Published'
            ORDER BY c.created_at DESC
        ");
        return $stmt->fetchAll();
    }

    public function getCoursesByInstructor($instructor_id) {
        $stmt = $this->db->prepare("
            SELECT c.*, cat.name as category_name
            FROM courses c
            LEFT JOIN categories cat ON c.category_id = cat.id
            WHERE c.instructor_id = ? 
            ORDER BY c.created_at DESC
        ");
        $stmt->execute([$instructor_id]);
        return $stmt->fetchAll();
    }

    public function getCourseById($id) {
        $stmt = $this->db->prepare("
            SELECT c.*, u.name as instructor_name, cat.name as category_name 
            FROM courses c
            JOIN users u ON c.instructor_id = u.id
            LEFT JOIN categories cat ON c.category_id = cat.id
            WHERE c.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($title, $description, $thumbnail, $instructor_id, $category_id, $status) {
        $stmt = $this->db->prepare("INSERT INTO courses (title, description, thumbnail, instructor_id, category_id, status) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$title, $description, $thumbnail, $instructor_id, $category_id, $status]);
    }

    public function update($id, $title, $description, $thumbnail, $category_id, $status) {
        if ($thumbnail) {
            $stmt = $this->db->prepare("UPDATE courses SET title = ?, description = ?, thumbnail = ?, category_id = ?, status = ? WHERE id = ?");
            return $stmt->execute([$title, $description, $thumbnail, $category_id, $status, $id]);
        }
        $stmt = $this->db->prepare("UPDATE courses SET title = ?, description = ?, category_id = ?, status = ? WHERE id = ?");
        return $stmt->execute([$title, $description, $category_id, $status, $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM courses WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
