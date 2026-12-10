<x-guest-layout>
    <x-slot name="title">Masuk — Sistem Informasi Eksekutif Rumah Sakit NY</x-slot>

    <div class="flex min-h-screen items-center justify-center bg-[#F5F2E9] p-4 sm:p-8">
        <main class="grid w-full max-w-[1084px] overflow-hidden rounded-[18px] border border-[#E6E2D9] bg-white shadow-[0_24px_70px_rgba(27,57,51,0.12)] lg:min-h-[588px] lg:grid-cols-2">
            <aside class="relative isolate flex min-h-[520px] flex-col overflow-hidden bg-gradient-to-br from-[#28675F] via-[#357A70] to-[#184C47] px-7 py-7 text-white sm:px-8 lg:min-h-[588px]">
                <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
                    <div class="absolute -left-20 top-28 h-72 w-72 rounded-full bg-[#A3C6BE]/10 blur-3xl"></div>
                    <div class="absolute -right-20 bottom-10 h-80 w-80 rounded-full bg-[#8CC9B5]/10 blur-3xl"></div>
                    <svg class="absolute inset-0 h-full w-full opacity-[0.16]" viewBox="0 0 640 720" preserveAspectRatio="xMidYMid slice">
                        <defs>
                            <pattern id="login-grid" width="36" height="36" patternUnits="userSpaceOnUse">
                                <path d="M36 0H0V36" fill="none" stroke="#D8EEE8" stroke-width="0.7" />
                            </pattern>
                        </defs>
                        <rect width="640" height="720" fill="url(#login-grid)" />
                        <path d="M0 536C93 460 142 626 242 548s143-88 227-28 109 52 171 8" fill="none" stroke="#B6DED1" stroke-width="1.2" />
                        <path d="M0 566c89-60 153 85 247 8s147-84 225-27 117 45 168 5" fill="none" stroke="#B6DED1" stroke-width="0.8" />
                    </svg>
                </div>

                <div class="relative z-10 flex items-center gap-2.5 text-[12px] font-semibold tracking-[0.01em] text-white/90">
                    <svg class="h-6 w-6 text-[#B6DED1]" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M3 19h18M5 19V9l4 2V6l5 3V4l5 3v12" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M15.5 12h3M17 10.5v3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                    </svg>
                    <span>Sistem Informasi Eksekutif (SIE)</span>
                </div>

                <div class="relative z-10 mt-9">
                    <h1 class="max-w-[440px] text-[27px] font-semibold leading-[1.2] tracking-[-0.025em] text-white sm:text-[29px]">
                        Analisis Pelayanan Rawat Inap<br class="hidden sm:block">
                        &amp; Pembiayaan Rumah Sakit
                    </h1>
                    <p class="mt-2 text-[13px] font-medium tracking-[0.01em] text-white/75 sm:text-[14px]">
                        Negara Bagian New York (CMS Inpatient Data)
                    </p>
                </div>

                <div class="relative z-10 my-2 flex min-h-[250px] flex-1 items-center justify-center sm:min-h-[280px]">
                    <svg class="h-full max-h-[330px] w-full max-w-[540px]" viewBox="0 0 620 380" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi rumah sakit dan analisis pelayanan kesehatan New York">
                        <defs>
                            <linearGradient id="hospital-front" x1="120" y1="180" x2="315" y2="330" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#D9E7D7" />
                                <stop offset="1" stop-color="#82B5A7" />
                            </linearGradient>
                            <linearGradient id="hospital-side" x1="314" y1="212" x2="393" y2="324" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#83B9AA" />
                                <stop offset="1" stop-color="#437F75" />
                            </linearGradient>
                            <linearGradient id="hospital-glass" x1="236" y1="132" x2="285" y2="285" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#D7E9DE" />
                                <stop offset="1" stop-color="#77AFA0" />
                            </linearGradient>
                            <filter id="hospital-shadow" x="48" y="115" width="408" height="238" color-interpolation-filters="sRGB" filterUnits="userSpaceOnUse">
                                <feGaussianBlur stdDeviation="9" />
                            </filter>
                            <clipPath id="ny-map-clip">
                                <path d="m455 34 39 5 17 20 24 5 14 25 25 12 16 24-10 22 17 21-15 18-21-5-13 18-25-3-13 22-24-9-17 16-22-12-17 10-19-14-20 1-13-20 10-21-15-16 13-21-7-19 20-12-2-22 20-13 2-23 27-9Z" />
                            </clipPath>
                        </defs>

                        <ellipse cx="273" cy="324" rx="211" ry="17" fill="#082F2D" fill-opacity="0.35" filter="url(#hospital-shadow)" />

                        <g opacity="0.72">
                            <path d="m455 34 39 5 17 20 24 5 14 25 25 12 16 24-10 22 17 21-15 18-21-5-13 18-25-3-13 22-24-9-17 16-22-12-17 10-19-14-20 1-13-20 10-21-15-16 13-21-7-19 20-12-2-22 20-13 2-23 27-9Z" fill="#B5D9CC" fill-opacity="0.13" stroke="#D5EBE2" stroke-width="2" />
                            <g clip-path="url(#ny-map-clip)" stroke="#D5EBE2" stroke-opacity="0.58" stroke-width="1">
                                <path d="m420 24 36 228M448 20l22 233M477 27l4 224M508 32l-13 224M538 43l-29 210M568 63l-54 185M397 79l190 1M391 110l205 2M389 143l209 1M402 176l192 2M412 207l174 1" />
                                <path d="m412 56 164 161M433 31l151 147M399 93l171 139" />
                            </g>
                        </g>

                        <g opacity="0.7">
                            <rect x="142" y="90" width="98" height="73" rx="7" fill="#163F3D" fill-opacity="0.48" stroke="#B9DED2" stroke-opacity="0.7" />
                            <path d="M154 144v-19l15-11 13 9 14-17 15 11 17-17" stroke="#A8D8C8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M154 151h73" stroke="#D8E9DF" stroke-opacity="0.4" />
                            <path d="M159 149v-6m12 6v-11m12 11v-17m12 17v-8m12 8v-20m12 20v-12" stroke="#E3A25F" stroke-width="3" stroke-linecap="round" />
                            <circle cx="153" cy="100" r="2" fill="#E4A36B" />
                            <circle cx="161" cy="100" r="2" fill="#D6E7DC" />
                            <circle cx="169" cy="100" r="2" fill="#D6E7DC" />
                        </g>

                        <g opacity="0.9">
                            <path d="M55 199h40v-32h19v32h29v14H55v-14ZM363 188h42v-27h18v27h27v14h-87v-14Z" fill="#92C2B2" fill-opacity="0.62" />
                            <path d="M70 279c50-32 84 14 127-5 30-13 54-41 88-38 36 3 55 38 93 23 29-11 49-31 86-27" stroke="#B9E4D6" stroke-opacity="0.55" stroke-width="1.5" />
                            <path d="M45 291c54-30 85 17 133-4 36-16 62-43 98-39 33 4 52 39 89 26 36-13 52-32 92-26" stroke="#B9E4D6" stroke-opacity="0.34" stroke-width="1" />
                            <circle cx="105" cy="270" r="5" fill="#F2B36E" />
                            <circle cx="105" cy="270" r="12" fill="#F2B36E" fill-opacity="0.16" />
                            <circle cx="410" cy="235" r="4" fill="#F2B36E" />
                            <circle cx="410" cy="235" r="11" fill="#F2B36E" fill-opacity="0.14" />
                        </g>

                        <g>
                            <path d="M119 194 255 154l110 34v120H119V194Z" fill="url(#hospital-front)" stroke="#E1EEE3" stroke-width="2" />
                            <path d="m255 154 59-17 107 37-56 14-110-34Z" fill="#D8E6D8" stroke="#E1EEE3" stroke-width="2" />
                            <path d="m365 188 56-14v117l-56 17V188Z" fill="url(#hospital-side)" stroke="#B6D8CB" stroke-width="2" />
                            <path d="m136 191 119-35v112l-119 34V191Z" fill="#A9CCBE" />
                            <path d="M155 204v14m23-22v15m23-22v14m23-22v15m-69 36v14m23-22v15m23-22v14m23-22v15" stroke="#528A7E" stroke-width="8" stroke-linecap="round" />
                            <path d="m255 154 59-17v122l-59 13V154Z" fill="url(#hospital-glass)" stroke="#E8F0E3" stroke-width="2" />
                            <path d="M270 166v94m17-99v91m17-96v91" stroke="#4F897D" stroke-width="7" stroke-linecap="round" />
                            <path d="M241 137h88v-20h-88v20Z" fill="#DDE9D8" stroke="#E5EFE2" stroke-width="2" />
                            <path d="M252 117V87h65v30" fill="#7EAA9D" stroke="#D7E9DD" stroke-width="2" />
                            <path d="M274 86V70h20v16" fill="#A9C9BA" />
                            <path d="M278 105h13m-6.5-6.5v13" stroke="#DB8E46" stroke-width="5" stroke-linecap="round" />
                            <path d="m310 209 44-14v91l-44 13v-90Z" fill="#B6D2C5" stroke="#E2EEE1" stroke-width="1.5" />
                            <path d="m322 218 9-3v12l-9 3v-12Zm17-5 9-3v12l-9 3v-12Zm-17 25 9-3v12l-9 3v-12Zm17-5 9-3v12l-9 3v-12Z" fill="#548B7E" />
                            <path d="M107 294h323v12H107v-12Z" fill="#DDE9D9" />
                            <path d="M96 306h347v8H96v-8Z" fill="#8CB7A8" />
                            <path d="M125 314v15m26-15v15m26-15v15m26-15v15m26-15v15m26-15v15m26-15v15m26-15v15m26-15v15m26-15v15m26-15v15m26-15v15" stroke="#77A798" stroke-width="4" />
                        </g>

                        <g opacity="0.82">
                            <path d="M72 313v-30h5v30m-10 0h15" stroke="#B7D7C8" stroke-width="2" stroke-linecap="round" />
                            <circle cx="74.5" cy="276" r="9" fill="#8FBAA9" />
                            <path d="M461 312v-35h5v35m-10 0h15" stroke="#B7D7C8" stroke-width="2" stroke-linecap="round" />
                            <circle cx="463.5" cy="269" r="11" fill="#8FBAA9" />
                            <path d="M75 332h340" stroke="#C9E2D5" stroke-opacity="0.6" stroke-width="2" />
                            <path d="m111 344 34-10 32 9 38-15 38 11 32-17 37 10 35-13 40 14" stroke="#B3D9CB" stroke-opacity="0.65" stroke-width="1.5" />
                            <circle cx="146" cy="334" r="3" fill="#F2B36E" />
                            <circle cx="253" cy="329" r="3" fill="#F2B36E" />
                            <circle cx="361" cy="332" r="3" fill="#F2B36E" />
                        </g>

                        <g opacity="0.8" stroke="#C9E3D8" stroke-width="2" stroke-linecap="round">
                            <path d="M497 274h16m-8-8v16M93 133h14m-7-7v14M382 77h14m-7-7v14" />
                        </g>
                    </svg>
                </div>

            </aside>

            <section class="flex min-h-[590px] flex-col bg-white lg:min-h-[588px]">
                <header class="flex min-h-[78px] items-center justify-between border-b border-[#ECEAE5] px-6 sm:px-8">
                    <div class="flex items-center gap-2.5">
                        <svg class="h-9 w-9 text-[#2F6F64]" viewBox="0 0 40 40" fill="none" aria-hidden="true">
                            <path d="M4 31h32" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                            <path d="M7 30V20l7 3V14l7 4V8l7 4v18" fill="currentColor" fill-opacity=".72" />
                            <path d="M28 30V16l7 4v10" fill="currentColor" />
                            <path d="M23 17h6M26 14v6" stroke="#E5A14E" stroke-width="2" stroke-linecap="round" />
                            <path d="M3 17h5M5.5 14.5v5" stroke="#7FAFA2" stroke-width="1.7" stroke-linecap="round" />
                        </svg>
                        <div class="leading-tight">
                            <p class="text-[13px] font-semibold text-[#25383D]">SIE-RS NY</p>
                            <p class="text-[10px] text-[#69767A]">New York State</p>
                        </div>
                    </div>
                </header>

                <div class="flex flex-1 flex-col items-center justify-center px-6 py-6 sm:px-10">
                    <div class="w-full max-w-[324px]">
                        <div class="mb-5 text-center">
                            <h2 class="text-[25px] font-semibold leading-tight tracking-[-0.02em] text-[#1E3039]">Selamat Datang</h2>
                            <p class="mt-1 text-[12px] text-[#5F6A70]">Masuk ke Sistem Informasi Eksekutif</p>
                        </div>

                        <x-auth-session-status class="mb-3 rounded-lg border border-[#E6DEC8] bg-[#FAF6EE] px-3 py-2 text-[11px] text-[#2F4F4A]" :status="session('status')" />

                        <form method="POST" action="{{ route('login') }}" class="space-y-3">
                            @csrf

                            <div>
                                <label for="email" class="mb-1 block text-[11px] font-medium text-[#26383D]">Alamat Email</label>
                                <div class="relative">
                                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#91A0A2]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                        <rect x="3.5" y="5" width="17" height="14" rx="2" />
                                        <path d="m5 7 7 5 7-5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <input
                                        id="email"
                                        type="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        required
                                        autofocus
                                        autocomplete="username"
                                        placeholder="direktur@sie-rs.com"
                                        class="block h-9 w-full rounded-lg border border-[#D9DEDC] bg-white pl-9 pr-3 text-[11px] text-[#25383D] shadow-[0_1px_2px_rgba(20,35,38,0.04)] placeholder:text-[#A0AAAB] focus:border-[#D47A1C] focus:outline-none focus:ring-1 focus:ring-[#D47A1C]"
                                    />
                                </div>
                                <x-input-error :messages="$errors->get('email')" class="mt-1 text-[10px] text-red-700" />
                            </div>

                            <div>
                                <label for="password" class="mb-1 block text-[11px] font-medium text-[#26383D]">Kata Sandi</label>
                                <div class="relative">
                                    <input
                                        id="password"
                                        type="password"
                                        name="password"
                                        required
                                        autocomplete="current-password"
                                        placeholder="••••••••"
                                        class="block h-9 w-full rounded-lg border border-[#D9DEDC] bg-white pl-3 pr-10 text-[11px] tracking-[0.12em] text-[#25383D] shadow-[0_1px_2px_rgba(20,35,38,0.04)] placeholder:text-[#A0AAAB] focus:border-[#D47A1C] focus:outline-none focus:ring-1 focus:ring-[#D47A1C]"
                                    />
                                    <button id="togglePassword" type="button" onclick="toggleLoginPasswordVisibility()" class="absolute inset-y-0 right-0 inline-flex w-9 items-center justify-center text-[#97A2A4] hover:text-[#45585A] focus:outline-none" aria-label="Tampilkan kata sandi">
                                        <svg id="passwordHiddenIcon" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                            <path d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8" stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c5.1 0 8.3 4.1 9.2 6-.4.8-1.2 2-2.4 3.1M6.2 6.2C4.4 7.4 3.3 9 2.8 11c.9 1.9 4.1 6 9.2 6 1 0 1.9-.2 2.7-.5" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <svg id="passwordVisibleIcon" class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                            <path d="M2.8 12s3.2-6 9.2-6 9.2 6 9.2 6-3.2 6-9.2 6-9.2-6-9.2-6Z" stroke-linejoin="round" />
                                            <circle cx="12" cy="12" r="2.5" />
                                        </svg>
                                    </button>
                                </div>
                                <x-input-error :messages="$errors->get('password')" class="mt-1 text-[10px] text-red-700" />
                            </div>

                            <div class="flex items-center justify-between pt-0.5">
                                <label for="remember_me" class="inline-flex cursor-pointer items-center">
                                    <input id="remember_me" type="checkbox" name="remember" @checked(old('remember')) class="h-3.5 w-3.5 rounded border-[#C9D0CE] text-[#2F6F64] focus:ring-[#2F6F64]" />
                                    <span class="ms-2 text-[10px] text-[#59666A]">Ingat Sesi Saya</span>
                                </label>

                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="text-[10px] font-medium text-[#344C4D] hover:text-[#D47A1C]">
                                        Lupa kata sandi?
                                    </a>
                                @endif
                            </div>

                            <button type="submit" class="mt-1 flex h-9 w-full items-center justify-center rounded-lg bg-[#D47A1C] px-4 text-[11px] font-semibold text-white shadow-[0_1px_2px_rgba(120,70,20,0.15)] transition-colors hover:bg-[#BD6814] focus:outline-none focus:ring-2 focus:ring-[#D47A1C] focus:ring-offset-2">
                                Masuk ke Sistem
                            </button>
                        </form>

                        <div class="my-4 flex items-center gap-2 text-[10px] text-[#667175]">
                            <span class="h-px flex-1 bg-[#E5E7E5]"></span>
                            <span class="whitespace-nowrap">Kredensial Uji Coba</span>
                            <span class="h-px flex-1 bg-[#E5E7E5]"></span>
                        </div>

                        <p class="mb-2 text-center text-[10px] font-semibold text-[#2C3D42]">Pilih Peran Akun</p>
                        <div class="grid grid-cols-2 gap-2">
                            <button type="button" onclick="selectDemoAccount('direktur@sie-rs.com')" class="flex min-w-0 items-center gap-2 rounded-lg border border-[#E0E4E2] bg-white px-2 py-2 text-left shadow-[0_1px_2px_rgba(20,35,38,0.04)] transition-colors hover:border-[#A3C6BE] hover:bg-[#F7FAF8] focus:outline-none focus:ring-2 focus:ring-[#A3C6BE]" aria-label="Isi kredensial Eksekutif atau Direksi">
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#E8F1ED] text-[#52796F]" aria-hidden="true">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                        <circle cx="12" cy="8" r="3.5" />
                                        <path d="M5 20a7 7 0 0 1 14 0M3.5 12a8.5 8.5 0 0 1 17 0" stroke-linecap="round" />
                                    </svg>
                                </span>
                                <span class="min-w-0 leading-[1.25]">
                                    <span class="block truncate text-[9px] font-semibold text-[#314248]">Eksekutif / Direksi</span>
                                    <span class="block truncate text-[8px] text-[#687477]">direktur@sie-rs.com</span>
                                </span>
                            </button>
                            <button type="button" onclick="selectDemoAccount('admin@sie-rs.com')" class="flex min-w-0 items-center gap-2 rounded-lg border border-[#E0E4E2] bg-white px-2 py-2 text-left shadow-[0_1px_2px_rgba(20,35,38,0.04)] transition-colors hover:border-[#A3C6BE] hover:bg-[#F7FAF8] focus:outline-none focus:ring-2 focus:ring-[#A3C6BE]" aria-label="Isi kredensial Administrator Sistem">
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#E8F1ED] text-[#52796F]" aria-hidden="true">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                        <circle cx="12" cy="8" r="3.5" />
                                        <path d="M5 20a7 7 0 0 1 14 0" stroke-linecap="round" />
                                    </svg>
                                </span>
                                <span class="min-w-0 leading-[1.25]">
                                    <span class="block truncate text-[9px] font-semibold text-[#314248]">Administrator Sistem</span>
                                    <span class="block truncate text-[8px] text-[#687477]">admin@sie-rs.com</span>
                                </span>
                            </button>
                        </div>

                        <p class="mt-2 text-center text-[9px] text-[#778184]">
                            Sandi: <code class="font-semibold text-[#3B494D]">password123</code>
                        </p>
                    </div>
                </div>
            </section>
        </main>
    </div>

    @push('scripts')
        <script>
            function selectDemoAccount(email) {
                document.getElementById('email').value = email;
                document.getElementById('password').value = 'password123';
            }

            function toggleLoginPasswordVisibility() {
                const password = document.getElementById('password');
                const isHidden = password.type === 'password';

                password.type = isHidden ? 'text' : 'password';
                document.getElementById('passwordHiddenIcon').classList.toggle('hidden', !isHidden);
                document.getElementById('passwordVisibleIcon').classList.toggle('hidden', isHidden);
                document.getElementById('togglePassword').setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            }
        </script>
    @endpush
</x-guest-layout>
