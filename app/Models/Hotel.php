<?php

namespace App\Models;

class Hotel extends BaseModel
{
    protected string $table = 'hotels';

    public function search(array $params): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'active'";
        $values = [];

        if (!empty($params['city'])) {
            $sql .= " AND city LIKE :city";
            $values['city'] = "%{$params['city']}%";
        }

        $sql .= " ORDER BY rating DESC, created_at DESC LIMIT 50";

        return $this->db->fetchAll($sql, $values);
    }

    public function getBySlug(string $slug)
    {
        $sql = "SELECT * FROM {$this->table} WHERE slug = :slug AND status = 'active' LIMIT 1";
        return $this->db->fetchOne($sql, ['slug' => $slug]);
    }

    public function getRoomTypes(int $hotelId): array
    {
        $sql = "SELECT * FROM room_types WHERE hotel_id = :hotel_id AND status = 'active'";
        return $this->db->fetchAll($sql, ['hotel_id' => $hotelId]);
    }
}
