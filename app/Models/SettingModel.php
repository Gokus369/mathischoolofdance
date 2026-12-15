<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table          = 'settings';
    protected $primaryKey     = 'key';
    protected $useAutoIncrement = false;
    protected $returnType     = 'array';
    protected $allowedFields  = ['key', 'value', 'updated_at'];

    /** Defaults used until the admin saves their own values. */
    public const DEFAULTS = [
        'school_name'      => 'Mathi School of Dance',
        'tagline'          => 'The art of Bharatanatyam',
        'alt_name'         => "Nandini's Art Space",
        'location'         => 'United Kingdom',
        'address'          => '',
        'whatsapp'         => '447471215003',
        'phone_display'    => '+44 7471 215003',
        'email'            => '',
        'instagram'        => 'https://www.instagram.com/nandinis_artspace.uk/',
        'founder_instagram'=> 'https://www.instagram.com/sirene_dansante/',
        'seo_title'        => 'Mathi School of Dance | Bharatanatyam & Mohiniyattam Classes in the UK',
        'seo_description'  => "Mathi School of Dance (Nandini's Art Space) teaches Bharatanatyam, Mohiniyattam, Semi-classical and Bollywood dance in the UK, for children and adults. Classes, workshops, choreography and stage productions.",
        'seo_keywords'     => 'Bharatanatyam classes UK, Mohiniyattam classes UK, Indian classical dance classes, semi-classical dance, Bollywood dance classes UK, dance workshops, Mathi School of Dance',
    ];

    public function allSettings(): array
    {
        $cache = cache();
        $data  = $cache->get('site_settings');

        if (! is_array($data)) {
            $data = self::DEFAULTS;
            foreach ($this->findAll() as $row) {
                $data[$row['key']] = (string) $row['value'];
            }
            $cache->save('site_settings', $data, 3600);
        }

        return $data;
    }

    public function saveMany(array $values): void
    {
        $now = date('Y-m-d H:i:s');
        foreach ($values as $key => $value) {
            if (! array_key_exists($key, self::DEFAULTS)) {
                continue;
            }
            $this->db->table($this->table)->replace(['key' => $key, 'value' => trim((string) $value), 'updated_at' => $now]);
        }
        cache()->delete('site_settings');
    }
}
