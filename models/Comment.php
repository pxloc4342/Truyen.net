<?php
class Comment {
    private $db;
    private $table = 'comments';
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Lấy tất cả bình luận của một truyện
     */
    public function getByStoryId($storyId) {
        $sql = "SELECT c.*, 
                       u.username, u.avatar,
                       u.first_name, u.last_name, u.email,
                       c.user_id
                FROM {$this->table} c
                JOIN users u ON c.user_id = u.id
                WHERE c.story_id = ? AND c.parent_id IS NULL
                ORDER BY c.created_at DESC";
        
        return $this->db->fetchAll($sql, [$storyId]);
    }
    
    /**
     * Lấy bình luận theo ID
     */
    public function getById($id) {
        return $this->db->fetch(
            "SELECT * FROM {$this->table} WHERE id = ?",
            [$id]
        );
    }
    
    /**
     * Tạo bình luận mới
     */
    public function create($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert($this->table, $data);
    }
    
    /**
     * Cập nhật bình luận
     */
    public function update($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->update($this->table, $data, 'id = ?', [$id]);
    }
    
    /**
     * Xóa bình luận
     */
    public function delete($id) {
        return $this->db->delete($this->table, 'id = ?', [$id]);
    }
    
    /**
     * Đếm số lượng bình luận của truyện
     */
    public function countByStoryId($storyId) {
        $result = $this->db->fetch(
            "SELECT COUNT(*) as count FROM {$this->table} WHERE story_id = ?",
            [$storyId]
        );
        return $result['count'];
    }
}

