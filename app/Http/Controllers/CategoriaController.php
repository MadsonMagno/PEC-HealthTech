<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use App\Http\Controllers\BaseController;

class CategoriaController extends BaseController
{

    public function __construct()
    {
        $this->model = new Categoria;
    }

}
