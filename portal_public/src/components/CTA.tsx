import React from 'react';
import {
  ArrowRight,
  CheckCircle,
  HeadphonesIcon,
  Layers,
  Rocket,
  ShieldCheck,
  Sparkles,
} from 'lucide-react';

export const CTA: React.FC = () => {
  const highlights = [
    {
      title: 'Aktivasi Cepat & Siap Pakai',
      desc: 'Portal desa dan sistem administrasi langsung siap dikonfigurasi oleh perangkat desa.',
      icon: Rocket,
      badge: 'Langkah Awal',
    },
    {
      title: '5 Peran Pengguna Terpadu',
      desc: 'Pembagian hak akses jelas untuk Admin, Kepala Desa, Sekdes, Staf Desa, dan Masyarakat.',
      icon: Layers,
      badge: 'Terstruktur',
    },
    {
      title: 'Pendampingan & Dukungan Tim',
      desc: 'Pelatihan operator desa dan bantuan teknis tersedia selama jam layanan.',
      icon: HeadphonesIcon,
      badge: 'Dukungan',
    },
  ];

  return (
    <section className="py-20 md:py-24 primary-grid-bg relative overflow-hidden border-t border-emerald-900/5">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        {/* Main CTA Box with Forest Green, Grid Pattern & Lime Accents */}
        <div className="relative rounded-3xl bg-forest overflow-hidden px-6 py-10 sm:px-10 sm:py-14 lg:px-12 lg:py-16 shadow-2xl border border-forest-light">
          {/* Decorative Glowing Elements */}
          <div className="absolute -top-12 -right-12 w-80 h-80 bg-lime/20 rounded-full blur-3xl pointer-events-none" />
          <div className="absolute -bottom-16 -left-16 w-80 h-80 bg-emerald-500/15 rounded-full blur-3xl pointer-events-none" />

          {/* Subtle grid background */}
          <div className="absolute inset-0 hero-pattern opacity-70 pointer-events-none" />

          {/* Balanced 2-Column Content */}
          <div className="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
            {/* Left Column: Headline, Description, 2 Buttons & Trust Badges */}
            <div className="lg:col-span-7 text-center lg:text-left space-y-5">
              <span className="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-forest-surface border border-lime/35 text-lime text-xs font-bold tracking-wide">
                <Sparkles className="w-3.5 h-3.5" />
                Siap Digitalisasi Desa
              </span>

              <h2 className="text-3xl sm:text-4xl lg:text-[2.65rem] font-extrabold text-white tracking-tight leading-[1.18]">
                Mulai Transformasi Digital Administrasi Desa
              </h2>

              <p className="text-emerald-100/90 text-sm sm:text-base lg:text-lg leading-relaxed max-w-2xl mx-auto lg:mx-0">
                Kelola informasi kependudukan, layanan surat mandiri, dan tata kelola pemerintahan secara lebih mudah, terstruktur, dan efisien melalui Sistem Desa Terpadu.
              </p>

              {/* CTA Buttons: 2 tombol (Mulai Sekarang & Hubungi Dukungan) */}
              <div className="pt-2 flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3.5">
                <a
                  href="#paket"
                  className="w-full sm:w-auto px-8 py-4 rounded-xl bg-lime text-forest font-extrabold text-sm sm:text-base hover:bg-lime-hover hover:-translate-y-0.5 transition-all duration-200 shadow-glow-lime flex items-center justify-center gap-2.5 group cursor-pointer"
                >
                  <span>Mulai Sekarang</span>
                  <ArrowRight className="w-5 h-5 group-hover:translate-x-1 transition-transform" />
                </a>

                <a
                  href="#kontak"
                  className="w-full sm:w-auto px-7 py-4 rounded-xl bg-forest-surface text-emerald-100 hover:text-white hover:bg-forest-light hover:-translate-y-0.5 border border-white/20 hover:border-lime/60 font-semibold text-sm sm:text-base transition-all duration-200 flex items-center justify-center gap-2"
                >
                  <span>Hubungi Dukungan</span>
                </a>
              </div>

              {/* Trust Badges */}
              <div className="pt-5 border-t border-white/10 flex flex-wrap items-center justify-center lg:justify-start gap-x-6 gap-y-2.5 text-xs text-emerald-100">
                <div className="flex items-center gap-2">
                  <CheckCircle className="w-4 h-4 text-lime shrink-0" />
                  <span>Tanpa Biaya Instalasi Awal</span>
                </div>
                <div className="flex items-center gap-2">
                  <ShieldCheck className="w-4 h-4 text-lime shrink-0" />
                  <span>Keamanan Data Terstandarisasi</span>
                </div>
                <div className="flex items-center gap-2">
                  <CheckCircle className="w-4 h-4 text-lime shrink-0" />
                  <span>Pelatihan Operator Disediakan</span>
                </div>
              </div>
            </div>

            {/* Right Column: Interactive Highlight Cards matching Hero/About */}
            <div className="lg:col-span-5 space-y-3.5">
              {highlights.map((item, idx) => {
                const Icon = item.icon;
                return (
                  <div
                    key={idx}
                    className="group bg-forest-surface/85 backdrop-blur-sm rounded-2xl p-4 sm:p-5 border border-white/15 hover:border-lime/70 hover:-translate-y-1 transition-all duration-300 shadow-md flex items-start gap-3.5"
                  >
                    <div className="w-10 h-10 rounded-xl bg-lime/15 border border-lime/30 text-lime flex items-center justify-center shrink-0 group-hover:bg-lime group-hover:text-forest transition-colors duration-300">
                      <Icon className="w-5 h-5" />
                    </div>
                    <div className="min-w-0 flex-1">
                      <div className="flex items-center justify-between gap-2 mb-1">
                        <h3 className="text-sm font-bold text-white leading-snug">
                          {item.title}
                        </h3>
                        <span className="text-[10px] font-bold text-lime bg-lime/15 px-2 py-0.5 rounded-full shrink-0">
                          {item.badge}
                        </span>
                      </div>
                      <p className="text-xs text-emerald-100/80 leading-relaxed">
                        {item.desc}
                      </p>
                    </div>
                  </div>
                );
              })}
            </div>
          </div>
        </div>
      </div>
    </section>
  );
};
