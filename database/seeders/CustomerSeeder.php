<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Clientes ficticios para la demostración. No corresponden a personas reales.
     */
    public function run(): void
    {
        $customers = [
            [
                'first_name' => 'Andrés',
                'last_name' => 'Demostración',
                'identification' => '0100000001',
                'email' => 'cliente.uno@sectyt.test',
                'phone' => '0990000001',
                'address' => 'Calle de ejemplo 101, ciudad de demostración',
            ],
            [
                'first_name' => 'María',
                'last_name' => 'Ejemplo',
                'identification' => '0100000002',
                'email' => 'cliente.dos@sectyt.test',
                'phone' => '0990000002',
                'address' => 'Avenida de prueba 202, ciudad de demostración',
            ],
            [
                'first_name' => 'Luis',
                'last_name' => 'Ficticio',
                'identification' => '0100000003',
                'email' => 'cliente.tres@sectyt.test',
                'phone' => '0990000003',
                'address' => 'Pasaje académico 303, ciudad de demostración',
            ],
        ];

        foreach ($customers as $customer) {
            Customer::query()->updateOrCreate(
                ['email' => $customer['email']],
                $customer,
            );
        }
    }
}
