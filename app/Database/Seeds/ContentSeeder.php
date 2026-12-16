<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use Config\ContentTypes;

/**
 * 정적 사이트 시절의 JSON 데이터(app/Database/Seeds/data/*.json)를 DB로 옮긴다.
 * 실행: php spark db:seed ContentSeeder   (이미 데이터가 있는 테이블은 비우고 다시 넣는다)
 */
class ContentSeeder extends Seeder
{
    public function run()
    {
        $dir  = APPPATH . 'Database/Seeds/data/';
        $load = static fn (string $n): array => json_decode((string) file_get_contents($dir . $n . '.json'), true, 512, JSON_THROW_ON_ERROR);
        $now  = date('Y-m-d H:i:s');
        $types = config(ContentTypes::class)->types;

        $site    = $load('site');
        $company = $load('company');
        $strains = $load('strains');
        $ach     = $load('achievements');
        $part    = $load('partners');
        $board   = $load('board');

        $sources = [
            'strains'      => $strains['items'],
            'patents'      => $load('patents')['items'],
            'products'     => $load('products')['items'],
            'achievements' => $ach['items'],
            'partners'     => $part['partners'],
            'cases'        => $part['cases'],
            'notices'      => $board['notices'],
            'columns'      => $board['columns'],
            'media'        => $board['media'],
        ];

        $this->db->table('content_relations')->truncate();
        foreach ($sources as $key => $items) {
            $def = $types[$key];
            $this->db->table($def['table'])->truncate();
            foreach ($items as $n => $item) {
                $row = ['slug' => (string) $item['id'], 'is_published' => ($item['published'] ?? true) === false ? 0 : 1,
                    'sort_order' => ($n + 1) * 10, 'created_at' => $now, 'updated_at' => $now];
                foreach ($def['map'] as $jsonKey => $spec) {
                    $flag = substr($spec, -1);
                    $col  = rtrim($spec, '*?@');
                    $v    = $item[$jsonKey] ?? null;
                    if ($flag === '*') {
                        $v = json_encode(array_values((array) ($v ?? [])), JSON_UNESCAPED_UNICODE);
                    } elseif ($flag === '?') {
                        $v = empty($v) ? 0 : 1;
                    } elseif ($flag === '@') {
                        $v = implode("\n\n", array_map(static fn ($p) => is_array($p) ? '## ' . $p['h'] : $p, (array) ($v ?? [])));
                    } elseif ($v === '' && str_ends_with($col, '_date')) {
                        $v = null;
                    }
                    $row[$col] = $v;
                }
                $this->db->table($def['table'])->insert($row);

                foreach (($item['related'] ?? []) as $toType => $ids) {
                    foreach ((array) $ids as $toId) {
                        $this->db->table('content_relations')->insert([
                            'from_type' => $key, 'from_slug' => (string) $item['id'], 'to_type' => $toType, 'to_slug' => (string) $toId,
                            'created_at' => $now, 'updated_at' => $now,
                        ]);
                    }
                }
            }
        }

        // 연혁
        $this->db->table('history_items')->truncate();
        foreach ($company['history'] as $y) {
            foreach ($y['items'] as $n => $i) {
                $this->db->table('history_items')->insert(['kind' => 'company', 'year' => $y['year'], 'month' => $i['month'] ?? '', 'tag' => $i['tag'] ?? '',
                    'text' => $i['text'], 'sort_order' => ($n + 1) * 10, 'created_at' => $now, 'updated_at' => $now]);
            }
        }
        foreach ($company['heritage'] as $n => $h) {
            $this->db->table('history_items')->insert(['kind' => 'heritage', 'year' => $h['year'], 'month' => '', 'tag' => '',
                'text' => $h['text'], 'sort_order' => ($n + 1) * 10, 'created_at' => $now, 'updated_at' => $now]);
        }

        // 설정 (안내용 메모 키는 제외)
        $clean = static function (array $a) use (&$clean): array {
            foreach ($a as $k => $v) {
                if (is_string($k) && str_starts_with($k, '_')) {
                    unset($a[$k]);
                } elseif (is_array($v)) {
                    $a[$k] = $clean($v);
                }
            }

            return $a;
        };
        unset($company['history'], $company['heritage']);
        $settings = [
            'site'              => $clean($site),
            'company'           => $clean($company),
            'strain_categories' => $strains['categories'],
            'strain_fields'     => $strains['fields'],
            'achievement_types' => $ach['types'],
            'column_categories' => $board['columnCategories'],
        ];
        $this->db->table('settings')->truncate();
        foreach ($settings as $k => $v) {
            $this->db->table('settings')->insert(['skey' => $k, 'svalue' => json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'created_at' => $now, 'updated_at' => $now]);
        }
    }
}
