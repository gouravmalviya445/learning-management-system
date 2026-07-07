<?php
class Module extends Model {
    public function getModulesByCourse($course_id) {
        $stmt = $this->db->prepare("SELECT * FROM modules WHERE course_id = ? ORDER BY module_order ASC");
        $stmt->execute([$course_id]);
        return $stmt->fetchAll();
    }
    public function getModuleById($id) {
        $stmt = $this->db->prepare("SELECT * FROM modules WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    public function create($course_id, $title, $order) {
        $stmt = $this->db->prepare("INSERT INTO modules (course_id, title, module_order) VALUES (?, ?, ?)");
        return $stmt->execute([$course_id, $title, $order]);
    }
    public function update($id, $title, $order) {
        $stmt = $this->db->prepare("UPDATE modules SET title = ?, module_order = ? WHERE id = ?");
        return $stmt->execute([$title, $order, $id]);
    }
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM modules WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
