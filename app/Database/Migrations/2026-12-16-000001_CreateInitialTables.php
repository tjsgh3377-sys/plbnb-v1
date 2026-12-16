<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * 전체 테이블 생성.
 * 규칙: PK id INT UNSIGNED AUTO_INCREMENT, created_at/updated_at 필수,
 * 삭제 기능이 있는 테이블은 deleted_at(소프트 딜리트), DB 레벨 외래키 없음(논리 외래키), utf8mb4_unicode_ci.
 */
class CreateInitialTables extends Migration
{
    /** @var array<string, array<string, array<string, mixed>>> */
    private array $tables = [];

    public function up()
    {
        $str  = static fn (int $len = 255, bool $null = true) => ['type' => 'VARCHAR', 'constraint' => $len, 'null' => $null];
        $text = ['type' => 'TEXT', 'null' => true];
        $long = ['type' => 'MEDIUMTEXT', 'null' => true];
        $flag = static fn (int $default = 1) => ['type' => 'TINYINT', 'constraint' => 1, 'default' => $default];
        $int  = ['type' => 'INT', 'constraint' => 11, 'default' => 0];
        $date = ['type' => 'DATE', 'null' => true];

        // 콘텐츠 공통: slug(고유 식별자·상세페이지 주소), 공개 여부, 노출 순서
        $content = static fn (array $fields) => array_merge(
            ['slug' => ['type' => 'VARCHAR', 'constraint' => 100]],
            $fields,
            ['is_published' => $flag(1), 'sort_order' => $int],
        );

        $this->tables = [
            'admin_users' => [
                'login_id'      => $str(50, false),
                'password_hash' => $str(255, false),
                'name'          => $str(50),
                'last_login_at' => ['type' => 'DATETIME', 'null' => true],
            ],
            'settings' => [
                'skey'   => $str(100, false),
                'svalue' => $long,
            ],
            'history_items' => [
                'kind'       => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'company'], // company | heritage
                'year'       => $str(20, false),
                'month'      => $str(2),
                'tag'        => $str(20),
                'text'       => $str(255, false),
                'sort_order' => $int,
            ],
            'strains' => $content([
                'name' => $str(100, false), 'species' => $str(), 'species_ko' => $str(), 'former_name' => $str(),
                'code' => $str(100), 'category' => $str(100), 'fields' => $text, 'origin' => $str(),
                'summary' => $text, 'research' => $text, 'note' => $text,
            ]),
            'patents' => $content([
                'status' => $str(20, false), 'number' => $str(50, false), 'reg_date' => $date,
                'app_number' => $str(50), 'app_date' => $date, 'title' => $text, 'title_en' => $text,
                'summary' => $text, 'holder' => $str(), 'strain_text' => $str(),
                'cert_image' => $str(), 'cert_pdf' => $str(), 'links' => $text,
            ]),
            'products' => $content([
                'name' => $str(255, false), 'name_en' => $str(), 'company' => $str(), 'category' => $str(100),
                'is_own' => $flag(0), 'summary' => $text, 'tech_text' => $str(), 'image' => $str(), 'official_url' => $str(500),
            ]),
            'achievements' => $content([
                'type' => $str(50, false), 'year' => ['type' => 'SMALLINT', 'constraint' => 4, 'default' => 0],
                'title' => $text, 'source' => $str(500), 'summary' => $text, 'url' => $str(500), 'files' => $text,
            ]),
            'partners' => $content([
                'company' => $str(255, false), 'field' => $str(100), 'brands' => $text, 'summary' => $text,
                'logo' => $str(), 'url' => $str(500), 'product_slugs' => $text,
            ]),
            'partner_cases' => $content([
                'partner' => $str(), 'title' => $str(255, false), 'year' => $str(50),
                'background' => $text, 'content' => $text, 'result' => $text,
            ]),
            'notices' => $content([
                'title' => $str(255, false), 'post_date' => $date, 'updated_date' => $date,
                'is_pinned' => $flag(0), 'body' => $long, 'files' => $text,
            ]),
            'research_columns' => $content([
                'title' => $str(255, false), 'post_date' => $date, 'updated_date' => $date, 'category' => $str(100),
                'author' => $str(100), 'summary' => $text, 'thumb' => $str(), 'thumb_alt' => $str(),
                'body' => $long, 'ref_list' => $text,
            ]),
            'media_articles' => $content([
                'press' => $str(100), 'title' => $str(500, false), 'post_date' => $date,
                'summary' => $text, 'url' => $str(500), 'thumb' => $str(),
            ]),
            'content_relations' => [
                'from_type' => $str(30, false), 'from_slug' => $str(100, false),
                'to_type'   => $str(30, false), 'to_slug'   => $str(100, false),
            ],
            'inquiries' => [
                'company' => $str(255, false), 'name' => $str(100, false), 'phone' => $str(50, false),
                'email' => $str(255, false), 'type' => $str(100, false), 'subject' => $str(255, false),
                'message' => $text, 'file_path' => $str(), 'file_name' => $str(),
                'agreed_at' => ['type' => 'DATETIME', 'null' => true], 'status' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'new'],
                'memo' => $text, 'ip_address' => $str(45),
            ],
        ];

        $softDelete = ['admin_users', 'strains', 'patents', 'products', 'achievements', 'partners', 'partner_cases',
            'notices', 'research_columns', 'media_articles', 'inquiries', 'history_items'];

        foreach ($this->tables as $name => $fields) {
            $all = ['id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true]] + $fields + [
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ];
            if (in_array($name, $softDelete, true)) {
                $all['deleted_at'] = ['type' => 'DATETIME', 'null' => true];
            }
            $this->forge->addField($all);
            $this->forge->addKey('id', true);
            if (isset($fields['slug'])) {
                $this->forge->addKey('slug');
            }
            if ($name === 'settings') {
                $this->forge->addUniqueKey('skey');
            }
            if ($name === 'admin_users') {
                $this->forge->addUniqueKey('login_id');
            }
            if ($name === 'content_relations') {
                $this->forge->addKey(['from_type', 'from_slug']);
                $this->forge->addKey(['to_type', 'to_slug']);
            }
            $this->forge->createTable($name, true, $this->attributes());
        }

        // 데이터베이스 세션 저장 (운영: MySQL). CI4 DatabaseHandler 표준 구조.
        $this->forge->addField([
            'id'         => ['type' => 'VARCHAR', 'constraint' => 128, 'null' => false],
            'ip_address' => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => false],
            'timestamp'  => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'default' => 0],
            'data'       => ['type' => 'BLOB', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('timestamp');
        $this->forge->createTable('ci_sessions', true, $this->attributes());
    }

    public function down()
    {
        foreach (['ci_sessions', 'inquiries', 'content_relations', 'media_articles', 'research_columns', 'notices',
            'partner_cases', 'partners', 'achievements', 'products', 'patents', 'strains', 'history_items', 'settings', 'admin_users'] as $t) {
            $this->forge->dropTable($t, true);
        }
    }

    /** MySQL 에서만 엔진·문자셋 지정 (로컬 SQLite 테스트와 겸용) */
    private function attributes(): array
    {
        return $this->db->DBDriver === 'MySQLi'
            ? ['ENGINE' => 'InnoDB', 'DEFAULT CHARSET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_unicode_ci']
            : [];
    }
}
