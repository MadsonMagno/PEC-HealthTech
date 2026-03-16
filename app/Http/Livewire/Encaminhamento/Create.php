<?php

namespace App\Http\Livewire\Encaminhamento;

use App\Models\Encaminhamento;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use PDO;
use PDOException;
use WireUi\Traits\Actions;

class Create extends Component
{

    use Actions;

    public $encaminhamento;
    public $encaminhamento_id;
    public $tipo = 'Consulta';


    protected $rules = [
        'encaminhamento.nome' => 'required|min:4',
        'encaminhamento.email' => '',
        'encaminhamento.telefone' => 'required',
        'encaminhamento.cpf' => '',
        'encaminhamento.especialidade' => '',
        'encaminhamento.convenio' => '',
        'encaminhamento.observacoes' => '',
        'encaminhamento.user_id' => '',
        'encaminhamento.tipo' => '',
        'encaminhamento.exame' => '',
    ];


    protected $messages = [
        'encaminhamento.nome.required' => 'Este campo não pode ficar vazio',
        'encaminhamento.nome.min' => 'Este campo precisa ter no mínimo 4 caracteres',
        'encaminhamento.telefone' => 'Este campo não pode ficar vazio',
    ];


    public function render()
    {


        if($this->encaminhamento_id){
            $this->encaminhamento = Encaminhamento::find($this->encaminhamento_id);
        }else{
            if(!isset($this->encaminhamento->cpf)){
                $this->encaminhamento = new Encaminhamento();
                $this->encaminhamento->tipo = $this->tipo;
            }
        }

       return view('livewire.encaminhamento.create');
    }

    public function save(){

        $this->encaminhamento->user_id = Auth::user()->id;

        $this->validate();


        if($this->encaminhamento->exame == null and $this->encaminhamento->especialidade == null)
        {

            $errors = $this->getErrorBag();

            if($this->encaminhamento->tipo == 'Consulta'){
                $errors->add('encaminhamento.especialidade', 'Selecione uma opção');
            }

            if($this->encaminhamento->tipo == 'Exame'){
                $errors->add('encaminhamento.exame', 'Selecione uma opção');
            }



        }else{

            $this->encaminhamento->save();

            $this->emit('encaminhamentoCriado');


            if($this->encaminhamento_id){
                $this->limpar();
                $this->notification()->success(
                    $title = 'Registro Atualizado',
                    $description = 'O Registro foi Atualizado com sucesso!'
                );
            }else{
                $this->limpar();
                $this->notification()->success(
                $title = 'Registro Incluído',
                $description = 'O Registro foi incluído com sucesso!'
                );
            }


        }






    }

    public function edit($id){
        $this->encaminhamento_id = $id;
    }

    public function getPaciente(){

        $cpf = $this->encaminhamento->cpf;

        $cliente = new Client(['base_uri' => 'http://pac.hospitaldaher.com.br/projetos/api_pac/public/api/']);
        $response = $cliente->request('GET', 'paciente?cpf='.$cpf);

        $body = json_decode( (string) $response->getBody(), true);

        if($response->getStatusCode() == 200 and count($body['paciente'])){

            $this->limpar();

            $paciente = $body['paciente'][0];

            $this->encaminhamento->cpf = $cpf;
            $this->encaminhamento->nome = $paciente['NM_PACIENTE'];
            $this->encaminhamento->email = $paciente['EMAIL'];
            $this->encaminhamento->telefone = $paciente['NR_DDD_CELULAR'] . $paciente['NR_CELULAR'];
            $this->encaminhamento->convenio = $paciente['CONVENIO'];

        }else{
            $this->encaminhamento->nome = '';
            $this->encaminhamento->email = '';
            $this->encaminhamento->telefone = '';
            $this->encaminhamento->convenio = '';
            $this->encaminhamento->observacoes = '';
        }



    }

    public function setTipo(){

        $this->tipo = $this->encaminhamento->tipo;


    }

    public function limpar() {


        $this->encaminhamento->nome = '';
        $this->encaminhamento->cpf = '';
        $this->encaminhamento->email = '';
        $this->encaminhamento->telefone = '';
        $this->encaminhamento->convenio = '';
        $this->encaminhamento->observacoes = '';



    }


}
