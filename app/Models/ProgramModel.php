<?php

namespace App\Models;

use CodeIgniter\Model;

class ProgramModel extends Model
{
    protected $table         = 'programs';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'title', 'slug', 'category', 'summary', 'description', 'venue', 'city',
        'start_date', 'end_date', 'start_time', 'poster', 'booking_url', 'is_published', 'is_featured',
    ];

    public const CATEGORIES = ['Performance', 'Workshop', 'Production', 'Festival', 'Arangetram', 'Competition', 'Class'];

    /** A program counts as upcoming until its last day has passed. */
    private function lastDaySql(): string
    {
        return 'COALESCE(end_date, start_date)';
    }

    public function upcoming(?int $limit = null): array
    {
        $b = $this->where('is_published', 1)
            ->where($this->lastDaySql() . ' >=', date('Y-m-d'))
            ->orderBy('start_date', 'ASC');

        return $limit ? $b->findAll($limit) : $b->findAll();
    }

    public function past(?int $limit = null): array
    {
        $b = $this->where('is_published', 1)
            ->where($this->lastDaySql() . ' <', date('Y-m-d'))
            ->orderBy('start_date', 'DESC');

        return $limit ? $b->findAll($limit) : $b->findAll();
    }

    public function findPublishedBySlug(string $slug): ?array
    {
        return $this->where(['slug' => $slug, 'is_published' => 1])->first();
    }

    /** For the admin list: 'upcoming' | 'past' | 'drafts' | 'all'. */
    public function forAdmin(string $tab): array
    {
        $today = date('Y-m-d');
        $b     = $this->builder();

        switch ($tab) {
            case 'upcoming':
                $b->where('is_published', 1)->where($this->lastDaySql() . ' >=', $today)->orderBy('start_date', 'ASC');
                break;
            case 'past':
                $b->where('is_published', 1)->where($this->lastDaySql() . ' <', $today)->orderBy('start_date', 'DESC');
                break;
            case 'drafts':
                $b->where('is_published', 0)->orderBy('start_date', 'DESC');
                break;
            default:
                $b->orderBy('start_date', 'DESC');
        }

        return $b->get()->getResultArray();
    }

    public function counts(): array
    {
        $today = date('Y-m-d');

        return [
            'upcoming' => $this->where('is_published', 1)->where($this->lastDaySql() . ' >=', $today)->countAllResults(),
            'past'     => $this->where('is_published', 1)->where($this->lastDaySql() . ' <', $today)->countAllResults(),
            'drafts'   => $this->where('is_published', 0)->countAllResults(),
            'all'      => $this->countAllResults(),
        ];
    }

    public function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        helper('text');
        $base = url_title(convert_accented_characters($title), '-', true) ?: 'program';
        $slug = $base;
        $i    = 2;

        while (true) {
            $b = $this->where('slug', $slug);
            if ($ignoreId) {
                $b->where('id !=', $ignoreId);
            }
            if ($b->countAllResults() === 0) {
                return $slug;
            }
            $slug = $base . '-' . $i++;
        }
    }
}
