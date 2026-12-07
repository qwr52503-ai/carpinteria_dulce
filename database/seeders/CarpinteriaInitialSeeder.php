<?php

namespace Database\Seeders;

use App\Models\CategoriaMueble;
use App\Models\Cliente;
use App\Models\Mueble;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class CarpinteriaInitialSeeder extends Seeder
{
    /**
     * Seeder NO DESTRUCTIVO: crea/actualiza las cuentas base de prueba y los 40 muebles
     * (5 por categoría, cada uno con su propia imagen única) sin eliminar registros existentes.
     */
    public function run(): void
    {
        Usuario::firstOrCreate(
            ['correo' => 'admin@carpinteria.com'],
            [
                'nombre' => 'Carlos',
                'apellidos' => 'Mendoza Artesano',
                'contrasena' => 'Admin1234',
                'rol' => 'admin',
            ]
        );

        $usuarioCliente = Usuario::firstOrCreate(
            ['correo' => 'cliente@carpinteria.com'],
            [
                'nombre' => 'María',
                'apellidos' => 'López Rivera',
                'contrasena' => 'Cliente1234',
                'rol' => 'cliente',
            ]
        );

        Cliente::firstOrCreate(
            ['usuario_id' => $usuarioCliente->id_usuario],
            [
                'telefono' => '5512345678',
                'direccion' => 'Av. Roble #245, Col. Arboledas',
                'ciudad' => 'Ciudad de México',
            ]
        );

        $catalogoInicial = [
            // 1. MESAS (5)
            [
                'categoria' => 'Mesas',
                'nombre' => 'Mesa Artesanal Roble Imperial',
                'descripcion' => 'Mesa de madera maciza con ensambles tradicionales y cubierta personalizable en forma y medidas.',
                'precio_base' => 4800.00,
                'imagen_url' => '/images/muebles/mesa_roble_imperial.svg',
            ],
            [
                'categoria' => 'Mesas',
                'nombre' => 'Mesa de Centro Nórdica Minimalista',
                'descripcion' => 'Mesa baja de líneas limpias ideal para sala, con cantos biselados y patas estilizadas.',
                'precio_base' => 3100.00,
                'imagen_url' => '/images/muebles/mesa_centro_nordica.svg',
            ],
            [
                'categoria' => 'Mesas',
                'nombre' => 'Mesa Redonda Pedestal Clásico',
                'descripcion' => 'Mesa circular con pedestal torneado central de gran estabilidad para espacios acogedores.',
                'precio_base' => 5400.00,
                'imagen_url' => '/images/muebles/mesa_redonda_pedestal.svg',
            ],
            [
                'categoria' => 'Mesas',
                'nombre' => 'Mesa Rústica de Caballete en X',
                'descripcion' => 'Diseño robusto tipo hacienda con cubierta gruesa y patas cruzadas reforzadas.',
                'precio_base' => 6200.00,
                'imagen_url' => '/images/muebles/mesa_rustica_caballete.svg',
            ],
            [
                'categoria' => 'Mesas',
                'nombre' => 'Mesa Auxiliar Consola Recibidor',
                'descripcion' => 'Mesa angosta y elegante para pasillos o entradas principales fabricada sobre medida.',
                'precio_base' => 3650.00,
                'imagen_url' => '/images/muebles/mesa_consola_recibidor.svg',
            ],

            // 2. SILLAS (5)
            [
                'categoria' => 'Sillas',
                'nombre' => 'Silla Ergonómica Clásica',
                'descripcion' => 'Silla de carpintería fina con respaldo a elección y opción de asiento acojinado.',
                'precio_base' => 1650.00,
                'imagen_url' => '/images/muebles/silla_ergonomica_clasica.svg',
            ],
            [
                'categoria' => 'Sillas',
                'nombre' => 'Silla Comedor Respaldo Cruzado',
                'descripcion' => 'Silla tradicional estilo bistró con respaldo en X y estructura reforzada de madera sólida.',
                'precio_base' => 1850.00,
                'imagen_url' => '/images/muebles/silla_respaldo_cruzado.svg',
            ],
            [
                'categoria' => 'Sillas',
                'nombre' => 'Silla Nórdica Curva de Listones',
                'descripcion' => 'Respaldo curvo anatómico de listones verticales que brinda soporte y ligereza visual.',
                'precio_base' => 2100.00,
                'imagen_url' => '/images/muebles/silla_nordica_listones.svg',
            ],
            [
                'categoria' => 'Sillas',
                'nombre' => 'Silla Alta Tapizada Señorial',
                'descripcion' => 'Silla de respaldo alto ideal para cabeceras o comedores formales con asiento confortable.',
                'precio_base' => 2450.00,
                'imagen_url' => '/images/muebles/silla_alta_tapizada.svg',
            ],
            [
                'categoria' => 'Sillas',
                'nombre' => 'Silla Minimalista Baja de Estudio',
                'descripcion' => 'Diseño compacto de líneas rectas perfecto para escritorios, estudios o desayunadores.',
                'precio_base' => 1520.00,
                'imagen_url' => '/images/muebles/silla_minimalista_estudio.svg',
            ],

            // 3. ROPEROS (5)
            [
                'categoria' => 'Roperos',
                'nombre' => 'Ropero Colonial de Madera Maciza',
                'descripcion' => 'Ropero amplio fabricado sobre medida con puertas, cajones, repisas y espacio para colgar.',
                'precio_base' => 9500.00,
                'imagen_url' => '/images/muebles/ropero_colonial_macizo.svg',
            ],
            [
                'categoria' => 'Roperos',
                'nombre' => 'Ropero Matrimonial Dos Puertas y Cajonera',
                'descripcion' => 'Distribución equilibrada con compartimento superior de colgado y cajones inferiores profundos.',
                'precio_base' => 11200.00,
                'imagen_url' => '/images/muebles/ropero_matrimonial_cajonera.svg',
            ],
            [
                'categoria' => 'Roperos',
                'nombre' => 'Ropero Juvenil Compacto Organizador',
                'descripcion' => 'Ideal para recámaras medianas, combina repisas ajustables y área de perchero.',
                'precio_base' => 7800.00,
                'imagen_url' => '/images/muebles/ropero_juvenil_compacto.svg',
            ],
            [
                'categoria' => 'Roperos',
                'nombre' => 'Ropero Artesanal Tres Puertas Provenzal',
                'descripcion' => 'Acabado fino con molduras superiores, bisagras ocultas y gran capacidad interior.',
                'precio_base' => 13400.00,
                'imagen_url' => '/images/muebles/ropero_tres_puertas_provenzal.svg',
            ],
            [
                'categoria' => 'Roperos',
                'nombre' => 'Ropero Moderno Minimalista sin Jaladeras',
                'descripcion' => 'Frente limpio con apertura perfilada y divisiones internas configurables al gusto.',
                'precio_base' => 10600.00,
                'imagen_url' => '/images/muebles/ropero_moderno_minimalista.svg',
            ],

            // 4. ESCRITORIOS (5)
            [
                'categoria' => 'Escritorios',
                'nombre' => 'Escritorio Ejecutivo Nogal Studio',
                'descripcion' => 'Escritorio funcional para estudio u oficina con opción de pasacables, cajonera y portateclado extraíble.',
                'precio_base' => 5200.00,
                'imagen_url' => '/images/muebles/escritorio_ejecutivo_nogal.svg',
            ],
            [
                'categoria' => 'Escritorios',
                'nombre' => 'Escritorio Home Office Minimalista',
                'descripcion' => 'Superficie despejada de madera natural con cajones frontales discretos y organizador de cables.',
                'precio_base' => 4100.00,
                'imagen_url' => '/images/muebles/escritorio_home_office.svg',
            ],
            [
                'categoria' => 'Escritorios',
                'nombre' => 'Escritorio Gerencial con Doble Cajonera',
                'descripcion' => 'Amplia cubierta de trabajo con almacenaje lateral de gran capacidad y estructura sólida.',
                'precio_base' => 7900.00,
                'imagen_url' => '/images/muebles/escritorio_gerencial_doble.svg',
            ],
            [
                'categoria' => 'Escritorios',
                'nombre' => 'Escritorio Estudiantil Compacto',
                'descripcion' => 'Diseñado para habitaciones y departamentos, con bandeja deslizable opcional y cajonera lateral.',
                'precio_base' => 3450.00,
                'imagen_url' => '/images/muebles/escritorio_estudiantil_compacto.svg',
            ],
            [
                'categoria' => 'Escritorios',
                'nombre' => 'Escritorio Arquitecto Mesa Amplia',
                'descripcion' => 'Gran profundidad de cubierta para monitores múltiples, planos o trabajo creativo.',
                'precio_base' => 6400.00,
                'imagen_url' => '/images/muebles/escritorio_arquitecto.svg',
            ],

            // 5. LIBREROS (5)
            [
                'categoria' => 'Libreros',
                'nombre' => 'Librero Modular Biblioteca',
                'descripcion' => 'Librero resistente de estantes configurables, opción de fondo cerrado y soporte reforzado.',
                'precio_base' => 4400.00,
                'imagen_url' => '/images/muebles/librero_modular_biblioteca.svg',
            ],
            [
                'categoria' => 'Libreros',
                'nombre' => 'Librero Alto Clásico de Cinco Niveles',
                'descripcion' => 'Estantería vertical de gran capacidad diseñada para colecciones pesadas de libros.',
                'precio_base' => 5600.00,
                'imagen_url' => '/images/muebles/librero_alto_cinco_niveles.svg',
            ],
            [
                'categoria' => 'Libreros',
                'nombre' => 'Librero Abierto Divisor de Espacios',
                'descripcion' => 'Estructura abierta por ambos lados que permite separar sala y comedor con estilo cálido.',
                'precio_base' => 5900.00,
                'imagen_url' => '/images/muebles/librero_abierto_divisor.svg',
            ],
            [
                'categoria' => 'Libreros',
                'nombre' => 'Librero Bajo Credenza de Lectura',
                'descripcion' => 'Altura media ideal debajo de ventanas o junto a escritorios, con cubierta superior aprovechable.',
                'precio_base' => 3850.00,
                'imagen_url' => '/images/muebles/librero_bajo_credenza.svg',
            ],
            [
                'categoria' => 'Libreros',
                'nombre' => 'Librero Escalonado Contemporáneo',
                'descripcion' => 'Diseño decorativo asimétrico en madera maciza con repisas reforzadas para alto peso.',
                'precio_base' => 5150.00,
                'imagen_url' => '/images/muebles/librero_escalonado.svg',
            ],

            // 6. CLOSETS (5)
            [
                'categoria' => 'Closets',
                'nombre' => 'Closet Vestidor a la Medida',
                'descripcion' => 'Closet arquitectónico modular con secciones, maleteros y opción de puertas corredizas.',
                'precio_base' => 14800.00,
                'imagen_url' => '/images/muebles/closet_vestidor_medida.svg',
            ],
            [
                'categoria' => 'Closets',
                'nombre' => 'Closet Contemporáneo Puertas Corredizas',
                'descripcion' => 'Sistema de riel silencioso ideal para optimizar espacio en recámaras modernas.',
                'precio_base' => 16500.00,
                'imagen_url' => '/images/muebles/closet_corredizas.svg',
            ],
            [
                'categoria' => 'Closets',
                'nombre' => 'Closet Abierto Tipo Walk-In',
                'descripcion' => 'Organizador vestidor con múltiples secciones, zapateras y maleteros superiores.',
                'precio_base' => 13900.00,
                'imagen_url' => '/images/muebles/closet_walk_in.svg',
            ],
            [
                'categoria' => 'Closets',
                'nombre' => 'Closet Familiar Gran Formato',
                'descripcion' => 'Máxima capacidad de almacenaje de piso a techo con doble maletero y módulos independientes.',
                'precio_base' => 19200.00,
                'imagen_url' => '/images/muebles/closet_familiar_gran_formato.svg',
            ],
            [
                'categoria' => 'Closets',
                'nombre' => 'Closet Juvenil Modular dos Secciones',
                'descripcion' => 'Solución práctica a la medida para habitaciones individuales con maletero superior.',
                'precio_base' => 11800.00,
                'imagen_url' => '/images/muebles/closet_juvenil_modular.svg',
            ],

            // 7. COMEDORES (5)
            [
                'categoria' => 'Comedores',
                'nombre' => 'Comedor Familiar Encino Real',
                'descripcion' => 'Juego de comedor artesanal con mesa a medida, sillas incluidas y diseño de cabecera personalizado.',
                'precio_base' => 13500.00,
                'imagen_url' => '/images/muebles/comedor_familiar_encino.svg',
            ],
            [
                'categoria' => 'Comedores',
                'nombre' => 'Comedor Nórdico para 4 Personas',
                'descripcion' => 'Conjunto compacto de líneas suaves ideal para departamentos y comedores luminosos.',
                'precio_base' => 9800.00,
                'imagen_url' => '/images/muebles/comedor_nordico_4.svg',
            ],
            [
                'categoria' => 'Comedores',
                'nombre' => 'Comedor Hacienda Rústico 8 Personas',
                'descripcion' => 'Mesa amplia de madera sólida acompañada de sillas reforzadas y sillones de cabecera.',
                'precio_base' => 18900.00,
                'imagen_url' => '/images/muebles/comedor_hacienda_8.svg',
            ],
            [
                'categoria' => 'Comedores',
                'nombre' => 'Comedor Contemporáneo con Banca Cabecera',
                'descripcion' => 'Diseño versátil que integra sillas ergonómicas con opción de cabecera estilo banca.',
                'precio_base' => 14600.00,
                'imagen_url' => '/images/muebles/comedor_banca_cabecera.svg',
            ],
            [
                'categoria' => 'Comedores',
                'nombre' => 'Comedor Ejecutivo 6 Personas Acabado Fino',
                'descripcion' => 'Elegante conjunto de carpintería residencial con proporciones equilibradas y vetas seleccionadas.',
                'precio_base' => 15800.00,
                'imagen_url' => '/images/muebles/comedor_ejecutivo_6.svg',
            ],

            // 8. MUEBLES PARA TV (5)
            [
                'categoria' => 'Muebles para TV',
                'nombre' => 'Mueble para TV Minimalista Madera',
                'descripcion' => 'Centro de entretenimiento adaptado al tamaño de tu pantalla con compartimentos y cajones.',
                'precio_base' => 4900.00,
                'imagen_url' => '/images/muebles/mueble_tv_minimalista.svg',
            ],
            [
                'categoria' => 'Muebles para TV',
                'nombre' => 'Consola TV Nórdica con Patas Inclinadas',
                'descripcion' => 'Diseño escandinavo con espacios abiertos para consolas y cajones laterales cerrados.',
                'precio_base' => 5400.00,
                'imagen_url' => '/images/muebles/mueble_tv_nordico.svg',
            ],
            [
                'categoria' => 'Muebles para TV',
                'nombre' => 'Centro de Entretenimiento Gran Pantalla 75"',
                'descripcion' => 'Mueble alargado y reforzado para pantallas de gran formato con ventilación trasera.',
                'precio_base' => 7200.00,
                'imagen_url' => '/images/muebles/mueble_tv_gran_pantalla.svg',
            ],
            [
                'categoria' => 'Muebles para TV',
                'nombre' => 'Mueble TV Flotante Moderno',
                'descripcion' => 'Estilo suspendido de líneas limpias con compartimentos ocultos para cableado y decodificadores.',
                'precio_base' => 4350.00,
                'imagen_url' => '/images/muebles/mueble_tv_flotante.svg',
            ],
            [
                'categoria' => 'Muebles para TV',
                'nombre' => 'Credenza TV Rústica de Madera Sólida',
                'descripcion' => 'Mueble artesanal con gran capacidad en cajones y compartimentos abiertos para sala principal.',
                'precio_base' => 6150.00,
                'imagen_url' => '/images/muebles/mueble_tv_credenza_rustica.svg',
            ],
        ];

        foreach ($catalogoInicial as $item) {
            $categoria = CategoriaMueble::where('nombre', $item['categoria'])->first();
            if (! $categoria) {
                continue;
            }

            $mueble = Mueble::firstOrCreate(
                [
                    'categoria_id' => $categoria->id_categoria,
                    'nombre' => $item['nombre'],
                ],
                [
                    'descripcion' => $item['descripcion'],
                    'precio_base' => $item['precio_base'],
                    'imagen_url' => $item['imagen_url'],
                    'activo' => true,
                ]
            );

            if ($mueble->imagen_url !== $item['imagen_url']) {
                $mueble->update(['imagen_url' => $item['imagen_url']]);
            }
        }
    }
}
