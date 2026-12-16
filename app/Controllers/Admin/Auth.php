<?php

namespace App\Controllers\Admin;

use App\Models\AdminUserModel;

/** 관리자 로그인 · 로그아웃 · 계정 */
class Auth extends BaseAdmin
{
    public function login()
    {
        if (session('admin_id')) {
            return redirect()->to(site_url('admin/dashboard'));
        }

        return view('admin/login', ['error' => session()->getFlashdata('error')]);
    }

    public function doLogin()
    {
        // 무차별 대입 방지: 같은 주소에서 1분에 5번까지만 시도
        $throttler = service('throttler');
        if ($throttler->check('admin-login-' . md5($this->request->getIPAddress()), 5, MINUTE) === false) {
            return redirect()->to(site_url('admin/login'))->with('error', '로그인 시도가 너무 많습니다. 잠시 후 다시 시도해 주세요.');
        }

        $id   = trim((string) $this->request->getPost('login_id'));
        $pw   = (string) $this->request->getPost('password');
        $user = $id !== '' ? (new AdminUserModel())->where('login_id', $id)->first() : null;

        if (! $user || ! password_verify($pw, $user['password_hash'])) {
            return redirect()->to(site_url('admin/login'))->with('error', '아이디 또는 비밀번호가 올바르지 않습니다.');
        }
        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            (new AdminUserModel())->update($user['id'], ['password_hash' => password_hash($pw, PASSWORD_DEFAULT)]);
        }
        (new AdminUserModel())->update($user['id'], ['last_login_at' => date('Y-m-d H:i:s')]);

        session()->regenerate(true);
        session()->set(['admin_id' => (int) $user['id'], 'admin_name' => $user['name'] ?: $user['login_id']]);

        return redirect()->to(site_url('admin/dashboard'));
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(site_url('admin/login'));
    }

    public function account()
    {
        $user = (new AdminUserModel())->find((int) session('admin_id'));

        return $this->render('account', ['title' => '계정', 'current' => 'account', 'user' => $user]);
    }

    public function updateAccount()
    {
        $model = new AdminUserModel();
        $user  = $model->find((int) session('admin_id'));
        $rules = [
            'name'             => ['label' => '이름', 'rules' => 'required|max_length[50]'],
            'current_password' => ['label' => '현재 비밀번호', 'rules' => 'required'],
            'new_password'     => ['label' => '새 비밀번호', 'rules' => 'permit_empty|min_length[10]'],
            'new_password2'    => ['label' => '새 비밀번호 확인', 'rules' => 'matches[new_password]'],
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        if (! password_verify((string) $this->request->getPost('current_password'), $user['password_hash'])) {
            return redirect()->back()->withInput()->with('errors', ['현재 비밀번호가 올바르지 않습니다.']);
        }
        $data = ['name' => trim((string) $this->request->getPost('name'))];
        $new  = (string) $this->request->getPost('new_password');
        if ($new !== '') {
            $data['password_hash'] = password_hash($new, PASSWORD_DEFAULT);
        }
        $model->update($user['id'], $data);
        session()->set('admin_name', $data['name']);

        return redirect()->to(site_url('admin/account'))->with('message', '저장했습니다.');
    }
}
