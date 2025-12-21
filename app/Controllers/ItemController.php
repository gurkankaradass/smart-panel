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

        $itemModel->insert($data);

        return redirect()->to('/items');
    }

    public function edit($id)
    {
        $itemModel = new ItemModel();
        $item = $itemModel->find($id);

        if(!$item){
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

        $itemModel->update($id,$data);

        return redirect()->to('/items');
    }

    public function delete($id)
    {
        $itemModel = new ItemModel();

        $itemModel->delete($id);

        return redirect()->to('/items')->with('success', 'Item silindi');
    }
}