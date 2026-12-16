<?php

namespace App\Commands;

use App\Models\AdminUserModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/**
 * 관리자 계정을 만들거나 비밀번호를 다시 정한다.
 * 실행: php spark admin:create <아이디>
 * 비밀번호는 실행 중에 직접 입력하며, 소스나 저장소에 남지 않는다.
 */
class AdminCreate extends BaseCommand
{
    protected $group       = 'PLBNB';
    protected $name        = 'admin:create';
    protected $description = '관리자 계정을 만들거나 비밀번호를 다시 정합니다.';
    protected $usage       = 'admin:create <login_id>';

    public function run(array $params)
    {
        $id = $params[0] ?? CLI::prompt('아이디');
        if (! preg_match('/^[a-zA-Z0-9_.-]{3,50}$/', (string) $id)) {
            CLI::error('아이디는 영문·숫자 3~50자로 입력해 주세요.');

            return;
        }
        // 테스트 자동화용: 환경 변수 ADMIN_PASSWORD 가 있으면 그 값을 쓴다
        $pw = getenv('ADMIN_PASSWORD') ?: CLI::prompt('비밀번호 (10자 이상)');
        if (strlen((string) $pw) < 10) {
            CLI::error('비밀번호는 10자 이상이어야 합니다.');

            return;
        }
        $model = new AdminUserModel();
        $user  = $model->where('login_id', $id)->first();
        $hash  = password_hash((string) $pw, PASSWORD_DEFAULT);
        if ($user) {
            $model->update($user['id'], ['password_hash' => $hash]);
            CLI::write("'{$id}' 계정의 비밀번호를 다시 정했습니다.", 'green');
        } else {
            $model->insert(['login_id' => $id, 'password_hash' => $hash, 'name' => '관리자']);
            CLI::write("'{$id}' 계정을 만들었습니다.", 'green');
        }
    }
}
