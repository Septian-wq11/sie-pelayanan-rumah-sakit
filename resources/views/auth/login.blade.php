<x-guest-layout>
    <x-slot name="title">Masuk — Sistem Informasi Eksekutif Rumah Sakit NY</x-slot>

    <div class="min-h-screen flex flex-col lg:flex-row">
        {{-- Panel Kiri (45%): Identitas Sistem & Ringkasan Hak Akses --}}
        <aside class="w-full lg:w-[45%] bg-[#A3C6BE] text-[#1F3632] flex flex-col justify-between px-8 py-10 sm:px-12 lg:px-14 lg:py-14 border-b lg:border-b-0 lg:border-r border-[#2F4F4A]/15">
            <div class="space-y-8">
                <div class="flex items-center justify-between pb-5 border-b border-[#2F4F4A]/15 text-[12px] font-medium text-[#2F4F4A]">
                    <span>SIE Pelayanan Rawat Inap</span>
                    <span>New York State</span>
                </div>

                <div class="space-y-2.5">
                    <h1 class="text-[24px] sm:text-[28px] font-semibold tracking-[-0.01em] leading-snug text-[#1F3632]">
                        Sistem Informasi Eksekutif
                    </h1>
                    <p class="text-[14px] sm:text-[15px] font-medium text-[#2F4F4A] leading-relaxed">
                        Analisis Pelayanan Rawat Inap &amp; Pembiayaan Rumah Sakit Negara Bagian New York
                    </p>
                </div>

                <div class="pt-6 border-t border-[#2F4F4A]/15 space-y-6">
                    <div>
                        <h2 class="text-[12px] font-semibold text-[#2F4F4A]">Cakupan Basis Data</h2>
                        <p class="mt-1.5 text-[12.5px] leading-relaxed text-[#1F3632]/90">
                            Mengolah <strong class="font-semibold">Dataset CMS New York</strong> yang mencakup profil rumah sakit rujukan (<em>Hospital Referral Region</em>), klasifikasi diagnosis DRG, volume pasien keluar, serta perbandingan tagihan dan realisasi pembayaran.
                        </p>
                    </div>

                    <div class="space-y-3">
                        <h2 class="text-[12px] font-semibold text-[#2F4F4A]">Hak Akses Sistem</h2>
                        <div class="rounded-xl bg-[#FAF6EE]/55 border border-[#2F4F4A]/10 p-4 space-y-3">
                            <div>
                                <p class="text-[13px] font-semibold text-[#1F3632]">Eksekutif / Direksi</p>
                                <p class="text-[12px] leading-relaxed text-[#2F4F4A] mt-0.5">
                                    Akses dashboard analitik eksekutif, peta sebaran, drill-down wilayah, dan simulasi pembiayaan What-If.
                                </p>
                            </div>
                            <div class="pt-2.5 border-t border-[#2F4F4A]/10">
                                <p class="text-[13px] font-semibold text-[#1F3632]">Administrator Sistem</p>
                                <p class="text-[12px] leading-relaxed text-[#2F4F4A] mt-0.5">
                                    Pengelolaan impor CSV ETL, kamus klinis DRG Bahasa Indonesia, data master rumah sakit, dan akun pengguna.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-10 pt-5 border-t border-[#2F4F4A]/15 flex items-center justify-between text-[12px] text-[#2F4F4A]">
                <span>Akses Internal Terbatas</span>
                <span>CMS Inpatient Dataset</span>
            </div>
        </aside>

        {{-- Panel Kanan (55%): Form Autentikasi Terpusat --}}
        <main class="w-full lg:w-[55%] bg-[#FAF6EE] flex flex-col justify-center px-6 py-12 sm:px-12 lg:px-20">
            <div class="w-full max-w-[420px] mx-auto space-y-6">
                <div class="rounded-xl bg-white border border-[#E6DEC8] shadow-[0_1px_3px_rgba(47,79,74,0.06)] p-7 sm:p-8">
                    <div class="mb-6">
                        <h2 class="text-[20px] font-semibold tracking-[-0.01em] text-[#1F3632]">
                            Masuk ke Sistem
                        </h2>
                        <p class="mt-1 text-[12.5px] text-[#2F4F4A]">
                            Gunakan email dan kata sandi resmi yang terdaftar.
                        </p>
                    </div>

                    <x-auth-session-status class="mb-4 text-[12.5px] text-[#2F4F4A] bg-[#FAF6EE] border border-[#E6DEC8] rounded-lg px-4 py-3" :status="session('status')" />

                    <form method="POST" action="{{ route('login') }}" class="space-y-4">
                        @csrf

                        <div>
                            <label for="email" class="block text-[12px] font-medium text-[#1F3632] mb-1.5">
                                Alamat Email
                            </label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="nama@sie-rs.com"
                                class="block w-full h-11 rounded-lg border border-[#E6DEC8] bg-[#FAF6EE]/50 px-3.5 text-[13px] text-[#1F3632] placeholder-[#2F4F4A]/45 focus:border-[#D47A1C] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#D47A1C]"
                            />
                            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-[12px] text-red-700" />
                        </div>

                        <div>
                            <label for="password" class="block text-[12px] font-medium text-[#1F3632] mb-1.5">
                                Kata Sandi
                            </label>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="••••••••"
                                class="block w-full h-11 rounded-lg border border-[#E6DEC8] bg-[#FAF6EE]/50 px-3.5 text-[13px] text-[#1F3632] placeholder-[#2F4F4A]/45 focus:border-[#D47A1C] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#D47A1C]"
                            />
                            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-[12px] text-red-700" />
                        </div>

                        <div class="flex items-center justify-between pt-1">
                            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                                <input
                                    id="remember_me"
                                    type="checkbox"
                                    name="remember"
                                    class="h-4 w-4 rounded border-[#E6DEC8] text-[#D47A1C] focus:ring-[#D47A1C]"
                                />
                                <span class="ms-2 text-[12.5px] text-[#2F4F4A]">Ingat Sesi Saya</span>
                            </label>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-[12px] font-medium text-[#2F4F4A] hover:text-[#D47A1C] transition-colors">
                                    Lupa kata sandi?
                                </a>
                            @endif
                        </div>

                        <div class="pt-2">
                            <button
                                type="submit"
                                class="w-full h-11 flex justify-center items-center rounded-lg bg-[#D47A1C] px-4 text-[13px] font-semibold text-white hover:bg-[#B86614] focus:outline-none focus:ring-2 focus:ring-[#D47A1C] focus:ring-offset-2 focus:ring-offset-white transition-colors"
                            >
                                Masuk ke Sistem
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Kotak Informasi Kredensial Uji Coba --}}
                <div class="rounded-xl bg-[#F2ECE1] border border-[#E6DEC8] p-4">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[12px] font-semibold text-[#1F3632]">Kredensial Uji Coba</span>
                        <span class="text-[12px] text-[#2F4F4A]">
                            Sandi: <code class="font-mono font-semibold text-[#1F3632]">password123</code>
                        </span>
                    </div>
                    <div class="space-y-1.5 text-[12px] text-[#1F3632]">
                        <div class="flex items-center justify-between py-1 border-t border-[#E6DEC8]">
                            <span class="text-[#2F4F4A]">Eksekutif / Direksi</span>
                            <code class="font-mono text-[#1F3632]">direktur@sie-rs.com</code>
                        </div>
                        <div class="flex items-center justify-between py-1 border-t border-[#E6DEC8]">
                            <span class="text-[#2F4F4A]">Administrator Sistem</span>
                            <code class="font-mono text-[#1F3632]">admin@sie-rs.com</code>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</x-guest-layout>
