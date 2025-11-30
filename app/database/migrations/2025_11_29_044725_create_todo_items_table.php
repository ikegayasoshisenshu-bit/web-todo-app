<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use app\Models\User;
use Mockery\Generator\StringManipulation\Pass\AvoidMethodClashPass;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::create('todo_items', function (Blueprint $table) 
        {
            $table->id();

            $table->foreignId('user_id') 
                ->constrained()
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->text('title');
            $table->boolean('is_done')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     * *
     * @return void
     */
     
    public function down()
    {
        Schema::dropIfExists('todo_items');
        
    }
};