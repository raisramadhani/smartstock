<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssetMovementsTable extends Migration
{
    public function up()
    {
        Schema::create('asset_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained()->onDelete('cascade');
            $table->integer('quantity');
            $table->text('note')->nullable();
            $table->string('type')->default('out');
            $table->timestamp('movement_at');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('asset_movements');
    }
}
