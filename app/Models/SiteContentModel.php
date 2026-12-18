<?php

namespace App\Models;

use CodeIgniter\Model;

/** Editable website text and photos, with a draft that goes live on Publish. */
class SiteContentModel extends Model
{
    protected $table         = 'site_content';
    protected $primaryKey    = 'key';
    protected $returnType    = 'array';
    protected $allowedFields = ['key', 'value', 'draft', 'updated_at'];
    protected $useAutoIncrement = false;

    private const CACHE = 'site_content';

    /** Every stored key => ['value' => ?string, 'draft' => ?string], cached. */
    public function map(): array
    {
        $map = cache(self::CACHE);
        if (! is_array($map)) {
            $map = [];
            foreach ($this->db->table($this->table)->get()->getResultArray() as $r) {
                $map[$r['key']] = ['value' => $r['value'], 'draft' => $r['draft']];
            }
            cache()->save(self::CACHE, $map, 3600);
        }

        return $map;
    }

    /** Store changes as drafts (nothing visitors can see until publish()). */
    public function saveDrafts(array $fields): int
    {
        $now = date('Y-m-d H:i:s');
        $t   = $this->db->table($this->table);
        foreach ($fields as $key => $text) {
            if ($t->where('key', $key)->countAllResults() > 0) {
                $t->where('key', $key)->update(['draft' => $text, 'updated_at' => $now]);
            } else {
                $t->insert(['key' => $key, 'value' => null, 'draft' => $text, 'updated_at' => $now]);
            }
        }
        $this->flush();

        return count($fields);
    }

    /** Make every draft live. Returns how many changes went live. */
    public function publish(): int
    {
        $t = $this->db->table($this->table);
        $n = $t->where('draft IS NOT NULL')->countAllResults();
        if ($n) {
            $this->db->query('UPDATE ' . $this->db->prefixTable($this->table) . ' SET value = draft, draft = NULL, updated_at = ? WHERE draft IS NOT NULL', [date('Y-m-d H:i:s')]);
            // rows that only ever held the template default have nothing left to say
            $this->db->query('DELETE FROM ' . $this->db->prefixTable($this->table) . ' WHERE value IS NULL AND draft IS NULL');
        }
        $this->flush();

        return $n;
    }

    /** Throw away all unpublished changes. */
    public function discard(): int
    {
        $t = $this->db->table($this->table);
        $n = $t->where('draft IS NOT NULL')->countAllResults();
        $this->db->table($this->table)->set('draft', null)->where('draft IS NOT NULL')->update();
        $this->db->table($this->table)->where('value IS NULL')->delete();
        $this->flush();

        return $n;
    }

    public function pendingCount(): int
    {
        return count(array_filter($this->map(), static fn ($r) => $r['draft'] !== null));
    }

    private function flush(): void
    {
        cache()->delete(self::CACHE);
    }
}
