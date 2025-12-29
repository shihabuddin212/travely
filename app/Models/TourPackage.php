<?php

namespace App\Models;

class TourPackage extends BaseModel
{
    protected string $table = 'tour_packages';

    public function search(array $params): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'active'";
        $conditions = [];
        $values = [];

        if (!empty($params['destination'])) {
            $conditions[] = "destination LIKE :destination";
            $values['destination'] = "%{$params['destination']}%";
        }

        if (!empty($params['duration'])) {
            if ($params['duration'] === '1-2') {
                $conditions[] = "duration_days BETWEEN 1 AND 2";
            } elseif ($params['duration'] === '3-5') {
                $conditions[] = "duration_days BETWEEN 3 AND 5";
            } elseif ($params['duration'] === '6+') {
                $conditions[] = "duration_days >= 6";
            }
        }

        if (!empty($conditions)) {
            $sql .= " AND " . implode(" AND ", $conditions);
        }

        $sql .= " ORDER BY created_at DESC LIMIT 50";

        return $this->db->fetchAll($sql, $values);
    }

    public function getBySlug(string $slug)
    {
        $sql = "SELECT * FROM {$this->table} WHERE slug = :slug AND status = 'active' LIMIT 1";
        return $this->db->fetchOne($sql, ['slug' => $slug]);
    }
}
