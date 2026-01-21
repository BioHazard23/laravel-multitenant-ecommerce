<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tenant;
use App\Models\CentralAdmin;
use App\Models\TenantAdmin;
use Illuminate\Support\Facades\Hash;

class TenantSeeder extends Seeder
{
    public function run(): void
    {
        // Crear admin central por defecto
        CentralAdmin::create([
            'name' => 'Super Admin',
            'email' => 'admin@multistore.com',
            'password' => Hash::make('password123'),
        ]);

        // Definir los 5 tenants
        $tenants = [
            [
                'id' => 'cocina',
                'name' => 'Cocina Gourmet',
                'domain' => 'cocina.localhost',
                'business_type' => 'Cocina',
                'banner_color' => '#EF4444',
                'admin' => ['name' => 'Admin Cocina', 'email' => 'admin@cocina.com'],
                'products' => [
                    ['name' => 'Sartén Antiadherente Premium', 'description' => 'Sartén de 28cm con recubrimiento cerámico', 'price' => 45.99],
                    ['name' => 'Set de Cuchillos Chef', 'description' => 'Juego de 6 cuchillos de acero inoxidable', 'price' => 89.99],
                    ['name' => 'Olla a Presión Eléctrica', 'description' => 'Olla multifunción de 6 litros', 'price' => 129.99],
                    ['name' => 'Tabla de Cortar Bambú', 'description' => 'Tabla ecológica de bambú natural', 'price' => 24.99],
                    ['name' => 'Batidora de Mano Profesional', 'description' => 'Batidora de 500W con accesorios', 'price' => 59.99],
                ],
            ],
            [
                'id' => 'ferreteria',
                'name' => 'Ferretería El Maestro',
                'domain' => 'ferreteria.localhost',
                'business_type' => 'Ferretería',
                'banner_color' => '#F59E0B',
                'admin' => ['name' => 'Admin Ferretería', 'email' => 'admin@ferreteria.com'],
                'products' => [
                    ['name' => 'Taladro Inalámbrico 20V', 'description' => 'Taladro con batería de litio y cargador', 'price' => 149.99],
                    ['name' => 'Set de Destornilladores 32 pcs', 'description' => 'Juego completo con puntas intercambiables', 'price' => 29.99],
                    ['name' => 'Llave Inglesa Ajustable', 'description' => 'Llave de 12 pulgadas cromada', 'price' => 18.99],
                    ['name' => 'Sierra Circular 1400W', 'description' => 'Sierra con disco de 185mm', 'price' => 189.99],
                    ['name' => 'Metro Laser Digital', 'description' => 'Medidor láser de hasta 40 metros', 'price' => 49.99],
                ],
            ],
            [
                'id' => 'joyeria',
                'name' => 'Joyería Brillante',
                'domain' => 'joyeria.localhost',
                'business_type' => 'Joyería',
                'banner_color' => '#8B5CF6',
                'admin' => ['name' => 'Admin Joyería', 'email' => 'admin@joyeria.com'],
                'products' => [
                    ['name' => 'Anillo de Oro 18K', 'description' => 'Anillo solitario con diamante de 0.5ct', 'price' => 1299.99],
                    ['name' => 'Collar de Plata 925', 'description' => 'Cadena con dije de corazón', 'price' => 89.99],
                    ['name' => 'Aretes de Perlas Naturales', 'description' => 'Par de aretes con perlas cultivadas', 'price' => 199.99],
                    ['name' => 'Pulsera de Oro Rosa', 'description' => 'Pulsera tejida con cierre magnético', 'price' => 349.99],
                    ['name' => 'Reloj de Acero Inoxidable', 'description' => 'Reloj elegante resistente al agua', 'price' => 459.99],
                ],
            ],
            [
                'id' => 'gamer',
                'name' => 'Gaming Zone',
                'domain' => 'gamer.localhost',
                'business_type' => 'Gamer',
                'banner_color' => '#10B981',
                'admin' => ['name' => 'Admin Gamer', 'email' => 'admin@gamer.com'],
                'products' => [
                    ['name' => 'Teclado Mecánico RGB', 'description' => 'Switches Cherry MX Blue, retroiluminado', 'price' => 129.99],
                    ['name' => 'Mouse Gaming 16000 DPI', 'description' => 'Mouse ergonómico con 8 botones programables', 'price' => 79.99],
                    ['name' => 'Auriculares 7.1 Surround', 'description' => 'Headset con micrófono retráctil', 'price' => 99.99],
                    ['name' => 'Monitor Curvo 27" 144Hz', 'description' => 'Panel VA, 1ms tiempo de respuesta', 'price' => 349.99],
                    ['name' => 'Silla Gaming Pro', 'description' => 'Silla ergonómica con soporte lumbar', 'price' => 279.99],
                ],
            ],
            [
                'id' => 'papeleria',
                'name' => 'Papelería Creativa',
                'domain' => 'papeleria.localhost',
                'business_type' => 'Papelería',
                'banner_color' => '#3B82F6',
                'admin' => ['name' => 'Admin Papelería', 'email' => 'admin@papeleria.com'],
                'products' => [
                    ['name' => 'Set de Marcadores 48 colores', 'description' => 'Marcadores de punta doble para lettering', 'price' => 34.99],
                    ['name' => 'Cuaderno Bullet Journal A5', 'description' => 'Cuaderno punteado con 200 páginas', 'price' => 19.99],
                    ['name' => 'Set de Acuarelas Profesional', 'description' => '24 colores con pincel de agua', 'price' => 49.99],
                    ['name' => 'Agenda 2024 Premium', 'description' => 'Agenda semanal con tapa dura', 'price' => 29.99],
                    ['name' => 'Lápices de Colores 72 pcs', 'description' => 'Lápices de cedro con estuche metálico', 'price' => 59.99],
                ],
            ],
        ];

        foreach ($tenants as $tenantData) {
            // Crear el tenant
            $tenant = Tenant::create([
                'id' => $tenantData['id'],
                'name' => $tenantData['name'],
                'business_type' => $tenantData['business_type'],
                'status' => 'active',
                'banner_color' => $tenantData['banner_color'],
            ]);

            // Crear el dominio
            $tenant->domains()->create(['domain' => $tenantData['domain']]);

            // Crear admin del tenant
            TenantAdmin::create([
                'tenant_id' => $tenant->id,
                'name' => $tenantData['admin']['name'],
                'email' => $tenantData['admin']['email'],
                'password' => Hash::make('password123'),
            ]);

            // Crear productos dentro del contexto del tenant
            $tenant->run(function () use ($tenantData) {
                foreach ($tenantData['products'] as $product) {
                    \App\Models\Tenant\Product::create([
                        'name' => $product['name'],
                        'description' => $product['description'],
                        'price' => $product['price'],
                        'active' => true,
                    ]);
                }
            });
        }
    }
}
