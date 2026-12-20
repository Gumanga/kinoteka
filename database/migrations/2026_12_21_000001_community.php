<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->boolean('is_admin')->default(false);
            $t->boolean('is_blocked')->default(false);
        });
        Schema::table('movies', function (Blueprint $t) {
            $t->softDeletes();
            $t->string('trailer_url')->nullable();
        });
        foreach (['ratings', 'reviews', 'favorites'] as $name) {
            Schema::create($name, function (Blueprint $t) use ($name) {
                $t->id();
                $t->foreignId('movie_id')->constrained()->cascadeOnDelete();
                $t->foreignId('user_id')->constrained()->cascadeOnDelete();
                $t->unique(['movie_id', 'user_id']);
                if ($name === 'ratings') {
                    $t->unsignedTinyInteger('score');
                }
                if ($name === 'reviews') {
                    $t->string('title', 120);
                    $t->text('body');
                    $t->string('status')->default('pending')->index();
                }
                $t->timestamps();
            });
        }
        Schema::create('feedback', function (Blueprint $t) {
            $t->id();
            $t->string('email');
            $t->text('message');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['ratings', 'reviews', 'favorites', 'feedback'] as $name) {
            Schema::dropIfExists($name);
        }
        Schema::table('movies', fn ($t) => $t->dropColumn(['deleted_at', 'trailer_url']));
        Schema::table('users', fn ($t) => $t->dropColumn(['is_admin', 'is_blocked']));
    }
};
