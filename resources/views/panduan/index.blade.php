<x-app-layout>
    <div class="space-y-6">
        <div class="bg-white dark:bg-[#0A1931] rounded-2xl p-6 lg:p-7 text-brand-navy dark:text-white shadow-xs dark:shadow-md border border-slate-200/90 dark:border-slate-800/80 transition-colors duration-200">
            <div class="inline-flex items-center gap-1.5 bg-brand-teal/10 dark:bg-brand-teal/40 text-brand-teal dark:text-brand-sky border border-brand-teal/25 dark:border-brand-teal/60 px-2.5 py-0.5 rounded-full text-[11px] font-semibold mb-2">
                <span class="w-1.5 h-1.5 rounded-full bg-brand-teal dark:bg-brand-sky"></span>
                <span>Pusat Bantuan</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-brand-navy dark:text-white mb-1.5">
                Panduan Penggunaan Sistem KinPro
            </h1>
            <p class="text-slate-600 dark:text-slate-200 text-xs leading-relaxed">
                Ringkasan alur layanan mandiri pegawai dan pengelolaan administrasi kinerja di lingkungan Balai Pengembangan Kompetensi PUPR Wilayah VIII Makassar.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5 shadow-xs space-y-2">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-lg bg-teal-50 dark:bg-teal-950/60 text-teal-600 dark:text-teal-400 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">flight_takeoff</span>
                    </div>
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white">Laporan Perjalanan Dinas (Pajokka)</h2>
                </div>
                <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                    Pegawai dapat mengunggah SPT untuk ekstraksi otomatis, mengisi jadwal harian, rincian biaya KKP/Cash, serta dokumentasi sebelum mencetak PDF/DOCX.
                </p>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5 shadow-xs space-y-2">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-lg bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">event_note</span>
                    </div>
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white">Pengajuan Izin &amp; Cuti</h2>
                </div>
                <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                    Ajukan permohonan izin, sakit, atau cuti beserta dokumen pendukung. Administrator memverifikasi dan mencatat persetujuan secara langsung.
                </p>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5 shadow-xs space-y-2">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-lg bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">alarm_off</span>
                    </div>
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white">Klaim Lupa Presensi</h2>
                </div>
                <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                    Laporkan kendala absen masuk atau pulang melalui formulir pengajuan lupa absen lengkap dengan alasan dan bukti pendukung untuk diverifikasi admin.
                </p>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5 shadow-xs space-y-2">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-lg bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">assignment_turned_in</span>
                    </div>
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white">Penilaian Kinerja SKP</h2>
                </div>
                <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                    Evaluasi berkala 6 aspek kompetensi ASN dilakukan oleh administrator setiap periode dan dapat dipantau serta dicetak rekapnya secara langsung.
                </p>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5 shadow-xs space-y-2">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-lg bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">campaign</span>
                    </div>
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white">Aspirasi &amp; Pengaduan</h2>
                </div>
                <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                    Sarana penyampaian aspirasi maupun laporan kendala kerja bagi pegawai agar segera ditindaklanjuti oleh pihak kepegawaian/administrator.
                </p>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5 shadow-xs space-y-2">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-lg bg-purple-50 dark:bg-purple-950/60 text-purple-600 dark:text-purple-400 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">star</span>
                    </div>
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white">Rating &amp; Ulasan Rekan</h2>
                </div>
                <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                    Pegawai dan administrator dapat memberikan penilaian kolaborasi serta ulasan positif kepada rekan kerja di lingkungan balai.
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
