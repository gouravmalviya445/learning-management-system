<?php
class Lesson extends Model {
    public function getLessonsByModule($module_id) {
        $stmt = $this->db->prepare("SELECT * FROM lessons WHERE module_id = ? ORDER BY lesson_order ASC");
        $stmt->execute([$module_id]);
        return $stmt->fetchAll();
    }

    public function getLessonById($id) {
        $stmt = $this->db->prepare("SELECT l.*, m.course_id FROM lessons l JOIN modules m ON l.module_id = m.id WHERE l.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($module_id, $title, $content, $pdf_resource, $video_resource, $lesson_order) {
        $stmt = $this->db->prepare("INSERT INTO lessons (module_id, title, content, pdf_resource, video_resource, lesson_order) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$module_id, $title, $content, $pdf_resource, $video_resource, $lesson_order]);
    }

    public function update($id, $title, $content, $pdf_resource, $video_resource, $lesson_order) {
        $stmt = $this->db->prepare("UPDATE lessons SET title = ?, content = ?, lesson_order = ? WHERE id = ?");
        $stmt->execute([$title, $content, $lesson_order, $id]);
        
        if ($pdf_resource) {
            $stmt = $this->db->prepare("UPDATE lessons SET pdf_resource = ? WHERE id = ?");
            $stmt->execute([$pdf_resource, $id]);
        }
        if ($video_resource) {
            $stmt = $this->db->prepare("UPDATE lessons SET video_resource = ? WHERE id = ?");
            $stmt->execute([$video_resource, $id]);
        }
        return true;
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM lessons WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
