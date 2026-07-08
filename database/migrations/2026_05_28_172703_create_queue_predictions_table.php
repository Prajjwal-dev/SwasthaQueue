<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('queue_predictions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained()->onDelete('cascade');
            $table->integer('estimated_wait_minutes');
            $table->integer('queue_position');
            $table->enum('crowd_level', ['Low', 'Medium', 'High'])->default('Low');
            $table->string('suggested_slot')->nullable();
            $table->string('suggested_reason')->nullable();
            $table->text('ai_insight')->nullable();
            $table->text('ai_recommendation')->nullable();
            $table->integer('confidence_score')->default(70);
            $table->text('risk_factors')->nullable();
            $table->integer('department_load_percent')->default(50);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::table('queue_predictions', function (Blueprint $table) {
            $table->dropColumn([
                'suggested_reason',
                'ai_insight',
                'ai_recommendation',
                'confidence_score',
                'risk_factors',
                'department_load_percent',
            ]);
        });
    }
};