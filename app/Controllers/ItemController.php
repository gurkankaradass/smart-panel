<?php

namespace App\Controllers;

use App\Models\ItemModel;

class ItemController extends BaseController
{
    public function index()
    {
        $itemModel = new ItemModel();

        $items = $itemModel->orderBy('position', 'ASC')->findAll();

        return view('items/index', [
            'items' => $items
        ]);
    }

    public function create()
    {
        return view('items/create');
    }

    public function store()
    {
        $itemModel = new ItemModel();

        $data = $this->request->getPost([
            'title',
            'description',
        ]);

        if ($itemModel->insert($data)) {
            return redirect()->to("/items")->with("success", "Item Başarıyla Eklendi!");
        } else {
            return redirect()->back()->with("error", "Item Eklenirken Hata Oluştu.");
        }
    }

    public function edit($id)
    {
        $itemModel = new ItemModel();
        $item = $itemModel->find($id);

        if (!$item) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Item Bulunamadı');
        }

        return view('items/edit', [
            'item' => $item
        ]);
    }

    public function update($id)
    {
        $itemModel = new ItemModel();

        $data = $this->request->getPost([
            'title',
            'description',
        ]);

        if ($itemModel->update($id, $data)) {
            return redirect()->to("/items")->with("success", "Item Başarıyla Güncellendi!");
        } else {
            return redirect()->back()->with("error", "Item Güncellenirken Hata Oluştu.");
        }
    }

    public function delete($id)
    {
        $itemModel = new ItemModel();

        if ($itemModel->delete($id)) {
            return redirect()->to("/items")->with("success", "Item Başarıyla Silindi!");
        } else {
            return redirect()->back()->with("error", "Item Silinirken Hata Oluştu.");
        }
    }

    public function reorder()
    {
        $positions = $this->request->getJSON(true);

        if (!$positions) {
            return $this->response->setJSON([
                'status' => 'error'
            ]);
        }

        $model = new ItemModel();

        foreach ($positions as $item) {
            $model->update($item['id'], [
                'position' => $item['position']
            ]);
        }

        return $this->response->setJSON([
            'status' => 'success'
        ]);
    }
}
