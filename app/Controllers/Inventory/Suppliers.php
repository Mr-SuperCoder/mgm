<?php

namespace App\Controllers\Inventory;

use App\Controllers\BaseController;
use App\Models\SupplierModel;

class Suppliers extends BaseController
{
    protected $supplierModel;

    public function __construct()
    {
        $this->supplierModel = new SupplierModel();
    }

    // ================= INDEX =================
    public function index()
    {
        $data = [
            'suppliers' => $this->supplierModel->findAll()
        ];

        return view('inventory/suppliers/index', $data);
    }

    // ================= CREATE VIEW =================
    public function create()
    {
        return view('inventory/suppliers/create');
    }

    // ================= STORE =================
    public function store()
    {
        $this->supplierModel->save([
            'name'    => $this->request->getPost('name'),
            'phone'   => $this->request->getPost('phone'),
            'email'   => $this->request->getPost('email'),
            'address' => $this->request->getPost('address'),
        ]);

        return redirect()
            ->to(site_url('inventory/suppliers'))
            ->with('success', 'Supplier added successfully');
    }

    // ================= EDIT =================
    public function edit($id)
    {
        $data = [
            'supplier' => $this->supplierModel->find($id)
        ];

        return view('inventory/suppliers/edit', $data);
    }

    // ================= UPDATE =================
    public function update($id)
    {
        $this->supplierModel->update($id, [
            'name'    => $this->request->getPost('name'),
            'phone'   => $this->request->getPost('phone'),
            'email'   => $this->request->getPost('email'),
            'address' => $this->request->getPost('address'),
        ]);

        return redirect()
            ->to(site_url('inventory/suppliers'))
            ->with('success', 'Supplier updated successfully');
    }

    // ================= DELETE =================
    public function delete($id)
    {
        $this->supplierModel->delete($id);

        return redirect()
            ->to(site_url('inventory/suppliers'))
            ->with('success', 'Supplier deleted successfully');
    }
}