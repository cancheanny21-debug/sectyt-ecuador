<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use RuntimeException;

class ProductSeeder extends Seeder
{
    /**
     * El catálogo PDF no publica existencias.
     * Estos números son stock de demostración, salvo los modelos marcados agotados.
     */
    private const DEMO_STOCK = 10;

    private const DEMO_COMBO_STOCK = 5;

    public function run(): void
    {
        $categories = Category::query()->pluck('id', 'name');

        foreach ($this->catalog() as $item) {
            $categoryId = $categories[$item['category']] ?? null;

            if ($categoryId === null) {
                throw new RuntimeException('Falta la categoría: '.$item['category']);
            }

            Product::updateOrCreate(
                [
                    'brand' => $item['brand'],
                    'model' => $item['model'],
                ],
                [
                    'category_id' => $categoryId,
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'scale' => $item['scale'],
                    'material' => $item['material'],
                    'frequency' => $item['frequency'],
                    'control_range' => $item['control_range'],
                    'features' => $item['features'],
                    'image' => $this->catalogImage($item['model']),
                    'is_active' => true,
                ],
            );
        }
    }

    /**
     * Fichas tomadas del catálogo por unidad. Si el PDF no trae un dato, el campo queda nulo.
     *
     * @return array<int, array<string, mixed>>
     */
    private function catalog(): array
    {
        $stock = self::DEMO_STOCK;
        $combo = self::DEMO_COMBO_STOCK;

        return [
            $this->item('Excavadoras', 'Excavadora HUINA', 'HUINA', '1535', 95, $stock, 'Excavadora a control remoto.', '1:14', 'Plástico ABS + componentes de aleación/metal', '2.4 GHz', '30-50 metros', 'Luces y sonido.'),
            $this->item('Excavadoras', 'Excavadora HUINA', 'HUINA', '1592', 150, $stock, 'Excavadora a control remoto.', '1:14', 'Plástico ABS + componentes metálicos', '2.4 GHz', '30-50 metros', 'Luces y sonido.'),
            $this->item('Excavadoras', 'Excavadora HUINA', 'HUINA', '1593', 285, $stock, 'Excavadora a control remoto.', '1:14', 'Aleación de zinc + plástico ABS', '2.4 GHz', '30-50 metros', 'Giro de cabina 360°. Luces y sonido.'),
            $this->item('Excavadoras', 'Excavadora VOLVO', 'VOLVO', 'E598', 250, $stock, 'Excavadora de orugas eléctrica.', '1:16', 'Carrocería en plástico ABS con engranajes y accesorios metálicos', null, 'Aprox. 25-30 metros', 'Luces y sonido. El catálogo no indica la frecuencia.'),
            $this->item('Excavadoras', 'Excavadora SANY', 'SANY', 'SY 980', 350, $stock, 'Excavadora de orugas a control remoto.', '1:14', 'Carrocería en plástico ABS con cucharón metálico', '2.4 GHz', 'Aprox. 25-30 metros', 'Luces y sonido.'),
            $this->item('Excavadoras', 'Excavadora HUINA', 'HUINA', '1594', 385, $stock, 'Excavadora a control remoto.', '1:14', 'Plástico ABS + componentes metálicos', '2.4 GHz', '30-50 metros', 'Giro de cabina 360°. Accesorios intercambiables. Luces y sonido.'),
            $this->item('Excavadoras', 'Excavadora HUINA', 'HUINA', '1580', 580, 0, 'Excavadora a control remoto.', '1:14', 'Metal', '2.4 GHz', '30-50 metros', 'Giro de cabina 360°. Accesorios intercambiables. Luces y sonido. Figura agotada en el catálogo.'),
            $this->item('Excavadoras', 'Excavadora KABOLITE', 'KABOLITE', 'K5901', 950, $stock, 'Excavadora de orugas eléctrica.', '1:18', 'Estructura principal de metal con detalles en ABS', '2.4 GHz', 'Aprox. 25 metros', 'Luces y sonido.'),

            $this->item('Volquetas', 'Volqueta HUINA', 'HUINA', '1553', 70, $stock, 'Camión minero / volqueta a control remoto.', '1:16', 'Plástico ABS + componentes electrónicos', '2.4 GHz', 'Aprox. 20-30 metros', 'Luces y sonido.'),
            $this->item('Volquetas', 'Volqueta HUINA', 'HUINA', '1573', 110, $stock, 'Volqueta a control remoto.', '1:14', 'Plástico ABS + metal', '2.4 GHz', '30 metros', 'Luces LED. El catálogo no indica sonido.'),
            $this->item('Volquetas', 'Volqueta HUINA', 'HUINA', '1536', 150, $stock, 'Volqueta a control remoto.', '1:14', 'Plástico ABS + metal', '2.4 GHz', 'Aprox. 25 metros', 'Luces y sonido.'),
            $this->item('Volquetas', 'Volqueta HUINA', 'HUINA', '1536 PRO', 220, $stock, 'Camión / volqueta a control remoto.', '1:14', 'ABS + componentes metálicos', '2.4 GHz', 'Aprox. 20-30 metros', 'Luces y sonido.'),
            $this->item('Volquetas', 'Volqueta HUINA', 'HUINA', '1598', 295, $stock, 'Volqueta a control remoto.', '1:14', 'Plástico moldeado + chasis y componentes metálicos', '2.4 GHz', 'Aprox. 25 metros', 'Luces y sonido.'),

            $this->item('Maquinaria pesada', 'Montacargas HUINA', 'HUINA', '1577', 150, 0, 'Montacargas a control remoto.', '1:14', 'Metal + plástico + componentes electrónicos', '2.4 GHz', '30 metros', 'Luces y sonido. Figura agotado en el catálogo.'),
            $this->item('Maquinaria pesada', 'Bulldozer HUINA', 'HUINA', '1554', 75, $stock, 'Bulldozer a control remoto.', '1:16', 'Plástico ABS + componentes de aleación/metal', '2.4 GHz', 'Aprox. 25 metros', 'Luces y sonido.'),
            $this->item('Maquinaria pesada', 'Cargadora HUINA', 'HUINA', '1583', 295, $stock, 'Vehículo de construcción pesado, payloader a control remoto.', '1:14', 'Pala, brazo y cabina de aleación de metal; chasis de plástico ABS de alta densidad', '2.4 GHz', 'Aprox. 30-40 metros', 'Luces y sonido.'),

            $this->item('Vehículos todoterreno', 'Ford Bronco RC', 'FORD', 'MJX H18P', 150, $stock, 'Coche RC crawler todoterreno.', '1:18', 'Carrocería rígida de plástico ABS y chasis/engranajes metálicos', '2.4 GHz', 'Aprox. 30-50 metros', 'Luces. El catálogo no indica sonido.'),
            $this->item('Camionetas RC', 'Ford F150 RC', 'FORD', 'R12-01Q', 200, $stock, 'Camioneta todoterreno a control remoto.', '1:12', 'Metal', '2.4 GHz', 'Aprox. 40 metros', 'Luces LED multifunción. Engranajes y ejes de transmisión metálicos.'),

            $this->item('Camiones', 'Camión tractor HUINA', 'HUINA', '1501', 150, $stock, 'Camión tractor / cabezal a control remoto.', '1:18', 'Plástico + componentes metálicos y electrónicos', '2.4 GHz', 'Aprox. 25 metros', 'Luces y sonido. Direccionales. Quinta rueda para conectar remolque.'),
            $this->item('Tráilers y remolques', 'Semirremolque HUINA', 'HUINA', '1502', 75, $stock, 'Semirremolque / plataforma a control remoto.', '1:18', 'Plástico + componentes metálicos', null, null, 'Compatible con HUINA 1501. Patas de apoyo eléctricas. Rampa y compuerta trasera eléctricas.'),
            $this->item('Tráilers y remolques', 'Remolque HUINA', 'HUINA', '1509', 115, $stock, 'Remolque de carga con tolva abatible.', '1:18', 'Tolva metálica con chasis en ABS', null, null, 'Se controla desde el HUINA 1501. Luces traseras sincronizadas, sin sonido.'),
            $this->item('Grúas', 'Grúa torre HUINA', 'HUINA', '1585', 85, $stock, 'Grúa torre a control remoto.', '1:14', 'Plástico industrial ABS con gancho y brazo de aleación metálica', null, null, 'Dimensiones aproximadas: 92 cm de largo por 120-122 cm de alto.'),
            $this->item('Camiones', 'Camión de transporte HUINA', 'HUINA', '1317', 75, $stock, 'Camión de transporte a control remoto.', '1:18', 'Plástico moldeado + chasis y componentes metálicos', '2.4 GHz', 'Aprox. 25 metros', 'Luces y sonido.'),
            $this->item('Camiones', 'Camión de bomberos HUINA', 'HUINA', '1562', 140, $stock, 'Camión de bomberos a control remoto.', '1:14', 'Plástico moldeado + chasis y componentes metálicos', '2.4 GHz', 'Aprox. 30-50 metros', 'Luces y sonido. Giro del cañón 360°. Alcance del agua de más de 5 metros.'),

            $this->combo('1535 + 1553', 150, $combo),
            $this->combo('1535 + 1573', 195, $combo),
            $this->combo('1535 + 1536', 250, $combo),
            $this->combo('1593 + 1573', 365, $combo),
            $this->combo('1593 + 1536', 400, $combo),
            $this->combo('1593 + 1536 PRO', 425, $combo),
            $this->combo('1535 + 1553 + 1554', 215, $combo),
            $this->combo('1594 + 1573', 450, $combo),
            $this->combo('1594 + 1536', 500, $combo),
            $this->combo('1594 + 1536 PRO', 525, $combo),
            $this->combo('1594 + 1598', 615, $combo),
            $this->combo('1583 + 1573', 390, $combo),
            $this->combo('1501 + 1502', 225, $combo),
            $this->combo('1501 + 1509', 275, $combo),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function item(
        string $category,
        string $name,
        string $brand,
        string $model,
        float $price,
        int $stock,
        string $description,
        ?string $scale,
        ?string $material,
        ?string $frequency,
        ?string $controlRange,
        ?string $features,
    ): array {
        return [
            'category' => $category,
            'name' => $name,
            'brand' => $brand,
            'model' => $model,
            'price' => $price,
            'stock' => $stock,
            'description' => $description,
            'scale' => $scale,
            'material' => $material,
            'frequency' => $frequency,
            'control_range' => $controlRange,
            'features' => $features,
        ];
    }

    /**
     * El catálogo de combos publica la marca, los modelos incluidos y el precio por unidad.
     *
     * @return array<string, mixed>
     */
    private function combo(string $model, float $price, int $stock): array
    {
        return $this->item(
            'Combos y promociones',
            'Combo HUINA '.$model,
            'HUINA',
            $model,
            $price,
            $stock,
            'Combo por unidad del catálogo.',
            null,
            null,
            null,
            null,
            'Incluye los modelos '.$model.'. El catálogo no detalla escala, material, frecuencia ni alcance del combo.',
        );
    }

    /**
     * El nombre del archivo sale del modelo, igual que el recorte del PDF.
     */
    private function catalogImage(string $model): ?string
    {
        $slug = strtolower($model);
        $slug = preg_replace('/\s*\+\s*/', '-', $slug) ?? $slug;
        $slug = preg_replace('/\s+/', '-', $slug) ?? $slug;
        $slug = preg_replace('/[^a-z0-9.-]/', '', $slug) ?? $slug;
        $relative = 'assets/catalog/'.$slug.'.jpg';

        return is_file(public_path($relative)) ? $relative : null;
    }
}
