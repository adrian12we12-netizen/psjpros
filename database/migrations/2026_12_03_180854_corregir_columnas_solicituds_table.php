<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columnas = [
            'nombre' => fn ($table) => $table->string('nombre')->nullable(),
            'correo' => fn ($table) => $table->string('correo')->nullable(),
            'equipo' => fn ($table) => $table->string('equipo')->nullable(),
            'servicio' => fn ($table) => $table->string('servicio')->nullable(),
            'descripcion' => fn ($table) => $table->text('descripcion')->nullable(),
        ];

        foreach ($columnas as $nombre => $crearColumna) {
            if (!Schema::hasColumn('solicituds', $nombre)) {
                Schema::table('solicituds', function (Blueprint $table) use ($crearColumna) {
                    $crearColumna($table);
                });
            }
        }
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