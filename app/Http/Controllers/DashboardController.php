<?php

namespace App\Http\Controllers;

use App\Models\DimDiagnosis;
use App\Models\DimRumahSakit;
use App\Models\FactPelayananInpatient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman utama Dashboard Eksekutif.
     */
    public function index(Request $request): View
    {
        $cities = DimRumahSakit::query()
            ->selectRaw('DISTINCT TRIM(provider_city) as provider_city')
            ->orderBy('provider_city')
            ->pluck('provider_city');

        $diagnoses = DimDiagnosis::query()
            ->select('kode_drg', 'name_diagnosis')
            ->orderBy('kode_drg')
            ->get();

        $searchDiagnosis = trim((string) $request->query('search_diagnosis', ''));
        $clinicalDiagnoses = DimDiagnosis::query()
            ->when($searchDiagnosis !== '', function ($query) use ($searchDiagnosis) {
                $query->where(function ($subQuery) use ($searchDiagnosis) {
                    $subQuery->where('kode_drg', 'like', "%{$searchDiagnosis}%")
                        ->orWhere('name_diagnosis', 'like', "%{$searchDiagnosis}%")
                        ->orWhere('keterangan_indonesia', 'like', "%{$searchDiagnosis}%");
                });
            })
            ->orderBy('kode_drg')
            ->paginate(10, ['*'], 'diag_page')
            ->appends(['tab' => 'diagnosis', 'search_diagnosis' => $searchDiagnosis]);

        return view('dashboard', [
            'cities' => $cities,
            'diagnoses' => $diagnoses,
            'clinicalDiagnoses' => $clinicalDiagnoses,
            'searchDiagnosis' => $searchDiagnosis,
            'activeTab' => $request->query('tab') === 'diagnosis' ? 'diagnosis' : 'analytics',
        ]);
    }

    /**
     * Endpoint JSON dinamis untuk Tab 1 (Drill-Down 3 Level) & Tab 2 (Simulasi What-If & Disparitas).
     */
    public function apiData(Request $request): JsonResponse
    {
        $city = trim((string) $request->query('city', ''));
        $hrr = trim((string) $request->query('hrr', ''));
        $providerId = trim((string) $request->query('provider_id', ''));
        $kodeDrg = trim((string) $request->query('kode_drg', ''));

        $cityFilter = ($city !== '' && strtoupper($city) !== 'ALL') ? $city : null;
        $hrrFilter = ($hrr !== '' && strtoupper($hrr) !== 'ALL') ? $hrr : null;
        $providerFilter = ($providerId !== '' && strtoupper($providerId) !== 'ALL') ? $providerId : null;
        $drgFilter = ($kodeDrg !== '' && strtoupper($kodeDrg) !== 'ALL') ? $kodeDrg : null;

        // Base query konsisten untuk seluruh agregasi agar angka KPI, Peta, Drill-Down, & Tab 2 sinkron 100%
        $baseQuery = DB::table('fact_pelayanan_inpatients as f')
            ->join('dim_rumah_sakits as rs', 'f.provider_id', '=', 'rs.provider_id')
            ->join('dim_diagnoses as d', 'f.kode_drg', '=', 'd.kode_drg')
            ->when($hrrFilter, fn ($q) => $q->whereRaw('TRIM(rs.hrr_description) = ?', [$hrrFilter]))
            ->when($cityFilter, fn ($q) => $q->whereRaw('TRIM(rs.provider_city) = ?', [$cityFilter]))
            ->when($providerFilter, fn ($q) => $q->where('rs.provider_id', $providerFilter))
            ->when($drgFilter, fn ($q) => $q->where('f.kode_drg', $drgFilter));

        // 1. Agregasi 4 KPI Utama
        $kpiRow = (clone $baseQuery)
            ->selectRaw('
                COALESCE(SUM(f.total_tagihan_rs), 0) as total_tagihan_rs,
                CAST(COALESCE(SUM(f.total_discharges), 0) AS UNSIGNED) as total_discharges,
                COALESCE(SUM(f.total_pembayaran_aktual), 0) as total_pembayaran_aktual,
                COALESCE(SUM(f.selisih_tagihan), 0) as selisih_tagihan,
                COUNT(DISTINCT f.provider_id) as hospital_count
            ')
            ->first();

        // 2. Detail Keterangan Klinis Diagnosis Bahasa Indonesia (jika diagnosis dipilih)
        $selectedDiagnosis = null;
        if ($drgFilter) {
            $diag = DimDiagnosis::find($drgFilter);
            if ($diag) {
                $selectedDiagnosis = [
                    'kode_drg' => $diag->kode_drg,
                    'name_diagnosis' => $diag->name_diagnosis,
                    'keterangan_indonesia' => $diag->keterangan_indonesia,
                ];
            }
        }

        // 3. Sebaran Pelayanan per Kota untuk Peta Leaflet (terfilter HRR & Diagnosis; kota terpilih di-highlight)
        $cityRows = DB::table('fact_pelayanan_inpatients as f')
            ->join('dim_rumah_sakits as rs', 'f.provider_id', '=', 'rs.provider_id')
            ->when($hrrFilter, fn ($q) => $q->whereRaw('TRIM(rs.hrr_description) = ?', [$hrrFilter]))
            ->when($drgFilter, fn ($q) => $q->where('f.kode_drg', $drgFilter))
            ->groupBy('rs.provider_city')
            ->selectRaw('
                TRIM(rs.provider_city) as city,
                CAST(COALESCE(SUM(f.total_discharges), 0) AS UNSIGNED) as total_discharges,
                COALESCE(SUM(f.total_tagihan_rs), 0) as total_tagihan_rs,
                COALESCE(SUM(f.total_pembayaran_aktual), 0) as total_pembayaran_aktual,
                COUNT(DISTINCT rs.provider_id) as hospital_count
            ')
            ->orderByDesc('total_discharges')
            ->get();

        $coordinates = $this->nyCityCoordinates();
        $mapCities = $cityRows->map(function ($row) use ($coordinates, $cityFilter) {
            $key = strtoupper(trim($row->city));
            $coord = $coordinates[$key] ?? [42.9538, -75.5268];

            return [
                'city' => $row->city,
                'lat' => $coord[0],
                'lng' => $coord[1],
                'total_discharges' => (int) $row->total_discharges,
                'total_tagihan_rs' => (float) $row->total_tagihan_rs,
                'total_pembayaran_aktual' => (float) $row->total_pembayaran_aktual,
                'hospital_count' => (int) $row->hospital_count,
                'is_selected' => $cityFilter !== null && strcasecmp($row->city, $cityFilter) === 0,
            ];
        })->values();

        // 4. Interactive 4-Level Drill-Down (Level 1: HRR -> Level 2: Kota -> Level 3: RS -> Level 4: Diagnosis)
        $selectedProviderName = null;
        if ($providerFilter !== null) {
            $drillLevel = 4;
            $selectedProviderName = DimRumahSakit::find($providerFilter)?->provider_name ?? $providerFilter;
            $drillTitle = "Total Volume Pasien per Diagnosis ({$selectedProviderName})";
            $drillRows = (clone $baseQuery)
                ->groupBy('d.kode_drg', 'd.name_diagnosis', 'd.keterangan_indonesia')
                ->selectRaw("
                    d.kode_drg as item_key,
                    CONCAT(d.kode_drg, ' — ', d.name_diagnosis) as item_label,
                    d.keterangan_indonesia as keterangan_indonesia,
                    CAST(COALESCE(SUM(f.total_discharges), 0) AS UNSIGNED) as total_pasien,
                    COALESCE(SUM(f.total_tagihan_rs), 0) as total_tagihan
                ")
                ->orderByDesc('total_pasien')
                ->get();
        } elseif ($cityFilter !== null) {
            $drillLevel = 3;
            $drillTitle = "Total Volume Pasien per Fasilitas Rumah Sakit ({$cityFilter})";
            $drillRows = (clone $baseQuery)
                ->groupBy('rs.provider_id', 'rs.provider_name')
                ->selectRaw('
                    rs.provider_id as item_key,
                    rs.provider_name as item_label,
                    NULL as keterangan_indonesia,
                    CAST(COALESCE(SUM(f.total_discharges), 0) AS UNSIGNED) as total_pasien,
                    COALESCE(SUM(f.total_tagihan_rs), 0) as total_tagihan
                ')
                ->orderByDesc('total_pasien')
                ->get();
        } elseif ($hrrFilter !== null) {
            $drillLevel = 2;
            $drillTitle = "Total Volume Pasien per Kota di Wilayah {$hrrFilter}";
            $drillRows = (clone $baseQuery)
                ->groupBy('rs.provider_city')
                ->selectRaw('
                    TRIM(rs.provider_city) as item_key,
                    TRIM(rs.provider_city) as item_label,
                    NULL as keterangan_indonesia,
                    CAST(COALESCE(SUM(f.total_discharges), 0) AS UNSIGNED) as total_pasien,
                    COALESCE(SUM(f.total_tagihan_rs), 0) as total_tagihan
                ')
                ->orderByDesc('total_pasien')
                ->get();
        } else {
            $drillLevel = 1;
            $drillTitle = 'Total Volume Pasien berdasarkan Wilayah Rujukan (HRR)';
            $drillRows = (clone $baseQuery)
                ->whereNotNull('rs.hrr_description')
                ->whereRaw("TRIM(rs.hrr_description) != ''")
                ->groupBy('rs.hrr_description')
                ->selectRaw('
                    TRIM(rs.hrr_description) as item_key,
                    TRIM(rs.hrr_description) as item_label,
                    NULL as keterangan_indonesia,
                    CAST(COALESCE(SUM(f.total_discharges), 0) AS UNSIGNED) as total_pasien,
                    COALESCE(SUM(f.total_tagihan_rs), 0) as total_tagihan
                ')
                ->orderByDesc('total_pasien')
                ->get();
        }

        $drilldownItems = $drillRows->map(fn ($r) => [
            'key' => $r->item_key,
            'label' => $r->item_label,
            'keterangan_indonesia' => $r->keterangan_indonesia,
            'total_pasien' => (int) $r->total_pasien,
            'total_tagihan' => (float) $r->total_tagihan,
        ])->values();

        // 5. Top 12 Diagnosis untuk Grafik Batang Perbandingan Tagihan & Pembayaran
        $diagnosisRows = (clone $baseQuery)
            ->groupBy('d.kode_drg', 'd.name_diagnosis', 'd.keterangan_indonesia')
            ->selectRaw('
                d.kode_drg,
                d.name_diagnosis,
                d.keterangan_indonesia,
                CAST(COALESCE(SUM(f.total_discharges), 0) AS UNSIGNED) as total_discharges,
                COALESCE(SUM(f.total_tagihan_rs), 0) as total_tagihan_rs,
                COALESCE(SUM(f.total_pembayaran_aktual), 0) as total_pembayaran_aktual,
                COALESCE(SUM(f.selisih_tagihan), 0) as selisih_tagihan
            ')
            ->orderByDesc('total_tagihan_rs')
            ->limit(12)
            ->get();

        if ($drgFilter && ! $diagnosisRows->contains('kode_drg', $drgFilter)) {
            $extraRow = (clone $baseQuery)
                ->groupBy('d.kode_drg', 'd.name_diagnosis', 'd.keterangan_indonesia')
                ->selectRaw('
                    d.kode_drg,
                    d.name_diagnosis,
                    d.keterangan_indonesia,
                    CAST(COALESCE(SUM(f.total_discharges), 0) AS UNSIGNED) as total_discharges,
                    COALESCE(SUM(f.total_tagihan_rs), 0) as total_tagihan_rs,
                    COALESCE(SUM(f.total_pembayaran_aktual), 0) as total_pembayaran_aktual,
                    COALESCE(SUM(f.selisih_tagihan), 0) as selisih_tagihan
                ')
                ->first();

            if ($extraRow) {
                $diagnosisRows->push($extraRow);
            }
        }

        $diagnosisChart = $diagnosisRows->map(function ($row) use ($drgFilter) {
            return [
                'kode_drg' => $row->kode_drg,
                'name_diagnosis' => $row->name_diagnosis,
                'keterangan_indonesia' => $row->keterangan_indonesia,
                'total_discharges' => (int) $row->total_discharges,
                'total_tagihan_rs' => (float) $row->total_tagihan_rs,
                'total_pembayaran_aktual' => (float) $row->total_pembayaran_aktual,
                'selisih_tagihan' => (float) $row->selisih_tagihan,
                'is_selected' => $drgFilter !== null && $row->kode_drg === $drgFilter,
            ];
        })->values();

        // 6. Data Tab 2: Simulasi What-If per Kota (Top 10 kota) & Disparitas per Rumah Sakit
        $whatIfCityRows = (clone $baseQuery)
            ->groupBy('rs.provider_city')
            ->selectRaw('
                TRIM(rs.provider_city) as city,
                CAST(COALESCE(SUM(f.total_discharges), 0) AS UNSIGNED) as total_discharges,
                COALESCE(SUM(f.total_tagihan_rs), 0) as total_tagihan_rs,
                COALESCE(SUM(f.total_pembayaran_aktual), 0) as total_pembayaran_aktual
            ')
            ->orderByDesc('total_tagihan_rs')
            ->limit(10)
            ->get()
            ->map(fn ($r) => [
                'city' => $r->city,
                'total_discharges' => (int) $r->total_discharges,
                'total_tagihan_rs' => (float) $r->total_tagihan_rs,
                'total_pembayaran_aktual' => (float) $r->total_pembayaran_aktual,
            ])->values();

        $hospitalRows = (clone $baseQuery)
            ->groupBy('rs.provider_id', 'rs.provider_name', 'rs.provider_city')
            ->selectRaw('
                rs.provider_id,
                rs.provider_name,
                TRIM(rs.provider_city) as provider_city,
                CAST(COALESCE(SUM(f.total_discharges), 0) AS UNSIGNED) as total_discharges,
                COALESCE(SUM(f.total_tagihan_rs), 0) as total_tagihan_rs,
                COALESCE(SUM(f.total_pembayaran_aktual), 0) as total_pembayaran_aktual,
                COALESCE(SUM(f.selisih_tagihan), 0) as selisih_tagihan,
                CASE WHEN SUM(f.total_discharges) > 0 THEN SUM(f.total_tagihan_rs) / SUM(f.total_discharges) ELSE 0 END as avg_covered_charges,
                CASE WHEN SUM(f.total_discharges) > 0 THEN SUM(f.total_pembayaran_aktual) / SUM(f.total_discharges) ELSE 0 END as avg_total_payments
            ')
            ->orderByDesc('total_tagihan_rs')
            ->get()
            ->map(fn ($r) => [
                'provider_id' => $r->provider_id,
                'provider_name' => $r->provider_name,
                'provider_city' => $r->provider_city,
                'total_discharges' => (int) $r->total_discharges,
                'total_tagihan_rs' => (float) $r->total_tagihan_rs,
                'total_pembayaran_aktual' => (float) $r->total_pembayaran_aktual,
                'selisih_tagihan' => (float) $r->selisih_tagihan,
                'avg_covered_charges' => (float) $r->avg_covered_charges,
                'avg_total_payments' => (float) $r->avg_total_payments,
            ])->values();

        return response()->json([
            'filters' => [
                'city' => $cityFilter,
                'hrr' => $hrrFilter,
                'provider_id' => $providerFilter,
                'kode_drg' => $drgFilter,
                'drill_level' => $drillLevel,
            ],
            'kpi' => [
                'total_tagihan_rs' => (float) ($kpiRow->total_tagihan_rs ?? 0),
                'total_discharges' => (int) ($kpiRow->total_discharges ?? 0),
                'total_pembayaran_aktual' => (float) ($kpiRow->total_pembayaran_aktual ?? 0),
                'selisih_tagihan' => (float) ($kpiRow->selisih_tagihan ?? 0),
                'hospital_count' => (int) ($kpiRow->hospital_count ?? 0),
            ],
            'selected_diagnosis' => $selectedDiagnosis,
            'map_cities' => $mapCities,
            'drilldown' => [
                'level' => $drillLevel,
                'title' => $drillTitle,
                'provider_name' => $selectedProviderName,
                'items' => $drilldownItems,
            ],
            'diagnosis_chart' => $diagnosisChart,
            'what_if' => [
                'cities' => $whatIfCityRows,
                'hospitals' => $hospitalRows,
            ],
            'data_updated_at' => $this->latestDataUpdate(),
        ]);
    }

    private function latestDataUpdate(): ?string
    {
        $latestUpdate = collect([
            DimRumahSakit::max('updated_at'),
            DimDiagnosis::max('updated_at'),
            FactPelayananInpatient::max('updated_at'),
        ])->filter()->max();

        return $latestUpdate ? Carbon::parse((string) $latestUpdate)->toIso8601String() : null;
    }

    /**
     * Koordinat geografis kota-kota di Negara Bagian New York pada dataset CMS.
     *
     * @return array<string, array{0: float, 1: float}>
     */
    private function nyCityCoordinates(): array
    {
        return [
            'ALBANY' => [42.6526, -73.7562],
            'AMSTERDAM' => [42.9387, -74.1882],
            'AUBURN' => [42.9317, -76.5661],
            'BATAVIA' => [42.9987, -78.1875],
            'BATH' => [42.3370, -77.3178],
            'BAY SHORE' => [40.7251, -73.2454],
            'BETHPAGE' => [40.7443, -73.4821],
            'BINGHAMTON' => [42.0987, -75.9180],
            'BROCKPORT' => [43.2137, -77.9392],
            'BRONX' => [40.8448, -73.8648],
            'BRONXVILLE' => [40.9382, -73.8321],
            'BROOKLYN' => [40.6782, -73.9442],
            'BUFFALO' => [42.8864, -78.8784],
            'CANANDAIGUA' => [42.8742, -77.2880],
            'CARMEL' => [41.4301, -73.6801],
            'CARTHAGE' => [43.9781, -75.6094],
            'CLIFTON SPRINGS' => [42.9612, -77.1375],
            'COBLESKILL' => [42.6779, -74.4854],
            'COOPERSTOWN' => [42.7006, -74.9243],
            'CORNING' => [42.1428, -77.0547],
            'CORTLAND' => [42.6012, -76.1805],
            'CORTLANDT MANOR' => [41.2932, -73.8976],
            'DANSVILLE' => [42.5612, -77.6961],
            'DUNKIRK' => [42.4795, -79.3340],
            'EAST MEADOW' => [40.7140, -73.5590],
            'ELMHURST' => [40.7380, -73.8801],
            'ELMIRA' => [42.0898, -76.8077],
            'FAR ROCKAWAY' => [40.6054, -73.7551],
            'FLUSHING' => [40.7675, -73.8331],
            'FOREST HILLS' => [40.7181, -73.8448],
            'GENEVA' => [42.8684, -76.9777],
            'GLEN COVE' => [40.8623, -73.6337],
            'GLENS FALLS' => [43.3095, -73.6440],
            'GLOVERSVILLE' => [43.0528, -74.3437],
            'GOUVERNEUR' => [44.3367, -75.4630],
            'GOWANDA' => [42.4631, -78.9361],
            'GREENPORT' => [41.1034, -72.3592],
            'HAMILTON' => [42.8270, -75.5446],
            'HARRIS' => [41.7037, -74.7160],
            'HORNELL' => [42.3276, -77.6611],
            'HUDSON' => [42.2529, -73.7910],
            'HUNTINGTON' => [40.8682, -73.4257],
            'ITHACA' => [42.4440, -76.5019],
            'JAMAICA' => [40.7027, -73.7890],
            'JAMESTOWN' => [42.0970, -79.2353],
            'JOHNSON CITY' => [42.1156, -75.9588],
            'KENMORE' => [42.9659, -78.8700],
            'KINGSTON' => [41.9270, -73.9974],
            'LEWISTON' => [43.1726, -79.0359],
            'LOCKPORT' => [43.1706, -78.6903],
            'LONG BEACH' => [40.5884, -73.6579],
            'LOWVILLE' => [43.7867, -75.4921],
            'MALONE' => [44.8487, -74.2949],
            'MANHASSET' => [40.7979, -73.6996],
            'MASSENA' => [44.9281, -74.8919],
            'MEDINA' => [43.2198, -78.3870],
            'MIDDLETOWN' => [41.4459, -74.4229],
            'MINEOLA' => [40.7493, -73.6407],
            'MOUNT KISCO' => [41.2043, -73.7271],
            'MOUNT VERNON' => [40.9126, -73.8371],
            'NEW HYDE PARK' => [40.7351, -73.6879],
            'NEW ROCHELLE' => [40.9115, -73.7824],
            'NEW YORK' => [40.7580, -73.9855],
            'NEWARK' => [43.0467, -77.0952],
            'NEWBURGH' => [41.5034, -74.0104],
            'NIAGARA FALLS' => [43.0962, -79.0377],
            'NORWICH' => [42.5312, -75.5235],
            'NYACK' => [41.0909, -73.9179],
            'OCEANSIDE' => [40.6387, -73.6401],
            'OGDENSBURG' => [44.6942, -75.4863],
            'OLEAN' => [42.0776, -78.4297],
            'ONEIDA' => [43.0912, -75.6513],
            'ONEONTA' => [42.4529, -75.0638],
            'OSWEGO' => [43.4553, -76.5105],
            'PATCHOGUE' => [40.7657, -73.0151],
            'PLAINVIEW' => [40.7765, -73.4673],
            'PLATTSBURGH' => [44.6995, -73.4529],
            'PORT JEFFERSON' => [40.9465, -73.0693],
            'PORT JERVIS' => [41.3751, -74.6927],
            'POTSDAM' => [44.6698, -74.9813],
            'POUGHKEEPSIE' => [41.7004, -73.9210],
            'RHINEBECK' => [41.9268, -73.9126],
            'RIVERHEAD' => [40.9170, -72.6620],
            'ROCHESTER' => [43.1566, -77.6088],
            'ROCKVILLE CENTR' => [40.6587, -73.6412],
            'ROME' => [43.2128, -75.4557],
            'ROSLYN' => [40.7998, -73.6510],
            'SARANAC LAKE' => [44.3295, -74.1313],
            'SARATOGA SPRING' => [43.0831, -73.7846],
            'SCHENECTADY' => [42.8142, -73.9396],
            'SLEEPY HOLLOW' => [41.0857, -73.8585],
            'SMITHTOWN' => [40.8559, -73.2007],
            'SOUTHAMPTON' => [40.8843, -72.3895],
            'SPRINGVILLE' => [42.5084, -78.6672],
            'STATEN ISLAND' => [40.5795, -74.1502],
            'STONY BROOK' => [40.9257, -73.1409],
            'SUFFERN' => [41.1148, -74.1496],
            'SYRACUSE' => [43.0481, -76.1474],
            'TROY' => [42.7284, -73.6918],
            'UTICA' => [43.1009, -75.2327],
            'VALHALLA' => [41.0748, -73.7751],
            'VALLEY STREAM' => [40.6643, -73.7085],
            'WARSAW' => [42.7401, -78.1331],
            'WARWICK' => [41.2565, -74.3599],
            'WATERTOWN' => [43.9748, -75.9108],
            'WELLSVILLE' => [42.1223, -77.9481],
            'WEST ISLIP' => [40.7068, -73.2990],
            'WHITE PLAINS' => [41.0340, -73.7629],
            'YONKERS' => [40.9312, -73.8987],
        ];
    }
}
