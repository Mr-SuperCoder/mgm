<?php

namespace App\Controllers\Inventory;

use App\Controllers\BaseController;
use App\Models\ItemsModel;

class Items extends BaseController
{
    protected $itemsModel;

    public function __construct()
    {
        $this->itemsModel = new ItemsModel();
    }

    // LIST ITEMS + SEARCH
    public function index()
    {
        $keyword = $this->request->getGet('search');

        $model = $this->itemsModel;

        if (!empty($keyword)) {
            $model = $model->like('name', $keyword);
        }

        $data = [
            'items'  => $model->findAll(),
            'search' => $keyword
        ];

        return view('inventory/items/index', $data);
    }

    // STORE
    public function store()
    {
        $this->itemsModel->insert([
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description')
        ]);

        return redirect()->to(site_url('inventory/items'))
                         ->with('success', 'Item added successfully');
    }

    // UPDATE
    public function update($id)
    {
        $this->itemsModel->update($id, [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description')
        ]);

        return redirect()->to(site_url('inventory/items'))
                         ->with('success', 'Item updated successfully');
    }

    // DELETE
    public function delete($id)
    {
        $this->itemsModel->delete($id);

        return redirect()->to(site_url('inventory/items'))
                         ->with('success', 'Item deleted successfully');
    }
}