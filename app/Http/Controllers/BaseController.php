<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as DefaultController;
use Illuminate\Http\Request;
use DB;
use Exception;
use Illuminate\Support\Facades\DB as FacadesDB;

class BaseController extends DefaultController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public $model = '';

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        $search = $request->q ?? '';
        $sort = $request->_sort ?? 'id';
        $order = $request->_order ?? 'asc';


        $count =  $this->model
                    ->where(function($query) use ($search){
                        $query->where('nome', 'LIKE', '%'.$search.'%');
                    })
                    ->count();


        $data =  $this->model
                    ->where(function($query) use ($search){
                        $query->where('nome', 'LIKE', '%'.$search.'%');
                    })
                    ->skip($request->_start)
                    ->take($request->_limit)
                    ->orderBy($sort, $order)
                    ->get();


        return response($data,200, ['access-control-expose-headers' => 'X-Total-Count','x-total-count' =>  $count ]);


    }



    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $dados = $request->all();
        try {

            if($request->file()){
                foreach ($request->file() as $key => $file) {
                    $dados['$key'] =  $this->upload($request, $key);
                }
            }

            $this->model->create($dados);
            $result = [
                'message' => 'Registro Criado com Sucesso!',
                'error' => ''
            ];

            return response($result,200);

        } catch (\Throwable $th) {


            $result = [
                'message' => 'Erro ao tentar salvar o registro.',
                'error' => $th->getMessage()
            ];

            return response($result,400);
        }


    }

    /**
     * Display the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return $this->model->find($id);
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Categoria  $categoria
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,  $id)
    {

        $dados = $request->all();

        try {

            if($request->file('imagem')){
                $dados['imagem'] =  $this->uploadImagem($request);
              }

            $instace =  $this->model->where('id',$id)->update($dados);
            $result = [
                'message' => 'Registro Atualizado com Sucesso!',
                'error' => ''
            ];
            return response($result,200);

        } catch (\Throwable $th) {


            $result = [
                'message' => 'Erro ao tentar Atualizar o registro.',
                'error' => $th->getMessage()
            ];

            return response($result,400);
        }



    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Categoria  $categoria
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        try {

            $deleted = $this->model->destroy($id);

            if(!$deleted){
                $result = [
                    'message' => 'Não foi possível exluir o registro informado!',
                    'error' => 'Verifique se o registro já não está excluído ou se ele existe!'
                ];
                return response($result,400);
            }


            $result = [
                'message' => 'Registro Excluído com Sucesso!',
                'error' => ''
            ];
            return response($result,200);

        } catch (\Throwable $th) {


            $result = [
                'message' => 'Erro ao tentar Deletar o registro.',
                'error' => $th->getMessage()
            ];

            return response($result,400);
        }



    }

    public function pesquisar(Request $request, $model){

        foreach ($request->all() as $key => $value) {
            if($key != 'page'){
                $where[] = [$key,'like', '%'.$value.'%'];
            }

        }

        $builder = $this->model
                    ->whereNull('deleted_at')
                    ->where($where)
                    ->paginate(config('system.GERAL.QTD_PAGINACAO_PADRAO'));

        return $builder;
    }

    public function upload($request, $name){


        $multiplos =  substr($name, -1) ==  's' or substr($name, -1) ==  'S';

        //validação de quantidade de arquivos importado
        if(is_array($request->file($name)) and !$multiplos){
            throw new Exception("Somente um arquivo pode ser importado!", 1);
             response($result,200);
        };



        if($multiplos and is_array($request->file($name))){
            $image_nome = '';
            $image_array = [];
            foreach ($request->file($name) as $key => $value) {
               //obter dados do arquivo
                $arquivo = $request->file($name)[$key];
                $extensao = $arquivo->getClientOriginalExtension();
                $nome = $request->user()->id. '_' . date('dmYHis').'_' .$arquivo->getClientOriginalName();
                $tamanho = $arquivo->getSize();

                //validação da extensão
                if(!in_array($extensao,config('system.UPLOAD.FORMATOS_UPLOAD_IMAGEM'))){
                    throw new Exception("Formato de imagem não aceita! Somente arquivos (jpg, png e svg)", 1);
                    response($result,200);
                }

                //validação do tamanho
                if($tamanho > config('system.UPLOAD.TAM_MAX_UPLOAD_IMAGEM')){
                    throw new Exception("Tamanho máximo do arquivo excedido!", 1);
                    response($result,200);
                }


                $arquivo->storeAs('public/imagens/'.$request->user()->id, $nome);
                $image_array[] = '/storage/imagens/'.$request->user()->id.'/'. $nome;

            }

            $image_nome .= implode('||', $image_array);
            return $image_nome;
        }

        //obter dados do arquivo
        $arquivo = $request->file($name);
        $extensao = $arquivo->getClientOriginalExtension();
        $nome = $request->user()->id. '_' . date('dmYHis').'_' .$arquivo->getClientOriginalName();
        $tamanho = $arquivo->getSize();

        //validação da extensão
        if(!in_array($extensao,config('system.UPLOAD.FORMATOS_UPLOAD_IMAGEM'))){
            throw new Exception("Formato de imagem não aceita! Somente arquivos (jpg, png e svg)", 1);
             response($result,200);
        }

        //validação do tamanho
        if($tamanho > config('system.UPLOAD.TAM_MAX_UPLOAD_IMAGEM')){
            throw new Exception("Tamanho máximo do arquivo excedido!", 1);
             response($result,200);
        }


        $arquivo->storeAs('public/imagens/'.$request->user()->id, $nome);
        return '/storage/imagens/'.$request->user()->id.'/'. $nome;
    }


    public function uploadArquivo($request){



        //validação de quantidade de arquivos importado
        if(is_array($request->file('imagem'))){
            throw new Exception("Somente um arquivo pode ser importado!", 1);
             response($result,200);
        };

        //obter dados do arquivo
        $arquivo = $request->file('imagem');
        $extensao = $arquivo->getClientOriginalExtension();
        $nome = $request->user()->id. '_' . date('dmYHis').'_' .$arquivo->getClientOriginalName();
        $tamanho = $arquivo->getSize();

        //validação da extensão
        if(!in_array($extensao,config('system.UPLOAD.FORMATOS_UPLOAD_ARQUIVO'))){
            throw new Exception("Formato de imagem não aceita! Somente arquivos (jpg, png e svg)", 1);
             response($result,200);
        }

        //validação do tamanho
        if($tamanho > config('system.UPLOAD.TAM_MAX_UPLOAD_ARQUIVO')){
            throw new Exception("Tamanho máximo do arquivo excedido!", 1);
             response($result,200);
        }


        $arquivo->storeAs('public/arquivos/'.$request->user()->id, $nome);
        return '/storage/arquivos/'.$request->user()->id.'/'. $nome;
    }

}
