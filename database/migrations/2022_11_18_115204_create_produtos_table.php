<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('codigo_sku')->nullable();
            $table->string('formato')->nullable()->comment('simples ou composto');
            $table->string('tipo')->nullable()->comment('produto ou servico');
            $table->string('status')->nullable();
            $table->string('unidade')->nullable()->comment('Unidade, Peça, Kilo etc...');
            $table->string('condicao')->nullable()->comment('Novo, Usado Não Especificado');
            $table->float('preco_venda',9,2)->nullable();
            $table->float('preco_custo',9,2)->nullable();
            $table->string('marca')->nullable();
            $table->string('producao')->nullable()->comment('Própria ou Terceiros');
            $table->date('validade')->nullable();
            $table->boolean('frete_gratis')->nullable();
            $table->string('peso_liquido')->nullable();
            $table->string('peso_bruto')->nullable();
            $table->string('largura')->nullable();
            $table->string('altura')->nullable();
            $table->string('profundidade')->nullable();
            $table->string('volumes')->nullable();
            $table->string('itens_caixa')->nullable();
            $table->string('unidade_medida')->nullable();
            $table->string('gtin_ean')->nullable();
            $table->string('gtin_ean_tributario')->nullable();
            $table->text('descricao_curta')->nullable();
            $table->text('descricao_complementar')->nullable();
            $table->string('link_externo')->nullable();
            $table->string('video')->nullable();
            $table->string('observacoes')->nullable();
            $table->string('estoque_minimo')->nullable();
            $table->string('estoque_maximo')->nullable();
            $table->string('localizacao')->nullable();

            // tributacao
            $table->string('origem')->nullable();
            $table->string('ncm')->nullable();
            $table->string('cest')->nullable();
            $table->string('tipo_item')->nullable();
            $table->string('percentual_tributo')->nullable();
            $table->string('icms_st_base')->nullable();
            $table->string('icms_st_retencao')->nullable();
            $table->string('icms_st_proprio')->nullable();
            $table->string('codigo_ex_tipi')->nullable();
            $table->float('valor_pis_fixo',9,2)->nullable();
            $table->float('valor_cofins_fixo',9,2)->nullable();
            $table->text('infadprod')->nullable();


            $table->unsignedBigInteger('produto_pai')->nullable();

            $table->unsignedBigInteger('categoria_id')->nullable();
            $table->foreign('categoria_id')->references('id')->on('categorias');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('produtos');
    }
};
