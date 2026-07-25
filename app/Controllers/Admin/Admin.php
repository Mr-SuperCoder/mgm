<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Admin extends BaseController
{
    public function users()
    {
        $userModel = new UserModel();

        $data['users'] = $userModel->findAll();

        return view('admin/users', $data);
    }

    public function newUser()
    {
        return view('admin/add_user');
    }

    public function createUser()
    {
        $userModel = new UserModel();

        $userModel->save([
            'name'     => $this->request->getPost('name'),
            'username' => $this->request->getPost('username'),
            'password' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
            'role'     => $this->request->getPost('role')
        ]);

        return redirect()->to('/admin/users');
    }

    public function editUser($id)
    {
        $userModel = new UserModel();

        $data['user'] = $userModel->find($id);

        return view('admin/edit_user', $data);
    }

    public function updateUser($id)
    {
        $userModel = new UserModel();

        $userModel->update($id, [
            'name'     => $this->request->getPost('name'),
            'username' => $this->request->getPost('username'),
            'role'     => $this->request->getPost('role')
        ]);

        return redirect()->to('/admin/users');
    }

    public function deleteUser($id)
    {
        $userModel = new UserModel();

        $userModel->delete($id);

        return redirect()->to('/admin/users');
    }
}