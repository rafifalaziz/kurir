<?php

namespace Database\Factories;

use App\Models\Kurir;
use Illuminate\Database\Eloquent\Factories\Factory;

class KurirFactory extends Factory
{
    protected $model = Kurir::class;

    public function definition()
    {
        return [
            'nama' => fake()->name(),
            'telepon' => fake()->phoneNumber(),
            'level' => fake()->numberBetween(1, 5),
            'status' => 'aktif',
        ];
    }
}