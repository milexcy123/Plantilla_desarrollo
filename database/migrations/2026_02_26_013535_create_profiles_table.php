<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
     public function up(): void
{
    Schema::create('profiles', function (Blueprint $table) {
        $table->id();
        $table->text('bio')->nullable(); 
        $table->string('phone')->nullable();
        $table->string('address')->nullable();
        
       
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        
        $table->timestamps();
    });
}
};