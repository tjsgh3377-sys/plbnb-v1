<?php

namespace App\Controllers\Admin;

use App\Models\HistoryItemModel;

/** 회사 연혁 관리 (회사 연혁 / 설립 이전 연구 이력) */
class History extends BaseAdmin
{
    public function index()
    {
        $rows = (new HistoryItemModel())->orderBy('kind', 'ASC')->orderBy('year', 'DESC')->orderBy('month', 'DESC')->orderBy('sort_order', 'ASC')->findAll();

        return $this->render('history', ['title' => '회사 연혁 관리', 'current' => 'history', 'rows' => $rows,
            'errors' => session()->getFlashdata('errors') ?? []]);
    }

    public function store(?int $id = null)
    {
        $rules = [
            'kind'  => ['label' => '구분', 'rules' => 'required|in_list[company,heritage]'],
            'year'  => ['label' => '연도', 'rules' => 'required|max_length[20]'],
            'month' => ['label' => '월', 'rules' => 'permit_empty|regex_match[/^(0[1-9]|1[0-2])$/]'],
            'tag'   => ['label' => '분류', 'rules' => 'permit_empty|max_length[20]'],
            'text'  => ['label' => '내용', 'rules' => 'required|max_length[255]'],
        ];
        if (! $this->validate($rules)) {
            return redirect()->to(site_url('admin/history'))->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = [];
        foreach (['kind', 'year', 'month', 'tag', 'text'] as $k) {
            $data[$k] = trim((string) $this->request->getPost($k));
        }
        $data['sort_order'] = (int) $this->request->getPost('sort_order');
        $model = new HistoryItemModel();
        $id ? $model->update($id, $data) : $model->insert($data);

        return redirect()->to(site_url('admin/history'))->with('message', '저장했습니다.');
    }

    public function delete(int $id)
    {
        (new HistoryItemModel())->delete($id);

        return redirect()->to(site_url('admin/history'))->with('message', '삭제했습니다.');
    }
}
