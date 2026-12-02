<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Account extends AdminBaseController
{
    protected UserModel $users;

    public function __construct()
    {
        $this->users = new UserModel();
    }

    /**
     * Show "My Account" page (profile + change password).
     */
    public function index()
    {
        $this->addJsEntries('js/admin/account.js');

        $user_no = session()->get('admin')['user_no'] ?? null;

        $user = $this->users->find($user_no);

        return view('admin/account', ['user' => $user]);
    }

    /**
     * Update own profile (names + username).
     */
    public function updateProfile()
    {
        $id = session()->get('admin')['user_no'] ?? null;

        $rules = [
            'user_lname' => 'required|max_length[75]',
            'user_fname' => 'required|max_length[75]',
            'user_mname' => 'permit_empty|max_length[75]',
            'user_uname' => "required|alpha_numeric|min_length[3]|max_length[75]|is_unique[users.user_uname,user_no,{$id}]",
        ];

        $messages = [
            'user_lname' => ['required' => 'Last name is required.'],
            'user_fname' => ['required' => 'First name is required.'],
            'user_uname' => [
                'required'      => 'Username is required.',
                'alpha_numeric' => 'Username may only contain letters and numbers.',
                'is_unique'     => 'That username is already taken.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('profile_errors', $this->validator->getErrors());
        }

        $data = [
            'user_lname' => trim($this->request->getPost('user_lname')),
            'user_fname' => trim($this->request->getPost('user_fname')),
            'user_mname' => trim((string) $this->request->getPost('user_mname')),
            'user_uname' => trim($this->request->getPost('user_uname')),
        ];

        try {
            $this->users->update($id, $data);
        } catch (\Throwable $e) {
            log_message('error', 'Account profile update failed: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Unable to update your profile. Please try again.');
        }

        $user = session()->get('admin');
        $user['name'] = "{$data['user_fname']} {$data['user_lname']}";

        // Keep session in sync
        session()->set('admin', $user);

        return redirect()->to(site_url('admin/myaccount'))->with('success', 'Your profile has been updated.');
    }

    /**
     * Change own password.
     */
    public function updatePassword()
    {
        $user = $this->currentUser();
        if (! $user) {
            return redirect()->to(site_url('admin/login'));
        }

        $rules = [
            'user_pword_current' => 'required',
            'user_pword'         => 'required|min_length[8]|max_length[72]',
            'user_pword_confirm' => 'required|matches[user_pword]',
        ];

        $messages = [
            'user_pword_current' => ['required' => 'Please enter your current password.'],
            'user_pword'         => [
                'required'   => 'Please enter a new password.',
                'min_length' => 'New password must be at least 8 characters.',
                'max_length' => 'New password must not exceed 72 characters.',
            ],
            'user_pword_confirm' => [
                'required' => 'Please confirm your new password.',
                'matches'  => 'Passwords do not match.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->with('password_errors', $this->validator->getErrors());
        }

        $current = (string) $this->request->getPost('user_pword_current');
        $new     = (string) $this->request->getPost('user_pword');

        if (! password_verify($current, $user['user_pword'])) {
            return redirect()->back()->with('password_errors', [
                'user_pword_current' => 'Your current password is incorrect.',
            ]);
        }

        if (password_verify($new, $user['user_pword'])) {
            return redirect()->back()->with('password_errors', [
                'user_pword' => 'New password must be different from your current password.',
            ]);
        }

        try {
            $this->users->update($user['user_no'], [
                'user_pword' => password_hash($new, PASSWORD_DEFAULT),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Account password update failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Unable to change your password. Please try again.');
        }

        // Prevent session fixation after a credential change
        session()->regenerate();

        return redirect()->to(site_url('admin/myaccount'))->with('success', 'Your password has been changed.');
    }

    private function currentUser(): ?array
    {
        $id = session()->get('admin')['user_no'] ?? null;

        if (! $id) {
            return null;
        }

        $user = $this->users->find($id);

        return $user ? (array) $user : null;
    }
}
