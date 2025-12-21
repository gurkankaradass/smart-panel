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
}
