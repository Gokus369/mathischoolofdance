<?php

namespace App\Models;

use CodeIgniter\Model;

class GalleryModel extends Model
{
    protected $table         = 'gallery_items';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'title', 'caption', 'category', 'image', 'thumb', 'width', 'height', 'program_id', 'sort_order', 'is_published',
    ];

    public const CATEGORIES = ['Performances', 'Classes', 'Workshops', 'Productions', 'Festivals', 'Behind the scenes'];

    public function published(?string $category = null, ?int $limit = null): array
    {
        $b = $this->where('is_published', 1);
        if ($category) {
            $b->where('category', $category);
        }
        $b->orderBy('sort_order', 'ASC')->orderBy('id', 'DESC');

        return $limit ? $b->findAll($limit) : $b->findAll();
    }

    /** Categories that actually have published photos, for the filter chips. */
    public function usedCategories(): array
    {
        return array_column(
            $this->builder()->select('category')->where('is_published', 1)->groupBy('category')->orderBy('category')->get()->getResultArray(),
            'category'
        );
    }

    public function nextSortOrder(): int
    {
        $row = $this->builder()->selectMax('sort_order', 'm')->get()->getRowArray();

        return (int) ($row['m'] ?? 0) + 1;
    }
}
