<?php

namespace App\Http\Livewire\User;

use App\Models\User;
use Livewire\Component;
use WireUi\Traits\Actions;
use Livewire\WithPagination;

class Index extends Component
{

    use Actions;
    use WithPagination;

    public $search = '';
    public $createModal= false;
    public $user_id;

    protected $listeners = ['userCriado' => '$refresh', 'fecharModal' => 'fecharModal'];

    public function render()
    {

        $registros = User::where('name', 'like', '%'.$this->search.'%')->where('role','<>','Admin')->paginate(config('system.GERAL.QTD_PAGINACAO_PADRAO'));

        return view('livewire.user.index', ['registros' => $registros]);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function fecharModal(){
        $this->createModal = false;
        $this->user_id = '';
    }


    public function delete($id)
    {

        User::find($id)->delete();

       $this->notification()->success(
        $title = 'Registro Excluído',
        $description = 'O Registro foi excluído com sucesso!'
        );
    }

    public function editar($id){

        $this->user_id = $id;
        $this->createModal = true;

    }


}
