<?php

namespace App\Http\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;
use WireUi\Traits\Actions;

class Create extends Component
{

    use Actions;

    public $produto;
    public $produto_id;


    protected $rules = [
        'produto.nome' => 'required|min:6',
        'produto.codigo_sku' => '',
        'produto.formato' => '',
        'produto.tipo' => '',
        'produto.status' => '',
        'produto.unidade' => '',
        'produto.condicao' => '',
        'produto.preco_venda' => 'required',
    ];


    public function render()
    {
        if($this->produto_id){
            $this->produto = Produto::find($this->produto_id);
        }else{
            $this->produto = new Produto();
        }

       return view('livewire.produto.create');
    }

    public function save(){

        $this->validate();

        $this->produto->save();

        $this->emit('produtoCriado');


        if($this->produto_id){
            $this->notification()->success(
                $title = 'Registro Atualizado',
                $description = 'O Registro foi Atualizado com sucesso!'
            );
        }else{
            $this->notification()->success(
            $title = 'Registro Incluído',
            $description = 'O Registro foi incluído com sucesso!'
            );
        }

        $this->emit('fecharModal');

    }

    public function edit($id){
        $this->produto_id = $id;
    }



}
