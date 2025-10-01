<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Invoice;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserOrder>
 */
class UserOrderFactory extends Factory
{
    public function definition(): array
    {
        $qty = $this->faker->numberBetween(1, 10);
        $unitPrice = $this->faker->numberBetween(50000, 500000);
        $subtotal = $qty * $unitPrice;

        return [
            'product_name' => $this->faker->words(3, true), // contoh: "Promo Display Rack"
            'description'  => $this->faker->sentence(),
            'note'         => $this->faker->optional()->sentence(),
            'quantity'     => $qty,
            'unit_price'   => $unitPrice,
            'total'        => $subtotal,
            'invoice_id'   => Invoice::factory(), // otomatis bikin invoice kalau belum ada
        ];
    }
}
