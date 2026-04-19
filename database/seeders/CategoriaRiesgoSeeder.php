<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CategoriaRiesgo; // Asegúrate de importar el modelo

class CategoriaRiesgoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Usamos updateOrCreate para evitar duplicados si ejecutas el seeder varias veces
        CategoriaRiesgo::updateOrCreate(
            ['nombre' => 'APROBADO'],
            [
                'descripcion_conclusion' => 'El evaluado cumple con el perfil de riesgo bajo. No se detectaron incidencias críticas que impidan su contratación.',
                'color_etiqueta' => 'green',
                'activo' => true
            ]
        );

        CategoriaRiesgo::updateOrCreate(
            ['nombre' => 'RIESGO MEDIO'],
            [
                'descripcion_conclusion' => 'El evaluado presenta algunas áreas de oportunidad o riesgos moderados. Se recomienda revisión por parte de la gerencia.',
                'color_etiqueta' => 'orange',
                'activo' => true
            ]
        );

        CategoriaRiesgo::updateOrCreate(
            ['nombre' => 'RIESGO ALTO / NO APROBADO'],
            [
                'descripcion_conclusion' => 'El evaluado presenta incidencias críticas, patrones de engaño significativos o antecedentes incompatibles con el puesto solicitado.',
                'color_etiqueta' => 'red',
                'activo' => true
            ]
        );

        CategoriaRiesgo::updateOrCreate(
            ['nombre' => 'NO CONCLUSIVO'],
            [
                'descripcion_conclusion' => 'La información obtenida no es suficiente para emitir un dictamen definitivo. Se sugiere una re-evaluación.',
                'color_etiqueta' => 'gray',
                'activo' => true
            ]
        );
    }
}