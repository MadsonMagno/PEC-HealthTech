<?php

namespace App\Http\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;
use WireUi\Traits\Actions;
use Livewire\WithPagination;

class Index extends Component
{

    use Actions;
    use WithPagination;

    public $search = '';
    public $createModal= false;
    public $produto_id;

    protected $listeners = ['produtoCriado' => '$refresh', 'fecharModal' => 'fecharModal'];

    public function render()
    {

        $registros = Produto::where('nome', 'like', '%'.$this->search.'%')->paginate(config('system.GERAL.QTD_PAGINACAO_PADRAO'));

        return view('livewire.produto.index', ['registros' => $registros]);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function fecharModal(){
        $this->createModal = false;
        $this->produto_id = '';
    }


    public function delete($id)
    {

        Produto::find($id)->delete();

       $this->notification()->success(
        $title = 'Registro Excluído',
        $description = 'O Registro foi excluído com sucesso!'
        );
    }

    public function editar($id){

        $this->produto_id = $id;
        $this->createModal = true;

    }


}
