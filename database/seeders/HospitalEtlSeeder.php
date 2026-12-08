<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class HospitalEtlSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat 2 Akun Pengguna Default (Executive & Admin)
        DB::table('users')->upsert([
            [
                'name' => 'Direktur Utama RS (Eksekutif)',
                'email' => 'direktur@sie-rs.com',
                'password' => Hash::make('password123'),
                'role' => 'executive',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Administrator Sistem SIE',
                'email' => 'admin@sie-rs.com',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ], ['email'], ['name', 'role']);

        // 2. Import Dim_Rumah_Sakit.csv
        $rsRows = $this->readCsv(database_path('seeders/data/Dim_Rumah_Sakit.csv'));
        $rsData = [];
        foreach ($rsRows as $row) {
            $id = trim($row['Provider Id'] ?? '');
            if ($id === '') continue;

            $rsData[$id] = [
                'provider_id' => $id,
                'provider_name' => trim($row['Provider Name'] ?? ''),
                'provider_street_address' => trim($row['Provider Street Address'] ?? ''),
                'provider_city' => trim($row['Provider City'] ?? ''),
                'provider_state' => trim($row['Provider State'] ?? 'NY'),
                'provider_zip_code' => trim($row['Provider Zip Code'] ?? ''),
                'hrr_description' => trim($row['Hospital Referral Region Description'] ?? ''),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        foreach (array_chunk(array_values($rsData), 500) as $chunk) {
            DB::table('dim_rumah_sakits')->upsert($chunk, ['provider_id']);
        }

        // 3. Import Dim_Diagnosis.csv + Generate Keterangan Bahasa Indonesia
        $diagRows = $this->readCsv(database_path('seeders/data/Dim_Diagnosis.csv'));
        $diagData = [];
        foreach ($diagRows as $row) {
            $kode = str_pad(trim($row['Kode_DRG'] ?? ''), 3, '0', STR_PAD_LEFT);
            if ($kode === '000') continue;

            $namaAsli = trim($row['Name_Diagnosis'] ?? ($row['Nama_Diagnosis'] ?? ''));
            $diagData[$kode] = [
                'kode_drg' => $kode,
                'name_diagnosis' => $namaAsli,
                'keterangan_indonesia' => $this->generateKeteranganIndonesia($kode, $namaAsli),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        foreach (array_chunk(array_values($diagData), 500) as $chunk) {
            DB::table('dim_diagnoses')->upsert($chunk, ['kode_drg']);
        }

        // 4. Import Fact_Pelayanan_Inpatient.csv
        DB::table('fact_pelayanan_inpatients')->truncate();
        $factRows = $this->readCsv(database_path('seeders/data/Fact_Pelayanan_Inpatient.csv'));
        $factBatch = [];

        foreach ($factRows as $row) {
            $providerId = trim($row['Provider Id'] ?? '');
            $kodeDrg = str_pad(trim($row['Kode_DRG'] ?? ''), 3, '0', STR_PAD_LEFT);

            if (!isset($rsData[$providerId]) || !isset($diagData[$kodeDrg])) {
                continue;
            }

            $factBatch[] = [
                'provider_id' => $providerId,
                'kode_drg' => $kodeDrg,
                'total_discharges' => (int) ($row['Total Discharges'] ?? 0),
                'average_covered_charges' => (float) ($row['Average Covered Charges'] ?? 0),
                'average_total_payments' => (float) ($row['Average Total Payments'] ?? 0),
                'average_medicare_payments' => (float) ($row['Average Medicare Payments'] ?? 0),
                'total_tagihan_rs' => (float) ($row['Total_Tagihan_RS'] ?? 0),
                'total_pembayaran_aktual' => (float) ($row['Total_Pembayaran_Aktual'] ?? 0),
                'selisih_tagihan' => (float) ($row['Selisih_Tagihan'] ?? 0),
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (count($factBatch) >= 500) {
                DB::table('fact_pelayanan_inpatients')->insert($factBatch);
                $factBatch = [];
            }
        }
        if (!empty($factBatch)) {
            DB::table('fact_pelayanan_inpatients')->insert($factBatch);
        }
    }

    private function readCsv(string $path): array
    {
        if (!file_exists($path)) return [];
        $handle = fopen($path, 'r');
        $rawHeaders = fgetcsv($handle, 0, ',');
        if (!$rawHeaders) return [];

        // Bersihkan karakter BOM UTF-8 dan spasi berlebih pada nama kolom CSV
        $headers = array_map(function ($h) {
            return trim(preg_replace('/^\xEF\xBB\xBF/', '', $h));
        }, $rawHeaders);

        $rows = [];
        while (($data = fgetcsv($handle, 0, ',')) !== false) {
            if (count($data) === count($headers)) {
                $rows[] = array_combine($headers, $data);
            }
        }
        fclose($handle);
        return $rows;
    }

    private function generateKeteranganIndonesia(string $kode, string $nama): string
    {
        $kamusUtama = [
            '039' => 'Prosedur Bedah Pembuluh Darah Ekstrakranial (arteri leher/karotis) untuk pencegahan stroke.',
            '064' => 'Perdarahan Otak atau Stroke Iskemik (sumbatan pembuluh darah otak) dengan komplikasi medis berat.',
            '065' => 'Perdarahan Otak atau Stroke Iskemik dengan komplikasi medis tingkat sedang.',
            '194' => 'Pneumonia Sederhana (infeksi paru-paru akut) dan radang selaput dada (pleuritis) dengan komplikasi.',
            '291' => 'Gagal Jantung Akut dan Syok Kardiogenik disertai komplikasi organ berat.',
            '292' => 'Gagal Jantung Akut dan Syok Kardiogenik dengan komplikasi tingkat sedang.',
            '392' => 'Gangguan Saluran Pencernaan, radang kerongkongan (esofagitis), dan infeksi lambung/usus (gastroenteritis).',
            '470' => 'Operasi Penggantian Sendi Utama Tungkai Bawah (seperti penggantian sendi lutut atau panggul).',
            '690' => 'Infeksi Ginjal dan Saluran Kemih (ISK) bagian atas maupun bawah tanpa kegagalan organ berat.',
            '871' => 'Sepsis Berat (infeksi sistemik dalam aliran darah) dengan komplikasi berat tanpa ventilator >96 jam.',
        ];

        $penjelasanTingkat = '';
        if (str_contains($nama, 'W/O CC/MCC')) {
            $penjelasanTingkat = ' Kategori tingkat keparahan ringan (tanpa komplikasi atau penyakit penyerta berat).';
        } elseif (str_contains($nama, 'W/O MCC')) {
            $penjelasanTingkat = ' Kategori tanpa komplikasi mayor/berat.';
        } elseif (str_contains($nama, 'W MCC')) {
            $penjelasanTingkat = ' Kategori tingkat keparahan tinggi (disertai komplikasi mayor/berat).';
        } elseif (str_contains($nama, 'W CC')) {
            $penjelasanTingkat = ' Kategori tingkat keparahan sedang (disertai penyakit penyerta/komplikasi).';
        }

        $dasar = $kamusUtama[$kode] ?? "Klasifikasi pelayanan rawat inap medis/bedah untuk diagnosis {$nama}.";
        return $dasar . $penjelasanTingkat;
    }
}