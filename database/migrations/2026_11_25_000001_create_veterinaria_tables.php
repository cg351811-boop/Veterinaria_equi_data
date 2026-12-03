<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Caballos
        Schema::create('caballos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('raza')->nullable(); // Cuarto de Milla, Frisón, Pura Sangre, Árabe, etc.
            $table->string('capa')->nullable(); // Alazán, Tordillo, etc.
            $table->string('edad_anos')->nullable();
            $table->enum('sexo', ['Macho', 'Hembra', 'Castrado'])->default('Macho');
            $table->string('procedencia')->default('Nacional'); // Nacional, Importado, Exportado
            $table->string('origen_detalle')->nullable(); // México (Querétaro), España, USA...
            $table->string('box')->nullable(); // Box 01, Box 02...
            $table->string('pabellon')->nullable(); // Pabellón A, Pabellón B, Maternidad...
            $table->string('microchip')->nullable()->unique();
            $table->enum('estado', ['Activo', 'En tratamiento', 'En revisión', 'Archivado'])->default('Activo');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Dueño / Propietario
            $table->string('foto')->nullable();
            $table->timestamps();
        });

        // 2. Medicamentos (Stock / Inventario)
        Schema::create('medicamentos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();
            $table->string('nombre');
            $table->string('principio_activo')->nullable();
            $table->string('presentacion')->nullable(); // Frasco 100ml, Caja 10 ampollas...
            $table->integer('stock_actual')->default(0);
            $table->integer('stock_minimo')->default(5);
            $table->decimal('precio_unitario', 10, 2)->default(0.00);
            $table->string('unidad_medida')->default('ml'); // ml, mg, comprimidos, dosis
            $table->date('fecha_caducidad')->nullable();
            $table->text('indicaciones')->nullable();
            $table->timestamps();
        });

        // 3. Consultas Médicas
        Schema::create('consultas', function (Blueprint $table) {
            $table->id();
            $table->string('folio')->unique();
            $table->foreignId('caballo_id')->constrained('caballos')->onDelete('cascade');
            $table->foreignId('veterinario_id')->constrained('users')->onDelete('cascade'); // Médico veterinario
            $table->dateTime('fecha');
            $table->string('categoria'); // Odontología, Urgencias / Cólico, Enfermedad, Vacuna, Revisión, Quirófano
            $table->string('motivo');
            $table->text('diagnostico')->nullable();
            $table->text('tratamiento_indicado')->nullable();
            $table->decimal('costo', 10, 2)->default(0.00);
            $table->enum('estado', ['Confirmada', 'En curso', 'Completada', 'Pendiente'])->default('Completada');
            $table->date('proxima_revision')->nullable();
            // Constantes clínicas
            $table->integer('frec_cardiaca')->nullable(); // lpm (ej. 36)
            $table->integer('frec_respiratoria')->nullable(); // rpm (ej. 12)
            $table->decimal('temperatura', 4, 1)->nullable(); // °C (ej. 37.8)
            $table->decimal('peso', 6, 2)->nullable(); // kg (ej. 465)
            $table->timestamps();
        });

        // 4. Tratamientos Farmacológicos
        Schema::create('tratamientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('caballo_id')->constrained('caballos')->onDelete('cascade');
            $table->foreignId('veterinario_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('medicamento_id')->nullable()->constrained('medicamentos')->nullOnDelete();
            $table->string('medicamento_nombre');
            $table->string('dosis'); // ej: 10 ml
            $table->string('via'); // Intravenosa (IV), Intramuscular (IM), Oral (PO)...
            $table->string('frecuencia'); // Cada 12 horas, Cada 24 horas, Cada 7 días...
            $table->integer('dias_totales')->default(5);
            $table->integer('dias_aplicados')->default(1);
            $table->decimal('costo_total', 10, 2)->default(0.00);
            $table->enum('estado', ['Activo', 'Crítico', 'En curso', 'Concluido'])->default('Activo');
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tratamientos');
        Schema::dropIfExists('consultas');
        Schema::dropIfExists('medicamentos');
        Schema::dropIfExists('caballos');
    }
};