<?php

namespace App\Controllers;

use App\Models\ProgramModel;

class Seo extends BaseController
{
    public function sitemap()
    {
        $urls = [
            ['loc' => site_url('/'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => site_url('programs'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => site_url('gallery'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => site_url('register'), 'priority' => '0.8', 'changefreq' => 'monthly'],
        ];
        foreach (model(ProgramModel::class)->where('is_published', 1)->orderBy('start_date', 'DESC')->findAll() as $p) {
            $urls[] = [
                'loc'        => site_url('programs/' . $p['slug']),
                'lastmod'    => date('Y-m-d', strtotime($p['updated_at'] ?: $p['created_at'])),
                'priority'   => '0.6',
                'changefreq' => 'monthly',
            ];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $xml .= '  <url><loc>' . esc($u['loc']) . '</loc>'
                . (isset($u['lastmod']) ? '<lastmod>' . $u['lastmod'] . '</lastmod>' : '')
                . '<changefreq>' . $u['changefreq'] . '</changefreq><priority>' . $u['priority'] . "</priority></url>\n";
        }
        $xml .= '</urlset>';

        return $this->response->setContentType('application/xml')->setBody($xml);
    }

    public function robots()
    {
        $body = "User-agent: *\nAllow: /\nDisallow: /admin\n\nSitemap: " . site_url('sitemap.xml') . "\n";

        return $this->response->setContentType('text/plain')->setBody($body);
    }
}
