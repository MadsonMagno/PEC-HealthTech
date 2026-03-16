<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;
use App\Http\Controllers\BaseController;

class ProdutoController extends BaseController
{
    public function __construct()
    {
        $this->model = new Produto;
    }

}
