import React from 'react';
import { 
  CheckCircle2, 
  FileCheck, 
  ArrowRight, 
  BadgeCheck, 
  Send 
} from 'lucide-react';

export const About: React.FC = () => {
  const points = [
    {
      title: 'Pengelolaan data secara digital',
      desc: 'Mengubah pengarsipan konvensional berbasis kertas menjadi basis data terenkripsi dan terstruktur rapi.',
    },
    {
      title: 'Mempermudah pekerjaan perangkat desa',
      desc: 'Otomatisasi pencarian dokumen, validasi NIK, dan pembuatan surat administrasi hanya dalam hitungan detik.',
    },
    {
      title: 'Data lebih terorganisir',
      desc: 'Pengelompokan sistematis berdasarkan kepala keluarga, dusun, rentang usia, pekerjaan, dan bantuan sosial.',
    },
    {
      title: 'Mendukung pelayanan administrasi yang lebih efektif',
      desc: 'Warga desa mendapatkan pelayanan surat menyurat yang cepat tanpa birokrasi yang berbelit-belit.',
    },
  ];

  return (
    <section id="tentang" className="py-20 md:py-28 primary-grid-bg relative overflow-hidden border-t border-emerald-900/5">
      <div className="absolute top-1/3 -left-24 w-72 h-72 bg-lime/15 rounded-full blur-3xl pointer-events-none" />
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-14 items-center">
          
          {/* Kolom Kiri: Deskripsi & 4 Poin Kunci */}
          <div className="lg:col-span-6 space-y-6">
            <h2 className="text-2xl sm:text-3xl md:text-4xl font-extrabold text-forest tracking-tight leading-tight">
              Mengenal Sistem Desa Terpadu
            </h2>

            <p className="text-textMuted text-base sm:text-lg leading-relaxed font-normal">
              Sistem Informasi Administrasi Desa merupakan platform digital yang dirancang untuk mendukung pengelolaan data kependudukan dan administrasi desa secara lebih terstruktur.
            </p>

            {/* List 4 Poin Keunggulan */}
            <div className="space-y-4 pt-2">
              {points.map((point, idx) => (
                <div 
                  key={idx}
                  className="flex items-start gap-3.5 p-3.5 rounded-xl bg-white/75 hover:bg-white transition-colors duration-200 border border-emerald-100/80 hover:border-lime shadow-xs"
                >
                  <div className="w-7 h-7 rounded-lg bg-softGreen text-forest flex items-center justify-center shrink-0 mt-0.5 shadow-sm">
                    <CheckCircle2 className="w-4 h-4 text-forest stroke-[2.5]" />
                  </div>
                  <div>
                    <h4 className="text-sm font-bold text-forest leading-snug">
                      {point.title}
                    </h4>
                    <p className="text-xs sm:text-sm text-textMuted mt-1 leading-relaxed">
                      {point.desc}
                    </p>
                  </div>
                </div>
              ))}
            </div>

            <div className="pt-2">
              <a
                href="#fitur"
                className="inline-flex items-center gap-2 text-forest font-bold text-sm hover:text-lime-hover transition-colors group"
              >
                <span>Pelajari seluruh modul dan fitur kependudukan</span>
                <ArrowRight className="w-4 h-4 group-hover:translate-x-1 transition-transform" />
              </a>
            </div>
          </div>

          {/* Kolom Kanan: Ilustrasi & Visual Interaktif Aktivitas Administrasi */}
          <div className="lg:col-span-6">
            <div className="relative mx-auto max-w-lg lg:max-w-none">
              {/* Decorative Glow */}
              <div className="absolute -top-6 -right-6 w-64 h-64 bg-lime/20 rounded-full blur-3xl pointer-events-none"></div>

              {/* Main Service Activity Card (Hero Forest Style) */}
              <div className="bg-forest text-white hero-pattern rounded-3xl p-6 sm:p-8 border border-forest-light shadow-2xl relative overflow-hidden">
                {/* Header of activity card */}
                <div className="flex items-center justify-between pb-5 border-b border-white/10">
                  <div className="flex items-center gap-3">
                    <div className="w-10 h-10 rounded-xl bg-lime text-forest flex items-center justify-center shadow-glow-lime">
                      <FileCheck className="w-5 h-5" />
                    </div>
                    <div>
                      <h4 className="text-sm font-bold text-white">Alur Pendaftaran Desa</h4>
                      <p className="text-xs text-emerald-100/80">Daftar, Pilih Paket, Bayar, dan Kelola Sistem</p>
                    </div>
                  </div>
                  <span className="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-forest-surface border border-lime/30 text-lime">
                    <span className="w-1.5 h-1.5 rounded-full bg-lime animate-pulse"></span>
                    Proses Cepat
                  </span>
                </div>

                {/* Simulation Step-by-Step Onboarding Flow */}
                <div className="py-6 space-y-4">
                  {/* Step 1 */}
                  <div className="bg-forest-surface/90 p-3.5 rounded-xl border border-white/15 hover:border-lime/70 hover:-translate-y-1 transition-all duration-200 shadow-sm flex items-center justify-between">
                    <div className="flex items-center gap-3">
                      <div className="w-8 h-8 rounded-lg bg-lime/15 text-lime flex items-center justify-center font-bold text-xs">
                        1
                      </div>
                      <div>
                        <div className="text-xs font-bold text-white">Daftar Akun & Data Desa</div>
                        <div className="text-[11px] text-emerald-100/75">Isi data penanggung jawab dan profil desa</div>
                      </div>
                    </div>
                    <span className="text-[10px] font-semibold bg-white/10 text-emerald-100 px-2 py-0.5 rounded">
                      Daftar
                    </span>
                  </div>

                  {/* Step 2 */}
                  <div className="bg-forest-surface p-3.5 rounded-xl border-2 border-lime/70 hover:border-lime hover:-translate-y-1 transition-all duration-200 shadow-glow-lime flex items-center justify-between relative">
                    <div className="absolute -left-2 top-1/2 -translate-y-1/2 w-1.5 h-6 bg-lime rounded-full"></div>
                    <div className="flex items-center gap-3 pl-1">
                      <div className="w-8 h-8 rounded-lg bg-lime text-forest flex items-center justify-center font-bold text-xs">
                        2
                      </div>
                      <div>
                        <div className="text-xs font-bold text-white flex items-center gap-1.5">
                          Pilih Paket & Pembayaran
                          <BadgeCheck className="w-3.5 h-3.5 text-lime" />
                        </div>
                        <div className="text-[11px] text-emerald-100/80">Konfirmasi paket langganan sesuai kebutuhan</div>
                      </div>
                    </div>
                    <span className="text-[10px] font-bold bg-lime text-forest px-2 py-0.5 rounded">
                      Bayar
                    </span>
                  </div>

                  {/* Step 3 */}
                  <div className="bg-forest-surface/90 p-3.5 rounded-xl border border-white/15 hover:border-lime/70 hover:-translate-y-1 transition-all duration-200 shadow-sm flex items-center justify-between">
                    <div className="flex items-center gap-3">
                      <div className="w-8 h-8 rounded-lg bg-lime/15 text-lime flex items-center justify-center font-bold text-xs">
                        3
                      </div>
                      <div>
                        <div className="text-xs font-bold text-white">Aktivasi & Kelola Sistem Desa</div>
                        <div className="text-[11px] text-emerald-100/75">Portal desa aktif dan siap digunakan perangkat</div>
                      </div>
                    </div>
                    <span className="text-[10px] font-semibold bg-lime/20 text-lime px-2 py-0.5 rounded flex items-center gap-1">
                      <Send className="w-2.5 h-2.5" /> Kelola
                    </span>
                  </div>
                </div>

                {/* Efficiency Metrics Card */}
                <div className="bg-forest-surface/90 rounded-2xl p-4 border border-white/10 grid grid-cols-3 gap-2 text-center">
                  <div>
                    <div className="text-lg font-extrabold text-lime">95%</div>
                    <div className="text-[10px] text-emerald-100/80 uppercase font-semibold mt-0.5">Lebih Cepat</div>
                  </div>
                  <div className="border-x border-white/10">
                    <div className="text-lg font-extrabold text-lime">0%</div>
                    <div className="text-[10px] text-emerald-100/80 uppercase font-semibold mt-0.5">Berkas Hilang</div>
                  </div>
                  <div>
                    <div className="text-lg font-extrabold text-lime">24/7</div>
                    <div className="text-[10px] text-emerald-100/80 uppercase font-semibold mt-0.5">Siap Akses</div>
                  </div>
                </div>

              </div>
            </div>
          </div>

        </div>
      </div>
    </section>
  );
};
