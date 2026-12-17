<?php

namespace App\Models;

use CodeIgniter\Model;

class ReviewModel extends Model
{
    /** Where a review was given. Website reviews come from the form on the home page. */
    public const SOURCES = [
        'website'   => 'Website',
        'google'    => 'Google',
        'facebook'  => 'Facebook',
        'instagram' => 'Instagram',
        'whatsapp'  => 'WhatsApp',
        'in_person' => 'In person',
    ];

    public const RELATIONS = ['Student', 'Parent of a student', 'Workshop attendee', 'Audience member', 'Other'];

    protected $table         = 'reviews';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['name', 'relation', 'rating', 'body', 'source', 'email', 'review_date', 'is_published', 'is_featured', 'ip_address'];

    public function published(?int $limit = null): array
    {
        $b = $this->where('is_published', 1)
            ->orderBy('is_featured', 'DESC')->orderBy('review_date', 'DESC')->orderBy('id', 'DESC');

        return $limit ? $b->findAll($limit) : $b->findAll();
    }

    /** Average rating and count of published reviews. */
    public function stats(): array
    {
        $row = $this->builder()->select('AVG(rating) AS avg, COUNT(*) AS n')->where('is_published', 1)->get()->getRowArray();

        return ['avg' => round((float) ($row['avg'] ?? 0), 1), 'count' => (int) ($row['n'] ?? 0)];
    }

    public function pendingCount(): int
    {
        return $this->where('is_published', 0)->where('source', 'website')->countAllResults();
    }
}
