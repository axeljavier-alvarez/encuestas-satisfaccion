<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Plantilla;

class PlantillaSeeder extends Seeder
{
    public function run(): void
    {
        $plantillas = [
            [
                'codigo' => 'SB-1000',
                'nombre' => 'SB-1000-DDS-ATENCIÓN INTEGRAL A PERSONAS CON DISCAPACIDAD',
            ],
            [
                'codigo' => 'SB-1001',
                'nombre' => 'SB-1001-DDS-BIBLIOTECAS PÚBLICAS MUNICIPALES',
            ],
            [
                'codigo' => 'SB-1002',
                'nombre' => 'SB-1002-DDS-CAPACITACIONES PARA LA PREVENCIÓN DE RIESGOS',
            ],
            [
                'codigo' => 'SB-1003',
                'nombre' => 'SB-1003-DDS-CAPACITACIONES TÉCNICO PRODUCTIVAS',
            ],
            [
                'codigo' => 'SB-1004',
                'nombre' => 'SB-1004-DDS-CENTRO DE DÍA DEL ADULTO MAYOR',
            ],
            [
                'codigo' => 'SB-1005',
                'nombre' => 'SB-1005-DDS-COMUNIDAD JUVENIL',
            ],
            [
                'codigo' => 'SB-1006',
                'nombre' => 'SB-1006-DDS-EDAD DE ORO',
            ],
            [
                'codigo' => 'SB-1007',
                'nombre' => 'SB-1007-DDS-EMEFUT',
            ],
            [
                'codigo' => 'SB-1008',
                'nombre' => 'SB-1008-DDS-MUNIEDUCA MÓVIL',
            ],
            [
                'codigo' => 'SB-1009',
                'nombre' => 'SB-1009-DDS-COMITÉ DE INNOVACIÓN SOCIAL',
            ],
            [
                'codigo' => 'SB-1010',
                'nombre' => 'SB-1010-DDS-FORTALECIMIENTO A LOS PROGRAMAS',
            ],
            [
                'codigo' => 'SB-1011',
                'nombre' => 'SB-1011-DDS-PROGRAMAS CULTURALES',
            ],
            [
                'codigo' => 'SB-2001',
                'nombre' => 'SB-2001-Mapa en Relieve',
            ],
            [
                'codigo' => 'SB-2003',
                'nombre' => 'SB-2003-Escuela Taller',
            ],
            [
                'codigo' => 'SB-2004',
                'nombre' => 'SB-2004-Galerías de Arte',
            ],
            [
                'codigo' => 'SB-2005',
                'nombre' => 'SB-2005-Educación y Cultura-Encuesta para Adultos',
            ],
            [
                'codigo' => 'SB-2006',
                'nombre' => 'SB-2006-Munitec',
            ],
            [
                'codigo' => 'SB-2007',
                'nombre' => 'SB-2007-Educación y Cultura Padres de familia',
            ],
            [
                'codigo' => 'SB-4013',
                'nombre' => 'SB-4013-Secretaría de Asuntos Sociales- Programa Más Vida Club Más Vida y Curso Cocina con Más Vida 2026',
            ],
            [
                'codigo' => 'SB-4014',
                'nombre' => 'SB-4014-Secretaría de Asuntos Sociales -Programa Nutrihuerto 2026',
            ],
            [
                'codigo' => 'SB-4015',
                'nombre' => 'SB-4015-Secretaría de Asuntos Sociales -Programa Jardines Infantiles Municipales 2026',
            ],
            [
                'codigo' => 'SB-4016',
                'nombre' => 'SB-4016-Secretaría de Asuntos Sociales-Programa Con tus Hijos Cumple 2026',
            ],
            [
                'codigo' => 'SB-4017',
                'nombre' => 'SB-4017-Secretaría de Asuntos Sociales -Programa Más Familia 2026',
            ],
            [
                'codigo' => 'SB-4018',
                'nombre' => 'SB-4018-Secretaría de Asuntos Sociales - Programa Niñez y Adolescencia con Propósito 2026',
            ],
            [
                'codigo' => 'SB-4019',
                'nombre' => 'SB-4019-Secretaría de Asuntos Sociales - Unidad Municipal de Bienestar Animal 2026',
            ],
            [
                'codigo' => 'SB-5001',
                'nombre' => 'SB-5001-Convivencia Social-Bicitour',
            ],
            [
                'codigo' => 'SB-5002',
                'nombre' => 'SB-5002-Convivencia Social-Club Run',
            ],
            [
                'codigo' => 'SB-5003',
                'nombre' => 'SB-5003-Convivencia Social-Pedaleando- Ando-',
            ],
            [
                'codigo' => 'SB-5004',
                'nombre' => 'SB-5004-Convivencia Social-Turibus',
            ],
            [
                'codigo' => 'SB-5007',
                'nombre' => 'SB-5007-Convivencia Social-Festival de Verano 2026',
            ],
            [
                'codigo' => 'SB-5008',
                'nombre' => 'SB-5008-Convivencia-PasosyPedales/visitantes',
            ],
            [
                'codigo' => 'SB-5009',
                'nombre' => 'SB-5009-Convivencia Social-Pasos y Pedales / emprendedores',
            ],
            [
                'codigo' => 'SB-6002',
                'nombre' => 'SB-6002-DMM-sensibilizacion',
            ],
            [
                'codigo' => 'SB-6003',
                'nombre' => 'SB-6003-DMM-Casas-Mujer',
            ],
            [
                'codigo' => 'SB-6004',
                'nombre' => 'SB-6004-DMM-Servicios-comisiones',
            ],
            [
                'codigo' => 'SB-6005',
                'nombre' => 'SB-6005-DMM-Estilos-de-vida-saludable',
            ],
            [
                'codigo' => 'SB-6006',
                'nombre' => 'SB-6006-DMM-Desarrollo-economico',
            ],
            [
                'codigo' => 'SB-6007',
                'nombre' => 'SB-6007-DMM-Mujer-Emprende',
            ],
            [
                'codigo' => 'SB-6008',
                'nombre' => 'SB-6008-DMM-ImpulsaTec',
            ],
            [
                'codigo' => 'SB-7004',
                'nombre' => 'SB-7004- SEMANA MAYOR',
            ],
            [
                'codigo' => 'SB-7007',
                'nombre' => 'SB-7007-FERIA DE JOCOTENANGO',
            ],
            [
                'codigo' => 'SB-8003',
                'nombre' => 'SB-8003-CME-Trimestre 1-2026',
            ],
        ];

        // Identificadores de dependencia según la serie institucional
        $dependenciasPorSerie = [
            1 => 4,  // Desarrollo Social
            2 => 5,  // Educación y Cultura
            3 => 2,  // Salud y Bienestar
            4 => 8,  // Secretaría de Asuntos Sociales
            5 => 41, // Convivencia Social
            6 => 6,  // Dirección Municipal de la Mujer
            9 => 21, // Unidad Municipal de Emprendimiento
        ];

        DB::transaction(function () use (
            $plantillas,
            $dependenciasPorSerie
        ) {

            foreach ($plantillas as $plantilla) {

                // Obtener la serie institucional del código
                $serie = (int) substr(
                    $plantilla['codigo'],
                    3,
                    1
                );

                Plantilla::firstOrCreate(
                    [
                        'codigo' => $plantilla['codigo'],
                    ],
                    [
                        'nombre' => $plantilla['nombre'],
                        'dependencia_id' => $dependenciasPorSerie[$serie] ?? null,
                        'programa_id' => null,
                        'descripcion' => null,
                        'estado' => 'borrador',
                    ]
                );
            }
        });
    }
}