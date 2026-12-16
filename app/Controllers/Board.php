<?php

namespace App\Controllers;

/**
 * 게시판 — 공지사항 · 연구 칼럼 · 언론 보도 (목록 + 상세페이지)
 */
class Board extends BaseController
{
    /* ---------- 공지사항 ---------- */

    public function notices(): string
    {
        return $this->page([
            'path'    => 'board/notice.html',
            'group'   => 'board',
            'item'    => 'notice',
            'title'   => '공지사항',
            'scripts' => ['sub.js'],
            'desc'    => 'PLBNB 공지사항. 회사 소식과 안내 사항을 전해 드립니다.',
            'lead'    => '회사 소식과 안내 사항을 전해 드립니다.',
        ], 'board_notices');
    }

    public function notice(string $id): string
    {
        $n        = $this->find('notices', $id);
        $site     = $this->db['site'];
        $base_url = rtrim($site['baseUrl'], '/');
        $org      = $this->organization();
        $modified = $n['updated'] !== '' ? $n['updated'] : $n['date'];
        $body     = $this->paragraphTexts($n['body']);

        return $this->page([
            'path'    => "board/notice/{$n['id']}.html",
            'group'   => 'board',
            'item'    => 'notice',
            'crumb'   => '공지 상세',
            'title'   => "{$n['title']} | 공지사항",
            'h1'      => $n['title'],
            'eyebrow' => '공지사항 · ' . fmt_date($n['date']),
            'desc'    => mb_substr(implode(' ', $body), 0, 150),
            'ogType'  => 'article',
            'lastmod' => $modified,
            'jsonld'  => [[
                '@context'         => 'https://schema.org',
                '@type'            => 'Article',
                'headline'         => $n['title'],
                'datePublished'    => $n['date'],
                'dateModified'     => $modified,
                'author'           => $org,
                'publisher'        => $org,
                'mainEntityOfPage' => "{$base_url}/board/notice/{$n['id']}.html",
            ]],
        ], 'board_notice_view', ['notice' => $n, 'paragraphs' => $body] + $this->neighbors('notices', $n['id']));
    }

    /* ---------- 연구 칼럼 ---------- */

    public function columns(): string
    {
        return $this->page([
            'path'    => 'board/column.html',
            'group'   => 'board',
            'item'    => 'column',
            'title'   => '연구 칼럼',
            'scripts' => ['sub.js'],
            'desc'    => 'PLBNB 연구 칼럼. 유산균 연구 정보와 PLBNB의 연구 성과를 연구자의 시선으로 전합니다.',
            'lead'    => '유산균 연구 정보와 PLBNB의 연구 성과를 연구자의 시선으로 전합니다.',
        ], 'board_columns');
    }

    public function column(string $id): string
    {
        $c        = $this->find('columns', $id);
        $site     = $this->db['site'];
        $base_url = rtrim($site['baseUrl'], '/');
        $org      = $this->organization();
        $modified = $c['updated'] !== '' ? $c['updated'] : $c['date'];

        $jsonld = ['@context' => 'https://schema.org', '@type' => 'Article', 'headline' => $c['title']];
        if ($c['summary'] !== '') {
            $jsonld['description'] = $c['summary'];
        }
        $jsonld += [
            'datePublished' => $c['date'],
            'dateModified'  => $modified,
            'author'        => $c['author'] !== '' ? ['@type' => 'Person', 'name' => $c['author']] : $org,
            'publisher'     => $org,
        ];
        if ($c['thumb'] !== '') {
            $jsonld['image'] = "{$base_url}/{$c['thumb']}";
        }
        $jsonld['mainEntityOfPage'] = "{$base_url}/board/column/{$c['id']}.html";

        // 참고 자료: 「제목 | 주소」 (주소는 생략 가능)
        $references = [];
        foreach ($c['references'] as $line) {
            $parts        = array_map('trim', explode('|', (string) $line, 2));
            $references[] = ['label' => $parts[0], 'url' => $parts[1] ?? ''];
        }

        return $this->page([
            'path'    => "board/column/{$c['id']}.html",
            'group'   => 'board',
            'item'    => 'column',
            'crumb'   => '칼럼 상세',
            'title'   => "{$c['title']} | 연구 칼럼",
            'h1'      => $c['title'],
            'eyebrow' => ($c['category'] !== '' ? $c['category'] : '연구 칼럼') . ' · ' . ($c['author'] !== '' ? $c['author'] : $site['name']),
            'lead'    => $c['summary'],
            'ogType'  => 'article',
            'ogImage' => $c['thumb'],
            'lastmod' => $modified,
            'desc'    => $c['summary'] !== '' ? $c['summary'] : mb_substr(implode(' ', $this->paragraphTexts($c['body'])), 0, 150),
            'jsonld'  => [$jsonld],
        ], 'board_column_view', [
            'column'     => $c,
            'references' => $references,
            'rel'        => rel_of('columns', $c['id']),
        ] + $this->neighbors('columns', $c['id']));
    }

    /* ---------- 언론 보도 ---------- */

    public function media(): string
    {
        $media_count = count($this->db['media']);

        return $this->page([
            'path'    => 'board/media.html',
            'group'   => 'board',
            'item'    => 'media',
            'title'   => '언론 보도',
            'scripts' => ['sub.js'],
            'desc'    => "PLBNB와 {$this->db['company']['ceo']['name']} 대표의 연구를 다룬 언론 보도 {$media_count}건. 기사 요약과 원문 링크를 제공합니다.",
            'lead'    => 'PLBNB와 연구진의 연구를 다룬 언론 보도입니다. 기사 요약과 원문 링크를 제공합니다.',
        ], 'board_media');
    }

    public function mediaView(string $id): string
    {
        $m = $this->find('media', $id);

        return $this->page([
            'path'    => "board/media/{$m['id']}.html",
            'group'   => 'board',
            'item'    => 'media',
            'crumb'   => '보도 상세',
            'title'   => str_replace('"', '', $m['title']) . " | {$m['press']}",
            'h1'      => $m['title'],
            'eyebrow' => "{$m['press']} · " . fmt_date($m['date']),
            'desc'    => "{$m['press']} " . fmt_date($m['date']) . " 보도. {$m['summary']}",
            'lastmod' => $m['date'],
        ], 'board_media_view', ['article' => $m, 'rel' => rel_of('media', $m['id'])] + $this->neighbors('media', $m['id']));
    }

    /** JSON-LD 의 작성자·발행처로 쓰는 회사 정보 */
    private function organization(): array
    {
        $site = $this->db['site'];

        return ['@type' => 'Organization', 'name' => $site['legalName'], 'url' => rtrim($site['baseUrl'], '/') . '/'];
    }

    /**
     * 목록에서 앞뒤 글 찾기. 목록은 최신순이므로 앞 항목이 「다음 글」, 뒤 항목이 「이전 글」이다.
     *
     * @return array{next_post: ?array, prev_post: ?array}
     */
    private function neighbors(string $type, string $id): array
    {
        $list = $this->db[$type];
        $i    = array_search($id, array_column($list, 'id'), true);

        return ['next_post' => $list[$i - 1] ?? null, 'prev_post' => $list[$i + 1] ?? null];
    }

    /** 본문 배열에서 글만 꺼낸다 (소제목 ['h' => ...] 는 그 글자만) */
    private function paragraphTexts(array $body): array
    {
        return array_map(static fn ($b): string => is_string($b) ? $b : (string) ($b['h'] ?? ''), $body);
    }
}
