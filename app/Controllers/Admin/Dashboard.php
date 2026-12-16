<?php

namespace App\Controllers\Admin;

use App\Models\ContentModel;
use App\Models\InquiryModel;

class Dashboard extends BaseAdmin
{
    public function index()
    {
        $counts = [];
        foreach ($this->types->types as $key => $def) {
            $m = (new ContentModel())->forType($key);
            $counts[$key] = ['label' => $def['label'], 'total' => $m->countAllResults(false), 'hidden' => $m->where('is_published', 0)->countAllResults()];
        }
        $inquiry = new InquiryModel();

        return $this->render('dashboard', [
            'title' => '대시보드', 'current' => 'dashboard', 'counts' => $counts,
            'recent' => $inquiry->orderBy('id', 'DESC')->findAll(5),
        ]);
    }
}
