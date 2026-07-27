<?php

namespace Database\Factories;

use App\Models\Siswa;
use Illuminate\Database\Eloquent\Factories\Factory;

class SiswaFactory extends Factory
{
    protected $model = Siswa::class;

    public function definition(): array
    {
        // Menggunakan locale Indonesia agar nama dan alamat terlihat lokal
        $fakerId = \Faker\Factory::create('id_ID');

        // Tentukan gender secara acak untuk disinkronkan dengan nama dan field jenis_kelamin
        $genderCode = $this->faker->randomElement(['L', 'P']); // Ganti 'P' ke 'K' jika perlu
        $genderFaker = ($genderCode === 'L') ? 'male' : 'female';

        return [
            // NISN biasanya terdiri dari 10 digit angka unik
            'nisn' => $this->faker->unique()->numerify('##########'),

            // Nama disesuaikan dengan gender agar pas
            'nama' => $fakerId->name($genderFaker),

            'jenis_kelamin' => $genderCode,
            'nama_kelas' => $this->faker->randomElement(['XI-IPA', 'XI-IPS', 'XII-IPA', 'XII-IPS']),

            // Tahun ajaran/masuk acak (misal antara 2024 hingga 2026)
            'tahun' => $this->faker->numberBetween(2024, 2026),

            'nama_ayah' => $fakerId->name('male'),

            // Format nomor telepon Indonesia
            'no_telepon' => $fakerId->phoneNumber(),

            'alamat' => $fakerId->address(),
        ];
    }
}
