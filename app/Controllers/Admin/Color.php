<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Color extends AdminBaseController
{
    public function index()
    {
        return view('admin/colors');
    }
}
