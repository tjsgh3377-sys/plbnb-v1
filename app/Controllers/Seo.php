<?php

namespace App\Controllers;

/** sitemap.xml · robots.txt — DB 내용으로 매번 만든다. */
class Seo extends BaseController
{
    public function sitemap()
    {
        $db    = $this->db;
        $base  = rtrim($db['site']['baseUrl'], '/') . '/';
        $today = date('Y-m-d');
        $urls  = [['', $today]];
        foreach ($db['site']['menu'] as $g) {
            $urls[] = [$g['href'], $today];
            foreach ($g['items'] as $i) {
                $urls[] = [$i['href'], $today];
            }
        }
        $urls[] = ['support/contact.html', $today];
        $urls[] = ['support/privacy.html', $today];
        if ($db['site']['shop']['url'] !== '') {
            $urls[] = ['shop/', $today];
        }
        $detail = ['strains' => 'business/strains/', 'patents' => 'business/patents/', 'products' => 'business/products/',
            'achievements' => 'business/achievements/', 'notices' => 'board/notice/', 'columns' => 'board/column/', 'media' => 'board/media/'];
        foreach ($detail as $type => $prefix) {
            foreach ($db[$type] as $item) {
                $urls[] = [$prefix . $item['id'] . '.html', ($item['updated'] ?? '') ?: (in_array($type, ['notices', 'columns', 'media'], true) ? $item['date'] : $today)];
            }
        }
        $seen = [];
        $xml  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as [$path, $lastmod]) {
            $path = preg_replace('#(^|/)index\.html$#', '$1', $path);
            if (isset($seen[$path])) {
                continue;
            }
            $seen[$path] = true;
            $xml .= '  <url><loc>' . esc($base . $path) . '</loc><lastmod>' . esc($lastmod ?: $today) . '</lastmod></url>' . "\n";
        }

        return $this->response->setContentType('application/xml')->setBody($xml . "</urlset>\n");
    }

    public function robots()
    {
        $base = rtrim($this->db['site']['baseUrl'], '/');

        return $this->response->setContentType('text/plain')->setBody("User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /api/\n\nSitemap: {$base}/sitemap.xml\n");
    }
}
