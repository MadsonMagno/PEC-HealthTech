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
        Schema::create('lista_precos', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('categoria')->nullable()->comment('Contato, Vendedor, Forma Pagamento, Região, Loja, Customizada ');
            $table->float('fator',9,2)->nullable();
            $table->string('tipo_fator')->nullable()->comment('valor ou percentual');
            $table->string('acrescimo_desconto')->nullable();
            $table->boolean('considera_data')->default(false);
            $table->datetime('inicio')->nullable();
            $table->datetime('termino')->nullable();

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
        Schema::dropIfExists('lista_precos');
    }
};
