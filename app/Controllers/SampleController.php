<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class SampleController extends BaseController
{
    public function index()
    {
        echo 'hello world';
    }
}
