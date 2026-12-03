<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Caballo;
use App\Models\Medicamento;
use App\Models\Consulta;
use App\Models\Tratamiento;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Usuarios con roles
        // Administrador
        $admin = User::create([
            'name' => 'Dr. Fernando Celi',
            'email' => 'admin@veterinariaceli.com',
            'password' => Hash::make('Admin123*'),
            'role' => 'admin',
            'telefono' => '+52 442 819 0100',
            'rancho' => 'Clínica Ecuestre Central',
            'ciudad' => 'Querétaro, Qro.',
            'cedula' => 'CED-998877',
        ]);

        // Médico Veterinario (Dra. Celina)
        $medico = User::create([
            'name' => 'Dra. Celina Mendoza',
            'email' => 'dra.celina@veterinariaceli.com',
            'password' => Hash::make('Medico123*'),
            'role' => 'medico',
            'telefono' => '+52 442 819 0101',
            'rancho' => 'Pabellón Ecuestre Celi',
            'ciudad' => 'Querétaro, Qro.',
            'cedula' => '849201',
        ]);

        // Médico Cirujano Adicional
        $cirujano = User::create([
            'name' => 'Dr. Rodrigo Vega',
            'email' => 'dr.rodrigo@veterinariaceli.com',
            'password' => Hash::make('Cirujano123*'),
            'role' => 'medico',
            'telefono' => '+52 442 819 0102',
            'rancho' => 'Unidad Quirúrgica Celi',
            'ciudad' => 'Querétaro, Qro.',
            'cedula' => '654321',
        ]);

        // Propietarios / Clientes
        $prop1 = User::create([
            'name' => 'María López',
            'email' => 'maria@ranchosanjose.mx',
            'password' => Hash::make('Cliente123*'),
            'role' => 'propietario',
            'telefono' => '+52 442 819 0122',
            'rancho' => 'Rancho San José',
            'ciudad' => 'Querétaro, Qro.',
        ]);

        $prop2 = User::create([
            'name' => 'Carlos Ramírez',
            'email' => 'carlos.ramirez@ecuestre.com',
            'password' => Hash::make('Cliente123*'),
            'role' => 'propietario',
            'telefono' => '+52 554 901 3341',
            'rancho' => 'Caballeriza El Valle',
            'ciudad' => 'Valle de Bravo, Mex.',
        ]);

        $prop3 = User::create([
            'name' => 'Ana Torres',
            'email' => 'ana.torres@lasanimas.com',
            'password' => Hash::make('Cliente123*'),
            'role' => 'propietario',
            'telefono' => '+52 331 450 9980',
            'rancho' => 'Hacienda Las Ánimas',
            'ciudad' => 'Tepatitlán, Jal.',
        ]);

        $prop4 = User::create([
            'name' => 'Jorge Martínez',
            'email' => 'jorge@elroble.mx',
            'password' => Hash::make('Cliente123*'),
            'role' => 'propietario',
            'telefono' => '+52 442 312 7788',
            'rancho' => 'Club Hípico El Roble',
            'ciudad' => 'San Miguel de Allende, Gto.',
        ]);

        $prop5 = User::create([
            'name' => 'Sofía García',
            'email' => 'sofia@elherradero.mx',
            'password' => Hash::make('Cliente123*'),
            'role' => 'propietario',
            'telefono' => '+52 333 612 4490',
            'rancho' => 'Rancho El Herradero',
            'ciudad' => 'Zapopan, Jal.',
        ]);

        // 2. Medicamentos en Stock
        $med1 = Medicamento::create([
            'codigo' => 'MED-001',
            'nombre' => 'Fenilbutazona 20%',
            'principio_activo' => 'Fenilbutazona sódica',
            'presentacion' => 'Frasco vial 100 ml',
            'stock_actual' => 18,
            'stock_minimo' => 5,
            'precio_unitario' => 320.00,
            'unidad_medida' => 'ml',
            'fecha_caducidad' => '2027-10-15',
            'indicaciones' => 'Antiinflamatorio no esteroideo para afecciones musculoesqueléticas y cólicos.',
        ]);

        $med2 = Medicamento::create([
            'codigo' => 'MED-002',
            'nombre' => 'Progesterona en Aceite',
            'principio_activo' => 'Progesterona bioidéntica',
            'presentacion' => 'Frasco ámpula 50 ml',
            'stock_actual' => 12,
            'stock_minimo' => 4,
            'precio_unitario' => 450.00,
            'unidad_medida' => 'ml',
            'fecha_caducidad' => '2028-03-20',
            'indicaciones' => 'Soporte hormonal gestacional en yeguas gestantes de alto valor.',
        ]);

        $med3 = Medicamento::create([
            'codigo' => 'MED-003',
            'nombre' => 'Enrofloxacina 10%',
            'principio_activo' => 'Enrofloxacina bactericida',
            'presentacion' => 'Solución inyectable 250 ml',
            'stock_actual' => 9,
            'stock_minimo' => 3,
            'precio_unitario' => 210.00,
            'unidad_medida' => 'ml',
            'fecha_caducidad' => '2027-08-30',
            'indicaciones' => 'Antibacteriano de amplio espectro para infecciones respiratorias y cutáneas.',
        ]);

        $med4 = Medicamento::create([
            'codigo' => 'MED-004',
            'nombre' => 'Biológico Dúo (Tétanos + Influenza)',
            'principio_activo' => 'Toxoide tetánico y virus inactivado',
            'presentacion' => 'Jeringa prellenada monodosis',
            'stock_actual' => 25,
            'stock_minimo' => 8,
            'precio_unitario' => 950.00,
            'unidad_medida' => 'dosis',
            'fecha_caducidad' => '2027-12-31',
            'indicaciones' => 'Inmunización anual preventiva para equinos deportivos y de cría.',
        ]);

        $med5 = Medicamento::create([
            'codigo' => 'MED-005',
            'nombre' => 'Ácido Hialurónico Intraarticular',
            'principio_activo' => 'Hialuronato de sodio 20mg/2ml',
            'presentacion' => 'Jeringa estéril intraarticular',
            'stock_actual' => 2, // Alerta stock bajo
            'stock_minimo' => 5,
            'precio_unitario' => 1850.00,
            'unidad_medida' => 'dosis',
            'fecha_caducidad' => '2026-12-15',
            'indicaciones' => 'Viscosuplementación articular para osteoartritis y desgaste de carpo.',
        ]);

        // 3. Caballos
        $c1 = Caballo::create([
            'nombre' => 'Estrella',
            'raza' => 'Cuarto de Milla',
            'capa' => 'Alazán Tostado',
            'edad_anos' => '8 años',
            'sexo' => 'Hembra',
            'procedencia' => 'Nacional',
            'origen_detalle' => 'México (Querétaro)',
            'box' => 'Box 01',
            'pabellon' => 'Pabellón A',
            'microchip' => '9810981001',
            'estado' => 'Activo',
            'user_id' => $prop1->id, // María López
        ]);

        $c2 = Caballo::create([
            'nombre' => 'Fénix',
            'raza' => 'Appaloosa',
            'capa' => 'Pardo moteado',
            'edad_anos' => '4 años',
            'sexo' => 'Macho',
            'procedencia' => 'Importado',
            'origen_detalle' => 'Estados Unidos (Texas)',
            'box' => 'Box 06',
            'pabellon' => 'Pabellón Cuidados',
            'microchip' => '9810981002',
            'estado' => 'En tratamiento',
            'user_id' => $prop1->id, // María López
        ]);

        $c3 = Caballo::create([
            'nombre' => 'Rayo',
            'raza' => 'Pura Sangre',
            'capa' => 'Colorado',
            'edad_anos' => '6 años',
            'sexo' => 'Macho',
            'procedencia' => 'Importado',
            'origen_detalle' => 'Argentina',
            'box' => 'Box 04',
            'pabellon' => 'Pabellón A',
            'microchip' => '9810981003',
            'estado' => 'En revisión',
            'user_id' => $prop2->id, // Carlos Ramírez
        ]);

        $c4 = Caballo::create([
            'nombre' => 'Luna',
            'raza' => 'Andaluz (PRE)',
            'capa' => 'Tordillo Rodado',
            'edad_anos' => '7 años',
            'sexo' => 'Hembra',
            'procedencia' => 'Exportado',
            'origen_detalle' => 'México (Jalisco)',
            'box' => 'Box 05',
            'pabellon' => 'Maternidad',
            'microchip' => '9810981004',
            'estado' => 'En tratamiento',
            'user_id' => $prop3->id, // Ana Torres
        ]);

        $c5 = Caballo::create([
            'nombre' => 'Sombra',
            'raza' => 'Frisón',
            'capa' => 'Negro Azabache',
            'edad_anos' => '9 años',
            'sexo' => 'Macho',
            'procedencia' => 'Importado',
            'origen_detalle' => 'Países Bajos',
            'box' => 'Box 02',
            'pabellon' => 'Pabellón Cuidados',
            'microchip' => '9810981005',
            'estado' => 'En tratamiento',
            'user_id' => $prop3->id, // Ana Torres
        ]);

        $c6 = Caballo::create([
            'nombre' => 'Brisa',
            'raza' => 'Árabe',
            'capa' => 'Tordillo',
            'edad_anos' => '5 años',
            'sexo' => 'Hembra',
            'procedencia' => 'Importado',
            'origen_detalle' => 'España',
            'box' => 'Box 07',
            'pabellon' => 'Pabellón B',
            'microchip' => '9810981006',
            'estado' => 'Activo',
            'user_id' => $prop4->id, // Jorge Martínez
        ]);

        $c7 = Caballo::create([
            'nombre' => 'Tornado',
            'raza' => 'Cuarto de Milla',
            'capa' => 'Moro',
            'edad_anos' => '5 años',
            'sexo' => 'Macho',
            'procedencia' => 'Nacional',
            'origen_detalle' => 'Jalisco',
            'box' => 'Box 08',
            'pabellon' => 'Pabellón B',
            'microchip' => '9810981007',
            'estado' => 'Activo',
            'user_id' => $prop5->id, // Sofía García
        ]);

        // 4. Consultas Clínicas
        Consulta::create([
            'folio' => 'C-1082',
            'caballo_id' => $c1->id, // Estrella
            'veterinario_id' => $medico->id,
            'fecha' => '2026-11-24 09:00:00',
            'categoria' => 'Odontología',
            'motivo' => 'Limpieza y limado dental preventivo',
            'diagnostico' => 'Puntas de esmalte corregidas, mucosas rosadas.',
            'tratamiento_indicado' => 'Sedación ligera + Limado dental',
            'costo' => 1850.00,
            'estado' => 'Completada',
            'proxima_revision' => '2027-05-24',
            'frec_cardiaca' => 36,
            'frec_respiratoria' => 12,
            'temperatura' => 37.8,
            'peso' => 465.00,
        ]);

        Consulta::create([
            'folio' => 'C-1081',
            'caballo_id' => $c3->id, // Rayo
            'veterinario_id' => $cirujano->id,
            'fecha' => '2026-11-23 10:30:00',
            'categoria' => 'Enfermedad',
            'motivo' => 'Evaluación de cojera mano anterior izquierda',
            'diagnostico' => 'Sinovitis carpal leve detectada en RX.',
            'tratamiento_indicado' => 'Vendaje de soporte + Antiinflamatorio IV',
            'costo' => 2450.00,
            'estado' => 'Confirmada',
            'proxima_revision' => '2026-11-30',
            'frec_cardiaca' => 40,
            'frec_respiratoria' => 14,
            'temperatura' => 38.0,
            'peso' => 480.00,
        ]);

        Consulta::create([
            'folio' => 'C-1080',
            'caballo_id' => $c5->id, // Sombra
            'veterinario_id' => $medico->id,
            'fecha' => '2026-11-22 12:00:00',
            'categoria' => 'Urgencias / Cólico',
            'motivo' => 'Dolor abdominal / cólico leve',
            'diagnostico' => 'Cólico espasmódico resuelto favorablemente.',
            'tratamiento_indicado' => 'Sondaje nasogástrico + Fenilbutazona IV',
            'costo' => 3400.00,
            'estado' => 'Completada',
            'proxima_revision' => '2026-11-26',
            'frec_cardiaca' => 48,
            'frec_respiratoria' => 18,
            'temperatura' => 38.2,
            'peso' => 520.00,
        ]);

        Consulta::create([
            'folio' => 'C-1079',
            'caballo_id' => $c6->id, // Brisa
            'veterinario_id' => $medico->id,
            'fecha' => '2026-11-21 16:00:00',
            'categoria' => 'Vacuna',
            'motivo' => 'Vacunación anual Tétanos + Influenza',
            'diagnostico' => 'Ejemplar sano, apto para esquema biológico.',
            'tratamiento_indicado' => 'Biológico Dúo IM',
            'costo' => 950.00,
            'estado' => 'Completada',
            'proxima_revision' => null,
            'frec_cardiaca' => 38,
            'frec_respiratoria' => 13,
            'temperatura' => 37.6,
            'peso' => 440.00,
        ]);

        Consulta::create([
            'folio' => 'C-1078',
            'caballo_id' => $c4->id, // Luna
            'veterinario_id' => $medico->id,
            'fecha' => '2026-11-20 11:00:00',
            'categoria' => 'Revisión',
            'motivo' => 'Control ecográfico de gestación',
            'diagnostico' => 'Gestación de 150 días estable, latido fetal normal.',
            'tratamiento_indicado' => 'Progesterona en aceite semanal',
            'costo' => 2200.00,
            'estado' => 'Completada',
            'proxima_revision' => '2026-12-04',
            'frec_cardiaca' => 36,
            'frec_respiratoria' => 12,
            'temperatura' => 37.7,
            'peso' => 495.00,
        ]);

        // 5. Tratamientos
        Tratamiento::create([
            'caballo_id' => $c5->id, // Sombra
            'veterinario_id' => $medico->id,
            'medicamento_id' => $med1->id,
            'medicamento_nombre' => 'Fenilbutazona 20% (10 ml)',
            'dosis' => '10 ml',
            'via' => 'Intravenosa (IV)',
            'frecuencia' => 'Cada 24 horas',
            'dias_totales' => 5,
            'dias_aplicados' => 2,
            'costo_total' => 1600.00,
            'estado' => 'Crítico',
            'observaciones' => 'Vigilar apetito y ruidos intestinales en box.',
        ]);

        Tratamiento::create([
            'caballo_id' => $c4->id, // Luna
            'veterinario_id' => $medico->id,
            'medicamento_id' => $med2->id,
            'medicamento_nombre' => 'Progesterona en aceite (5 ml)',
            'dosis' => '5 ml',
            'via' => 'Intramuscular (IM)',
            'frecuencia' => 'Cada 7 días',
            'dias_totales' => 6,
            'dias_aplicados' => 3,
            'costo_total' => 2700.00,
            'estado' => 'En curso',
            'observaciones' => 'Soporte hormonal gestacional.',
        ]);

        Tratamiento::create([
            'caballo_id' => $c2->id, // Fénix
            'veterinario_id' => $cirujano->id,
            'medicamento_id' => $med3->id,
            'medicamento_nombre' => 'Enrofloxacina 10% (15 ml)',
            'dosis' => '15 ml',
            'via' => 'Oral (PO)',
            'frecuencia' => 'Cada 12 horas',
            'dias_totales' => 7,
            'dias_aplicados' => 5,
            'costo_total' => 1470.00,
            'estado' => 'Activo',
            'observaciones' => 'Acompañar con curación tópica en cuartilla.',
        ]);
    }
}