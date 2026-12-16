<?php

namespace App\Models;

use CodeIgniter\Model;

/** 설정 저장소: skey => JSON 값 */
class SettingModel extends Model
{
    protected $table         = 'settings';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['skey', 'svalue'];

    public function getValue(string $key, $default = [])
    {
        $row = $this->where('skey', $key)->first();

        return $row ? json_decode((string) $row['svalue'], true) : $default;
    }

    public function setValue(string $key, $value): void
    {
        $json = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $row  = $this->where('skey', $key)->first();
        if ($row) {
            $this->update($row['id'], ['svalue' => $json]);
        } else {
            $this->insert(['skey' => $key, 'svalue' => $json]);
        }
    }
}
