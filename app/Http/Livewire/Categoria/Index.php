<?php

namespace App\Http\Livewire\Categoria;

use App\Models\Categoria;
use Livewire\Component;
use WireUi\Traits\Actions;
use Livewire\WithPagination;

class Index extends Component
{

    use Actions;
    use WithPagination;

    public $search = '';
    public $createModal= false;
    public $categoria_id;

    protected $listeners = ['categoriaCriada' => '$refresh', 'fecharModal' => 'fecharModal'];

    public function render()
    {

        $registros = Categoria::where('nome', 'like', '%'.$this->search.'%')->paginate(config('system.GERAL.QTD_PAGINACAO_PADRAO'));

        return view('livewire.categoria.index', ['registros' => $registros]);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function fecharModal(){
        $this->createModal = false;
        $this->categoria_id = '';
    }


    public function delete($id)
    {

        Categoria::find($id)->delete();

       $this->notification()->success(
        $title = 'Registro Excluído',
        $description = 'O Registro foi excluído com sucesso!'
        );
    }

    public function editar($id){

        $this->categoria_id = $id;
        $this->createModal = true;

    }


}
