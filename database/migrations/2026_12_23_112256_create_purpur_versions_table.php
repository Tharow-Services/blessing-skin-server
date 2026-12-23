<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    protected $connection = 'launcher-metadata';
    public function up(): void
    {
        Schema::create('purpur_versions', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('build');
            $table->string('downloadUrl');
            $table->string('filename');
            $table->string('md5');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purpur_versions');
    }
};
