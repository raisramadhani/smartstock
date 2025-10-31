<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssetsTable extends Migration
{
    public function up(): void
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('asset_code', 50)->nullable();
            $table->string('name');
            $table->text('description')->nullable();
            $table->integer('quantity');
            $table->string('unit')->nullable();
            $table->string('status');
            $table->string('supplier')->nullable();
            $table->date('purchase_date')->nullable();
            $table->decimal('purchase_price', 16, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
}
