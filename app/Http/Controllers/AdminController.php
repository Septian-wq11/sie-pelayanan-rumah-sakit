<?php

namespace App\Http\Controllers;

use App\Models\DimDiagnosis;
use App\Models\DimRumahSakit;
use App\Models\FactPelayananInpatient;
use App\Models\User;
use Database\Seeders\HospitalEtlSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Tampilkan Panel Administrator Sistem (4 Sub-Tab: ETL, Diagnosis, Rumah Sakit, Pengguna).
     */
    public function index(Request $request): View
    {
        $activeTab = $request->query('tab', 'etl');
        if (! in_array($activeTab, ['etl', 'diagnosis', 'hospital', 'users'], true)) {
            $activeTab = 'etl';
        }

        // Tab 1: Statistik ETL & waktu pembaruan terakhir
        $totalHospitals = DimRumahSakit::count();
        $lastHospitalUpdate = DimRumahSakit::max('updated_at');

        $totalDiagnoses = DimDiagnosis::count();
        $translatedDiagnoses = DimDiagnosis::whereNotNull('keterangan_indonesia')
            ->where('keterangan_indonesia', '!=', '')
            ->count();
        $translationPercentage = $totalDiagnoses > 0
            ? round(($translatedDiagnoses / $totalDiagnoses) * 100, 1)
            : 0;
        $lastDiagnosisUpdate = DimDiagnosis::max('updated_at');

        $totalFacts = FactPelayananInpatient::count();
        $lastFactUpdate = FactPelayananInpatient::max('updated_at');

        // Tab 2: Pencarian & Paginasi Kamus Diagnosis
        $searchDiagnosis = trim((string) $request->query('search_diagnosis', ''));
        $diagnoses = DimDiagnosis::query()
            ->when($searchDiagnosis !== '', function ($query) use ($searchDiagnosis) {
                $query->where(function ($sub) use ($searchDiagnosis) {
                    $sub->where('kode_drg', 'like', "%{$searchDiagnosis}%")
                        ->orWhere('name_diagnosis', 'like', "%{$searchDiagnosis}%")
                        ->orWhere('keterangan_indonesia', 'like', "%{$searchDiagnosis}%");
                });
            })
            ->orderBy('kode_drg')
            ->paginate(10, ['*'], 'diag_page')
            ->appends(['tab' => 'diagnosis', 'search_diagnosis' => $searchDiagnosis]);

        // Tab 3: Pencarian & Paginasi Master Rumah Sakit
        $searchHospital = trim((string) $request->query('search_hospital', ''));
        $hospitals = DimRumahSakit::query()
            ->when($searchHospital !== '', function ($query) use ($searchHospital) {
                $query->where(function ($sub) use ($searchHospital) {
                    $sub->where('provider_id', 'like', "%{$searchHospital}%")
                        ->orWhere('provider_name', 'like', "%{$searchHospital}%")
                        ->orWhere('provider_city', 'like', "%{$searchHospital}%");
                });
            })
            ->orderBy('provider_name')
            ->paginate(10, ['*'], 'hosp_page')
            ->appends(['tab' => 'hospital', 'search_hospital' => $searchHospital]);

        // Tab 4: Daftar Pengguna
        $users = User::query()
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        return view('admin.dashboard', [
            'activeTab' => $activeTab,
            'totalHospitals' => $totalHospitals,
            'lastHospitalUpdate' => $lastHospitalUpdate,
            'totalDiagnoses' => $totalDiagnoses,
            'translatedDiagnoses' => $translatedDiagnoses,
            'translationPercentage' => $translationPercentage,
            'lastDiagnosisUpdate' => $lastDiagnosisUpdate,
            'totalFacts' => $totalFacts,
            'lastFactUpdate' => $lastFactUpdate,
            'diagnoses' => $diagnoses,
            'searchDiagnosis' => $searchDiagnosis,
            'hospitals' => $hospitals,
            'searchHospital' => $searchHospital,
            'users' => $users,
        ]);
    }

    // =========================================================================
    // TAB 1: Sinkronisasi & Unggah CSV ETL
    // =========================================================================

    public function importCsv(Request $request): RedirectResponse
    {
        $request->validate([
            'dim_rumah_sakit_csv' => ['nullable', 'file', 'mimes:csv,txt', 'max:20480'],
            'dim_diagnosis_csv' => ['nullable', 'file', 'mimes:csv,txt', 'max:20480'],
            'fact_pelayanan_csv' => ['nullable', 'file', 'mimes:csv,txt', 'max:51200'],
        ]);

        if (
            ! $request->hasFile('dim_rumah_sakit_csv') &&
            ! $request->hasFile('dim_diagnosis_csv') &&
            ! $request->hasFile('fact_pelayanan_csv')
        ) {
            return redirect()->route('admin.dashboard', ['tab' => 'etl'])
                ->with('error', 'Pilih minimal satu file CSV untuk diunggah dan diproses.');
        }

        $summary = [];

        if ($request->hasFile('dim_rumah_sakit_csv')) {
            $rows = $this->readCsvFile($request->file('dim_rumah_sakit_csv')->getRealPath());
            $rsData = [];
            foreach ($rows as $row) {
                $id = trim((string) ($row['Provider Id'] ?? $row['Provider_Id'] ?? ''));
                if ($id === '') {
                    continue;
                }
                $rsData[$id] = [
                    'provider_id' => $id,
                    'provider_name' => trim((string) ($row['Provider Name'] ?? '')),
                    'provider_street_address' => trim((string) ($row['Provider Street Address'] ?? '')),
                    'provider_city' => trim((string) ($row['Provider City'] ?? '')),
                    'provider_state' => trim((string) ($row['Provider State'] ?? 'NY')),
                    'provider_zip_code' => trim((string) ($row['Provider Zip Code'] ?? '')),
                    'hrr_description' => trim((string) ($row['Hospital Referral Region Description'] ?? '')),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            foreach (array_chunk(array_values($rsData), 500) as $chunk) {
                DB::table('dim_rumah_sakits')->upsert($chunk, ['provider_id'], [
                    'provider_name', 'provider_street_address', 'provider_city',
                    'provider_state', 'provider_zip_code', 'hrr_description', 'updated_at',
                ]);
            }
            $summary[] = count($rsData) . ' rumah sakit';
        }

        if ($request->hasFile('dim_diagnosis_csv')) {
            $rows = $this->readCsvFile($request->file('dim_diagnosis_csv')->getRealPath());
            $diagData = [];
            foreach ($rows as $row) {
                $rawKode = trim((string) ($row['Kode_DRG'] ?? $row['Kode DRG'] ?? ''));
                if ($rawKode === '') {
                    continue;
                }
                $kode = str_pad($rawKode, 3, '0', STR_PAD_LEFT);
                $nama = trim((string) ($row['Name_Diagnosis'] ?? ($row['Nama_Diagnosis'] ?? '')));
                $existing = DimDiagnosis::find($kode);
                $diagData[$kode] = [
                    'kode_drg' => $kode,
                    'name_diagnosis' => $nama,
                    'keterangan_indonesia' => $existing?->keterangan_indonesia ?: "Klasifikasi pelayanan rawat inap untuk diagnosis {$nama}.",
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            foreach (array_chunk(array_values($diagData), 500) as $chunk) {
                DB::table('dim_diagnoses')->upsert($chunk, ['kode_drg'], [
                    'name_diagnosis', 'keterangan_indonesia', 'updated_at',
                ]);
            }
            $summary[] = count($diagData) . ' diagnosis DRG';
        }

        if ($request->hasFile('fact_pelayanan_csv')) {
            $validHospitals = DB::table('dim_rumah_sakits')->pluck('provider_id')->flip()->all();
            $validDiagnoses = DB::table('dim_diagnoses')->pluck('kode_drg')->flip()->all();

            $rows = $this->readCsvFile($request->file('fact_pelayanan_csv')->getRealPath());
            DB::table('fact_pelayanan_inpatients')->delete();

            $batch = [];
            $inserted = 0;
            foreach ($rows as $row) {
                $providerId = trim((string) ($row['Provider Id'] ?? $row['Provider_Id'] ?? ''));
                $rawKode = trim((string) ($row['Kode_DRG'] ?? $row['Kode DRG'] ?? ''));
                $kodeDrg = str_pad($rawKode, 3, '0', STR_PAD_LEFT);

                if ($providerId === '' || $rawKode === '' || ! isset($validHospitals[$providerId]) || ! isset($validDiagnoses[$kodeDrg])) {
                    continue;
                }

                $totalDischarges = (int) $this->parseNumber($row['Total Discharges'] ?? $row['Total_Discharges'] ?? 0);
                $avgCovered = $this->parseNumber($row['Average Covered Charges'] ?? $row['Average_Covered_Charges'] ?? 0);
                $avgTotalPay = $this->parseNumber($row['Average Total Payments'] ?? $row['Average_Total_Payments'] ?? 0);
                $avgMedicare = $this->parseNumber($row['Average Medicare Payments'] ?? $row['Average_Medicare_Payments'] ?? 0);

                $rawTagihan = $row['Total_Tagihan_RS'] ?? $row['Total Tagihan RS'] ?? null;
                $totalTagihan = ($rawTagihan !== null && trim((string) $rawTagihan) !== '')
                    ? $this->parseNumber($rawTagihan)
                    : round($totalDischarges * $avgCovered, 2);

                $rawPembayaran = $row['Total_Pembayaran_Aktual'] ?? $row['Total Pembayaran Aktual'] ?? null;
                $totalPembayaran = ($rawPembayaran !== null && trim((string) $rawPembayaran) !== '')
                    ? $this->parseNumber($rawPembayaran)
                    : round($totalDischarges * $avgTotalPay, 2);

                $rawSelisih = $row['Selisih_Tagihan'] ?? $row['Selisih Tagihan'] ?? null;
                $selisih = ($rawSelisih !== null && trim((string) $rawSelisih) !== '')
                    ? $this->parseNumber($rawSelisih)
                    : round($totalTagihan - $totalPembayaran, 2);

                $batch[] = [
                    'provider_id' => $providerId,
                    'kode_drg' => $kodeDrg,
                    'total_discharges' => $totalDischarges,
                    'average_covered_charges' => $avgCovered,
                    'average_total_payments' => $avgTotalPay,
                    'average_medicare_payments' => $avgMedicare,
                    'total_tagihan_rs' => $totalTagihan,
                    'total_pembayaran_aktual' => $totalPembayaran,
                    'selisih_tagihan' => $selisih,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $inserted++;

                if (count($batch) >= 500) {
                    DB::table('fact_pelayanan_inpatients')->insert($batch);
                    $batch = [];
                }
            }
            if (! empty($batch)) {
                DB::table('fact_pelayanan_inpatients')->insert($batch);
            }
            $summary[] = number_format($inserted, 0, ',', '.') . ' rekam fakta rawat inap';
        }

        return redirect()->route('admin.dashboard', ['tab' => 'etl'])
            ->with('success', 'Impor CSV ETL berhasil diproses: ' . implode(', ', $summary) . '.');
    }

    public function syncSeeder(): RedirectResponse
    {
        $seeder = new HospitalEtlSeeder();
        $seeder->run();

        return redirect()->route('admin.dashboard', ['tab' => 'etl'])
            ->with('success', 'Sinkronisasi ulang seluruh dataset dari folder database/seeders/data/ berhasil dijalankan.');
    }

    // =========================================================================
    // TAB 2: Full CRUD Kamus Diagnosis DRG
    // =========================================================================

    public function storeDiagnosis(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_drg' => ['required', 'string', 'max:10'],
            'name_diagnosis' => ['required', 'string', 'max:255'],
            'keterangan_indonesia' => ['nullable', 'string', 'max:2000'],
        ]);

        $kode = str_pad(trim($validated['kode_drg']), 3, '0', STR_PAD_LEFT);
        if (DimDiagnosis::where('kode_drg', $kode)->exists()) {
            return redirect()->route('admin.dashboard', ['tab' => 'diagnosis'])
                ->with('error', "Kode DRG {$kode} sudah terdaftar di basis data.");
        }

        DimDiagnosis::create([
            'kode_drg' => $kode,
            'name_diagnosis' => trim($validated['name_diagnosis']),
            'keterangan_indonesia' => isset($validated['keterangan_indonesia']) ? trim($validated['keterangan_indonesia']) : null,
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'diagnosis'])
            ->with('success', "Diagnosis DRG {$kode} berhasil ditambahkan.");
    }

    public function updateDiagnosis(Request $request, string $kode_drg): RedirectResponse
    {
        $diagnosis = DimDiagnosis::findOrFail($kode_drg);

        $validated = $request->validate([
            'name_diagnosis' => ['required', 'string', 'max:255'],
            'keterangan_indonesia' => ['nullable', 'string', 'max:2000'],
        ]);

        $diagnosis->update([
            'name_diagnosis' => trim($validated['name_diagnosis']),
            'keterangan_indonesia' => isset($validated['keterangan_indonesia']) ? trim($validated['keterangan_indonesia']) : null,
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'diagnosis', 'search_diagnosis' => $request->input('search_diagnosis')])
            ->with('success', "Keterangan klinis untuk DRG {$diagnosis->kode_drg} berhasil diperbarui.");
    }

    public function destroyDiagnosis(string $kode_drg): RedirectResponse
    {
        $diagnosis = DimDiagnosis::findOrFail($kode_drg);
        $diagnosis->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'diagnosis'])
            ->with('success', "Diagnosis DRG {$kode_drg} berhasil dihapus.");
    }

    // =========================================================================
    // TAB 3: Full CRUD Data Master Rumah Sakit
    // =========================================================================

    public function storeHospital(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'provider_id' => ['required', 'string', 'max:20', 'unique:dim_rumah_sakits,provider_id'],
            'provider_name' => ['required', 'string', 'max:255'],
            'provider_city' => ['required', 'string', 'max:100'],
            'provider_state' => ['nullable', 'string', 'max:10'],
            'provider_street_address' => ['nullable', 'string', 'max:255'],
            'provider_zip_code' => ['nullable', 'string', 'max:20'],
            'hrr_description' => ['nullable', 'string', 'max:255'],
        ]);

        DimRumahSakit::create([
            'provider_id' => trim($validated['provider_id']),
            'provider_name' => trim($validated['provider_name']),
            'provider_city' => strtoupper(trim($validated['provider_city'])),
            'provider_state' => strtoupper(trim($validated['provider_state'] ?? 'NY')) ?: 'NY',
            'provider_street_address' => isset($validated['provider_street_address']) ? trim($validated['provider_street_address']) : null,
            'provider_zip_code' => isset($validated['provider_zip_code']) ? trim($validated['provider_zip_code']) : null,
            'hrr_description' => isset($validated['hrr_description']) ? trim($validated['hrr_description']) : null,
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'hospital'])
            ->with('success', "Rumah sakit {$validated['provider_name']} berhasil ditambahkan.");
    }

    public function updateHospital(Request $request, string $provider_id): RedirectResponse
    {
        $hospital = DimRumahSakit::findOrFail($provider_id);

        $validated = $request->validate([
            'provider_name' => ['required', 'string', 'max:255'],
            'provider_city' => ['required', 'string', 'max:100'],
            'provider_state' => ['nullable', 'string', 'max:10'],
            'provider_street_address' => ['nullable', 'string', 'max:255'],
            'provider_zip_code' => ['nullable', 'string', 'max:20'],
            'hrr_description' => ['nullable', 'string', 'max:255'],
        ]);

        $hospital->update([
            'provider_name' => trim($validated['provider_name']),
            'provider_city' => strtoupper(trim($validated['provider_city'])),
            'provider_state' => strtoupper(trim($validated['provider_state'] ?? 'NY')) ?: 'NY',
            'provider_street_address' => isset($validated['provider_street_address']) ? trim($validated['provider_street_address']) : null,
            'provider_zip_code' => isset($validated['provider_zip_code']) ? trim($validated['provider_zip_code']) : null,
            'hrr_description' => isset($validated['hrr_description']) ? trim($validated['hrr_description']) : null,
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'hospital', 'search_hospital' => $request->input('search_hospital')])
            ->with('success', "Data rumah sakit {$hospital->provider_name} ({$hospital->provider_id}) berhasil diperbarui.");
    }

    public function destroyHospital(string $provider_id): RedirectResponse
    {
        $hospital = DimRumahSakit::findOrFail($provider_id);
        $name = $hospital->provider_name;
        $hospital->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'hospital'])
            ->with('success', "Data rumah sakit {$name} ({$provider_id}) berhasil dihapus.");
    }

    // =========================================================================
    // TAB 4: Full CRUD Pengguna Sistem
    // =========================================================================

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['executive', 'admin'])],
        ]);

        $user = User::create([
            'name' => trim($validated['name']),
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'users'])
            ->with('success', "Pengguna {$user->name} ({$user->role}) berhasil ditambahkan.");
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(['executive', 'admin'])],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $payload = [
            'name' => trim($validated['name']),
            'email' => $validated['email'],
            'role' => $validated['role'],
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = $validated['password'];
        }

        $user->update($payload);

        return redirect()->route('admin.dashboard', ['tab' => 'users'])
            ->with('success', "Akun pengguna {$user->name} berhasil diperbarui.");
    }

    public function destroyUser(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->id === $user->id) {
            return redirect()->route('admin.dashboard', ['tab' => 'users'])
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang login.');
        }

        $deletedName = $user->name;
        $user->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'users'])
            ->with('success', "Akun pengguna {$deletedName} berhasil dihapus.");
    }

    // =========================================================================
    // Helper CSV
    // =========================================================================

    private function readCsvFile(string $path): array
    {
        if (! file_exists($path)) {
            return [];
        }
        $handle = fopen($path, 'r');
        $rawHeaders = fgetcsv($handle, 0, ',');
        if (! $rawHeaders) {
            fclose($handle);
            return [];
        }

        $headers = array_map(fn ($h) => trim((string) preg_replace('/^\xEF\xBB\xBF/', '', $h)), $rawHeaders);
        $rows = [];
        while (($data = fgetcsv($handle, 0, ',')) !== false) {
            if (count($data) === count($headers)) {
                $rows[] = array_combine($headers, $data);
            }
        }
        fclose($handle);

        return $rows;
    }

    private function parseNumber(mixed $value): float
    {
        if ($value === null || $value === '') {
            return 0.0;
        }
        $cleaned = str_replace(['$', ',', ' '], '', trim((string) $value));

        return is_numeric($cleaned) ? (float) $cleaned : 0.0;
    }
}
