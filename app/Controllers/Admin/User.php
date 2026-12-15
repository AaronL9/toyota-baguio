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
     * View user list
     *
     * @return void
     */
    public function index()
    {
        $this->addJsEntries('js/admin/users.js');

        $page = $this->request->getGet("page") ?? 1;
        $search = $this->request->getGet("search") ?? "";

        $model = model(UserModel::class);

        $users = $model
            ->select('*')
            ->where('user_delete', 0)
            ->where('user_uname !=', 'dev') // Excludes the 'dev' user
            ->groupStart()
            ->like('user_uname', $search, 'both')
            ->orLike('user_fname', $search, 'both')
            ->orLike('user_lname', $search, 'both')
            ->groupEnd()
            ->paginate(10, 'default', $page);

        $data['users'] = $users;
        $data['pagination'] = $model->pager->getDetails();
        $data['search'] = $search;

        return view("admin/users", $data);
    }

    /**
     * Return the properties of a resource object.
     *
     * @param int|string|null $id
     *
     * @return string
     */
    public function show($id = null)
    {
        $model = model(UserModel::class);

        $user = $model->find($id);

        $data['user'] = $user;

        return view('admin/users-show', $data);
    }

    /**
     * Show create form for user
     *
     * @return void
     */
    public function new()
    {
        $this->addJsEntries('js/admin/users-create.js');

        return view('admin/users/users-create');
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
                'user_position' => [
                    'label' => 'Position',
                    'rules' => 'field_exists',
                    'errors' => [
                        'field_exists' => 'Position must exist',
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
        $validatedData['user_encode'] = session()->get('user_no');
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
        if ($id === null) {
            return $this->respond([
                'message' => 'No resources found',
                'data' => null,
                'error' => null
            ], ResponseInterface::HTTP_NOT_FOUND);
        }

        /** @var Validation */
        $validation = service('validation');

        $validation->setRules([
            'first_name' => [
                'label' => 'First Name',
                'rules' => 'required',
            ],
            'last_name' => [
                'label' => 'Last Name',
                'rules' => 'required',
            ],
            'middle_name' => [
                'label' => 'Middle Name',
                'rules' => 'field_exists',
            ],
            'username' => [
                'label' => 'Username',
                'rules' => "required|min_length[3]|max_length[32]|alpha_numeric|is_unique[users.user_uname,user_no,{$id}]",
                'errors' => [
                    'is_unique' => 'The username is already taken. Please choose a different one.',
                ],
            ]
        ]);

        if (!$validation->run($this->request->getPost())) {
            return $this->respond([
                'message' => 'Validation Error',
                'data' => null,
                'error' => $validation->getErrors()
            ], ResponseInterface::HTTP_UNPROCESSABLE_ENTITY);
        }

        $data = $validation->getValidated();

        $model = model(UserModel::class);
        $model->update($id, [
            'user_fname' => $data['first_name'],
            'user_lname' => $data['last_name'],
            'user_uname' => $data['username'],
            'user_mname' => $data['middle_name'],
        ]);

        return $this->respond([
            'message' => 'success',
            'data' => null,
            'error' => null,
        ], ResponseInterface::HTTP_OK);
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

    /**
     * Delete User
     *
     * @param string|int $id
     * @return void
     */
    public function delete($id)
    {
        $model = model(UserModel::class);

        if (!$model->find($id)) {
            return $this->failNotFound();
        }

        $model->update($id, [
            'user_delete' => 1,
        ]);

        return $this->respond([
            'message' => 'Succesfully delete user',
            'data' => null,
            'error' => null
        ], ResponseInterface::HTTP_OK);
    }

    /**
     * Disabled User
     *
     * @param string|int $id
     * @return void
     */
    public function disable($id)
    {
        $model = model(UserModel::class);

        if (!$model->find($id)) {
            return $this->failNotFound();
        }

        $model->update($id, [
            'user_inactive' => 1,
        ]);

        return redirect()->back()->with('success', 'Account has been disabled successfully');
    }

    /**
     * Enable User
     *
     * @param string|int $id
     * @return void
     */
    public function enable($id)
    {
        $model = model(UserModel::class);

        if (!$model->find($id)) {
            return $this->failNotFound();
        }

        $model->update($id, [
            'user_inactive' => 0,
        ]);

        return redirect()->back()->with('success', 'Account has been enabled successfully');
    }
}
