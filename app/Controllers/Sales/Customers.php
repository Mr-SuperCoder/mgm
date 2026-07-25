<?php

namespace App\Controllers\Sales;

use App\Controllers\BaseController;
use App\Models\CustomerModel;

class Customers extends BaseController
{
    protected $customerModel;

    public function __construct()
    {
        $this->customerModel = new CustomerModel();
    }

    // ================= LIST (WITH PAGINATION) =================
    public function index()
{
    $perPage = 10;

    $customers = $this->customerModel
        ->orderBy('id', 'DESC')
        ->paginate($perPage);

    return view('sales/customers/index', [
        'customers' => $customers,
        'pager'     => $this->customerModel->pager
    ]);
}

    // ================= STORE =================
    public function store()
    {
        $data = [
            'name'        => $this->request->getPost('name'),
            'phone'       => $this->request->getPost('phone'),
            'email'       => $this->request->getPost('email'),
            'address'     => $this->request->getPost('address'),
            'tin_number'  => $this->request->getPost('tin_number'),
            'vrn'         => $this->request->getPost('vrn'),
            'created_at'  => date('Y-m-d H:i:s')
        ];

        $data = array_filter($data, fn($value) => $value !== null && $value !== '');

        $this->customerModel->insert($data);

        return redirect()->to(site_url('sales/customers'))
            ->with('success', 'Customer added successfully');
    }

    // ================= EDIT =================
    public function edit($id)
    {
        $customer = $this->customerModel->find($id);

        if (!$customer) {
            return redirect()->to(site_url('sales/customers'))
                ->with('error', 'Customer not found');
        }

        return view('sales/customers/edit', [
            'customer' => $customer
        ]);
    }

    // ================= UPDATE =================
    public function update($id)
    {
        $data = [
            'name'        => $this->request->getPost('name'),
            'phone'       => $this->request->getPost('phone'),
            'email'       => $this->request->getPost('email'),
            'address'     => $this->request->getPost('address'),
            'tin_number'  => $this->request->getPost('tin_number'),
            'vrn'         => $this->request->getPost('vrn'),
        ];

        $data = array_filter($data, fn($value) => $value !== null && $value !== '');

        $this->customerModel->update($id, $data);

        return redirect()->to(site_url('sales/customers'))
            ->with('success', 'Customer updated successfully');
    }

    // ================= DELETE =================
    public function delete($id)
    {
        $this->customerModel->delete($id);

        return redirect()->to(site_url('sales/customers'))
            ->with('success', 'Customer deleted successfully');
    }
}