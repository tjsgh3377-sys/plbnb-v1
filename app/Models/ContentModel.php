<?php

namespace App\Models;

use CodeIgniter\Model;
use Config\ContentTypes;

/**
 * 콘텐츠 공통 모델. 종류(strains, patents, …)에 따라 테이블과 입력 가능 컬럼이 정해진다.
 * 사용: (new ContentModel())->forType('patents')
 */
class ContentModel extends Model
{
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $table          = 'strains';

    public string $type = 'strains';
    public array $def   = [];

    public function forType(string $type): static
    {
        $types = config(ContentTypes::class)->types;
        if (! isset($types[$type])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $this->type = $type;
        $this->def  = $types[$type];
        $this->setTable($this->def['table']);
        $cols = array_map(static fn ($spec) => rtrim($spec, '*?@'), array_values($this->def['map']));
        $this->allowedFields = array_values(array_unique(array_merge(['slug', 'is_published', 'sort_order'], $cols)));

        return $this;
    }

    /** 관계 저장: 이 항목(from)의 연결을 모두 지우고 다시 넣는다. 반대 방향으로 등록된 연결도 함께 정리한다. */
    public function saveRelations(string $slug, array $related): void
    {
        $db = $this->db;
        $db->table('content_relations')->groupStart()->where('from_type', $this->type)->where('from_slug', $slug)->groupEnd()
            ->orGroupStart()->where('to_type', $this->type)->where('to_slug', $slug)->groupEnd()->delete();
        $now = date('Y-m-d H:i:s');
        foreach ($related as $toType => $slugs) {
            foreach (array_unique(array_filter((array) $slugs)) as $toSlug) {
                $db->table('content_relations')->insert(['from_type' => $this->type, 'from_slug' => $slug, 'to_type' => $toType,
                    'to_slug' => (string) $toSlug, 'created_at' => $now, 'updated_at' => $now]);
            }
        }
    }

    /** 이 항목과 연결된 slug 목록 (종류별, 양방향) */
    public function relatedSlugs(string $slug): array
    {
        $out = [];
        $rows = $this->db->table('content_relations')->groupStart()->where('from_type', $this->type)->where('from_slug', $slug)->groupEnd()
            ->orGroupStart()->where('to_type', $this->type)->where('to_slug', $slug)->groupEnd()->get()->getResultArray();
        foreach ($rows as $r) {
            if ($r['from_type'] === $this->type && $r['from_slug'] === $slug) {
                $out[$r['to_type']][] = $r['to_slug'];
            } else {
                $out[$r['from_type']][] = $r['from_slug'];
            }
        }

        return array_map('array_unique', $out);
    }
}
