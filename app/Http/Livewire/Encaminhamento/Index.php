<?php

namespace App\Http\Livewire\Encaminhamento;

use App\Models\Encaminhamento;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use WireUi\Traits\Actions;
use Livewire\WithPagination;

class Index extends Component
{

    use Actions;
    use WithPagination;

    public $search = '';
    public $tipo = 'Consulta';
    public $data = '';
    public $arquivados = '';
    public $createModal= false;
    public $encaminhamento_id;
    public $consulta = 'Todos';
    public $exame = 'Todos';

    protected $listeners = ['encaminhamentoCriado' => '$refresh', 'fecharModal' => 'fecharModal'];

    public function render()
    {



        $tipo = $this->tipo == 'Todos' ? '' : $this->tipo;
        $data = $this->data == '' ? date('Y-m-d') : $this->data;
        $consulta = $this->consulta == 'Todos' ? '' : $this->consulta;
        $exame = $this->exame == 'Todos' ? '' : $this->exame;



        if(Auth::user()->is_admin() or Auth::user()->role == 'Colaborador'){

            if($this->arquivados == 1){
                $registros = Encaminhamento::
                where('nome', 'like', '%'.$this->search.'%')
                ->where('tipo', 'like', '%'.$tipo.'%')
                ->where(function($query) use ($consulta, $exame){
                    return $query
                            ->where('especialidade', 'like', '%'.$consulta.'%')
                            ->OrWhere('exame', 'like', '%'.$exame.'%');
                })
                ->whereDate('created_at', $data)
                ->withTrashed()
                ->paginate(config('system.GERAL.QTD_PAGINACAO_PADRAO'));
            }else{
                $registros = Encaminhamento::
                where('nome', 'like', '%'.$this->search.'%')
                ->where(function($query) use ($consulta, $exame){
                    return $query
                            ->where('especialidade', 'like', '%'.$consulta.'%')
                            ->OrWhere('exame', 'like', '%'.$exame.'%');
                })
                ->where('tipo', 'like', '%'.$tipo.'%')
                ->whereDate('created_at', $data)
                ->paginate(config('system.GERAL.QTD_PAGINACAO_PADRAO'));
            }


        }else{

            if($this->arquivados == 1){
                $registros = Encaminhamento::
                where('nome', 'like', '%'.$this->search.'%')
                ->where('tipo', 'like', '%'.$tipo.'%')
                ->where(function($query) use ($consulta, $exame){
                    return $query
                            ->where('especialidade', 'like', '%'.$consulta.'%')
                            ->OrWhere('exame', 'like', '%'.$exame.'%');
                })
                ->whereDate('created_at', $data)
                ->withTrashed()
                ->where('user_id', auth()->user()->id)
                ->paginate(config('system.GERAL.QTD_PAGINACAO_PADRAO'));
            }else{
                $registros = Encaminhamento::
                where('nome', 'like', '%'.$this->search.'%')
                ->where('tipo', 'like', '%'.$tipo.'%')
                ->where(function($query) use ($consulta, $exame){
                    return $query
                            ->where('especialidade', 'like', '%'.$consulta.'%')
                            ->OrWhere('exame', 'like', '%'.$exame.'%');
                })
                ->whereDate('created_at', $data)
                ->where('user_id', auth()->user()->id)
                ->paginate(config('system.GERAL.QTD_PAGINACAO_PADRAO'));
            }
        }

        return view('livewire.encaminhamento.index', ['registros' => $registros]);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function fecharModal(){
        // $this->createModal = false;
        $this->encaminhamento_id = '';
    }


    public function delete($id)
    {

        Encaminhamento::find($id)->delete();

       $this->notification()->success(
        $title = 'Registro Excluído',
        $description = 'O Registro foi arquivado com sucesso!'
        );

        $this->resetPage();

    }

    public function editar($id){

        $this->encaminhamento_id = $id;
        $this->createModal = true;

    }

    public function setTipo($tipo){

        $this->tipo = $tipo;

    }


}

