<x-guest-layout>
    <x-slot name="title">Panel Administrator Sistem — SIE Rumah Sakit NY</x-slot>

    <div class="min-h-screen bg-[#FAF6EE] text-[#1F3632] flex flex-col">
        {{-- Header Atas --}}
        <header class="bg-[#2F4F4A] text-white sticky top-0 z-30">
            <div class="max-w-7xl mx-auto px-6 sm:px-8 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <p class="text-[12px] font-medium text-[#A3C6BE]">
                        SIE Pelayanan Rawat Inap • New York State
                    </p>
                    <h1 class="text-[18px] sm:text-[20px] font-semibold tracking-[-0.01em] text-white">
                        Panel Administrator Sistem
                    </h1>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <div class="text-left sm:text-right pr-3 border-r border-[#A3C6BE]/25">
                        <p class="text-[13px] font-semibold text-white">{{ auth()->user()->name }}</p>
                        <p class="text-[12px] text-[#A3C6BE]">{{ auth()->user()->email }}</p>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex items-center rounded-lg border border-[#A3C6BE]/40 bg-transparent px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#1F3632] transition-colors"
                        >
                            Keluar
                        </button>
                    </form>
                </div>
            </div>

            {{-- Navigasi 4 Sub-Tab Admin --}}
            <nav class="bg-white border-b border-[#E6DEC8]" aria-label="Navigasi Panel Admin">
                <div class="max-w-7xl mx-auto px-6 sm:px-8 flex flex-wrap items-center gap-7">
                    <a
                        href="{{ route('admin.dashboard', ['tab' => 'etl']) }}"
                        class="py-3 text-[13px] border-b-2 transition-colors {{ $activeTab === 'etl' ? 'border-[#D47A1C] font-semibold text-[#1F3632]' : 'border-transparent font-medium text-[#2F4F4A] hover:text-[#1F3632]' }}"
                    >
                        1. Sinkronisasi &amp; Unggah ETL (CSV)
                    </a>
                    <a
                        href="{{ route('admin.dashboard', ['tab' => 'diagnosis']) }}"
                        class="py-3 text-[13px] border-b-2 transition-colors {{ $activeTab === 'diagnosis' ? 'border-[#D47A1C] font-semibold text-[#1F3632]' : 'border-transparent font-medium text-[#2F4F4A] hover:text-[#1F3632]' }}"
                    >
                        2. Kamus Klinis Diagnosis (DRG)
                    </a>
                    <a
                        href="{{ route('admin.dashboard', ['tab' => 'hospital']) }}"
                        class="py-3 text-[13px] border-b-2 transition-colors {{ $activeTab === 'hospital' ? 'border-[#D47A1C] font-semibold text-[#1F3632]' : 'border-transparent font-medium text-[#2F4F4A] hover:text-[#1F3632]' }}"
                    >
                        3. Data Master Rumah Sakit
                    </a>
                    <a
                        href="{{ route('admin.dashboard', ['tab' => 'users']) }}"
                        class="py-3 text-[13px] border-b-2 transition-colors {{ $activeTab === 'users' ? 'border-[#D47A1C] font-semibold text-[#1F3632]' : 'border-transparent font-medium text-[#2F4F4A] hover:text-[#1F3632]' }}"
                    >
                        4. Manajemen Akun Pengguna
                    </a>
                </div>
            </nav>
        </header>

        <main class="flex-1 max-w-7xl w-full mx-auto px-6 sm:px-8 py-6 space-y-5">
            {{-- Notifikasi Sukses / Error / Validasi --}}
            @if (session('success'))
                <div class="rounded-xl border border-[#A3C6BE] bg-[#A3C6BE]/20 px-4 py-3 text-[13px] font-medium text-[#1F3632]">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-[13px] font-medium text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-[12.5px] text-red-800">
                    <p class="font-semibold mb-1">Terdapat kesalahan pada input:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- ============================================================= --}}
            {{-- TAB 1: Sinkronisasi & Unggah Data Hasil ETL Power BI (CSV)    --}}
            {{-- ============================================================= --}}
            @if ($activeTab === 'etl')
                <section class="space-y-5">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 items-stretch">
                        <div class="rounded-xl bg-white border border-[#E6DEC8] shadow-[0_1px_3px_rgba(47,79,74,0.06)] p-5 flex flex-col justify-between">
                            <p class="text-[12px] font-medium text-[#2F4F4A]">Total Rumah Sakit (dim_rumah_sakits)</p>
                            <div class="mt-2">
                                <p class="text-[26px] sm:text-[28px] font-bold tabular-nums text-[#1F3632]">
                                    {{ number_format($totalHospitals, 0, ',', '.') }}
                                </p>
                                <p class="mt-1 text-[12px] text-[#2F4F4A]">
                                    Pembaruan: {{ $lastHospitalUpdate ? \Carbon\Carbon::parse($lastHospitalUpdate)->format('d M Y H:i') : 'Belum ada data' }}
                                </p>
                            </div>
                        </div>

                        <div class="rounded-xl bg-white border border-[#E6DEC8] shadow-[0_1px_3px_rgba(47,79,74,0.06)] p-5 flex flex-col justify-between">
                            <p class="text-[12px] font-medium text-[#2F4F4A]">Kategori Diagnosis (dim_diagnoses)</p>
                            <div class="mt-2">
                                <div class="flex items-baseline gap-2.5">
                                    <p class="text-[26px] sm:text-[28px] font-bold tabular-nums text-[#1F3632]">
                                        {{ number_format($totalDiagnoses, 0, ',', '.') }}
                                    </p>
                                    <span class="rounded-md bg-[#A3C6BE]/25 px-2 py-0.5 text-[11.5px] font-semibold text-[#1F3632]">
                                        {{ $translationPercentage }}% Terjemahan ID
                                    </span>
                                </div>
                                <p class="mt-1 text-[12px] text-[#2F4F4A]">
                                    Pembaruan: {{ $lastDiagnosisUpdate ? \Carbon\Carbon::parse($lastDiagnosisUpdate)->format('d M Y H:i') : 'Belum ada data' }}
                                </p>
                            </div>
                        </div>

                        <div class="rounded-xl bg-white border border-[#E6DEC8] shadow-[0_1px_3px_rgba(47,79,74,0.06)] p-5 flex flex-col justify-between">
                            <p class="text-[12px] font-medium text-[#2F4F4A]">Fakta Rawat Inap (fact_pelayanan_inpatients)</p>
                            <div class="mt-2">
                                <p class="text-[26px] sm:text-[28px] font-bold tabular-nums text-[#1F3632]">
                                    {{ number_format($totalFacts, 0, ',', '.') }}
                                </p>
                                <p class="mt-1 text-[12px] text-[#2F4F4A]">
                                    Pembaruan: {{ $lastFactUpdate ? \Carbon\Carbon::parse($lastFactUpdate)->format('d M Y H:i') : 'Belum ada data' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
                        {{-- Form Upload 3 File CSV --}}
                        <div class="lg:col-span-8 rounded-xl bg-white border border-[#E6DEC8] shadow-[0_1px_3px_rgba(47,79,74,0.06)] p-6">
                            <h3 class="text-[15px] font-semibold text-[#1F3632]">Unggah File CSV Hasil ETL</h3>
                            <p class="mt-1 text-[12.5px] text-[#2F4F4A]">
                                Unggah salah satu atau ketiga file CSV hasil olahan Power BI untuk memperbarui tabel dimensi dan fakta di MySQL.
                            </p>

                            <form method="POST" action="{{ route('admin.etl.import') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                                @csrf

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <div class="rounded-lg bg-[#FAF6EE] border border-[#E6DEC8] p-4">
                                        <label for="dim_rumah_sakit_csv" class="block text-[12px] font-semibold text-[#1F3632] mb-2">
                                            1. Dim_Rumah_Sakit.csv
                                        </label>
                                        <input
                                            id="dim_rumah_sakit_csv"
                                            type="file"
                                            name="dim_rumah_sakit_csv"
                                            accept=".csv,.txt"
                                            class="block w-full text-[12px] text-[#2F4F4A] file:mr-2 file:rounded-md file:border-0 file:bg-[#A3C6BE]/35 file:px-2.5 file:py-1.5 file:text-[11.5px] file:font-semibold file:text-[#1F3632]"
                                        />
                                    </div>

                                    <div class="rounded-lg bg-[#FAF6EE] border border-[#E6DEC8] p-4">
                                        <label for="dim_diagnosis_csv" class="block text-[12px] font-semibold text-[#1F3632] mb-2">
                                            2. Dim_Diagnosis.csv
                                        </label>
                                        <input
                                            id="dim_diagnosis_csv"
                                            type="file"
                                            name="dim_diagnosis_csv"
                                            accept=".csv,.txt"
                                            class="block w-full text-[12px] text-[#2F4F4A] file:mr-2 file:rounded-md file:border-0 file:bg-[#A3C6BE]/35 file:px-2.5 file:py-1.5 file:text-[11.5px] file:font-semibold file:text-[#1F3632]"
                                        />
                                    </div>

                                    <div class="rounded-lg bg-[#FAF6EE] border border-[#E6DEC8] p-4">
                                        <label for="fact_pelayanan_csv" class="block text-[12px] font-semibold text-[#1F3632] mb-2">
                                            3. Fact_Pelayanan_Inpatient.csv
                                        </label>
                                        <input
                                            id="fact_pelayanan_csv"
                                            type="file"
                                            name="fact_pelayanan_csv"
                                            accept=".csv,.txt"
                                            class="block w-full text-[12px] text-[#2F4F4A] file:mr-2 file:rounded-md file:border-0 file:bg-[#A3C6BE]/35 file:px-2.5 file:py-1.5 file:text-[11.5px] file:font-semibold file:text-[#1F3632]"
                                        />
                                    </div>
                                </div>

                                <div class="pt-1">
                                    <button
                                        type="submit"
                                        class="h-10 rounded-lg bg-[#D47A1C] px-5 text-[13px] font-semibold text-white hover:bg-[#B86614] transition-colors"
                                    >
                                        Proses &amp; Impor CSV ke Database
                                    </button>
                                </div>
                            </form>
                        </div>

                        {{-- Sinkronisasi Ulang Folder Seeder --}}
                        <div class="lg:col-span-4 rounded-xl bg-white border border-[#E6DEC8] shadow-[0_1px_3px_rgba(47,79,74,0.06)] p-6 flex flex-col justify-between">
                            <div>
                                <h3 class="text-[15px] font-semibold text-[#1F3632]">Sinkronisasi Folder Seeder</h3>
                                <p class="mt-1.5 text-[12.5px] leading-relaxed text-[#2F4F4A]">
                                    Jalankan ulang proses ETL langsung dari 3 file CSV bawaan di <code class="font-mono font-medium text-[#1F3632]">database/seeders/data/</code> tanpa membuka terminal.
                                </p>
                            </div>

                            <form
                                method="POST"
                                action="{{ route('admin.etl.sync-seeder') }}"
                                onsubmit="return confirm('Sinkronkan ulang seluruh data dari folder seeder? Data fakta akan diperbarui sesuai CSV seeder.');"
                                class="mt-6"
                            >
                                @csrf
                                <button
                                    type="submit"
                                    class="w-full h-10 rounded-lg bg-[#2F4F4A] px-4 text-[13px] font-semibold text-white hover:bg-[#1F3632] transition-colors"
                                >
                                    Sinkronkan Ulang dari Seeder
                                </button>
                            </form>
                        </div>
                    </div>
                </section>
            @endif

            {{-- ============================================================= --}}
            {{-- TAB 2: Pengelolaan Kamus Klinis Diagnosis (Full CRUD)         --}}
            {{-- ============================================================= --}}
            @if ($activeTab === 'diagnosis')
                <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                    {{-- Tabel Kamus Diagnosis --}}
                    <div class="lg:col-span-8 rounded-xl bg-white border border-[#E6DEC8] shadow-[0_1px_3px_rgba(47,79,74,0.06)] overflow-hidden">
                        <div class="px-5 py-4 border-b border-[#E6DEC8] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <h2 class="text-[15px] font-semibold text-[#1F3632]">
                                Kamus Klinis Diagnosis Bahasa Indonesia
                            </h2>

                            <form method="GET" action="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                                <input type="hidden" name="tab" value="diagnosis" />
                                <input
                                    type="text"
                                    name="search_diagnosis"
                                    value="{{ $searchDiagnosis }}"
                                    placeholder="Cari kode DRG / nama..."
                                    class="w-48 sm:w-56 h-9 rounded-lg border border-[#E6DEC8] bg-[#FAF6EE]/50 px-3 text-[12.5px] text-[#1F3632] focus:border-[#D47A1C] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#D47A1C]"
                                />
                                <button
                                    type="submit"
                                    class="h-9 rounded-lg bg-[#2F4F4A] px-3.5 text-[12px] font-semibold text-white hover:bg-[#1F3632]"
                                >
                                    Cari
                                </button>
                                @if ($searchDiagnosis !== '')
                                    <a
                                        href="{{ route('admin.dashboard', ['tab' => 'diagnosis']) }}"
                                        class="h-9 inline-flex items-center rounded-lg border border-[#E6DEC8] bg-white px-3 text-[12px] font-medium text-[#2F4F4A] hover:bg-[#FAF6EE]"
                                    >
                                        Reset
                                    </a>
                                @endif
                            </form>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-[#E6DEC8] text-left">
                                <thead class="bg-[#A3C6BE]/25 text-[#1F3632]">
                                    <tr>
                                        <th class="px-4 py-3 text-[12px] font-semibold w-24">Kode</th>
                                        <th class="px-4 py-3 text-[12px] font-semibold">Nama Diagnosis Asli</th>
                                        <th class="px-4 py-3 text-[12px] font-semibold">Keterangan Klinis (ID)</th>
                                        <th class="px-4 py-3 text-[12px] font-semibold text-right w-32">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#E6DEC8] bg-white text-[12.5px]">
                                    @forelse ($diagnoses as $diag)
                                        <tr class="hover:bg-[#FAF6EE] transition-colors">
                                            <td class="px-4 py-3 align-top">
                                                <span class="inline-block rounded-md bg-[#2F4F4A] px-2 py-0.5 font-mono text-[11.5px] font-semibold text-white">
                                                    {{ $diag->kode_drg }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 align-top font-medium text-[#1F3632]">
                                                {{ $diag->name_diagnosis }}
                                            </td>
                                            <td class="px-4 py-3 align-top text-[#2F4F4A] leading-relaxed">
                                                {{ $diag->keterangan_indonesia ?: '— Belum ada keterangan —' }}
                                            </td>
                                            <td class="px-4 py-3 align-top text-right whitespace-nowrap space-x-2.5">
                                                <button
                                                    type="button"
                                                    onclick='openEditDiagnosisModal(@json($diag->kode_drg), @json($diag->name_diagnosis), @json($diag->keterangan_indonesia ?? ""))'
                                                    class="text-[12px] font-semibold text-[#D47A1C] hover:underline"
                                                >
                                                    Edit
                                                </button>
                                                <form
                                                    method="POST"
                                                    action="{{ route('admin.diagnosis.destroy', $diag->kode_drg) }}"
                                                    onsubmit="return confirm('Hapus diagnosis DRG {{ $diag->kode_drg }}? Rekam fakta terkait juga akan terhapus.');"
                                                    class="inline"
                                                >
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-[12px] font-semibold text-red-700 hover:underline">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-4 py-8 text-center text-[13px] text-[#2F4F4A]">
                                                Data diagnosis tidak ditemukan.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if ($diagnoses->hasPages())
                            <div class="px-5 py-3.5 border-t border-[#E6DEC8] bg-[#FAF6EE]">
                                {{ $diagnoses->links() }}
                            </div>
                        @endif
                    </div>

                    {{-- Form Tambah Diagnosis Baru --}}
                    <div class="lg:col-span-4 rounded-xl bg-white border border-[#E6DEC8] shadow-[0_1px_3px_rgba(47,79,74,0.06)] p-6">
                        <h3 class="text-[15px] font-semibold text-[#1F3632]">Tambah Diagnosis DRG Baru</h3>
                        <p class="mt-1 text-[12px] text-[#2F4F4A]">
                            Tambahkan kode DRG dan keterangan klinis Bahasa Indonesia.
                        </p>

                        <form method="POST" action="{{ route('admin.diagnosis.store') }}" class="mt-4 space-y-4">
                            @csrf
                            <div>
                                <label for="add_kode_drg" class="block text-[12px] font-medium text-[#1F3632] mb-1">Kode DRG</label>
                                <input id="add_kode_drg" type="text" name="kode_drg" required maxlength="10" placeholder="Contoh: 998" class="block w-full h-10 rounded-lg border border-[#E6DEC8] bg-[#FAF6EE]/50 px-3 text-[12.5px] text-[#1F3632] focus:border-[#D47A1C] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#D47A1C]" />
                            </div>
                            <div>
                                <label for="add_name_diagnosis" class="block text-[12px] font-medium text-[#1F3632] mb-1">Nama Diagnosis Asli (CMS)</label>
                                <input id="add_name_diagnosis" type="text" name="name_diagnosis" required placeholder="Nama diagnosis..." class="block w-full h-10 rounded-lg border border-[#E6DEC8] bg-[#FAF6EE]/50 px-3 text-[12.5px] text-[#1F3632] focus:border-[#D47A1C] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#D47A1C]" />
                            </div>
                            <div>
                                <label for="add_keterangan_id" class="block text-[12px] font-medium text-[#1F3632] mb-1">Keterangan Klinis (Bahasa Indonesia)</label>
                                <textarea id="add_keterangan_id" name="keterangan_indonesia" rows="4" placeholder="Penjelasan klinis dalam Bahasa Indonesia..." class="block w-full rounded-lg border border-[#E6DEC8] bg-[#FAF6EE]/50 px-3 py-2.5 text-[12.5px] text-[#1F3632] focus:border-[#D47A1C] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#D47A1C]"></textarea>
                            </div>
                            <button type="submit" class="w-full h-10 rounded-lg bg-[#D47A1C] px-4 text-[13px] font-semibold text-white hover:bg-[#B86614] transition-colors">
                                Simpan Diagnosis Baru
                            </button>
                        </form>
                    </div>
                </section>
            @endif

            {{-- ============================================================= --}}
            {{-- TAB 3: Pemeliharaan Data Master Rumah Sakit (Full CRUD)       --}}
            {{-- ============================================================= --}}
            @if ($activeTab === 'hospital')
                <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                    {{-- Tabel Master Rumah Sakit --}}
                    <div class="lg:col-span-8 rounded-xl bg-white border border-[#E6DEC8] shadow-[0_1px_3px_rgba(47,79,74,0.06)] overflow-hidden">
                        <div class="px-5 py-4 border-b border-[#E6DEC8] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <h2 class="text-[15px] font-semibold text-[#1F3632]">
                                Data Master Fasilitas Rumah Sakit
                            </h2>

                            <form method="GET" action="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                                <input type="hidden" name="tab" value="hospital" />
                                <input
                                    type="text"
                                    name="search_hospital"
                                    value="{{ $searchHospital }}"
                                    placeholder="Cari ID, nama RS, atau kota..."
                                    class="w-48 sm:w-56 h-9 rounded-lg border border-[#E6DEC8] bg-[#FAF6EE]/50 px-3 text-[12.5px] text-[#1F3632] focus:border-[#D47A1C] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#D47A1C]"
                                />
                                <button
                                    type="submit"
                                    class="h-9 rounded-lg bg-[#2F4F4A] px-3.5 text-[12px] font-semibold text-white hover:bg-[#1F3632]"
                                >
                                    Cari
                                </button>
                                @if ($searchHospital !== '')
                                    <a
                                        href="{{ route('admin.dashboard', ['tab' => 'hospital']) }}"
                                        class="h-9 inline-flex items-center rounded-lg border border-[#E6DEC8] bg-white px-3 text-[12px] font-medium text-[#2F4F4A] hover:bg-[#FAF6EE]"
                                    >
                                        Reset
                                    </a>
                                @endif
                            </form>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-[#E6DEC8] text-left">
                                <thead class="bg-[#A3C6BE]/25 text-[#1F3632]">
                                    <tr>
                                        <th class="px-4 py-3 text-[12px] font-semibold w-28">Provider ID</th>
                                        <th class="px-4 py-3 text-[12px] font-semibold">Nama Rumah Sakit</th>
                                        <th class="px-4 py-3 text-[12px] font-semibold">Kota</th>
                                        <th class="px-4 py-3 text-[12px] font-semibold">Wilayah Rujukan HRR</th>
                                        <th class="px-4 py-3 text-[12px] font-semibold text-right w-32">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#E6DEC8] bg-white text-[12.5px]">
                                    @forelse ($hospitals as $hosp)
                                        <tr class="hover:bg-[#FAF6EE] transition-colors">
                                            <td class="px-4 py-3 align-top font-mono font-semibold text-[#2F4F4A]">
                                                {{ $hosp->provider_id }}
                                            </td>
                                            <td class="px-4 py-3 align-top font-medium text-[#1F3632]">
                                                {{ $hosp->provider_name }}
                                            </td>
                                            <td class="px-4 py-3 align-top text-[#2F4F4A]">
                                                {{ $hosp->provider_city }}
                                            </td>
                                            <td class="px-4 py-3 align-top text-[#2F4F4A]">
                                                {{ $hosp->hrr_description ?: '—' }}
                                            </td>
                                            <td class="px-4 py-3 align-top text-right whitespace-nowrap space-x-2.5">
                                                <button
                                                    type="button"
                                                    onclick='openEditHospitalModal(@json($hosp))'
                                                    class="text-[12px] font-semibold text-[#D47A1C] hover:underline"
                                                >
                                                    Edit
                                                </button>
                                                <form
                                                    method="POST"
                                                    action="{{ route('admin.hospitals.destroy', $hosp->provider_id) }}"
                                                    onsubmit="return confirm('Hapus rumah sakit {{ addslashes($hosp->provider_name) }}?');"
                                                    class="inline"
                                                >
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-[12px] font-semibold text-red-700 hover:underline">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-4 py-8 text-center text-[13px] text-[#2F4F4A]">
                                                Data rumah sakit tidak ditemukan.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if ($hospitals->hasPages())
                            <div class="px-5 py-3.5 border-t border-[#E6DEC8] bg-[#FAF6EE]">
                                {{ $hospitals->links() }}
                            </div>
                        @endif
                    </div>

                    {{-- Form Tambah Rumah Sakit Baru --}}
                    <div class="lg:col-span-4 rounded-xl bg-white border border-[#E6DEC8] shadow-[0_1px_3px_rgba(47,79,74,0.06)] p-6">
                        <h3 class="text-[15px] font-semibold text-[#1F3632]">Tambah Rumah Sakit Baru</h3>
                        <p class="mt-1 text-[12px] text-[#2F4F4A]">
                            Daftarkan fasilitas rumah sakit baru ke tabel master.
                        </p>

                        <form method="POST" action="{{ route('admin.hospitals.store') }}" class="mt-4 space-y-3.5">
                            @csrf
                            <div>
                                <label for="add_provider_id" class="block text-[12px] font-medium text-[#1F3632] mb-1">Provider ID</label>
                                <input id="add_provider_id" type="text" name="provider_id" required maxlength="20" placeholder="Contoh: 330999" class="block w-full h-10 rounded-lg border border-[#E6DEC8] bg-[#FAF6EE]/50 px-3 text-[12.5px] text-[#1F3632] focus:border-[#D47A1C] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#D47A1C]" />
                            </div>
                            <div>
                                <label for="add_provider_name" class="block text-[12px] font-medium text-[#1F3632] mb-1">Nama Rumah Sakit</label>
                                <input id="add_provider_name" type="text" name="provider_name" required placeholder="Nama fasilitas RS..." class="block w-full h-10 rounded-lg border border-[#E6DEC8] bg-[#FAF6EE]/50 px-3 text-[12.5px] text-[#1F3632] focus:border-[#D47A1C] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#D47A1C]" />
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label for="add_provider_city" class="block text-[12px] font-medium text-[#1F3632] mb-1">Kota</label>
                                    <input id="add_provider_city" type="text" name="provider_city" required placeholder="NEW YORK" class="block w-full h-10 rounded-lg border border-[#E6DEC8] bg-[#FAF6EE]/50 px-3 text-[12.5px] text-[#1F3632] focus:border-[#D47A1C] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#D47A1C]" />
                                </div>
                                <div>
                                    <label for="add_provider_state" class="block text-[12px] font-medium text-[#1F3632] mb-1">Negara Bagian</label>
                                    <input id="add_provider_state" type="text" name="provider_state" value="NY" maxlength="10" class="block w-full h-10 rounded-lg border border-[#E6DEC8] bg-[#FAF6EE]/50 px-3 text-[12.5px] text-[#1F3632] focus:border-[#D47A1C] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#D47A1C]" />
                                </div>
                            </div>
                            <div>
                                <label for="add_hrr_description" class="block text-[12px] font-medium text-[#1F3632] mb-1">Wilayah Rujukan (HRR)</label>
                                <input id="add_hrr_description" type="text" name="hrr_description" placeholder="Contoh: NY - Manhattan" class="block w-full h-10 rounded-lg border border-[#E6DEC8] bg-[#FAF6EE]/50 px-3 text-[12.5px] text-[#1F3632] focus:border-[#D47A1C] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#D47A1C]" />
                            </div>
                            <div>
                                <label for="add_provider_street" class="block text-[12px] font-medium text-[#1F3632] mb-1">Alamat Jalan (Opsional)</label>
                                <input id="add_provider_street" type="text" name="provider_street_address" placeholder="Alamat lengkap..." class="block w-full h-10 rounded-lg border border-[#E6DEC8] bg-[#FAF6EE]/50 px-3 text-[12.5px] text-[#1F3632] focus:border-[#D47A1C] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#D47A1C]" />
                            </div>
                            <button type="submit" class="w-full h-10 rounded-lg bg-[#D47A1C] px-4 text-[13px] font-semibold text-white hover:bg-[#B86614] transition-colors">
                                Simpan Rumah Sakit Baru
                            </button>
                        </form>
                    </div>
                </section>
            @endif

            {{-- ============================================================= --}}
            {{-- TAB 4: Manajemen Akun Pengguna (Full CRUD)                    --}}
            {{-- ============================================================= --}}
            @if ($activeTab === 'users')
                <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                    {{-- Tabel Daftar Pengguna --}}
                    <div class="lg:col-span-7 rounded-xl bg-white border border-[#E6DEC8] shadow-[0_1px_3px_rgba(47,79,74,0.06)] overflow-hidden">
                        <div class="px-5 py-4 border-b border-[#E6DEC8]">
                            <h2 class="text-[15px] font-semibold text-[#1F3632]">
                                Daftar Akun Pengguna Sistem
                            </h2>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-[#E6DEC8] text-left">
                                <thead class="bg-[#A3C6BE]/25 text-[#1F3632]">
                                    <tr>
                                        <th class="px-4 py-3 text-[12px] font-semibold">Nama</th>
                                        <th class="px-4 py-3 text-[12px] font-semibold">Email</th>
                                        <th class="px-4 py-3 text-[12px] font-semibold">Role</th>
                                        <th class="px-4 py-3 text-[12px] font-semibold text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#E6DEC8] bg-white text-[12.5px]">
                                    @foreach ($users as $user)
                                        <tr class="hover:bg-[#FAF6EE] transition-colors">
                                            <td class="px-4 py-3 font-medium text-[#1F3632]">
                                                {{ $user->name }}
                                            </td>
                                            <td class="px-4 py-3 text-[#2F4F4A]">
                                                {{ $user->email }}
                                            </td>
                                            <td class="px-4 py-3">
                                                @if ($user->role === 'admin')
                                                    <span class="inline-flex items-center rounded-md bg-[#2F4F4A] px-2.5 py-0.5 text-[11px] font-semibold text-white">
                                                        Admin
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center rounded-md bg-[#A3C6BE]/35 px-2.5 py-0.5 text-[11px] font-semibold text-[#1F3632]">
                                                        Executive
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-2.5">
                                                <button
                                                    type="button"
                                                    onclick='openEditUserModal(@json($user->id), @json($user->name), @json($user->email), @json($user->role))'
                                                    class="text-[12px] font-semibold text-[#D47A1C] hover:underline"
                                                >
                                                    Edit
                                                </button>

                                                @if (auth()->id() === $user->id)
                                                    <span class="text-[11.5px] text-[#2F4F4A]/70 italic">
                                                        (Akun Aktif)
                                                    </span>
                                                @else
                                                    <form
                                                        method="POST"
                                                        action="{{ route('admin.users.destroy', $user) }}"
                                                        onsubmit="return confirm('Hapus akun {{ addslashes($user->name) }}?');"
                                                        class="inline"
                                                    >
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-[12px] font-semibold text-red-700 hover:underline">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Form Tambah Pengguna Baru --}}
                    <div class="lg:col-span-5 rounded-xl bg-white border border-[#E6DEC8] shadow-[0_1px_3px_rgba(47,79,74,0.06)] p-6">
                        <h3 class="text-[15px] font-semibold text-[#1F3632]">Tambah Pengguna Baru</h3>
                        <p class="mt-1 text-[12px] text-[#2F4F4A]">
                            Buat akun baru untuk Direksi/Eksekutif atau Administrator Sistem.
                        </p>

                        <form method="POST" action="{{ route('admin.users.store') }}" class="mt-4 space-y-4">
                            @csrf
                            <div>
                                <label for="new_user_name" class="block text-[12px] font-medium text-[#1F3632] mb-1">Nama Lengkap</label>
                                <input id="new_user_name" type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Dr. Budi Santoso" class="block w-full h-10 rounded-lg border border-[#E6DEC8] bg-[#FAF6EE]/50 px-3 text-[12.5px] text-[#1F3632] focus:border-[#D47A1C] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#D47A1C]" />
                            </div>
                            <div>
                                <label for="new_user_email" class="block text-[12px] font-medium text-[#1F3632] mb-1">Alamat Email</label>
                                <input id="new_user_email" type="email" name="email" value="{{ old('email') }}" required placeholder="nama@sie-rs.com" class="block w-full h-10 rounded-lg border border-[#E6DEC8] bg-[#FAF6EE]/50 px-3 text-[12.5px] text-[#1F3632] focus:border-[#D47A1C] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#D47A1C]" />
                            </div>
                            <div>
                                <label for="new_user_password" class="block text-[12px] font-medium text-[#1F3632] mb-1">Kata Sandi (min. 8 karakter)</label>
                                <input id="new_user_password" type="password" name="password" required minlength="8" placeholder="••••••••" class="block w-full h-10 rounded-lg border border-[#E6DEC8] bg-[#FAF6EE]/50 px-3 text-[12.5px] text-[#1F3632] focus:border-[#D47A1C] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#D47A1C]" />
                            </div>
                            <div>
                                <label for="new_user_role" class="block text-[12px] font-medium text-[#1F3632] mb-1">Hak Akses (Role)</label>
                                <select id="new_user_role" name="role" required class="block w-full h-10 rounded-lg border border-[#E6DEC8] bg-[#FAF6EE]/50 px-3 text-[12.5px] text-[#1F3632] focus:border-[#D47A1C] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#D47A1C]">
                                    <option value="executive">Executive (Direksi / Pembaca Dashboard)</option>
                                    <option value="admin">Admin (Administrator Sistem)</option>
                                </select>
                            </div>
                            <button type="submit" class="w-full h-10 rounded-lg bg-[#D47A1C] px-4 text-[13px] font-semibold text-white hover:bg-[#B86614] transition-colors">
                                Tambah Pengguna
                            </button>
                        </form>
                    </div>
                </section>
            @endif
        </main>
    </div>

    {{-- Modal Edit Diagnosis --}}
    <div id="editDiagnosisModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#1F3632]/45 px-4">
        <div class="w-full max-w-lg rounded-xl bg-white border border-[#E6DEC8] shadow-lg p-6">
            <div class="flex items-center justify-between pb-3 border-b border-[#E6DEC8]">
                <h3 class="text-[15px] font-semibold text-[#1F3632]">Edit Diagnosis DRG <span id="modalDiagKode" class="font-mono"></span></h3>
                <button type="button" onclick="closeModal('editDiagnosisModal')" class="text-[#2F4F4A] hover:text-[#1F3632]">&#10005;</button>
            </div>
            <form id="editDiagnosisForm" method="POST" action="" class="mt-4 space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="search_diagnosis" value="{{ $searchDiagnosis }}" />
                <div>
                    <label for="modalDiagName" class="block text-[12px] font-medium text-[#1F3632] mb-1">Nama Diagnosis Asli (CMS)</label>
                    <input id="modalDiagName" type="text" name="name_diagnosis" required class="block w-full h-10 rounded-lg border border-[#E6DEC8] bg-[#FAF6EE]/50 px-3 text-[12.5px] text-[#1F3632] focus:border-[#D47A1C] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#D47A1C]" />
                </div>
                <div>
                    <label for="modalDiagDesc" class="block text-[12px] font-medium text-[#1F3632] mb-1">Keterangan Klinis (Bahasa Indonesia)</label>
                    <textarea id="modalDiagDesc" name="keterangan_indonesia" rows="4" class="block w-full rounded-lg border border-[#E6DEC8] bg-[#FAF6EE]/50 px-3 py-2.5 text-[12.5px] text-[#1F3632] focus:border-[#D47A1C] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#D47A1C]"></textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeModal('editDiagnosisModal')" class="h-9 rounded-lg border border-[#E6DEC8] bg-white px-4 text-[12px] font-semibold text-[#2F4F4A]">Batal</button>
                    <button type="submit" class="h-9 rounded-lg bg-[#D47A1C] px-4 text-[12px] font-semibold text-white hover:bg-[#B86614]">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit Rumah Sakit --}}
    <div id="editHospitalModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#1F3632]/45 px-4">
        <div class="w-full max-w-lg rounded-xl bg-white border border-[#E6DEC8] shadow-lg p-6">
            <div class="flex items-center justify-between pb-3 border-b border-[#E6DEC8]">
                <h3 class="text-[15px] font-semibold text-[#1F3632]">Edit Rumah Sakit <span id="modalHospId" class="font-mono"></span></h3>
                <button type="button" onclick="closeModal('editHospitalModal')" class="text-[#2F4F4A] hover:text-[#1F3632]">&#10005;</button>
            </div>
            <form id="editHospitalForm" method="POST" action="" class="mt-4 space-y-3.5">
                @csrf
                @method('PUT')
                <input type="hidden" name="search_hospital" value="{{ $searchHospital }}" />
                <div>
                    <label for="modalHospName" class="block text-[12px] font-medium text-[#1F3632] mb-1">Nama Rumah Sakit</label>
                    <input id="modalHospName" type="text" name="provider_name" required class="block w-full h-10 rounded-lg border border-[#E6DEC8] bg-[#FAF6EE]/50 px-3 text-[12.5px] text-[#1F3632] focus:border-[#D47A1C] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#D47A1C]" />
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="modalHospCity" class="block text-[12px] font-medium text-[#1F3632] mb-1">Kota</label>
                        <input id="modalHospCity" type="text" name="provider_city" required class="block w-full h-10 rounded-lg border border-[#E6DEC8] bg-[#FAF6EE]/50 px-3 text-[12.5px] text-[#1F3632] focus:border-[#D47A1C] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#D47A1C]" />
                    </div>
                    <div>
                        <label for="modalHospState" class="block text-[12px] font-medium text-[#1F3632] mb-1">Negara Bagian</label>
                        <input id="modalHospState" type="text" name="provider_state" class="block w-full h-10 rounded-lg border border-[#E6DEC8] bg-[#FAF6EE]/50 px-3 text-[12.5px] text-[#1F3632] focus:border-[#D47A1C] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#D47A1C]" />
                    </div>
                </div>
                <div>
                    <label for="modalHospHrr" class="block text-[12px] font-medium text-[#1F3632] mb-1">Wilayah Rujukan (HRR)</label>
                    <input id="modalHospHrr" type="text" name="hrr_description" class="block w-full h-10 rounded-lg border border-[#E6DEC8] bg-[#FAF6EE]/50 px-3 text-[12.5px] text-[#1F3632] focus:border-[#D47A1C] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#D47A1C]" />
                </div>
                <div>
                    <label for="modalHospStreet" class="block text-[12px] font-medium text-[#1F3632] mb-1">Alamat Jalan</label>
                    <input id="modalHospStreet" type="text" name="provider_street_address" class="block w-full h-10 rounded-lg border border-[#E6DEC8] bg-[#FAF6EE]/50 px-3 text-[12.5px] text-[#1F3632] focus:border-[#D47A1C] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#D47A1C]" />
                </div>
                <div class="flex justify-end gap-2 pt-1">
                    <button type="button" onclick="closeModal('editHospitalModal')" class="h-9 rounded-lg border border-[#E6DEC8] bg-white px-4 text-[12px] font-semibold text-[#2F4F4A]">Batal</button>
                    <button type="submit" class="h-9 rounded-lg bg-[#D47A1C] px-4 text-[12px] font-semibold text-white hover:bg-[#B86614]">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit Pengguna --}}
    <div id="editUserModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#1F3632]/45 px-4">
        <div class="w-full max-w-md rounded-xl bg-white border border-[#E6DEC8] shadow-lg p-6">
            <div class="flex items-center justify-between pb-3 border-b border-[#E6DEC8]">
                <h3 class="text-[15px] font-semibold text-[#1F3632]">Edit Akun &amp; Role Pengguna</h3>
                <button type="button" onclick="closeModal('editUserModal')" class="text-[#2F4F4A] hover:text-[#1F3632]">&#10005;</button>
            </div>
            <form id="editUserForm" method="POST" action="" class="mt-4 space-y-3.5">
                @csrf
                @method('PUT')
                <div>
                    <label for="modalUserName" class="block text-[12px] font-medium text-[#1F3632] mb-1">Nama Lengkap</label>
                    <input id="modalUserName" type="text" name="name" required class="block w-full h-10 rounded-lg border border-[#E6DEC8] bg-[#FAF6EE]/50 px-3 text-[12.5px] text-[#1F3632] focus:border-[#D47A1C] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#D47A1C]" />
                </div>
                <div>
                    <label for="modalUserEmail" class="block text-[12px] font-medium text-[#1F3632] mb-1">Alamat Email</label>
                    <input id="modalUserEmail" type="email" name="email" required class="block w-full h-10 rounded-lg border border-[#E6DEC8] bg-[#FAF6EE]/50 px-3 text-[12.5px] text-[#1F3632] focus:border-[#D47A1C] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#D47A1C]" />
                </div>
                <div>
                    <label for="modalUserRole" class="block text-[12px] font-medium text-[#1F3632] mb-1">Role</label>
                    <select id="modalUserRole" name="role" required class="block w-full h-10 rounded-lg border border-[#E6DEC8] bg-[#FAF6EE]/50 px-3 text-[12.5px] text-[#1F3632] focus:border-[#D47A1C] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#D47A1C]">
                        <option value="executive">Executive</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div>
                    <label for="modalUserPassword" class="block text-[12px] font-medium text-[#1F3632] mb-1">Kata Sandi Baru (Kosongkan jika tidak diubah)</label>
                    <input id="modalUserPassword" type="password" name="password" minlength="8" placeholder="••••••••" class="block w-full h-10 rounded-lg border border-[#E6DEC8] bg-[#FAF6EE]/50 px-3 text-[12.5px] text-[#1F3632] focus:border-[#D47A1C] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#D47A1C]" />
                </div>
                <div class="flex justify-end gap-2 pt-1">
                    <button type="button" onclick="closeModal('editUserModal')" class="h-9 rounded-lg border border-[#E6DEC8] bg-white px-4 text-[12px] font-semibold text-[#2F4F4A]">Batal</button>
                    <button type="submit" class="h-9 rounded-lg bg-[#D47A1C] px-4 text-[12px] font-semibold text-white hover:bg-[#B86614]">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const baseDiagUrl = @json(url('/admin/diagnosis'));
        const baseHospUrl = @json(url('/admin/hospitals'));
        const baseUserUrl = @json(url('/admin/users'));

        function openModal(id) {
            const el = document.getElementById(id);
            el.classList.remove('hidden');
            el.classList.add('flex');
        }

        function closeModal(id) {
            const el = document.getElementById(id);
            el.classList.add('hidden');
            el.classList.remove('flex');
        }

        function openEditDiagnosisModal(kode, nama, keterangan) {
            document.getElementById('modalDiagKode').textContent = kode;
            document.getElementById('modalDiagName').value = nama || '';
            document.getElementById('modalDiagDesc').value = keterangan || '';
            document.getElementById('editDiagnosisForm').action = `${baseDiagUrl}/${encodeURIComponent(kode)}`;
            openModal('editDiagnosisModal');
        }

        function openEditHospitalModal(hosp) {
            document.getElementById('modalHospId').textContent = hosp.provider_id;
            document.getElementById('modalHospName').value = hosp.provider_name || '';
            document.getElementById('modalHospCity').value = hosp.provider_city || '';
            document.getElementById('modalHospState').value = hosp.provider_state || 'NY';
            document.getElementById('modalHospHrr').value = hosp.hrr_description || '';
            document.getElementById('modalHospStreet').value = hosp.provider_street_address || '';
            document.getElementById('editHospitalForm').action = `${baseHospUrl}/${encodeURIComponent(hosp.provider_id)}`;
            openModal('editHospitalModal');
        }

        function openEditUserModal(id, name, email, role) {
            document.getElementById('modalUserName').value = name || '';
            document.getElementById('modalUserEmail').value = email || '';
            document.getElementById('modalUserRole').value = role || 'executive';
            document.getElementById('modalUserPassword').value = '';
            document.getElementById('editUserForm').action = `${baseUserUrl}/${encodeURIComponent(id)}`;
            openModal('editUserModal');
        }

        ['editDiagnosisModal', 'editHospitalModal', 'editUserModal'].forEach(id => {
            document.getElementById(id).addEventListener('click', (e) => {
                if (e.target.id === id) closeModal(id);
            });
        });
    </script>
</x-guest-layout>
