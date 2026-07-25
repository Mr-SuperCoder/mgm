<?php

namespace App\Controllers\Inventory;

use App\Controllers\BaseController;
use App\Models\CategoryModel;

class Categories extends BaseController
{
    protected $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    // ================= INDEX =================
    public function index()
    {
        $data = [
            'categories' => $this->categoryModel->findAll(),
        ];

        return view('inventory/categories/index', $data);
    }

    // ================= STORE =================
    public function store()
    {
        $this->categoryModel->save([
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
        ]);

        return redirect()
            ->to(site_url('inventory/categories'))
            ->with('success', 'Category added successfully');
    }

    // ================= UPDATE =================
    public function update($id)
    {
        $this->categoryModel->update($id, [
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
        ]);

        return redirect()
            ->to(site_url('inventory/categories'))
            ->with('success', 'Category updated successfully');
    }

    // ================= DELETE =================
    public function delete($id)
    {
        $this->categoryModel->delete($id);

        return redirect()
            ->to(site_url('inventory/categories'))
            ->with('success', 'Category deleted successfully');
    }

    // ================= EXPORT PDF (FILTERED) =================
    public function export()
    {
        $keyword = $this->request->getGet('q');

        $model = $this->categoryModel;

        // 🔍 FILTER LOGIC
        if (!empty($keyword)) {
            $categories = $model
                ->like('name', $keyword)
                ->orLike('description', $keyword)
                ->findAll();
        } else {
            $categories = $model->findAll();
        }

        // 📄 LOAD VIEW
        $html = view('inventory/categories/download_pdf', [
            'categories' => $categories,
            'keyword' => $keyword
        ]);

        // 🧾 DOMPDF GENERATION
        $dompdf = new \Dompdf\Dompdf();

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // 📥 DOWNLOAD
        return $dompdf->stream(
            "categories_" . date('Y-m-d_H-i-s') . ".pdf",
            ["Attachment" => true]
        );
    }
}