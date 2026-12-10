<x-guest-layout>
    <x-slot name="title">Dashboard Eksekutif — SIE Rumah Sakit NY</x-slot>

    @push('head')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
        <style>
            .leaflet-container {
                background: #F2ECE1;
                font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif;
            }
            .leaflet-tile-pane {
                filter: saturate(0.45) brightness(1.03);
            }
            .sidebar-scroll::-webkit-scrollbar {
                width: 5px;
            }
            .sidebar-scroll::-webkit-scrollbar-track {
                background: rgba(250, 246, 238, 0.08);
            }
            .sidebar-scroll::-webkit-scrollbar-thumb {
                background: rgba(163, 198, 190, 0.45);
                border-radius: 3px;
            }
        </style>
    @endpush

    <div class="min-h-screen bg-[#FAF6EE] text-[#1F3632] flex flex-col lg:flex-row">
        {{-- Sidebar Filter Kiri (#2F4F4A) --}}
        <aside class="w-full lg:w-[280px] lg:min-h-screen lg:shrink-0 bg-[#2F4F4A] text-[#FAF6EE] p-5 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-[#1F3632]/20">
            <div class="space-y-5">
                <div class="flex items-center gap-3 pb-3.5 border-b border-[#A3C6BE]/20">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white/15 text-white" aria-hidden="true">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 21a8 8 0 0 0-16 0" />
                            <circle cx="12" cy="8" r="4" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-[13px] font-semibold text-white">{{ auth()->user()->name }}</p>
                        <p class="text-[12px] font-medium text-[#A3C6BE] capitalize">Role: {{ auth()->user()->role }}</p>
                    </div>
                </div>

                <div class="pb-3.5 border-b border-[#A3C6BE]/20">
                    <h2 class="text-[15px] font-semibold text-white">Filter Data Pelayanan</h2>
                    <p class="mt-0.5 text-[12px] text-[#A3C6BE]">Sesuaikan wilayah &amp; diagnosis</p>
                </div>

                {{-- Filter 1: Kota (Provider City) --}}
                <div>
                    <label for="cityFilter" class="block text-[12px] font-medium text-[#A3C6BE] mb-1.5">
                        1. Kota (Provider City)
                    </label>
                    <select
                        id="cityFilter"
                        class="block w-full h-10 rounded-lg border border-[#A3C6BE]/30 bg-[#1F3632] px-3 text-[12.5px] text-white focus:border-[#D47A1C] focus:outline-none focus:ring-1 focus:ring-[#D47A1C]"
                    >
                        <option value="ALL">Semua Kota di NY</option>
                        @foreach ($cities as $cityName)
                            <option value="{{ $cityName }}">{{ $cityName }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter 2: Diagnosis Penyakit (Name_Diagnosis) --}}
                <div>
                    <label for="diagnosisSearch" class="block text-[12px] font-medium text-[#A3C6BE] mb-1.5">
                        2. Diagnosis Penyakit (DRG)
                    </label>
                    <input
                        id="diagnosisSearch"
                        type="text"
                        placeholder="Cari kode DRG / nama..."
                        class="mb-2.5 block w-full h-10 rounded-lg border border-[#A3C6BE]/30 bg-[#1F3632] px-3 text-[12.5px] text-white placeholder-[#A3C6BE]/60 focus:border-[#D47A1C] focus:outline-none focus:ring-1 focus:ring-[#D47A1C]"
                    />

                    <div id="diagnosisList" class="sidebar-scroll max-h-72 overflow-y-auto space-y-1 pr-1">
                        <label class="diagnosis-item flex items-start gap-2 rounded-lg px-2.5 py-2 cursor-pointer hover:bg-[#1F3632]/70 transition-colors" data-search="semua diagnosis all">
                            <input
                                type="radio"
                                name="diagnosis_filter"
                                value="ALL"
                                checked
                                class="mt-0.5 text-[#D47A1C] bg-[#1F3632] border-[#A3C6BE]/50 focus:ring-[#D47A1C]"
                            />
                            <span class="text-[12px] font-medium text-white">Semua Diagnosis Penyakit</span>
                        </label>

                        @foreach ($diagnoses as $diag)
                            <label
                                class="diagnosis-item flex items-start gap-2 rounded-lg px-2.5 py-2 cursor-pointer hover:bg-[#1F3632]/70 transition-colors"
                                data-search="{{ strtolower($diag->kode_drg . ' ' . $diag->name_diagnosis) }}"
                            >
                                <input
                                    type="radio"
                                    name="diagnosis_filter"
                                    value="{{ $diag->kode_drg }}"
                                    class="mt-0.5 text-[#D47A1C] bg-[#1F3632] border-[#A3C6BE]/50 focus:ring-[#D47A1C]"
                                />
                                <span class="text-[12px] leading-snug text-[#FAF6EE]/90">
                                    <span class="font-semibold text-[#A3C6BE]">{{ $diag->kode_drg }}</span>
                                    — {{ $diag->name_diagnosis }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Tombol Reset Filter --}}
                <div class="pt-1">
                    <button
                        type="button"
                        id="resetFilterBtn"
                        onclick="resetAllFilters()"
                        class="w-full h-10 rounded-lg bg-[#D47A1C] px-4 text-[13px] font-semibold text-white hover:bg-[#B86614] transition-colors"
                    >
                        Reset Filter
                    </button>
                </div>
            </div>

            <div class="mt-8 pt-4 border-t border-[#A3C6BE]/20 text-[12px] text-[#A3C6BE]">
                <p class="font-medium text-white">Cakupan Aktif</p>
                <p id="activeScopeLabel" class="mt-0.5 leading-relaxed">Seluruh Wilayah NY • Semua Diagnosis</p>

                <div class="mt-4 border-t border-[#A3C6BE]/20 pt-3">
                    <div class="flex items-center justify-between gap-2">
                        <p class="font-medium text-white">Pembaruan Data</p>
                        <button
                            id="refreshDashboardBtn"
                            type="button"
                            onclick="fetchDashboardData()"
                            class="inline-flex h-7 items-center gap-1 rounded-md border border-[#A3C6BE]/35 px-2 text-[10px] font-semibold text-white hover:bg-white/10 transition-colors disabled:cursor-wait disabled:opacity-60"
                            aria-label="Refresh data dashboard"
                        >
                            <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7v5h-5M4 17v-5h5m10-1a7 7 0 0 0-12.2-4.7L4 8m16 8-2.8 2.7A7 7 0 0 1 5 13" />
                            </svg>
                            Refresh
                        </button>
                    </div>
                    <p id="dataUpdateStatus" class="mt-1 text-[10px] leading-relaxed text-[#A3C6BE]" role="status" aria-live="polite">Memuat status data...</p>
                </div>
            </div>
        </aside>

        <div class="min-w-0 flex-1 flex flex-col">
            {{-- Header Atas --}}
            <header class="bg-white border-b border-[#E6DEC8]">
                <div class="px-6 py-3.5 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                    <div>
                        <p class="text-[12px] font-medium text-[#2F4F4A]">
                            Sistem Informasi Eksekutif • Dataset CMS New York
                        </p>
                        <h1 class="text-[18px] sm:text-[20px] font-semibold tracking-[-0.01em] text-[#1F3632]">
                            Pelayanan Rawat Inap &amp; Pembiayaan Rumah Sakit (NY)
                        </h1>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        @if (auth()->user()->isAdmin())
                            <a
                                href="{{ route('admin.dashboard') }}"
                                class="inline-flex items-center rounded-lg border border-[#2F4F4A] bg-white px-3.5 py-2 text-[12px] font-semibold text-[#2F4F4A] hover:bg-[#2F4F4A] hover:text-white transition-colors"
                            >
                                Kembali ke Panel Admin
                            </a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="inline-flex items-center rounded-lg bg-red-600 px-4 py-2 text-[12px] font-semibold text-white hover:bg-red-700 transition-colors"
                            >
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Navigasi Tab Utama --}}
                <nav class="px-6 flex flex-wrap items-center gap-x-6 border-t border-[#E6DEC8] bg-white" aria-label="Navigasi Dashboard">
                    <button
                        type="button"
                        id="tabBtn1"
                        onclick="switchTab(1)"
                        class="py-3 text-[13px] font-semibold border-b-2 border-[#D47A1C] text-[#1F3632] transition-colors"
                    >
                        Tab 1: Ringkasan Eksekutif &amp; Sebaran
                    </button>
                    <button
                        type="button"
                        id="tabBtn2"
                        onclick="switchTab(2)"
                        class="py-3 text-[13px] font-medium border-b-2 border-transparent text-[#2F4F4A] hover:text-[#1F3632] transition-colors"
                    >
                        Tab 2: Simulasi What-If &amp; Disparitas Tarif
                    </button>
                    <button
                        type="button"
                        id="tabBtn3"
                        onclick="switchTab(3)"
                        class="py-3 text-[13px] font-medium border-b-2 border-transparent text-[#2F4F4A] hover:text-[#1F3632] transition-colors"
                    >
                        Tab 3: Kamus Klinis Diagnosis (DRG)
                    </button>
                </nav>
            </header>

            {{-- Area Konten Utama --}}
            <main class="flex-1 p-5 sm:p-6 space-y-5 overflow-x-hidden">
                {{-- Petunjuk Tab 1: Ringkasan Eksekutif & Sebaran --}}
                <section id="guidePanel1" class="rounded-xl bg-white border border-[#E6DEC8] shadow-[0_1px_3px_rgba(47,79,74,0.06)] px-5 py-3 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-[12px] text-[#2F4F4A]">
                        <span class="inline-flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full bg-[#A3C6BE]/35 text-[#1F3632] font-semibold inline-flex items-center justify-center text-[11px]">1</span>
                            <span>Agregat Awal NY</span>
                        </span>
                        <span class="text-[#E6DEC8] hidden sm:inline">/</span>
                        <span class="inline-flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full bg-[#A3C6BE]/35 text-[#1F3632] font-semibold inline-flex items-center justify-center text-[11px]">2</span>
                            <span>Klik Peta atau Batang HRR untuk Drill-Down</span>
                        </span>
                        <span class="text-[#E6DEC8] hidden sm:inline">/</span>
                        <span class="inline-flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full bg-[#A3C6BE]/35 text-[#1F3632] font-semibold inline-flex items-center justify-center text-[11px]">3</span>
                            <span>Pilih Diagnosis untuk Keterangan Klinis</span>
                        </span>
                        <span class="text-[#E6DEC8] hidden sm:inline">/</span>
                        <span class="inline-flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full bg-[#D47A1C]/15 text-[#D47A1C] font-semibold inline-flex items-center justify-center text-[11px]">4</span>
                            <span>Reset untuk Kembali</span>
                        </span>
                    </div>
                    <span id="loadingIndicator" class="hidden text-[12px] font-medium text-[#D47A1C]">
                        Memuat data...
                    </span>
                </section>

                {{-- Petunjuk Tab 2: Simulasi What-If & Disparitas Tarif --}}
                <section id="guidePanel2" class="hidden rounded-xl bg-white border border-[#E6DEC8] shadow-[0_1px_3px_rgba(47,79,74,0.06)] px-5 py-3">
                    <p class="text-[12px] font-semibold text-[#1F3632]">Petunjuk Simulasi What-If</p>
                    <p class="mt-1 text-[12px] leading-relaxed text-[#2F4F4A]">
                        Geser persentase kenaikan volume pasien (0–50%) untuk melihat proyeksi pasien dan tagihan. Bandingkan grafik per kota dan korelasi tagihan-pembayaran, lalu gunakan tabel analisis disparitas untuk membandingkan rincian setiap rumah sakit.
                    </p>
                </section>

                {{-- Petunjuk Tab 3: Kamus Klinis Diagnosis --}}
                <section id="guidePanel3" class="hidden rounded-xl bg-white border border-[#E6DEC8] shadow-[0_1px_3px_rgba(47,79,74,0.06)] px-5 py-3">
                    <p class="text-[12px] font-semibold text-[#1F3632]">Petunjuk Kamus Klinis Diagnosis (DRG)</p>
                    <p class="mt-1 text-[12px] leading-relaxed text-[#2F4F4A]">
                        Masukkan kode DRG, nama diagnosis, atau keterangan klinis pada kolom pencarian lalu pilih Cari. Gunakan navigasi halaman di bagian bawah tabel untuk melihat entri lainnya; kamus ini tersedia untuk pencarian dan referensi.
                    </p>
                </section>

                {{-- ========================================================= --}}
                {{-- TAB 1: Ringkasan Eksekutif & Sebaran                      --}}
                {{-- ========================================================= --}}
                <div id="tabPanel1" class="space-y-5">
                    {{-- 1. Baris Atas: 4 Kartu KPI Overview + Penjelasan Terpadu --}}
                    <section class="space-y-3">
                        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 items-stretch">
                            <div class="rounded-xl bg-white border border-[#E6DEC8] shadow-[0_1px_3px_rgba(47,79,74,0.06)] p-5 flex flex-col justify-between">
                                <p class="text-[12px] font-medium text-[#2F4F4A]">Total Tagihan Rumah Sakit</p>
                                <div class="mt-2">
                                    <p id="kpiTagihanShort" class="text-[26px] sm:text-[28px] font-bold tabular-nums tracking-tight text-[#1F3632]">—</p>
                                    <p id="kpiTagihanFull" class="mt-0.5 text-[12px] tabular-nums text-[#2F4F4A]">$0</p>
                                </div>
                            </div>

                            <div class="rounded-xl bg-white border border-[#E6DEC8] shadow-[0_1px_3px_rgba(47,79,74,0.06)] p-5 flex flex-col justify-between">
                                <p class="text-[12px] font-medium text-[#2F4F4A]">Total Volume Pasien</p>
                                <div class="mt-2">
                                    <p id="kpiPasien" class="text-[26px] sm:text-[28px] font-bold tabular-nums tracking-tight text-[#1F3632]">—</p>
                                    <p id="kpiHospitalCount" class="mt-0.5 text-[12px] text-[#2F4F4A]">0 rumah sakit tercakup</p>
                                </div>
                            </div>

                            <div class="rounded-xl bg-white border border-[#E6DEC8] shadow-[0_1px_3px_rgba(47,79,74,0.06)] p-5 flex flex-col justify-between">
                                <p class="text-[12px] font-medium text-[#2F4F4A]">Realisasi Pembayaran Aktual</p>
                                <div class="mt-2">
                                    <p id="kpiPembayaranShort" class="text-[26px] sm:text-[28px] font-bold tabular-nums tracking-tight text-emerald-500">—</p>
                                    <p id="kpiPembayaranFull" class="mt-0.5 text-[12px] tabular-nums text-[#2F4F4A]">$0</p>
                                </div>
                            </div>

                            <div class="rounded-xl bg-white border border-[#E6DEC8] shadow-[0_1px_3px_rgba(47,79,74,0.06)] p-5 flex flex-col justify-between">
                                <p class="text-[12px] font-medium text-[#2F4F4A]">Total Selisih Tagihan</p>
                                <div class="mt-2">
                                    <p id="kpiSelisihShort" class="text-[26px] sm:text-[28px] font-bold tabular-nums tracking-tight text-red-600">—</p>
                                    <p id="kpiSelisihFull" class="mt-0.5 text-[12px] tabular-nums text-[#2F4F4A]">$0</p>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-xl bg-white border border-[#E6DEC8] shadow-[0_1px_3px_rgba(47,79,74,0.06)] px-5 py-3.5 text-[12.5px] leading-relaxed text-[#2F4F4A]">
                            <span class="font-semibold text-[#1F3632]">Tujuan &amp; Maksud Ringkasan Kinerja (KPI):</span>
                            Membandingkan Total Tagihan Rumah Sakit terhadap Realisasi Pembayaran Aktual untuk mengukur Total Selisih Tagihan sebagai indikator kesenjangan pembiayaan layanan rawat inap.
                        </div>
                    </section>

                    {{-- 2. Kotak Keterangan Klinis Diagnosis Bahasa Indonesia --}}
                    <section
                        id="diagnosisClinicalBox"
                        class="hidden rounded-xl bg-[#A3C6BE]/20 border border-[#A3C6BE] p-5"
                    >
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <span id="clinicalDrgBadge" class="inline-block rounded-md bg-[#D47A1C] px-2.5 py-0.5 text-[12px] font-semibold text-white">
                                    DRG 000
                                </span>
                                <h3 id="clinicalDrgTitle" class="text-[15px] font-semibold text-[#1F3632]">
                                    Nama Diagnosis
                                </h3>
                            </div>
                            <button
                                type="button"
                                onclick="clearDiagnosisFilter()"
                                class="self-start sm:self-auto text-[12px] font-medium text-[#2F4F4A] hover:text-[#D47A1C] underline underline-offset-2"
                            >
                                Tampilkan Semua Diagnosis
                            </button>
                        </div>
                        <p id="clinicalDrgDesc" class="mt-2.5 text-[12.5px] leading-relaxed text-[#1F3632]">—</p>
                    </section>

                    {{-- 3. Baris Tengah (2 Kolom Sejajar): Peta Sebaran & Grafik 3-Level Drill-Down --}}
                    <section class="grid grid-cols-1 xl:grid-cols-2 gap-5 items-stretch">
                        {{-- Kiri: Peta Sebaran Pelayanan Rawat Inap per Kota --}}
                        <div class="rounded-xl bg-white border border-[#E6DEC8] shadow-[0_1px_3px_rgba(47,79,74,0.06)] flex flex-col overflow-hidden">
                            <div class="px-5 py-4 border-b border-[#E6DEC8] flex items-center justify-between gap-2">
                                <div>
                                    <h3 class="text-[15px] font-semibold text-[#1F3632]">
                                        Peta Sebaran Pelayanan Rawat Inap per Kota (NY)
                                    </h3>
                                    <p class="text-[12px] text-[#2F4F4A]">Klik peta untuk geser, klik lingkaran untuk filter kota</p>
                                </div>
                            </div>
                            <div class="p-5 flex-1">
                                <div id="nyMap" class="w-full h-72 rounded-lg border border-[#E6DEC8] z-10"></div>
                            </div>
                        </div>

                        {{-- Kanan: Grafik Volume Pasien (Interactive 4-Level Drill-Down) --}}
                        <div class="rounded-xl bg-white border border-[#E6DEC8] shadow-[0_1px_3px_rgba(47,79,74,0.06)] flex flex-col overflow-hidden">
                            <div class="px-5 py-4 border-b border-[#E6DEC8] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                <div>
                                    <h3 id="drilldownTitle" class="text-[15px] font-semibold text-[#1F3632]">
                                        Total Volume Pasien berdasarkan Wilayah Rujukan (HRR)
                                    </h3>
                                    <p id="drillBreadcrumb" class="text-[12px] font-medium text-[#2F4F4A] mt-0.5">
                                        Level 1: Wilayah Rujukan
                                    </p>
                                </div>

                                <div class="flex items-center gap-2 self-start sm:self-auto shrink-0">
                                    <button
                                        type="button"
                                        id="drillUpBtn"
                                        onclick="drillUp()"
                                        class="hidden rounded-lg border border-[#2F4F4A] bg-white px-3 py-1.5 text-[12px] font-semibold text-[#2F4F4A] hover:bg-[#2F4F4A] hover:text-white transition-colors"
                                    >
                                        &uarr; Naik 1 Level
                                    </button>
                                    <button
                                        type="button"
                                        id="drillResetBtn"
                                        onclick="resetDrilldown()"
                                        class="hidden rounded-lg bg-[#D47A1C] px-3 py-1.5 text-[12px] font-semibold text-white hover:bg-[#B86614] transition-colors"
                                    >
                                        &#8634; Reset ke Level 1
                                    </button>
                                </div>
                            </div>
                            <div class="p-5 flex-1">
                                <div class="h-72 overflow-y-auto pr-1">
                                    <div id="drilldownChartWrapper" class="relative w-full" style="height: 288px;">
                                        <canvas id="drilldownBarChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- 4. Baris Bawah: Grafik Perbandingan Tagihan RS vs Pembayaran Aktual per Diagnosis --}}
                    <section class="rounded-xl bg-white border border-[#E6DEC8] shadow-[0_1px_3px_rgba(47,79,74,0.06)] flex flex-col overflow-hidden">
                        <div class="px-5 py-4 border-b border-[#E6DEC8] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                            <div>
                                <h3 class="text-[15px] font-semibold text-[#1F3632]">
                                    Perbandingan Tagihan RS &amp; Pembayaran Aktual per Diagnosis (Top 12)
                                </h3>
                                <p class="text-[12px] text-[#2F4F4A]">Klik batang diagnosis untuk melihat keterangan klinis Bahasa Indonesia</p>
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="relative w-full h-80">
                                <canvas id="diagnosisBarChart"></canvas>
                            </div>
                        </div>
                    </section>
                </div>

                {{-- ========================================================= --}}
                {{-- TAB 2: Simulasi What-If & Analisis Disparitas Tarif       --}}
                {{-- ========================================================= --}}
                <div id="tabPanel2" class="hidden space-y-5">
                    {{-- Bagian Atas: Slider Interaktif Persentase Kenaikan Volume Pasien (%) --}}
                    <section class="rounded-xl bg-white border border-[#E6DEC8] shadow-[0_1px_3px_rgba(47,79,74,0.06)] p-6">
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                            <div class="lg:w-1/2 space-y-3">
                                <div>
                                    <h2 class="text-[15px] font-semibold text-[#1F3632]">
                                        Simulasi Kenaikan Volume Pasien Rawat Inap
                                    </h2>
                                    <p class="text-[12px] text-[#2F4F4A]">Geser persentase untuk memproyeksikan dampak anggaran</p>
                                </div>

                                <div class="flex items-center justify-between text-[12.5px] font-medium text-[#2F4F4A]">
                                    <label for="whatIfSlider">Persentase Kenaikan Volume Pasien (%)</label>
                                    <span id="whatIfPctBadge" class="rounded-md bg-[#D47A1C] px-2.5 py-0.5 text-[13px] font-semibold text-white tabular-nums">
                                        +15%
                                    </span>
                                </div>

                                <input
                                    id="whatIfSlider"
                                    type="range"
                                    min="0"
                                    max="50"
                                    step="5"
                                    value="15"
                                    class="w-full accent-[#D47A1C] cursor-pointer"
                                />

                                <div class="flex justify-between text-[11px] text-[#2F4F4A] tabular-nums">
                                    <span>0%</span>
                                    <span>10%</span>
                                    <span>20%</span>
                                    <span>30%</span>
                                    <span>40%</span>
                                    <span>50%</span>
                                </div>
                            </div>

                            <div class="lg:w-1/2 grid grid-cols-1 sm:grid-cols-3 gap-4 items-stretch">
                                <div class="rounded-xl bg-[#FAF6EE] border border-[#E6DEC8] p-4 flex flex-col justify-between">
                                    <p class="text-[12px] font-medium text-[#2F4F4A]">Proyeksi Pasien</p>
                                    <div class="mt-2">
                                        <p id="whatIfProjectedPasien" class="text-[20px] font-bold tabular-nums text-[#1F3632]">—</p>
                                        <p id="whatIfDeltaPasien" class="mt-0.5 text-[12px] text-[#2F4F4A]">+0 pasien</p>
                                    </div>
                                </div>

                                <div class="rounded-xl bg-[#FAF6EE] border border-[#E6DEC8] p-4 flex flex-col justify-between">
                                    <p class="text-[12px] font-medium text-[#2F4F4A]">Proyeksi Tagihan</p>
                                    <div class="mt-2">
                                        <p id="whatIfProjectedTagihan" class="text-[20px] font-bold tabular-nums text-[#1F3632]">—</p>
                                        <p class="mt-0.5 text-[12px] text-[#2F4F4A]">Estimasi bruto</p>
                                    </div>
                                </div>

                                <div class="rounded-xl bg-[#A3C6BE]/20 border border-[#A3C6BE] p-4 flex flex-col justify-between">
                                    <p class="text-[12px] font-medium text-[#1F3632]">Tambahan Anggaran</p>
                                    <div class="mt-2">
                                        <p id="whatIfDeltaTagihan" class="text-[20px] font-bold tabular-nums text-[#D47A1C]">+$0</p>
                                        <p id="whatIfDeltaTagihanFull" class="mt-0.5 text-[11px] tabular-nums text-[#2F4F4A]">+$0</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Bagian Tengah: 3 Kolom Grafik What-If & Korelasi + Footer Terpadu --}}
                    <section class="rounded-xl bg-white border border-[#E6DEC8] shadow-[0_1px_3px_rgba(47,79,74,0.06)] overflow-hidden">
                        <div class="grid grid-cols-1 xl:grid-cols-3 divide-y xl:divide-y-0 xl:divide-x divide-[#E6DEC8] items-stretch">
                            {{-- Grafik 1: Tagihan Aktual vs Proyeksi What-If per Kota --}}
                            <div class="p-5 flex flex-col">
                                <h3 class="text-[15px] font-semibold text-[#1F3632] mb-3">
                                    Tagihan RS Aktual vs Proyeksi per Kota
                                </h3>
                                <div id="whatIfBillingLegend" class="mb-6 flex min-h-5 flex-wrap items-center justify-center gap-x-4 gap-y-2" role="group" aria-label="Legenda tagihan per kota"></div>
                                <div class="relative w-full h-72 flex-1">
                                    <canvas id="whatIfBillingChart"></canvas>
                                </div>
                            </div>

                            {{-- Grafik 2: Volume Pasien Aktual vs Proyeksi What-If per Kota --}}
                            <div class="p-5 flex flex-col">
                                <h3 class="text-[15px] font-semibold text-[#1F3632] mb-3">
                                    Volume Pasien Aktual vs Proyeksi per Kota
                                </h3>
                                <div id="whatIfVolumeLegend" class="mb-6 flex min-h-5 flex-wrap items-center justify-center gap-x-4 gap-y-2" role="group" aria-label="Legenda volume pasien per kota"></div>
                                <div class="relative w-full h-72 flex-1">
                                    <canvas id="whatIfVolumeChart"></canvas>
                                </div>
                            </div>

                            {{-- Grafik 3: Korelasi Rata-Rata Tagihan vs Pembayaran per Rumah Sakit --}}
                            <div class="p-5 flex flex-col">
                                <h3 class="text-[15px] font-semibold text-[#1F3632] mb-3">
                                    Korelasi Rata-Rata Tagihan vs Pembayaran RS
                                </h3>
                                <div id="whatIfBubbleLegend" class="mb-6 flex min-h-5 flex-wrap items-center justify-center gap-x-4 gap-y-2" role="group" aria-label="Legenda korelasi rumah sakit"></div>
                                <div class="relative w-full h-72 flex-1">
                                    <canvas id="whatIfBubbleChart"></canvas>
                                </div>
                            </div>
                        </div>

                        <div class="bg-[#FAF6EE] border-t border-[#E6DEC8] px-5 py-3.5 text-[12.5px] leading-relaxed text-[#2F4F4A]">
                            <span class="font-semibold text-[#1F3632]">Tujuan &amp; Maksud Visualisasi:</span>
                            Memproyeksikan lonjakan beban anggaran dan kapasitas rawat inap per kota berdasarkan persentase skenario What-If, sekaligus memetakan korelasi antara rata-rata tagihan rumah sakit dan rata-rata pembayaran aktual yang diterima.
                        </div>
                    </section>

                    {{-- Bagian Bawah: Tabel Analisis Disparitas Tarif per Rumah Sakit + Footer Terpadu --}}
                    <section class="rounded-xl bg-white border border-[#E6DEC8] shadow-[0_1px_3px_rgba(47,79,74,0.06)] overflow-hidden">
                        <div class="px-5 py-4 border-b border-[#E6DEC8] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                            <h3 class="text-[15px] font-semibold text-[#1F3632]">
                                Tabel Analisis Disparitas Tarif per Rumah Sakit
                            </h3>
                            <span id="disparityHospitalCount" class="text-[12px] font-medium text-[#2F4F4A]">
                                0 rumah sakit
                            </span>
                        </div>

                        <div class="overflow-x-auto max-h-[420px]">
                            <table class="min-w-full divide-y divide-[#E6DEC8] text-left">
                                <thead class="bg-[#A3C6BE] text-[#1F3632] sticky top-0 z-10">
                                    <tr>
                                        <th scope="col" class="px-4 py-3 text-[12px] font-semibold">Nama Rumah Sakit</th>
                                        <th scope="col" class="px-4 py-3 text-[12px] font-semibold">Kota</th>
                                        <th scope="col" class="px-4 py-3 text-[12px] font-semibold text-right">Total Pasien</th>
                                        <th scope="col" class="px-4 py-3 text-[12px] font-semibold text-right">Total Tagihan RS ($)</th>
                                        <th scope="col" class="px-4 py-3 text-[12px] font-semibold text-right">Pembayaran Aktual ($)</th>
                                        <th scope="col" class="px-4 py-3 text-[12px] font-semibold text-right">Selisih Tagihan ($)</th>
                                        <th scope="col" class="px-4 py-3 text-[12px] font-semibold text-right">Proyeksi What-If ($)</th>
                                    </tr>
                                </thead>
                                <tbody id="disparityTableBody" class="divide-y divide-[#E6DEC8] bg-white text-[12.5px]">
                                    <tr>
                                        <td colspan="7" class="px-4 py-6 text-center text-[#2F4F4A]">Memuat data rumah sakit...</td>
                                    </tr>
                                </tbody>
                                <tfoot id="disparityTableFoot" class="bg-[#FAF6EE] text-[#1F3632] font-semibold text-[12.5px] border-t border-[#E6DEC8] sticky bottom-0">
                                </tfoot>
                            </table>
                        </div>

                        <div class="bg-[#FAF6EE] border-t border-[#E6DEC8] px-5 py-3.5 text-[12.5px] leading-relaxed text-[#2F4F4A]">
                            <span class="font-semibold text-[#1F3632]">Tujuan &amp; Maksud Visualisasi:</span>
                            Menyajikan perbandingan rinci tagihan, realisasi pembayaran, selisih tarif, dan estimasi proyeksi What-If pada masing-masing rumah sakit guna mengidentifikasi fasilitas dengan disparitas pembiayaan tertinggi.
                        </div>
                    </section>
                </div>

                {{-- ========================================================= --}}
                {{-- TAB 3: Kamus Klinis Diagnosis (DRG)                       --}}
                {{-- ========================================================= --}}
                <div id="tabPanel3" class="hidden space-y-5">
                    <section class="rounded-xl bg-white border border-[#E6DEC8] shadow-[0_1px_3px_rgba(47,79,74,0.06)] overflow-hidden">
                        <div class="px-5 py-4 border-b border-[#E6DEC8] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <h2 class="text-[15px] font-semibold text-[#1F3632]">
                                Kamus Klinis Diagnosis Bahasa Indonesia
                            </h2>

                            <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2">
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
                                        href="{{ route('dashboard', ['tab' => 'diagnosis']) }}"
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
                                        <th scope="col" class="px-4 py-3 text-[12px] font-semibold w-24">Kode</th>
                                        <th scope="col" class="px-4 py-3 text-[12px] font-semibold">Nama Diagnosis Asli</th>
                                        <th scope="col" class="px-4 py-3 text-[12px] font-semibold">Keterangan Klinis (ID)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#E6DEC8] bg-white text-[12.5px]">
                                    @forelse ($clinicalDiagnoses as $diag)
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
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="px-4 py-8 text-center text-[13px] text-[#2F4F4A]">
                                                Data diagnosis tidak ditemukan.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if ($clinicalDiagnoses->hasPages())
                            <div class="px-5 py-3.5 border-t border-[#E6DEC8] bg-[#FAF6EE]">
                                {{ $clinicalDiagnoses->links() }}
                            </div>
                        @endif
                    </section>
                </div>
            </main>
        </div>
    </div>

    @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
        <script>
            Chart.defaults.font.family = "'Poppins', ui-sans-serif, system-ui, sans-serif";
            Chart.defaults.color = '#2F4F4A';

            const apiUrl = @json(route('api.dashboard-data'));

            let currentCity = 'ALL';
            let currentHrr = 'ALL';
            let currentProvider = 'ALL';
            let currentDrg = 'ALL';
            let currentWhatIfPct = 15;
            let activeTab = @json($activeTab === 'diagnosis' ? 3 : 1);
            let latestData = null;

            let nyMap = null;
            let cityLayerGroup = null;
            let drilldownChart = null;
            let diagnosisChart = null;
            let whatIfBillingChart = null;
            let whatIfVolumeChart = null;
            let whatIfBubbleChart = null;

            let currentDrillItems = [];
            let currentDrillLevel = 1;
            let currentChartItems = [];

            function formatUsdShort(value) {
                const abs = Math.abs(value);
                if (abs >= 1e9) return '$' + (value / 1e9).toFixed(2) + ' Miliar';
                if (abs >= 1e6) return '$' + (value / 1e6).toFixed(2) + ' Juta';
                if (abs >= 1e3) return '$' + (value / 1e3).toFixed(1) + ' Ribu';
                return '$' + value.toLocaleString('en-US', { maximumFractionDigits: 0 });
            }

            function formatUsdFull(value) {
                return '$' + Math.round(value).toLocaleString('en-US');
            }

            function formatNumber(value) {
                return Math.round(value).toLocaleString('id-ID');
            }

            function switchTab(tabNumber) {
                activeTab = tabNumber;
                const panels = [
                    document.getElementById('tabPanel1'),
                    document.getElementById('tabPanel2'),
                    document.getElementById('tabPanel3'),
                ];
                const buttons = [
                    document.getElementById('tabBtn1'),
                    document.getElementById('tabBtn2'),
                    document.getElementById('tabBtn3'),
                ];
                const guides = [
                    document.getElementById('guidePanel1'),
                    document.getElementById('guidePanel2'),
                    document.getElementById('guidePanel3'),
                ];

                panels.forEach((panel, index) => {
                    panel.classList.toggle('hidden', index + 1 !== tabNumber);
                });
                guides.forEach((guide, index) => {
                    guide.classList.toggle('hidden', index + 1 !== tabNumber);
                });
                buttons.forEach((button, index) => {
                    const isActive = index + 1 === tabNumber;
                    button.classList.toggle('border-[#D47A1C]', isActive);
                    button.classList.toggle('text-[#1F3632]', isActive);
                    button.classList.toggle('font-semibold', isActive);
                    button.classList.toggle('border-transparent', !isActive);
                    button.classList.toggle('text-[#2F4F4A]', !isActive);
                    button.classList.toggle('font-medium', !isActive);
                });

                if (tabNumber === 1) {
                    if (nyMap) setTimeout(() => nyMap.invalidateSize(), 100);
                } else if (tabNumber === 2) {
                    if (latestData) renderTab2(latestData);
                }
            }

            // =====================================================
            // TAB 1: Peta Leaflet + 3-Level Drill-Down + Diagnosis
            // =====================================================
            function initMap() {
                nyMap = L.map('nyMap', {
                    center: [42.85, -75.6],
                    zoom: 6,
                    scrollWheelZoom: true,
                    dragging: true,
                    touchZoom: true
                });

                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors',
                    maxZoom: 14
                }).addTo(nyMap);

                nyMap.on('click', (e) => {
                    nyMap.panTo(e.latlng, { animate: true, duration: 0.45 });
                });

                cityLayerGroup = L.layerGroup().addTo(nyMap);
            }

            function renderMapCities(cities) {
                if (!cityLayerGroup) return;
                cityLayerGroup.clearLayers();
                if (!cities || cities.length === 0) return;

                const maxDischarges = Math.max(...cities.map(c => c.total_discharges), 1);
                let selectedCityObj = null;

                cities.forEach(item => {
                    const ratio = item.total_discharges / maxDischarges;
                    const radius = Math.max(5, Math.min(24, 5 + Math.sqrt(ratio) * 19));
                    const isSelected = item.is_selected;
                    if (isSelected) selectedCityObj = item;

                    const circle = L.circleMarker([item.lat, item.lng], {
                        radius: radius,
                        color: isSelected ? '#D47A1C' : '#2F4F4A',
                        weight: isSelected ? 2.5 : 1.5,
                        fillColor: isSelected ? '#D47A1C' : '#A3C6BE',
                        fillOpacity: isSelected ? 0.85 : 0.72
                    });

                    circle.bindTooltip(
                        `<div style="font-family: 'Poppins', sans-serif; font-size: 12px;">
                            <strong>${item.city}, NY</strong><br/>
                            Pasien: <strong>${formatNumber(item.total_discharges)}</strong><br/>
                            Tagihan: <strong>${formatUsdShort(item.total_tagihan_rs)}</strong><br/>
                            Rumah Sakit: ${item.hospital_count}
                        </div>`,
                        { direction: 'top', opacity: 0.96 }
                    );

                    circle.on('click', (e) => {
                        L.DomEvent.stopPropagation(e);
                        currentCity = (currentCity === item.city) ? 'ALL' : item.city;
                        currentProvider = 'ALL';
                        document.getElementById('cityFilter').value = currentCity;
                        fetchDashboardData();
                    });

                    circle.addTo(cityLayerGroup);
                });

                if (selectedCityObj) {
                    nyMap.flyTo([selectedCityObj.lat, selectedCityObj.lng], 10, { duration: 0.6 });
                } else if (currentHrr !== 'ALL' && cities.length > 0) {
                    const bounds = L.latLngBounds(cities.map(c => [c.lat, c.lng]));
                    nyMap.flyToBounds(bounds, { padding: [40, 40], maxZoom: 10, duration: 0.6 });
                } else {
                    nyMap.flyTo([42.85, -75.6], 6, { duration: 0.6 });
                }
            }

            function renderDrilldownChart(drilldown) {
                currentDrillLevel = drilldown.level;
                currentDrillItems = drilldown.items || [];

                document.getElementById('drilldownTitle').textContent = drilldown.title;

                const parts = ['Level ' + currentDrillLevel + ': Wilayah Rujukan'];
                if (currentHrr !== 'ALL') parts.push(currentHrr);
                if (currentCity !== 'ALL') parts.push(currentCity);
                if (currentProvider !== 'ALL') parts.push(drilldown.provider_name || currentProvider);
                document.getElementById('drillBreadcrumb').textContent = parts.join(' > ');

                const drillUpBtn = document.getElementById('drillUpBtn');
                const drillResetBtn = document.getElementById('drillResetBtn');
                if (currentDrillLevel > 1) {
                    drillUpBtn.classList.remove('hidden');
                    drillResetBtn.classList.remove('hidden');
                } else {
                    drillUpBtn.classList.add('hidden');
                    drillResetBtn.classList.add('hidden');
                }

                const wrapper = document.getElementById('drilldownChartWrapper');
                const computedHeight = Math.max(288, currentDrillItems.length * 28);
                wrapper.style.height = `${computedHeight}px`;

                const ctx = document.getElementById('drilldownBarChart').getContext('2d');
                const maxLen = currentDrillLevel === 4 ? 34 : 26;
                const labels = currentDrillItems.map(i =>
                    i.label.length > maxLen ? i.label.slice(0, maxLen) + '...' : i.label
                );
                const dataValues = currentDrillItems.map(i => i.total_pasien);
                const barColors = currentDrillItems.map(i => {
                    if (currentDrillLevel === 4 && currentDrg !== 'ALL') {
                        return i.key === currentDrg ? '#D47A1C' : '#A3C6BE';
                    }
                    return currentDrillLevel >= 3 ? '#D47A1C' : '#2F4F4A';
                });

                if (drilldownChart) drilldownChart.destroy();

                drilldownChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Total Volume Pasien',
                            data: dataValues,
                            backgroundColor: barColors,
                            borderRadius: 4,
                            barThickness: 18
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        onClick: (event, elements) => {
                            if (elements.length === 0) return;
                            const item = currentDrillItems[elements[0].index];
                            if (!item) return;

                            if (currentDrillLevel === 1) {
                                currentHrr = item.key;
                                currentCity = 'ALL';
                                currentProvider = 'ALL';
                                document.getElementById('cityFilter').value = 'ALL';
                                fetchDashboardData();
                            } else if (currentDrillLevel === 2) {
                                currentCity = item.key;
                                currentProvider = 'ALL';
                                document.getElementById('cityFilter').value = currentCity;
                                fetchDashboardData();
                            } else if (currentDrillLevel === 3) {
                                currentProvider = item.key;
                                fetchDashboardData();
                            } else if (currentDrillLevel === 4) {
                                const nextDrg = (currentDrg === item.key) ? 'ALL' : item.key;
                                setDiagnosisFilter(nextDrg);
                            }
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    title: (ctxItems) => {
                                        const item = currentDrillItems[ctxItems[0].dataIndex];
                                        return item ? item.label : '';
                                    },
                                    label: (ctxItem) => {
                                        const item = currentDrillItems[ctxItem.dataIndex];
                                        const hint = currentDrillLevel < 4
                                            ? ' (Klik untuk drill-down)'
                                            : ' (Klik untuk filter diagnosis)';
                                        const lines = [
                                            `Volume Pasien: ${formatNumber(item.total_pasien)}${hint}`,
                                            `Total Tagihan: ${formatUsdFull(item.total_tagihan)}`
                                        ];
                                        if (currentDrillLevel === 4 && item.keterangan_indonesia) {
                                            lines.push(`Klinis (ID): ${item.keterangan_indonesia}`);
                                        }
                                        return lines;
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                ticks: {
                                    color: '#2F4F4A',
                                    font: { size: 11 },
                                    maxTicksLimit: 6,
                                    callback: (val) => formatNumber(val)
                                },
                                grid: { color: '#E6DEC8' }
                            },
                            y: {
                                ticks: {
                                    color: '#1F3632',
                                    font: { size: 11, weight: '500' }
                                },
                                grid: { display: false }
                            }
                        }
                    }
                });
            }

            function drillUp() {
                if (currentDrillLevel === 4) {
                    currentProvider = 'ALL';
                    fetchDashboardData();
                } else if (currentDrillLevel === 3) {
                    currentProvider = 'ALL';
                    currentCity = 'ALL';
                    document.getElementById('cityFilter').value = 'ALL';
                    fetchDashboardData();
                } else if (currentDrillLevel === 2) {
                    currentProvider = 'ALL';
                    currentCity = 'ALL';
                    currentHrr = 'ALL';
                    document.getElementById('cityFilter').value = 'ALL';
                    fetchDashboardData();
                }
            }

            function resetDrilldown() {
                currentProvider = 'ALL';
                currentCity = 'ALL';
                currentHrr = 'ALL';
                document.getElementById('cityFilter').value = 'ALL';
                fetchDashboardData();
            }

            function renderDiagnosisChart(items) {
                currentChartItems = items || [];
                const ctx = document.getElementById('diagnosisBarChart').getContext('2d');

                const labels = currentChartItems.map(i => {
                    const shortName = i.name_diagnosis.length > 30
                        ? i.name_diagnosis.slice(0, 30) + '...'
                        : i.name_diagnosis;
                    return `${i.kode_drg} • ${shortName}`;
                });

                const tagihanData = currentChartItems.map(i => i.total_tagihan_rs);
                const pembayaranData = currentChartItems.map(i => i.total_pembayaran_aktual);

                const tagihanColors = currentChartItems.map(i => i.is_selected ? '#1F3632' : '#2F4F4A');
                const pembayaranColors = currentChartItems.map(i => i.is_selected ? '#D47A1C' : '#A3C6BE');

                if (diagnosisChart) diagnosisChart.destroy();

                diagnosisChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [
                            {
                                label: 'Total Tagihan RS',
                                data: tagihanData,
                                backgroundColor: tagihanColors,
                                borderRadius: 3
                            },
                            {
                                label: 'Pembayaran Aktual',
                                data: pembayaranData,
                                backgroundColor: pembayaranColors,
                                borderRadius: 3
                            }
                        ]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        onClick: (event, elements) => {
                            if (elements.length > 0) {
                                const clickedItem = currentChartItems[elements[0].index];
                                if (clickedItem) setDiagnosisFilter(clickedItem.kode_drg);
                            }
                        },
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    color: '#1F3632',
                                    font: { size: 12, weight: '500' }
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    title: (ctxItems) => {
                                        const item = currentChartItems[ctxItems[0].dataIndex];
                                        return item ? `DRG ${item.kode_drg}: ${item.name_diagnosis}` : '';
                                    },
                                    label: (ctxItem) => `${ctxItem.dataset.label}: ${formatUsdFull(ctxItem.raw)}`
                                }
                            }
                        },
                        scales: {
                            x: {
                                ticks: {
                                    color: '#2F4F4A',
                                    font: { size: 11 },
                                    maxTicksLimit: 7,
                                    callback: (value) => formatUsdShort(value)
                                },
                                grid: { color: '#E6DEC8' }
                            },
                            y: {
                                ticks: {
                                    color: '#1F3632',
                                    font: { size: 11, weight: '500' }
                                },
                                grid: { display: false }
                            }
                        }
                    }
                });
            }

            // =====================================================
            // TAB 2: Simulasi What-If & Analisis Disparitas Tarif
            // =====================================================
            function renderWhatIfLegend(chart, containerId) {
                const container = document.getElementById(containerId);
                container.replaceChildren();

                chart.data.datasets.forEach((dataset, index) => {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'inline-flex items-center gap-2 text-[11px] font-medium text-[#1F3632] transition-opacity hover:opacity-80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#D47A1C]';
                    button.setAttribute('aria-pressed', 'true');

                    const swatch = document.createElement('span');
                    swatch.className = 'h-3 w-10 rounded-[1px] border';
                    swatch.style.backgroundColor = dataset.backgroundColor;
                    swatch.style.borderColor = dataset.borderColor || dataset.backgroundColor;
                    swatch.setAttribute('aria-hidden', 'true');

                    const label = document.createElement('span');
                    label.textContent = dataset.label || '';

                    button.append(swatch, label);
                    button.addEventListener('click', () => {
                        const isVisible = chart.isDatasetVisible(index);
                        chart.setDatasetVisibility(index, !isVisible);
                        chart.update();
                        button.setAttribute('aria-pressed', String(!isVisible));
                        button.classList.toggle('opacity-40', isVisible);
                    });

                    container.append(button);
                });
            }

            function renderTab2(data) {
                const factor = 1 + (currentWhatIfPct / 100);
                const kpi = data.kpi;

                document.getElementById('whatIfPctBadge').textContent = `+${currentWhatIfPct}%`;

                const projPasien = Math.round(kpi.total_discharges * factor);
                const deltaPasien = projPasien - kpi.total_discharges;
                const projTagihan = kpi.total_tagihan_rs * factor;
                const deltaTagihan = projTagihan - kpi.total_tagihan_rs;

                document.getElementById('whatIfProjectedPasien').textContent = formatNumber(projPasien);
                document.getElementById('whatIfDeltaPasien').textContent = `+${formatNumber(deltaPasien)} pasien`;
                document.getElementById('whatIfProjectedTagihan').textContent = formatUsdShort(projTagihan);
                document.getElementById('whatIfDeltaTagihan').textContent = '+' + formatUsdShort(deltaTagihan);
                document.getElementById('whatIfDeltaTagihanFull').textContent = '+' + formatUsdFull(deltaTagihan);

                const cities = data.what_if?.cities || [];
                const cityLabels = cities.map(c => c.city);

                const ctxBilling = document.getElementById('whatIfBillingChart').getContext('2d');
                if (whatIfBillingChart) whatIfBillingChart.destroy();
                whatIfBillingChart = new Chart(ctxBilling, {
                    type: 'bar',
                    data: {
                        labels: cityLabels,
                        datasets: [
                            {
                                label: 'Aktual',
                                data: cities.map(c => c.total_tagihan_rs),
                                backgroundColor: '#2F4F4A',
                                borderRadius: 3
                            },
                            {
                                label: `Proyeksi (+${currentWhatIfPct}%)`,
                                data: cities.map(c => c.total_tagihan_rs * factor),
                                backgroundColor: '#D47A1C',
                                borderRadius: 3
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: { callbacks: { label: (ctx) => `${ctx.dataset.label}: ${formatUsdFull(ctx.raw)}` } }
                        },
                        scales: {
                            x: { ticks: { color: '#1F3632', font: { size: 10 }, maxRotation: 35 }, grid: { display: false } },
                            y: { ticks: { color: '#2F4F4A', font: { size: 10 }, maxTicksLimit: 6, callback: (v) => formatUsdShort(v) }, grid: { color: '#E6DEC8' } }
                        }
                    }
                });
                renderWhatIfLegend(whatIfBillingChart, 'whatIfBillingLegend');

                const ctxVolume = document.getElementById('whatIfVolumeChart').getContext('2d');
                if (whatIfVolumeChart) whatIfVolumeChart.destroy();
                whatIfVolumeChart = new Chart(ctxVolume, {
                    type: 'bar',
                    data: {
                        labels: cityLabels,
                        datasets: [
                            {
                                label: 'Aktual',
                                data: cities.map(c => c.total_discharges),
                                backgroundColor: '#2F4F4A',
                                borderRadius: 3
                            },
                            {
                                label: `Proyeksi (+${currentWhatIfPct}%)`,
                                data: cities.map(c => Math.round(c.total_discharges * factor)),
                                backgroundColor: '#D47A1C',
                                borderRadius: 3
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: { callbacks: { label: (ctx) => `${ctx.dataset.label}: ${formatNumber(ctx.raw)} pasien` } }
                        },
                        scales: {
                            x: { ticks: { color: '#1F3632', font: { size: 10 }, maxRotation: 35 }, grid: { display: false } },
                            y: { ticks: { color: '#2F4F4A', font: { size: 10 }, maxTicksLimit: 6, callback: (v) => formatNumber(v) }, grid: { color: '#E6DEC8' } }
                        }
                    }
                });
                renderWhatIfLegend(whatIfVolumeChart, 'whatIfVolumeLegend');

                const hospitals = data.what_if?.hospitals || [];
                const maxHospDischarges = Math.max(...hospitals.map(h => h.total_discharges), 1);

                const bubblePoints = hospitals.map(h => ({
                    x: h.avg_covered_charges,
                    y: h.avg_total_payments,
                    r: Math.max(4, Math.min(18, 4 + Math.sqrt(h.total_discharges / maxHospDischarges) * 14)),
                    hospitalName: h.provider_name,
                    city: h.provider_city,
                    discharges: h.total_discharges
                }));

                const ctxBubble = document.getElementById('whatIfBubbleChart').getContext('2d');
                if (whatIfBubbleChart) whatIfBubbleChart.destroy();
                whatIfBubbleChart = new Chart(ctxBubble, {
                    type: 'bubble',
                    data: {
                        datasets: [{
                            label: 'Rumah Sakit (Radius = Volume Pasien)',
                            data: bubblePoints,
                            backgroundColor: 'rgba(212, 122, 28, 0.55)',
                            borderColor: '#2F4F4A',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    title: (items) => {
                                        const raw = items[0]?.raw;
                                        return raw ? `${raw.hospitalName} (${raw.city})` : '';
                                    },
                                    label: (ctx) => {
                                        const raw = ctx.raw;
                                        return [
                                            `Rata-rata Tagihan: ${formatUsdFull(raw.x)}`,
                                            `Rata-rata Pembayaran: ${formatUsdFull(raw.y)}`,
                                            `Volume Pasien: ${formatNumber(raw.discharges)}`
                                        ];
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                ticks: { color: '#2F4F4A', font: { size: 10 }, maxTicksLimit: 5, callback: (v) => formatUsdShort(v) },
                                grid: { color: '#E6DEC8' }
                            },
                            y: {
                                ticks: { color: '#2F4F4A', font: { size: 10 }, maxTicksLimit: 5, callback: (v) => formatUsdShort(v) },
                                grid: { color: '#E6DEC8' }
                            }
                        }
                    }
                });
                renderWhatIfLegend(whatIfBubbleChart, 'whatIfBubbleLegend');

                document.getElementById('disparityHospitalCount').textContent = `${formatNumber(hospitals.length)} rumah sakit`;
                const tbody = document.getElementById('disparityTableBody');
                const tfoot = document.getElementById('disparityTableFoot');

                if (hospitals.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="7" class="px-4 py-6 text-center text-[#2F4F4A]">Tidak ada data rumah sakit untuk filter ini.</td></tr>';
                    tfoot.innerHTML = '';
                    return;
                }

                let sumPasien = 0;
                let sumTagihan = 0;
                let sumPembayaran = 0;
                let sumSelisih = 0;
                let sumProyeksi = 0;

                const rowsHtml = hospitals.map(h => {
                    const proyeksiTagihan = h.total_tagihan_rs * factor;
                    sumPasien += h.total_discharges;
                    sumTagihan += h.total_tagihan_rs;
                    sumPembayaran += h.total_pembayaran_aktual;
                    sumSelisih += h.selisih_tagihan;
                    sumProyeksi += proyeksiTagihan;

                    return `
                        <tr class="hover:bg-[#FAF6EE] transition-colors">
                            <td class="px-4 py-3 font-medium text-[#1F3632]">${h.provider_name}</td>
                            <td class="px-4 py-3 text-[#2F4F4A]">${h.provider_city}</td>
                            <td class="px-4 py-3 text-right tabular-nums">${formatNumber(h.total_discharges)}</td>
                            <td class="px-4 py-3 text-right tabular-nums">${formatUsdFull(h.total_tagihan_rs)}</td>
                            <td class="px-4 py-3 text-right tabular-nums">${formatUsdFull(h.total_pembayaran_aktual)}</td>
                            <td class="px-4 py-3 text-right tabular-nums text-[#2F4F4A]">${formatUsdFull(h.selisih_tagihan)}</td>
                            <td class="px-4 py-3 text-right tabular-nums font-semibold text-[#D47A1C]">${formatUsdFull(proyeksiTagihan)}</td>
                        </tr>
                    `;
                }).join('');

                tbody.innerHTML = rowsHtml;
                tfoot.innerHTML = `
                    <tr>
                        <td colspan="2" class="px-4 py-3">Total Keseluruhan</td>
                        <td class="px-4 py-3 text-right tabular-nums">${formatNumber(sumPasien)}</td>
                        <td class="px-4 py-3 text-right tabular-nums">${formatUsdFull(sumTagihan)}</td>
                        <td class="px-4 py-3 text-right tabular-nums">${formatUsdFull(sumPembayaran)}</td>
                        <td class="px-4 py-3 text-right tabular-nums">${formatUsdFull(sumSelisih)}</td>
                        <td class="px-4 py-3 text-right tabular-nums text-[#D47A1C]">${formatUsdFull(sumProyeksi)}</td>
                    </tr>
                `;
            }

            // =====================================================
            // Sinkronisasi Umum KPI, Scope Label & Fetch API
            // =====================================================
            function updateKpisAndClinicalBox(data) {
                const kpi = data.kpi;
                document.getElementById('kpiTagihanShort').textContent = formatUsdShort(kpi.total_tagihan_rs);
                document.getElementById('kpiTagihanFull').textContent = formatUsdFull(kpi.total_tagihan_rs);

                document.getElementById('kpiPasien').textContent = formatNumber(kpi.total_discharges);
                document.getElementById('kpiHospitalCount').textContent = `${formatNumber(kpi.hospital_count)} rumah sakit tercakup`;

                document.getElementById('kpiPembayaranShort').textContent = formatUsdShort(kpi.total_pembayaran_aktual);
                document.getElementById('kpiPembayaranFull').textContent = formatUsdFull(kpi.total_pembayaran_aktual);

                document.getElementById('kpiSelisihShort').textContent = formatUsdShort(kpi.selisih_tagihan);
                document.getElementById('kpiSelisihFull').textContent = formatUsdFull(kpi.selisih_tagihan);

                const clinicalBox = document.getElementById('diagnosisClinicalBox');
                if (data.selected_diagnosis) {
                    document.getElementById('clinicalDrgBadge').textContent = `Kode DRG ${data.selected_diagnosis.kode_drg}`;
                    document.getElementById('clinicalDrgTitle').textContent = data.selected_diagnosis.name_diagnosis;
                    document.getElementById('clinicalDrgDesc').textContent =
                        data.selected_diagnosis.keterangan_indonesia || 'Keterangan klinis Bahasa Indonesia belum tersedia untuk kode DRG ini.';
                    clinicalBox.classList.remove('hidden');
                } else {
                    clinicalBox.classList.add('hidden');
                }

                const hrrLabel = currentHrr === 'ALL' ? null : currentHrr;
                const cityLabel = currentCity === 'ALL' ? 'Seluruh Kota NY' : `Kota ${currentCity}`;
                const drgLabel = currentDrg === 'ALL' ? 'Semua Diagnosis' : `DRG ${currentDrg}`;
                const regionText = hrrLabel ? `${hrrLabel} (${cityLabel})` : cityLabel;
                document.getElementById('activeScopeLabel').textContent = `${regionText} • ${drgLabel}`;
            }

            function updateDataRefreshStatus(updatedAt) {
                const status = document.getElementById('dataUpdateStatus');
                if (!updatedAt) {
                    status.textContent = 'Belum ada data yang diperbarui.';
                    return;
                }

                const formattedDate = new Intl.DateTimeFormat('id-ID', {
                    dateStyle: 'medium',
                    timeStyle: 'short',
                }).format(new Date(updatedAt));
                status.textContent = `Terakhir diperbarui: ${formattedDate}`;
            }

            async function fetchDashboardData() {
                const loader = document.getElementById('loadingIndicator');
                const refreshButton = document.getElementById('refreshDashboardBtn');
                loader.classList.remove('hidden');
                refreshButton.disabled = true;

                const params = new URLSearchParams();
                if (currentHrr && currentHrr !== 'ALL') params.set('hrr', currentHrr);
                if (currentCity && currentCity !== 'ALL') params.set('city', currentCity);
                if (currentProvider && currentProvider !== 'ALL') params.set('provider_id', currentProvider);
                if (currentDrg && currentDrg !== 'ALL') params.set('kode_drg', currentDrg);

                try {
                    const response = await fetch(`${apiUrl}?${params.toString()}`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (!response.ok) throw new Error('Gagal memuat data dashboard');
                    const data = await response.json();
                    latestData = data;

                    updateDataRefreshStatus(data.data_updated_at);
                    updateKpisAndClinicalBox(data);
                    renderMapCities(data.map_cities);
                    renderDrilldownChart(data.drilldown);
                    renderDiagnosisChart(data.diagnosis_chart);

                    if (activeTab === 2) {
                        renderTab2(data);
                    }
                } catch (err) {
                    console.error(err);
                    document.getElementById('dataUpdateStatus').textContent = 'Gagal memuat data. Silakan coba refresh kembali.';
                } finally {
                    loader.classList.add('hidden');
                    refreshButton.disabled = false;
                }
            }

            function setDiagnosisFilter(kodeDrg) {
                currentDrg = kodeDrg || 'ALL';
                const radio = document.querySelector(`input[name="diagnosis_filter"][value="${currentDrg}"]`);
                if (radio) radio.checked = true;
                fetchDashboardData();
            }

            function clearDiagnosisFilter() {
                setDiagnosisFilter('ALL');
            }

            function resetAllFilters() {
                currentCity = 'ALL';
                currentHrr = 'ALL';
                currentProvider = 'ALL';
                currentDrg = 'ALL';
                document.getElementById('cityFilter').value = 'ALL';
                document.getElementById('diagnosisSearch').value = '';
                document.querySelectorAll('.diagnosis-item').forEach(el => el.classList.remove('hidden'));
                const allRadio = document.querySelector('input[name="diagnosis_filter"][value="ALL"]');
                if (allRadio) allRadio.checked = true;
                fetchDashboardData();
            }

            document.addEventListener('DOMContentLoaded', () => {
                initMap();
                if (activeTab !== 1) switchTab(activeTab);
                setTimeout(() => nyMap.invalidateSize(), 100);
                fetchDashboardData();

                document.getElementById('cityFilter').addEventListener('change', (e) => {
                    currentCity = e.target.value;
                    currentProvider = 'ALL';
                    fetchDashboardData();
                });

                document.querySelectorAll('input[name="diagnosis_filter"]').forEach(radio => {
                    radio.addEventListener('change', (e) => {
                        currentDrg = e.target.value;
                        fetchDashboardData();
                    });
                });

                document.getElementById('diagnosisSearch').addEventListener('input', (e) => {
                    const term = e.target.value.trim().toLowerCase();
                    document.querySelectorAll('.diagnosis-item').forEach(item => {
                        const haystack = item.getAttribute('data-search') || '';
                        if (haystack.includes('semua diagnosis all') || term === '' || haystack.includes(term)) {
                            item.classList.remove('hidden');
                        } else {
                            item.classList.add('hidden');
                        }
                    });
                });

                document.getElementById('whatIfSlider').addEventListener('input', (e) => {
                    currentWhatIfPct = parseInt(e.target.value, 10) || 0;
                    if (latestData) renderTab2(latestData);
                });
            });
        </script>
    @endpush
</x-guest-layout>
