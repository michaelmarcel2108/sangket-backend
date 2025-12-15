<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
            {
                Schema::create('articles', function (Blueprint $table) {
                    $table->id(); // Ini otomatis bigint(20) UNSIGNED AUTO_INCREMENT
                    $table->string('title'); // varchar(255)
                    $table->mediumText('content'); // mediumtext
                    $table->string('image')->nullable(); // varchar(255), bisa NULL
                    $table->unsignedBigInteger('category_id'); // bigint(20)
                    $table->timestamps(); // created_at & updated_at
                });
            }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
