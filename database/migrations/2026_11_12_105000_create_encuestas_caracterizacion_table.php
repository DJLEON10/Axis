<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('encuestas_caracterizacion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('habitante_id')->constrained('habitantes')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('fecha_encuesta')->useCurrent();

            // Identificación y Contexto
            $table->string('tiempo_en_calle')->default('menos_6_meses'); // menos_6_meses, 6_a_12_meses, 1_a_5_anos, mas_5_anos
            $table->boolean('tiene_cedula_fisica')->default(false);
            $table->string('eps_activa')->default('no'); // si, no, no_sabe

            // 1. Dimensión Médica / Salud Física
            $table->boolean('heridas_graves')->default(false); // Heridas abiertas o infectadas
            $table->tinyInteger('dolor_movilidad')->default(0); // 0-10
            $table->boolean('sintomas_respiratorios')->default(false); // Tos > 15 días / sospecha TBC
            $table->string('enfermedades_cronicas')->nullable();
            $table->string('estado_nutricional')->default('regular'); // bueno, regular, desnutricion_severa

            // 2. Dimensión Psiquiátrica / Sustancias (SPA)
            $table->boolean('alucinaciones_delirios')->default(false); // Escucha voces, desconexión
            $table->tinyInteger('riesgo_suicida_agresividad')->default(0); // 0: Ninguno, 1: Leve, 2: Moderado, 3: Grave/Inminente
            $table->string('sustancia_principal')->default('ninguna'); // bazuco, marihuana, alcohol, heroina, etc.
            $table->string('frecuencia_consumo')->default('ninguna'); // varias_al_dia, diario, semanal, etc.
            $table->boolean('abstinencia_severa')->default(false); // Temblores agudos, convulsiones
            $table->boolean('antecedente_psiquiatrico')->default(false); // Medicación o internamiento previo

            // 3. Dimensión Psicológica / Emocional
            $table->tinyInteger('etapa_cambio')->default(1); // 1 a 5 (Modelo Prochaska)
            $table->tinyInteger('nivel_depresion_duelo')->default(1); // 1 a 5
            $table->tinyInteger('adherencia_normas')->default(3); // 1 a 5

            // 4. Dimensión Familiar / Red Social
            $table->string('contacto_familiar')->default('ninguno'); // si_frecuente, esporadico, ninguno
            $table->boolean('deseo_revinculacion')->default(false); // Desea volver a ver a la familia
            $table->boolean('violencia_familiar_origen')->default(false); // Motivo de calle por maltrato
            $table->boolean('familiares_disponibles')->default(false); // Familia dispuesta a apoyar

            // 5. Dimensión Laboral / Ocupacional (Inserción Final)
            $table->string('nivel_educativo')->default('ninguno'); // ninguno, primaria, secundaria, tecnico, profesional
            $table->boolean('sabe_leer_escribir')->default(true);
            $table->text('oficios_experiencia')->nullable(); // Albañilería, reciclaje, panadería, etc.
            $table->boolean('disposicion_trabajo')->default(true);

            // Observaciones generales y respuestas adicionales en JSON
            $table->text('observaciones')->nullable();
            $table->json('respuestas_extra')->nullable();

            // Predicción del Modelo de IA (Python)
            $table->string('ruta_sugerida')->nullable(); // medica, psiquiatrica, psicologica, familiar, laboral
            $table->decimal('confianza_ia', 5, 2)->nullable();
            $table->json('prediccion_ia')->nullable(); // JSON completo retornado por Python

            // Decisión del Profesional
            $table->string('ruta_decidida')->nullable();
            $table->text('motivo_decision')->nullable();
            $table->foreignId('decidida_por')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('decidida_en')->nullable();

            $table->string('estado')->default('activa'); // activa, completada, archivada
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('encuestas_caracterizacion');
    }
};

