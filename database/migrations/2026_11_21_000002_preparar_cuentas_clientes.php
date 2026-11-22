<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Los roles Administrador (1) y Empleado (2) existentes se conservan.
        DB::table('roles')->insertOrIgnore(['nombre' => 'Cliente']);

        Schema::table('clientes', function (Blueprint $table): void {
            // usuarios.id es INT con signo en el SQL actual de LÚMINA.
            $table->integer('id_usuario')->nullable()->after('id');
            $table->unique('id_usuario', 'uq_clientes_id_usuario');
            $table->foreign('id_usuario', 'fk_clientes_id_usuario')
                ->references('id')->on('usuarios')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('clientes', function (Blueprint $table): void {
            $table->dropForeign('fk_clientes_id_usuario');
            $table->dropUnique('uq_clientes_id_usuario');
            $table->dropColumn('id_usuario');
        });

        // No borrar el rol ni las cuentas al revertir una migración.
    }
};
