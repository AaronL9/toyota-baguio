<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Validation\Validation;

class SampleController extends BaseController
{

    /**
     * Validation
     *
     * @return void
     */
    public function index()
    {
        /** @var Validation */
        $validation = service('validation');

        $validation->setRules([
            'field_name' => [
                'label' => 'Any Label',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Custom error message when required fail'
                ]
            ]
        ]);

        $data = [
            'field_name' => 'value'
        ];

        if (!$validation->run($data)) {
            $errors = $validation->getErrors();
        }

        $validatedData = $validation->getValidated();

        return $validatedData;
    }
}
