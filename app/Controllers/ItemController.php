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
}
