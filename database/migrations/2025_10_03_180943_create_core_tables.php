<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Schema::create('users', function (Blueprint $table) {
        //     $table->id();
        //     $table->string('name');
        //     $table->string('email')->unique();
        //     $table->timestamp('email_verified_at')->nullable();
        //     $table->string('password');
        //     $table->rememberToken();
        //     $table->timestamps();
        // });

        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->integer('duration_days')->default(30);
            $table->json('features')->nullable();
            $table->integer('max_signature_photos')->default(1);
            $table->integer('max_shoulder_photos')->default(1);
            $table->integer('max_individual_photos')->default(3);
            $table->integer('max_portfolio_photos')->default(5);
            $table->integer('max_photo_size_mb')->default(2);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('user_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('plan_id')->constrained()->onDelete('cascade');
            $table->string('payment_mode')->default('online');
            $table->decimal('amount_paid', 10, 2);
            $table->string('transaction_id')->nullable();
            $table->string('status')->default('active');
            $table->timestamp('purchase_date');
            $table->timestamp('activated_at');
            $table->timestamp('expires_at');
            $table->text('payment_details')->nullable();
            $table->timestamps();
            
            $table->index(['user_id', 'status']);
            $table->index('expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_plans');
        Schema::dropIfExists('plans');
        Schema::dropIfExists('users');
    }
};