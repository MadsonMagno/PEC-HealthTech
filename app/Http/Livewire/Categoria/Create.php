<?php

namespace App\Http\Livewire\Categoria;

use App\Models\Categoria;
use Livewire\Component;
use WireUi\Traits\Actions;

class Create extends Component
{

    use Actions;


    // public $nome;
    // public $cor;
    public $categoria;
    public $categoria_id;


    protected $rules = [
        'categoria.nome' => 'required|min:6',
        'categoria.cor' => '',
    ];


    public function render()
    {
        if($this->categoria_id){
            $this->categoria = Categoria::find($this->categoria_id);
        }else{
            $this->categoria = new Categoria();
        }

       return view('livewire.categoria.create');
    }

    public function save(){

        $this->validate();

        $this->categoria->save();

        $this->emit('categoriaCriada');


        if($this->categoria_id){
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
        $this->categoria_id = $id;
    }



}
