<?php

namespace App\Models;

class ContentPage extends BaseModel
{
    protected string $table = 'content_pages';

    public function getBySlug(string $slug)
    {
        $sql = "SELECT * FROM {$this->table} WHERE slug = :slug LIMIT 1";
        return $this->db->fetchOne($sql, ['slug' => $slug]);
    }
}
