<?php

use App\Models\SettingModel;

if (! function_exists('setting')) {
    /** Read a site setting (admin-editable, cached). */
    function setting(string $key, string $default = ''): string
    {
        static $all = null;
        $all ??= model(SettingModel::class)->allSettings();
        $v = $all[$key] ?? '';

        return $v !== '' ? $v : $default;
    }
}

if (! function_exists('wa_link')) {
    /** WhatsApp chat link with a ready-typed message. */
    function wa_link(?string $msg = null): string
    {
        $name = setting('school_name', 'Mathi School of Dance');
        $text = $msg
            ? "Hi {$name}! {$msg}"
            : "Hi {$name}! I found you through your website and would like to know more about your dance classes (Bharatanatyam / Mohiniyattam / Semi-classical / Bollywood).";

        return 'https://wa.me/' . preg_replace('/\D+/', '', setting('whatsapp')) . '?text=' . rawurlencode($text);
    }
}

/* ---------------------------------------------------------------------------------------------
 * Editable website content (admin → Edit website).
 *   ct('about.title', 'Rooted in *tradition*')   text; *x* shows in italics, **x** in bold, new lines as line breaks
 *   ci('about.photo', 'assets/img/…')             a photo URL;  ci_attr('about.photo') marks it as editable
 * Visitors see published values. A signed-in admin opening a page with ?cms=edit (the editor's preview)
 * sees saved drafts, and every editable piece is marked so it can be clicked and changed.
 * ------------------------------------------------------------------------------------------- */
if (! function_exists('cms_editing')) {
    function cms_editing(): bool
    {
        static $on;
        if ($on === null) {
            $req = service('request');
            $on  = $req instanceof \CodeIgniter\HTTP\IncomingRequest && $req->getGet('cms') === 'edit' && (bool) session('admin_id');
        }

        return $on;
    }
}

if (! function_exists('cms_raw')) {
    /** The stored text for a key (draft first while editing), or the template default. */
    function cms_raw(string $key, string $default): string
    {
        static $map;
        $map ??= model(\App\Models\SiteContentModel::class)->map();
        $row = $map[$key] ?? null;
        if ($row === null) {
            return $default;
        }
        if (cms_editing() && $row['draft'] !== null) {
            return $row['draft'];
        }

        return $row['value'] ?? $default;
    }
}

if (! function_exists('cms_format')) {
    /** Escape, then allow *italic*, **bold** and line breaks. */
    function cms_format(string $text): string
    {
        $h = esc($text);
        $h = preg_replace('/\*\*(.+?)\*\*/su', '<strong>$1</strong>', $h);
        $h = preg_replace('/\*(.+?)\*/su', '<em>$1</em>', $h);

        return nl2br($h, false);
    }
}

if (! function_exists('ct')) {
    /** Editable text, ready to print. */
    function ct(string $key, string $default): string
    {
        $html = cms_format(cms_raw($key, $default));
        if (! cms_editing()) {
            return $html;
        }

        return '<span data-cms="' . esc($key, 'attr') . '" data-cms-default="' . esc($default, 'attr') . '">' . $html . '</span>';
    }
}

if (! function_exists('ct_plain')) {
    /** Editable text for attributes and other places that take plain text (alt text, WhatsApp messages). */
    function ct_plain(string $key, string $default): string
    {
        return cms_raw($key, $default);
    }
}

if (! function_exists('ci')) {
    /** URL of an editable photo. Stored values are paths inside public/ (or full URLs). */
    function ci(string $key, string $default): string
    {
        $path = cms_raw($key, $default);
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }
        $v = @filemtime(FCPATH . ltrim($path, '/'));

        return base_url(ltrim($path, '/')) . ($v ? '?v=' . $v : '');
    }
}

if (! function_exists('ci_attr')) {
    /** Marks an <img> (or, with $bg, a background-image element) as an editable photo in the editor. */
    function ci_attr(string $key, string $default, bool $bg = false): string
    {
        if (! cms_editing()) {
            return '';
        }

        return ' data-cms-' . ($bg ? 'bg' : 'img') . '="' . esc($key, 'attr') . '" data-cms-default="' . esc(base_url($default), 'attr') . '"';
    }
}

if (! function_exists('frames_version')) {
    /** Version number for the opening picture: the date of the desktop file. */
    function frames_version(): int
    {
        static $v;

        return $v ??= (@filemtime(FCPATH . 'frames/desktop/frame_0001.jpg') ?: 1);
    }
}

if (! function_exists('upload_url')) {
    function upload_url(?string $path): string
    {
        return $path ? base_url('uploads/' . ltrim($path, '/')) : '';
    }
}

if (! function_exists('program_dates')) {
    /** "Sat 14 Feb 2027" or "14 – 16 Feb 2027". */
    function program_dates(array $p): string
    {
        $s = strtotime($p['start_date']);
        $e = ! empty($p['end_date']) ? strtotime($p['end_date']) : null;
        if (! $e || $e === $s) {
            return date('D j M Y', $s);
        }
        if (date('Ym', $s) === date('Ym', $e)) {
            return date('j', $s) . ' – ' . date('j M Y', $e);
        }

        return date('j M', $s) . ' – ' . date('j M Y', $e);
    }
}

if (! function_exists('is_upcoming')) {
    function is_upcoming(array $p): bool
    {
        return ($p['end_date'] ?: $p['start_date']) >= date('Y-m-d');
    }
}

if (! function_exists('text_excerpt')) {
    function text_excerpt(?string $text, int $len = 150): string
    {
        $t = trim(preg_replace('/\s+/', ' ', strip_tags((string) $text)));

        return mb_strlen($t) > $len ? rtrim(mb_substr($t, 0, $len - 1)) . '…' : $t;
    }
}

if (! function_exists('paragraphs')) {
    /** Plain text from the admin -> safe HTML paragraphs. */
    function paragraphs(?string $text): string
    {
        $out = '';
        foreach (preg_split('/\R{2,}/', trim((string) $text)) as $para) {
            if ($para !== '') {
                $out .= '<p>' . nl2br(esc($para)) . '</p>';
            }
        }

        return $out;
    }
}

if (! function_exists('wa_icon')) {
    function wa_icon(): string
    {
        return '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38a9.9 9.9 0 0 0 4.74 1.21h.01c5.46 0 9.9-4.45 9.9-9.91A9.86 9.86 0 0 0 12.04 2zm0 18.15h-.01a8.2 8.2 0 0 1-4.19-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.23 8.23 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.25-8.24 2.2 0 4.27.86 5.83 2.42a8.18 8.18 0 0 1 2.41 5.83c0 4.54-3.7 8.23-8.24 8.23zm4.52-6.16c-.25-.12-1.47-.72-1.69-.81-.23-.08-.39-.12-.56.12-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-1.99-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.43.12-.14.17-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.43.06-.66.31-.23.25-.87.85-.87 2.07 0 1.22.89 2.4 1.01 2.56.12.17 1.75 2.67 4.24 3.74.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.07.14-1.18-.06-.1-.22-.16-.47-.28z"/></svg>';
    }
}

if (! function_exists('ig_icon')) {
    function ig_icon(): string
    {
        return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".8" fill="currentColor"/></svg>';
    }
}

if (! function_exists('field_error')) {
    /** Validation message for one field after a redirect()->with('errors', …). */
    function field_error(string $field): string
    {
        $errors = session('errors') ?? [];

        return isset($errors[$field]) ? '<small class="err">' . esc($errors[$field]) . '</small>' : '';
    }
}

if (! function_exists('review_stars')) {
    /** Five stars filled to $rating (fractions allowed), with a text equivalent for screen readers. */
    function review_stars(float $rating, string $class = ''): string
    {
        $pct  = max(0, min(100, $rating / 5 * 100));
        $star = '<path d="M12 2.6l2.9 6 6.5.8-4.8 4.5 1.2 6.5L12 17.3l-5.8 3.1 1.2-6.5L2.6 9.4l6.5-.8z"/>';
        $row  = str_repeat('<svg viewBox="0 0 24 24" aria-hidden="true">' . $star . '</svg>', 5);
        $label = rtrim(rtrim(number_format($rating, 1), '0'), '.') . ' out of 5 stars';

        return '<span class="stars ' . $class . '" role="img" aria-label="' . $label . '"><span class="stars-bg">' . $row . '</span><span class="stars-fg" style="width:' . round($pct, 1) . '%">' . $row . '</span></span>';
    }
}
if (! function_exists('admin_icon')) {
    function admin_icon(string $name): string
    {
        $paths = [
            'home'     => '<path d="M3 10.5 12 3l9 7.5V21h-6v-6H9v6H3z"/>',
            'calendar' => '<rect x="3" y="4.5" width="18" height="16.5" rx="2"/><path d="M3 9.5h18M8 2.5v4M16 2.5v4"/>',
            'image'    => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.8"/><path d="m21 15-5-5L5 21"/>',
            'mail'     => '<rect x="2.5" y="4.5" width="19" height="15" rx="2"/><path d="m3 6 9 7 9-7"/>',
            'clipboard'=> '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1M9 10h6M9 14h6M9 18h4"/>',
            'download' => '<path d="M12 3v12M7 10l5 5 5-5M4 21h16"/>',
            'settings' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z"/>',
            'user'     => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/>',
            'logout'   => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
            'plus'     => '<path d="M12 5v14M5 12h14"/>',
            'edit'     => '<path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/>',
            'trash'    => '<path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/>',
            'eye'      => '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/><circle cx="12" cy="12" r="3"/>',
            'external' => '<path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14 21 3"/>',
            'upload'   => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M17 8l-5-5-5 5M12 3v12"/>',
            'grip'     => '<circle cx="9" cy="6" r="1"/><circle cx="15" cy="6" r="1"/><circle cx="9" cy="12" r="1"/><circle cx="15" cy="12" r="1"/><circle cx="9" cy="18" r="1"/><circle cx="15" cy="18" r="1"/>',
            'menu'     => '<path d="M3 6h18M3 12h18M3 18h18"/>',
            'monitor'  => '<rect x="2" y="3.5" width="20" height="13" rx="2"/><path d="M8 20.5h8M12 16.5v4"/>',
            'tablet'   => '<rect x="4.5" y="2.5" width="15" height="19" rx="2"/><path d="M11 18.5h2"/>',
            'phone'    => '<rect x="7" y="2.5" width="10" height="19" rx="2"/><path d="M11 18.5h2"/>',
            'refresh'  => '<path d="M21 12a9 9 0 1 1-2.6-6.4M21 3v6h-6"/>',
            'star'     => '<path d="M12 2.6l2.9 6 6.5.8-4.8 4.5 1.2 6.5L12 17.3l-5.8 3.1 1.2-6.5L2.6 9.4l6.5-.8z"/>',
            'pin'      => '<path d="M12 21s-7-6.1-7-11.5A7 7 0 0 1 19 9.5C19 14.9 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
        ];

        return '<svg class="i" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($paths[$name] ?? '') . '</svg>';
    }
}
