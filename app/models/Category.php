<?php
class Category extends Model {
    public function getAll() {
        return $this->db->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
    }
    public function create($name) {
        $stmt = $this->db->prepare("INSERT INTO categories (name) VALUES (?)");
        return $stmt->execute([$name]);
    }
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM categories WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
