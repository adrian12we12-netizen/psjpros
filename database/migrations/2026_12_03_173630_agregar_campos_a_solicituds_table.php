
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('solicituds', function (Blueprint $table) {
            $table->string('nombre')->nullable();
            $table->string('correo')->nullable();
            $table->string('equipo')->nullable();
            $table->string('servicio')->nullable();
            $table->text('descripcion')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('solicituds', function (Blueprint $table) {
            $table->dropColumn([
                'nombre',
                'correo',
                'equipo',
                'servicio',
                'descripcion',
            ]);
        });
    }
};
