<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ConfigModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Validation\Validation;

class Config extends AdminBaseController
{
    public function index()
    {
        return view('admin/configs');
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function heroSection()
    {
        $model = model(ConfigModel::class);

        $data['hero'] = $model->getHeroSection();

        return view('admin/cms/hero-section', $data);
    }

    /**
     * Show list of emails
     *
     * @return void
     */
    public function emails()
    {
        $model = model(ConfigModel::class);

        $data['contacts'] = $model->getEmails();

        return view('admin/contacts-emails', $data);
    }

    /**
     * Show adding of email form
     *
     * @return void
     */
    public function newEmails()
    {
        return view('admin/contacts-emails-create');
    }

    /**
     * Create email for deptartment
     *
     * @return void
     */
    public function createEmails()
    {
        $requestData = $this->request->getPost();

        /** @var Validation */
        $validation = service('validation');

        $validation->setRules([
            'department' => [
                'label' => 'Department',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Please add department'
                ]
            ],
            'email' => [
                'label' => 'Email',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Please add email'
                ]
            ]
        ]);

        if (!$validation->run($requestData)) {
            foreach ($validation->getErrors() as $field => $message) {
                session()->setFlashdata("errors.{$field}", $message);
            }

            return redirect()->back()->withInput();
        }

        $validatedData = $validation->getValidated();

        $entry = [
            'config_code' => url_title($validatedData['department'] . 'emails', '-', true),
            'config_label' => 'Department Emails',
            'config_title' => $validatedData['department'],
            'config_value' => $validatedData['email']
        ];

        $model = model(ConfigModel::class);

        // Insert Contacts
        $model->insert($entry);

        return redirect()->to('/admin/configs/contacts/emails')->with('success', 'Successfully Added');
    }

    /**
     * Delete a single email
     *
     * @param string|int $config_no
     * @return void
     */
    public function deleteEmails($config_no)
    {
        $model = model(ConfigModel::class);

        $model->delete($config_no);

        return redirect()->to('/admin/configs/contacts/emails')->with('success', 'Succesffully Deleted');
    }

    /**
     * Show list of contacts
     *
     * @return void
     */
    public function contacts()
    {
        $model = model(ConfigModel::class);

        $data['contacts'] = $model->getContacts();

        return view('admin/contacts', $data);
    }

    /**
     * Show Contact form
     *
     * @return void
     */
    public function newContacts()
    {
        return view('admin/contacts-create');
    }

    /**
     * Show Edit Contact Form
     * 
     * @param string|int|null $config_no
     * 
     * @return string
     */
    public function editContacts($config_no)
    {
        $model = model(ConfigModel::class);

        $data['cc'] = $model->find($config_no);

        return view('admin/contacts-edit', $data);
    }

    /**
     * Show Update Contact Form
     * 
     * @param string|int|null $config_no
     * 
     * @return string
     */
    public function updateContacts($config_no = null)
    {
        $requestData = $this->request->getPost();

        /** @var Validation */
        $validation = service('validation');

        $validation->setRules([
            'department' => [
                'label' => 'Department',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Please add department'
                ]
            ],
            'contact' => [
                'label' => 'Contact',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Please add contact'
                ]
            ]
        ]);

        if (!$validation->run($requestData)) {
            foreach ($validation->getErrors() as $field => $message) {
                session()->setFlashdata("errors.{$field}", $message);
            }

            return redirect()->back()->withInput();
        }

        $validatedData = $validation->getValidated();

        $entry = [
            // 'config_code' => url_title($validatedData['department'], '-', true),
            // 'config_label' => 'Department Contact Numbers',
            'config_title' => $validatedData['department'],
            'config_value' => $validatedData['contact']
        ];

        $model = model(ConfigModel::class);

        $model->update($config_no, $entry);

        return redirect()->to('/admin/configs/contacts')->with('success', 'Successfully Updated');
    }

    /**
     * Create a contact
     *
     * @return void
     */
    public function createContacts()
    {
        $requestData = $this->request->getPost();

        /** @var Validation */
        $validation = service('validation');

        $validation->setRules([
            'department' => [
                'label' => 'Department',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Please add department'
                ]
            ],
            'contact' => [
                'label' => 'Contact',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Please add contact'
                ]
            ],
            'email' => [
                'label' => 'Email',
                'rules' => 'required',
                'errors' => [
                    'if_exist'
                ]
            ]
        ]);

        if (!$validation->run($requestData)) {
            foreach ($validation->getErrors() as $field => $message) {
                session()->setFlashdata("errors.{$field}", $message);
            }

            return redirect()->back()->withInput();
        }

        $validatedData = $validation->getValidated();

        $entry = [
            'config_code' => url_title($validatedData['department'], '-', true),
            'config_label' => 'Department Contact Numbers',
            'config_title' => $validatedData['department'],
            'config_value' => $validatedData['contact']
        ];

        $model = model(ConfigModel::class);

        // Insert Contacts
        $model->insert($entry);

        // Insertr Email
        $model->insert([
            'config_code' => url_title($validatedData['department'] . ' email', '-', true),
            'config_label' => 'Department Emails',
            'config_title' => $validatedData['department'],
            'config_value' => $validatedData['email']
        ]);

        return redirect()->to('/admin/configs/contacts')->with('success', 'Successfully Added');
    }

    /**
     * Delete a single contact
     *
     * @param string|int $config_no
     * @return void
     */
    public function deleteContacts($config_no)
    {
        $model = model(ConfigModel::class);

        $model->delete($config_no);

        return redirect()->to('/admin/configs/contacts')->with('success', 'Succesffully Deleted');
    }
}
