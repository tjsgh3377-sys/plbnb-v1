<?php

namespace App\Libraries;

use Config\ContentTypes;
use Config\Database;

/**
 * 프론트 화면에 필요한 콘텐츠를 DB에서 읽어 한 덩어리로 돌려준다.
 * 항목의 'id' 는 slug 이고, 관계는 content_relations 에서 읽어 양방향으로 정리한다.
 * (한쪽에만 등록해도 반대쪽 상세페이지에 나타나고, 비공개·삭제 항목은 연결에서 빠진다.)
 */
class Content
{
    private ?array $data = null;

    /** @var array<string, array<string, list<array>>> */
    private array $edges = [];

    public function all(): array
    {
        if ($this->data !== null) {
            return $this->data;
        }
        $db    = Database::connect();
        $types = config(ContentTypes::class)->types;
        $out   = [];

        $settings = [];
        foreach ($db->table('settings')->get()->getResultArray() as $row) {
            $settings[$row['skey']] = json_decode((string) $row['svalue'], true);
        }
        $out['site']    = $settings['site'] ?? [];
        $out['company'] = $settings['company'] ?? [];
        $out['strainMeta']       = ['categories' => $settings['strain_categories'] ?? [], 'fields' => $settings['strain_fields'] ?? []];
        $out['achMeta']          = ['types' => $settings['achievement_types'] ?? []];
        $out['columnCategories'] = $settings['column_categories'] ?? [];

        // 연혁
        $history = ['company' => [], 'heritage' => []];
        $rows = $db->table('history_items')->where('deleted_at', null)->orderBy('year', 'DESC')->orderBy('month', 'DESC')->orderBy('sort_order', 'ASC')->get()->getResultArray();
        foreach ($rows as $r) {
            if ($r['kind'] === 'heritage') {
                $history['heritage'][] = ['year' => $r['year'], 'text' => $r['text']];
            } else {
                $history['company'][$r['year']]['year']    = $r['year'];
                $history['company'][$r['year']]['items'][] = ['text' => $r['text'], 'tag' => (string) $r['tag'], 'month' => (string) $r['month']];
            }
        }
        $out['company']['history']  = array_values($history['company']);
        $out['company']['heritage'] = $history['heritage'];

        foreach ($types as $key => $def) {
            $builder = $db->table($def['table'])->where('deleted_at', null)->where('is_published', 1);
            foreach (explode(',', $def['order']) as $o) {
                [$col, $dir] = array_pad(preg_split('/\s+/', trim($o)), 2, 'ASC');
                $builder->orderBy($col, $dir);
            }
            $out[$key] = array_map(fn (array $row) => self::fromRow($def, $row), $builder->get()->getResultArray());
        }

        // 관계 (양방향, 공개된 항목끼리만)
        $index = [];
        foreach (array_keys($types) as $key) {
            foreach ($out[$key] as $item) {
                $index[$key . ':' . $item['id']] = [$key, $item];
            }
        }
        $this->edges = [];
        foreach ($db->table('content_relations')->get()->getResultArray() as $r) {
            $a = $r['from_type'] . ':' . $r['from_slug'];
            $b = $r['to_type'] . ':' . $r['to_slug'];
            if (! isset($index[$a], $index[$b])) {
                continue;
            }
            $this->edges[$a][$b] = true;
            $this->edges[$b][$a] = true;
        }
        $this->data  = $out;
        $this->index = $index;

        return $out;
    }

    private array $index = [];

    /** 어떤 항목과 연결된 콘텐츠를 종류별로 돌려준다. 예: rel('strains', 'pl9988')['patents'] */
    public function rel(string $type, string $id): array
    {
        $this->all();
        $res = [];
        foreach (array_keys($this->edges[$type . ':' . $id] ?? []) as $k) {
            [$t, $item] = $this->index[$k];
            $res[$t][]  = $item;
        }

        return $res;
    }

    /** DB 행 → 화면용 배열 */
    public static function fromRow(array $def, array $row): array
    {
        $item = ['id' => $row['slug']];
        foreach ($def['map'] as $key => $spec) {
            $flag = substr($spec, -1);
            $col  = rtrim($spec, '*?@');
            $v    = $row[$col] ?? null;
            if ($flag === '*') {
                $v = $v === null || $v === '' ? [] : (json_decode((string) $v, true) ?: []);
            } elseif ($flag === '?') {
                $v = (bool) $v;
            } elseif ($flag === '@') {
                $v = self::paragraphs((string) $v);
            } elseif ($v === null) {
                $v = '';
            }
            $item[$key] = $v;
        }

        return $item;
    }

    /** 빈 줄로 나눈 글 → 문단 배열. 「## 」로 시작하는 줄은 소제목(['h' => ...]) */
    public static function paragraphs(string $text): array
    {
        $out = [];
        foreach (preg_split('/\R{2,}/u', trim(str_replace("\r\n", "\n", $text))) ?: [] as $p) {
            $p = trim($p);
            if ($p === '') {
                continue;
            }
            $out[] = str_starts_with($p, '## ') ? ['h' => trim(substr($p, 3))] : $p;
        }

        return $out;
    }
}
