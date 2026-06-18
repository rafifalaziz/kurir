<?php

namespace Tests\Feature;

use App\Models\Kurir;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KurirTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_show_kurir()
    {
        $kurir = Kurir::factory()->create();

        $response = $this->getJson("/kurirs/{$kurir->id}");

        $response->assertStatus(200)
            ->assertJsonFragment([
                'id' => $kurir->id
            ]);
    }

    public function test_can_store_kurir()
    {
        $payload = [
            'nama' => 'Testing',
            'telepon' => '08123456789',
            'level' => 3,
            'status' => 'aktif'
        ];

        $response = $this->postJson('/kurirs', $payload);

        $response->assertStatus(201);

        $this->assertDatabaseHas('kurirs', [
            'nama' => 'Testing',
            'level' => 3,
        ]);
    }

    public function test_store_validation()
    {
        $response = $this->postJson('/kurirs', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'nama',
                'level'
            ]);
    }

    public function test_can_update_kurir()
    {
        $kurir = Kurir::factory()->create();

        $response = $this->putJson(
            "/kurirs/{$kurir->id}",
            [
                'nama' => 'Nama Baru',
                'telepon' => '0899999999',
                'level' => 5,
                'status' => 'aktif'
            ]
        );

        $response->assertStatus(200);

        $this->assertDatabaseHas('kurirs', [
            'id' => $kurir->id,
            'nama' => 'Nama Baru',
            'level' => 5,
        ]);
    }

    public function test_can_delete_kurir()
    {
        $kurir = Kurir::factory()->create();

        $response = $this->deleteJson(
            "/kurirs/{$kurir->id}"
        );

        $response->assertStatus(200);

        $this->assertDatabaseMissing('kurirs', [
            'id' => $kurir->id
        ]);
    }
}