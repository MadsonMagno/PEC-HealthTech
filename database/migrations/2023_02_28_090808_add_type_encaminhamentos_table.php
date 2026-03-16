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
        Schema::table('encaminhamentos', function (Blueprint $table) {
            $table->string('tipo');
            $table->string('exame')->nullable();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('encaminhamentos', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
            $table->dropColumn('exame');
            $table->dropColumn('tipo');
        });
    }
};
