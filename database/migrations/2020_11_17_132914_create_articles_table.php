<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArticlesTable extends Migration
{
    public function up(): void
    {
        Schema::create(
            'articles',
            static function (Blueprint $table) {
                $table->id();

                $table->string('title');
                $table->text('body');
                $table->json('tags');

                $table->double('location_latitude');
                $table->double('location_longitude');

                $table->timestamps();
            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
}
