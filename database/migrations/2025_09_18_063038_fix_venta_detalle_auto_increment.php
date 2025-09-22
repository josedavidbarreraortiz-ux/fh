<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Proceso correcto paso a paso
        DB::statement('ALTER TABLE venta_detalle DROP PRIMARY KEY');
        DB::statement('ALTER TABLE venta_detalle MODIFY venta_detalle_id INT AUTO_INCREMENT PRIMARY KEY');
    }

    public function down()
    {
        DB::statement('ALTER TABLE venta_detalle DROP PRIMARY KEY');
        DB::statement('ALTER TABLE venta_detalle MODIFY venta_detalle_id INT');
        DB::statement('ALTER TABLE venta_detalle ADD PRIMARY KEY (venta_detalle_id)');
    }
};