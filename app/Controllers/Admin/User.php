<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;
use App\Models\UserModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Validation\Validation;

class User extends AdminBaseController
{
    use ResponseTrait;

    /**
     * View user view
     *
     * @return void
     */
    public function index()
    {
        $this->addJsEntries('js/admin/users.js');

        $data["page"] = "users";

        return view("admin/users/user-view", $data);
    }

    /**
     * Show create form for user
     *
     * @return void
     */
    public function new()
    {
        $this->addJsEntries('js/admin/users_create.js');

        return view('admin/users/users_create');
    }

    /**
     * 
     *
     * @return void
     */
    public function create()
    {
        /** @var Validation */
        $validation = service('validation');

        $validation->setRules(
            [
                'user_lname' => [
                    'label' => 'Last Name',
                    'rules' => 'required|min_length[2]|max_length[64]|alpha_space',
                ],
                'user_fname' => [
                    'label' => 'First Name',
                    'rules' => 'required|min_length[2]|max_length[64]|alpha_space',
                ],
                'user_mname' => [
                    'label' => 'Middle Name',
                    'rules' => 'permit_empty|min_length[2]|max_length[64]|alpha_space',
                ],
                'user_uname' => [
                    'label' => 'Username',
                    'rules' => 'required|min_length[3]|max_length[32]|alpha_numeric|is_unique[users.user_uname]',
                    'errors' => [
                        'is_unique' => 'The username is already taken. Please choose a different one.',
                    ],
                ],
                'user_pword' => [
                    'label' => 'Password',
                    'rules' => 'required|min_length[8]|max_length[255]',
                ],
                'user_pword_confirm' => [
                    'label' => 'Confirm Password',
                    'rules' => 'matches[user_pword]',
                ],
            ]
        );

        if (! $validation->run($this->request->getPost())) {
            foreach ($validation->getErrors() as $field => $message) {
                session()->setFlashdata("errors.{$field}", $message);
            }

            return redirect()->back()->withInput();
        }

        $validatedData = $validation->getValidated();

        $validatedData['user_pword'] = password_hash($validatedData['user_pword'], PASSWORD_DEFAULT);
        $validatedData['user_encode_date'] = session()->get('user_no');
        $validatedData['user_encode_date'] = date('Y-m-d H:i:s');

        $model = model(UserModel::class);
        $model->insert($validatedData);

        // pretty_print($validatedData);
        return redirect()->to('/admin/users')->with('success', 'User created successfully.');
    }

    /**
     * Show edit user form
     *
     * @param string|int|null $id
     * @return void
     */
    public function edit($id = null)
    {
        $this->addJsEntries('js/admin/user-edit.js');

        $model = model(UserModel::class);

        $data['user'] = $model->findUser($id);

        return view('admin/users/user-edit', $data);
    }

    /**
     * Update user information
     *
     * @param string|int|null $id
     * @return void
     */
    public function update($id = null)
    {
        $model = model(UserModel::class);

        $data = [
            'user_lname' => $this->request->getPost('last_name'),
            'user_fname' => $this->request->getPost('first_name'),
            'user_mname' => $this->request->getPost('middle_name'),
            'user_uname' => $this->request->getPost('username'),
            'user_inactive' => $this->request->getPost('inactive') ? 1 : 0,
        ];

        $rule = [
            'user_lname' => 'required',
            'user_fname' => 'required',
            'user_uname' => 'required'
        ];

        if (!$this->validateData($data, $rule)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $model->update($id, $data);

        return $this->respond(['message' => 'User updated successfully.'], ResponseInterface::HTTP_OK);
    }

    /**
     * Reset the password of the user
     *
     * @param string|int $id
     * @return void
     */
    public function resetPassword($id = null)
    {
        if ($id == null) {
            return $this->failNotFound('User ID is required.');
        }

        $model = model(UserModel::class);

        $data = [
            'user_pword' => password_hash('Toyota12345', PASSWORD_DEFAULT),
        ];

        $model->update($id, $data);

        return $this->respond(['message' => 'Password reset successfully.'], ResponseInterface::HTTP_OK);
    }

    public function delete() {}
}
