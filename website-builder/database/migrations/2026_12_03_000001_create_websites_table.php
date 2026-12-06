<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('websites',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->string('business_name');$t->string('city')->nullable();$t->string('slug')->unique();$t->json('input_data');$t->json('draft_data')->nullable();$t->json('published_data')->nullable();$t->json('open_questions')->nullable();$t->json('source_records')->nullable();$t->string('status')->default('draft');$t->timestamps();}); } public function down(): void { Schema::dropIfExists('websites'); } };
