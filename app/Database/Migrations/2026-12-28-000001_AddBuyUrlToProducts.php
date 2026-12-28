<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/** 적용 제품에 구매 링크(buy_url) 추가 — 값이 있으면 목록과 상세에 「구매하기」 버튼이 나온다. */
class AddBuyUrlToProducts extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('buy_url', 'products')) {
            $this->forge->addColumn('products', [
                'buy_url' => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true, 'after' => 'official_url'],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('buy_url', 'products')) {
            $this->forge->dropColumn('products', 'buy_url');
        }
    }
}
