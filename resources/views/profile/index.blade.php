<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <title>Profil - temanbaik.id</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 antialiased">
    <!-- Mobile Container -->
    <div class="max-w-md mx-auto bg-white min-h-screen relative shadow-sm pb-20 pt-14">

        <x-header />

        <!-- Hero Section -->
        <section class="bg-primary text-white pt-6 pb-10 px-6 rounded-b-[40px] shadow-sm relative">

            <!-- Guest Hero Content -->
            <div id="guest-hero" class="flex flex-col items-center text-center">
                <div
                    class="w-[72px] h-[72px] bg-white/10 rounded-3xl flex items-center justify-center border border-white/20 mb-5">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>

                <h2 class="text-xl font-bold mb-1 tracking-tight">Halo, <span class="text-secondary">Teman Baik!</span>
                </h2>
                <p class="text-white/80 text-[13px] font-medium mb-6">Masuk untuk melihat riwayat kebaikanmu</p>

                <div class="flex gap-3 w-full">
                    <button id="login-btn"
                        class="flex-1 bg-white text-primary font-bold text-sm py-3 rounded-2xl hover:bg-gray-50 transition-colors">Login</button>
                    <button
                        class="flex-1 bg-secondary text-white font-bold text-sm py-3 rounded-2xl hover:bg-secondary/90 transition-colors">Daftar</button>
                </div>
            </div>

            <!-- User Hero Content (Hidden by default) -->
            <div id="user-hero" class="hidden flex flex-col items-center text-center">
                <div class="relative mb-3">
                    <div class="w-20 h-20 rounded-full border-2 border-white/30 overflow-hidden bg-white/10 p-1">
                        <img src="https://ui-avatars.com/api/?name=Adi&background=02A6E0&color=fff&size=128"
                            alt="Profile" class="w-full h-full rounded-full object-cover">
                    </div>
                    <div class="absolute bottom-1 right-1 w-5 h-5 bg-green-500 border-2 border-primary rounded-full">
                    </div>
                </div>
                <div class="mb-3">
                    <h2 class="text-xl font-bold mb-0.5 tracking-tight">Adi</h2>
                    <p class="text-white/80 text-[13px] font-medium">adi.temanbaik@gmail.com</p>
                </div>
                <span
                    class="px-3 py-1 bg-white/10 text-white rounded-full text-[10px] font-bold tracking-wider uppercase border border-white/20 mb-5">Pahlawan
                    Kebaikan</span>

                <div class="flex items-center justify-center gap-3 w-full">
                    <button
                        class="flex-1 flex items-center justify-center gap-1.5 bg-secondary text-white font-bold text-sm py-2.5 rounded-xl hover:bg-secondary/90 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                            </path>
                        </svg>
                        Dashboard
                    </button>

                    <button id="logout-btn"
                        class="flex-1 flex items-center justify-center gap-1.5 bg-white/10 text-white border border-white/20 font-bold text-sm py-2.5 rounded-xl hover:bg-red-500/90 hover:border-red-400 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                            </path>
                        </svg>
                        Logout
                    </button>
                </div>
            </div>
        </section>

        <main class="px-6 pt-8 space-y-8">

            <!-- Visi & Misi Section -->
            <div class="space-y-6">
                <!-- Visi -->
                <div>
                    <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-3">Visi</h3>
                    <p class="text-gray-700 text-sm leading-relaxed font-medium">
                        "Menjadi Lembaga Kebaikan Berbasis Digital yang Terdepan Dalam Memberdayakan Umat dan Menebarkan
                        Maslahat Secara Berkelanjutan."
                    </p>
                </div>

                <!-- Misi -->
                <div>
                    <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-3">Misi</h3>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-3">
                            <div class="w-1.5 h-1.5 rounded-full bg-secondary"></div>
                            <span class="text-gray-700 text-sm font-medium">Memudahkan Donasi Digital</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <div class="w-1.5 h-1.5 rounded-full bg-secondary"></div>
                            <span class="text-gray-700 text-sm font-medium">Menyalurkan Bantuan yang Berdampak</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <div class="w-1.5 h-1.5 rounded-full bg-secondary"></div>
                            <span class="text-gray-700 text-sm font-medium">Bergerak Bersama Mitra & Relawan</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <div class="w-1.5 h-1.5 rounded-full bg-secondary"></div>
                            <span class="text-gray-700 text-sm font-medium">Menghadirkan Transparansi Real-Time</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="w-1.5 h-1.5 rounded-full bg-secondary mt-2"></div>
                            <span class="text-gray-700 text-sm font-medium leading-relaxed">Melayani dengan Ruh
                                Spiritual
                                & Profesionalisme</span>
                        </li>
                    </ul>
                </div>
            </div>

            <hr class="border-gray-100">

            <!-- Legalitas & Kemitraan -->
            <div>
                <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4">Legalitas & Kemitraan
                    Kebaikan</h3>
                <p class="text-xs text-gray-500 font-medium leading-relaxed mb-4">
                    Dikelola oleh <b>Yayasan TEMAN JALAN KEBAIKAN</b>, lembaga sosial resmi yang patuh pada hukum RI.
                </p>

                <!-- Clean info block instead of heavy cards -->
                <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100 space-y-4">
                    <div class="flex flex-col gap-1 pb-4 border-b border-gray-200/60">
                        <span class="text-[10px] text-gray-500 font-bold uppercase tracking-wider">SK Kemenkumham
                            RI</span>
                        <span class="text-xs font-semibold text-gray-800">AHU-0003327.AH.01.04.Tahun 2024</span>
                    </div>
                    <div class="flex flex-col gap-1 pb-4 border-b border-gray-200/60">
                        <span class="text-[10px] text-gray-500 font-bold uppercase tracking-wider">NPWP Yayasan</span>
                        <span class="text-xs font-semibold text-gray-800">0080 7352 3660 3000</span>
                    </div>
                    <div class="flex flex-col gap-1 pb-4 border-b border-gray-200/60">
                        <span class="text-[10px] text-gray-500 font-bold uppercase tracking-wider">Akta Pendirian (Nomor
                            20)</span>
                        <span class="text-xs font-semibold text-gray-800">Notaris: Nur Aini Putri Atmadja S.H.,
                            M.Kn.</span>
                    </div>
                    <div class="flex flex-col gap-1 pb-4 border-b border-gray-200/60">
                        <span class="text-[10px] text-gray-500 font-bold uppercase tracking-wider">Nomor NIB</span>
                        <span class="text-xs font-semibold text-gray-800">2802240095823</span>
                    </div>
                    <div class="flex flex-col gap-1 pb-4 border-b border-gray-200/60">
                        <span class="text-[10px] text-gray-500 font-bold uppercase tracking-wider">Izin LKS
                            Dinsos</span>
                        <span class="text-xs font-semibold text-gray-800">400.9/6099/2025</span>
                    </div>
                    <div class="flex flex-col gap-1 pt-1">
                        <span class="text-[10px] text-gray-500 font-bold uppercase tracking-wider">Mitra Resmi
                            ULZ</span>
                        <span class="text-xs font-semibold text-gray-800">LAZ Taman Zakat</span>
                    </div>
                </div>
            </div>

            <hr class="border-gray-100">

            <!-- FAQ Section -->
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-secondary" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 17h-2v-2h2v2zm2.07-7.75l-.9.92C13.45 12.9 13 13.5 13 15h-2v-.5c0-1.1.45-2.1 1.17-2.83l1.24-1.26c.37-.36.59-.86.59-1.41 0-1.1-.9-2-2-2s-2 .9-2 2H8c0-2.21 1.79-4 4-4s4 1.79 4 4c0 .88-.36 1.68-.93 2.25z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest">FAQ Teman Baik</h3>
                        <p class="text-[10px] text-gray-500 font-medium tracking-normal mt-0.5">Pertanyaan yang sering
                            diajukan seputar Teman Baik.</p>
                    </div>
                </div>

                <div class="space-y-3">
                    <!-- FAQ 1 -->
                    <div
                        class="faq-item border border-gray-100 rounded-2xl overflow-hidden bg-white shadow-sm transition-all duration-300">
                        <button class="w-full flex items-center justify-between p-4 text-left focus:outline-none"
                            onclick="toggleFaq(this)">
                            <span class="text-xs font-bold text-gray-700 pr-4">Apa itu TemanBaik.ID?</span>
                            <svg class="w-4 h-4 text-gray-400 transition-transform duration-300 transform" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="faq-content hidden px-4 pb-4">
                            <p class="text-[11px] leading-relaxed text-gray-500 font-medium">
                                TemanBaik.ID adalah platform donasi digital yang fokus pada pemberdayaan umat dan
                                penyaluran bantuan sosial secara transparan dan berkelanjutan.
                            </p>
                        </div>
                    </div>

                    <!-- FAQ 2 -->
                    <div
                        class="faq-item border border-gray-100 rounded-2xl overflow-hidden bg-white shadow-sm transition-all duration-300">
                        <button class="w-full flex items-center justify-between p-4 text-left focus:outline-none"
                            onclick="toggleFaq(this)">
                            <span class="text-xs font-bold text-gray-700 pr-4">Apakah donasi di TemanBaik.ID aman dan
                                terpercaya?</span>
                            <svg class="w-4 h-4 text-gray-400 transition-transform duration-300 transform" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="faq-content hidden px-4 pb-4">
                            <p class="text-[11px] leading-relaxed text-gray-500 font-medium">
                                Ya, kami dikelola oleh Yayasan TEMAN JALAN KEBAIKAN dengan legalitas resmi dan bermitra
                                dengan Lembaga Zakat resmi (LAZ Taman Zakat).
                            </p>
                        </div>
                    </div>

                    <!-- FAQ 3 -->
                    <div
                        class="faq-item border border-gray-100 rounded-2xl overflow-hidden bg-white shadow-sm transition-all duration-300">
                        <button class="w-full flex items-center justify-between p-4 text-left focus:outline-none"
                            onclick="toggleFaq(this)">
                            <span class="text-xs font-bold text-gray-700 pr-4">Bagaimana cara berdonasi di
                                TemanBaik.ID?</span>
                            <svg class="w-4 h-4 text-gray-400 transition-transform duration-300 transform" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="faq-content hidden px-4 pb-4">
                            <p class="text-[11px] leading-relaxed text-gray-500 font-medium">
                                Anda dapat memilih campaign yang ingin dibantu, klik tombol "Donasi Sekarang", dan pilih
                                metode pembayaran yang tersedia.
                            </p>
                        </div>
                    </div>

                    <!-- FAQ 4 -->
                    <div
                        class="faq-item border border-gray-100 rounded-2xl overflow-hidden bg-white shadow-sm transition-all duration-300">
                        <button class="w-full flex items-center justify-between p-4 text-left focus:outline-none"
                            onclick="toggleFaq(this)">
                            <span class="text-xs font-bold text-gray-700 pr-4">Ke mana dana donasi saya
                                disalurkan?</span>
                            <svg class="w-4 h-4 text-gray-400 transition-transform duration-300 transform" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="faq-content hidden px-4 pb-4">
                            <p class="text-[11px] leading-relaxed text-gray-500 font-medium">
                                Dana disalurkan kepada penerima manfaat sesuai dengan campaign yang Anda pilih, setelah
                                dikurangi biaya operasional platform yang sangat minimal.
                            </p>
                        </div>
                    </div>

                    <!-- FAQ 5 -->
                    <div
                        class="faq-item border border-gray-100 rounded-2xl overflow-hidden bg-white shadow-sm transition-all duration-300">
                        <button class="w-full flex items-center justify-between p-4 text-left focus:outline-none"
                            onclick="toggleFaq(this)">
                            <span class="text-xs font-bold text-gray-700 pr-4">Bagaimana jika saya ingin bertanya lebih
                                lanjut?</span>
                            <svg class="w-4 h-4 text-gray-400 transition-transform duration-300 transform" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="faq-content hidden px-4 pb-4">
                            <p class="text-[11px] leading-relaxed text-gray-500 font-medium">
                                Anda dapat menghubungi layanan pelanggan kami melalui WhatsApp yang tersedia di bagian
                                bawah website atau melalui menu "Hubungi Kami".
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="border-gray-100">

            <!-- Lokasi & Kontak -->
            <div>
                <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4">Lokasi & Kontak</h3>

                <div class="bg-gray-50 rounded-2xl p-2 border border-gray-100 space-y-4 shadow-sm pb-5">
                    <!-- Map Container -->
                    <div
                        class="w-full aspect-[4/3] rounded-xl overflow-hidden relative border border-gray-200/50 bg-gray-200">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d247.3016566343039!2d112.64417926002686!3d-7.3733336892420756!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x86f01cb9256f58dd%3A0x5c166e1e3a4f597d!2sTemanBaik.ID%20Pusat!5e0!3m2!1sid!2sid!4v1776654499157!5m2!1sid!2sid"
                            class="w-full h-full" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    <!-- Contact Details -->
                    <div class="px-2 space-y-5">
                        <!-- Alamat -->
                        <div class="flex items-start gap-3">
                            <div
                                class="w-8 h-8 rounded-full bg-blue-50 text-secondary flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.243-4.243a8 8 0 1111.314 0z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-800 font-bold mb-0.5">Kantor Pusat TemanBaik.id:</p>
                                <p class="text-[10px] text-gray-500 font-medium leading-relaxed">
                                    Jl. Wisma Trosobo II No.5, Trosobo, Kec. Taman, Kabupaten Sidoarjo, Jawa Timur 61257
                                </p>
                            </div>
                        </div>

                        <!-- Telepon -->
                        <div class="flex items-start gap-3">
                            <div
                                class="w-8 h-8 rounded-full bg-blue-50 text-secondary flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-800 font-bold mb-0.5">Hotline Whatsapp:</p>
                                <a href="https://wa.me/6285119982064"
                                    class="text-[10px] text-gray-800 font-bold hover:underline">
                                    +62 851-1998-2064
                                </a>
                            </div>
                        </div>

                        <!-- Website -->
                        <div class="flex items-start gap-3">
                            <div
                                class="w-8 h-8 rounded-full bg-blue-50 text-secondary flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-800 font-bold mb-0.5">Website Company Profile:</p>
                                <a href="https://profile.temanbaik.id" target="_blank"
                                    class="text-[10px] text-gray-800 font-bold hover:underline">
                                    https://profile.temanbaik.id
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Closing Section Minimalist -->
            <div class="bg-blue-50/50 rounded-2xl p-6 text-center border border-blue-50 mb-8 mt-4">
                <svg class="w-8 h-8 text-secondary/60 mx-auto mb-3" fill="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                </svg>
                <h4 class="text-sm font-bold text-primary mb-2 leading-tight">Kamu adalah Pahlawan Sesungguhnya</h4>
                <p class="text-xs text-gray-500 font-medium leading-relaxed">
                    Kami hanyalah jembatan. Kamulah pahlawan yang menjaga harapan tetap menyala.<br>
                    Terima kasih telah menjadi <span class="text-secondary font-semibold">Teman Baik</span> bagi sesama.
                </p>
            </div>

        </main>
        <x-footer />

        <x-bottom-nav />

    </div>

    <!-- Script to simulate login toggle -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const guestHero = document.getElementById('guest-hero');
            const userHero = document.getElementById('user-hero');
            const loginBtn = document.getElementById('login-btn');
            const logoutBtn = document.getElementById('logout-btn');

            loginBtn.addEventListener('click', function () {
                guestHero.classList.add('hidden');
                userHero.classList.remove('hidden');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });

            logoutBtn.addEventListener('click', function () {
                userHero.classList.add('hidden');
                guestHero.classList.remove('hidden');
            });
        });

        function toggleFaqAtOnce(button) {
            const content = button.nextElementSibling;
            const icon = button.querySelector('svg');
            const item = button.parentElement;

            // Close other FAQs
            document.querySelectorAll('.faq-content').forEach(c => {
                if (c !== content) {
                    c.classList.add('hidden');
                    c.previousElementSibling.querySelector('svg').classList.remove('rotate-180');
                    c.parentElement.classList.remove('border-secondary', 'ring-1', 'ring-secondary/20');
                }
            });

            // Toggle current FAQ
            content.classList.toggle('hidden');
            icon.classList.toggle('rotate-180');
            item.classList.toggle('border-secondary');
            item.classList.toggle('ring-1');
            item.classList.toggle('ring-secondary/20');
        }

        // Renaming to match what I put in HTML
        window.toggleFaq = toggleFaqAtOnce;
    </script>
</body>

</html>