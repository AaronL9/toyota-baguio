<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ConfigModel;
use CodeIgniter\HTTP\ResponseInterface;

class Dashboard extends AdminBaseController
{
    public function index()
    {
        $model = model(ConfigModel::class);

        $data['maintenance'] = $model->where('config_code', 'maintenance')->first();

        return view('admin/dashboard', $data);
    }

    public function changeStatus()
    {
        $status = $this->request->getPost('status');

        $model = model(ConfigModel::class);

        $cc = $model->where('config_code', 'maintenance')->first();

        $model->update($cc->config_no, [
            'config_value' => $status
        ]);

        return redirect()->to('/admin/dashboard');
    }
}
