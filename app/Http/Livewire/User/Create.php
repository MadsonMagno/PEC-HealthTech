<?php

namespace App\Http\Livewire\User;

use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use WireUi\Traits\Actions;

class Create extends Component
{

    use Actions;
    use AuthorizesRequests;

    public $user;
    public $user_id;


    protected $rules = [
        'user.name' => 'required|min:6',
        'user.email' => 'email|required',
        'user.role' => 'required',

    ];


    public function render()
    {


        if($this->user_id){
            $this->user = User::find($this->user_id);
        }else{
            $this->user = new User();
        }

       return view('livewire.user.create');
    }

    public function save(){

        $this->validate();

        $this->user->password = Hash::make('123456789');

        $this->user->save();

        $this->emit('userCriado');


        if($this->user_id){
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
        $this->user_id = $id;
    }



}
