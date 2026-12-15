<?php

namespace App\Controllers;

use App\Models\GalleryModel;
use App\Models\ProgramModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Programs extends BaseController
{
    public function index(): string
    {
        $model = model(ProgramModel::class);
        $tab   = $this->request->getGet('show') === 'previous' ? 'previous' : 'upcoming';

        return view('site/programs', [
            'tab'      => $tab,
            'upcoming' => $model->upcoming(),
            'past'     => $model->past(),
            'meta'     => [
                'title'       => 'Programs & Events | ' . setting('school_name'),
                'description' => 'Upcoming and previous performances, workshops, productions and festival programmes by ' . setting('school_name') . ' in the UK.',
                'canonical'   => site_url('programs'),
            ],
        ]);
    }

    public function show(string $slug): string
    {
        $program = model(ProgramModel::class)->findPublishedBySlug($slug);
        if (! $program) {
            throw PageNotFoundException::forPageNotFound();
        }

        $photos = model(GalleryModel::class)
            ->where(['program_id' => $program['id'], 'is_published' => 1])
            ->orderBy('sort_order', 'ASC')->findAll();

        $more = model(ProgramModel::class)->upcoming(4);
        $more = array_values(array_filter($more, static fn ($p) => $p['id'] !== $program['id']));

        $desc = $program['summary'] ?: text_excerpt($program['description'], 155);

        return view('site/program', [
            'p'      => $program,
            'photos' => $photos,
            'more'   => array_slice($more, 0, 3),
            'meta'   => [
                'title'       => $program['title'] . ' · ' . program_dates($program) . ' | ' . setting('school_name'),
                'description' => $desc ?: $program['title'] . ' by ' . setting('school_name') . '.',
                'canonical'   => site_url('programs/' . $program['slug']),
                'image'       => $program['poster'] ? upload_url($program['poster']) : null,
                'type'        => 'article',
                'jsonld'      => [$this->eventSchema($program)],
            ],
        ]);
    }

    private function eventSchema(array $p): array
    {
        $start = $p['start_date'] . (preg_match('/^(\d{1,2}):(\d{2})/', (string) $p['start_time'], $m) ? sprintf('T%02d:%02d', $m[1], $m[2]) : '');
        $event = [
            '@context'            => 'https://schema.org',
            '@type'               => 'DanceEvent',
            'name'                => $p['title'],
            'startDate'           => $start,
            'eventStatus'         => 'https://schema.org/EventScheduled',
            'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
            'url'                 => site_url('programs/' . $p['slug']),
            'organizer'           => ['@type' => 'DanceGroup', 'name' => setting('school_name'), 'url' => site_url('/')],
        ];
        if ($p['end_date']) {
            $event['endDate'] = $p['end_date'];
        }
        if ($p['summary'] || $p['description']) {
            $event['description'] = $p['summary'] ?: text_excerpt($p['description'], 300);
        }
        if ($p['poster']) {
            $event['image'] = [upload_url($p['poster'])];
        }
        if ($p['venue'] || $p['city']) {
            $event['location'] = [
                '@type'   => 'Place',
                'name'    => $p['venue'] ?: $p['city'],
                'address' => ['@type' => 'PostalAddress', 'addressLocality' => $p['city'] ?: null, 'addressCountry' => 'GB'],
            ];
        }

        return $event;
    }
}
