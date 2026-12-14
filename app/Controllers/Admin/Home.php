<?php

namespace App\Controllers\Admin;

use CodeIgniter\HTTP\ResponseInterface;

class Home extends AdminBaseController
{
    public function getIndex()
    {
        $admin = $this->session->get('admin');

        if (empty($admin['access'])) {
            return redirect()->to('/admin/default');
        }

        return redirect()->to($admin['access'][0] ?? '/admin/login');
    }

    public function noModules()
    {
        return view('admin/no-modules');
    }
}
