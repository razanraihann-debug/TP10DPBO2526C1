<?php
/**
 * ViewModel dasar = jembatan antara Model dan View.
 *
 * Tugas utamanya adalah DATA BINDING:
 *   1. Membaca template HTML murni dengan file_get_contents()
 *   2. Mengganti placeholder dengan str_replace()
 *        {{nama}}   -> nilai yang SUDAH disanitasi (htmlspecialchars)
 *        {{{nama}}} -> potongan HTML yang sudah dirender ViewModel sendiri (tidak disanitasi ulang)
 *
 * View (*.html) tidak berisi satu pun tag PHP.
 */
class ViewModel
{
    /** Menu sidebar: key => [label, path ikon SVG (gaya garis/outline, viewBox 24x24)] */
    protected const MENU = [
        'dashboard'  => ['Dashboard',  '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>'],
        'buku'       => ['Buku',       '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>'],
        'kategori'   => ['Kategori',   '<path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><path d="M7 7h.01"/>'],
        'penerbit'   => ['Penerbit',   '<rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01M12 6h.01M16 6h.01M8 10h.01M12 10h.01M16 10h.01M8 14h.01M12 14h.01M16 14h.01"/>'],
        'anggota'    => ['Anggota',    '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>'],
        'peminjaman' => ['Peminjaman', '<path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/>'],
    ];

    /** Bungkus path ikon menjadi <svg> garis tunggal; warna mengikuti teks (currentColor). */
    protected static function icon(string $paths): string
    {
        return '<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" '
             . 'stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths . '</svg>';
    }

    /**
     * Sanitasi output: htmlspecialchars untuk mencegah XSS.
     * Kurung kurawal juga di-encode agar input user seperti "{{judul}}"
     * tidak pernah dianggap placeholder oleh proses binding berikutnya.
     */
    public static function e($value): string
    {
        $safe = htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
        return str_replace(['{', '}'], ['&#123;', '&#125;'], $safe);
    }

    /** Baca file template dari folder Views (tanpa ekstensi). */
    protected function loadView(string $name): string
    {
        $file = __DIR__ . '/../Views/' . $name . '.html';
        if (!is_file($file)) {
            throw new RuntimeException("Template tidak ditemukan: Views/{$name}.html");
        }
        return file_get_contents($file);
    }

    /**
     * Render template.
     * @param array $vars  placeholder {{key}}   -> disanitasi otomatis
     * @param array $raw   placeholder {{{key}}} -> HTML hasil render ViewModel (sudah aman)
     */
    protected function render(string $view, array $vars = [], array $raw = []): string
    {
        $search = [];
        $replace = [];

        // {{{raw}}} harus diproses lebih dulu agar tidak "tertabrak" pola {{...}}
        foreach ($raw as $key => $html) {
            $search[]  = '{{{' . $key . '}}}';
            $replace[] = (string) $html;
        }
        foreach ($vars as $key => $value) {
            $search[]  = '{{' . $key . '}}';
            $replace[] = self::e($value);
        }

        return str_replace($search, $replace, $this->loadView($view));
    }

    /** Bungkus konten dengan layout (sidebar + flash message). */
    protected function page(string $content, string $active): string
    {
        $nav = '';
        foreach (self::MENU as $key => [$label, $paths]) {
            $nav .= $this->render('partials/nav_item', [
                'href'   => 'index.php?page=' . $key,
                'label'  => $label,
                'active' => $key === $active ? 'active' : '',
            ], [
                'icon'   => self::icon($paths),   // SVG statis dari konstanta, aman tanpa escape
            ]);
        }

        $flash = '';
        if (!empty($_SESSION['flash'])) {
            $flash = $this->render('partials/flash', $_SESSION['flash']);
            unset($_SESSION['flash']);
        }

        return $this->render('layout', [
            'page_title' => self::MENU[$active][0] ?? 'Perpustakaan',
            'year'       => date('Y'),
        ], [
            'nav'     => $nav,
            'flash'   => $flash,
            'content' => $content,
        ]);
    }

    /**
     * Bangun deretan <option> dari array [value => label].
     * @param string|null $placeholder teks opsi kosong paling atas (null = tanpa placeholder)
     */
    protected function options(array $pairs, $selected = null, ?string $placeholder = null): string
    {
        $html = '';
        if ($placeholder !== null) {
            $html .= $this->render('partials/option', ['value' => '', 'label' => $placeholder, 'selected' => '']);
        }
        foreach ($pairs as $value => $label) {
            $html .= $this->render('partials/option', [
                'value'    => $value,
                'label'    => $label,
                'selected' => (string) $value === (string) $selected ? 'selected' : '',
            ]);
        }
        return $html;
    }

    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    protected function redirect(string $page, string $action = 'index'): void
    {
        $url = 'index.php?page=' . urlencode($page);
        if ($action !== 'index') {
            $url .= '&action=' . urlencode($action);
        }
        header('Location: ' . $url);
        exit;
    }
}
