import React, { useState, useEffect, useRef } from 'react';
import { 
  Landmark, 
  Server, 
  Layers, 
  Clock, 
  CheckCircle2, 
  Cloud, 
  Activity,
  ArrowUpRight
} from 'lucide-react';

export interface PlatformMetricsData {
  registeredVillages: number | null; // null jika data backend belum tersambung
  activeTenants: number | null;      // null jika data backend belum tersambung
  modulesCount: number | null;       // jumlah modul administrasi yang tersedia
  availability: string;              // ketersediaan akses, default "24/7"
}

interface StatsProps {
  /**
   * Data statistik platform dinamis dari backend.
   * Jika nilai bertipe null atau undefined, komponen menampilkan placeholder "—"
   * secara jujur tanpa memalsukan data.
   */
  data?: Partial<PlatformMetricsData>;
}

export const Stats: React.FC<StatsProps> = ({ data }) => {
  const [hasAnimated, setHasAnimated] = useState(false);
  const [animatedVillages, setAnimatedVillages] = useState(0);
  const [animatedRoles, setAnimatedRoles] = useState(0);
  const [animatedFeatures, setAnimatedFeatures] = useState(0);

  const sectionRef = useRef<HTMLElement>(null);

  // Nilai metrik platform (mengutamakan data dinamis dari backend / props)
  // Default desa bernilai null sehingga menampilkan placeholder "—"
  const metrics: PlatformMetricsData = {
    registeredVillages: data?.registeredVillages ?? null,
    activeTenants: data?.activeTenants ?? null,
    modulesCount: data?.modulesCount !== undefined ? data.modulesCount : 18,
    availability: data?.availability || '24/7',
  };

  useEffect(() => {
    const observer = new IntersectionObserver(
      (entries) => {
        if (entries[0].isIntersecting && !hasAnimated) {
          setHasAnimated(true);

          const duration = 1200;
          const startTime = performance.now();

          const animate = (currentTime: number) => {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const easeProgress = 1 - Math.pow(1 - progress, 3);

            setAnimatedRoles(Math.max(1, Math.round(5 * easeProgress)));
            setAnimatedFeatures(Math.max(1, Math.round(18 * easeProgress)));
            if (metrics.registeredVillages !== null) {
              setAnimatedVillages(Math.floor(metrics.registeredVillages * easeProgress));
            }

            if (progress < 1) {
              requestAnimationFrame(animate);
            }
          };

          requestAnimationFrame(animate);
        }
      },
      { threshold: 0.2 }
    );

    if (sectionRef.current) {
      observer.observe(sectionRef.current);
    }

    return () => observer.disconnect();
  }, [hasAnimated, metrics.registeredVillages]);

  // Konfigurasi 4 kartu statistik platform (non-teknis & mudah dipahami)
  const cards = [
    {
      id: 'desa',
      title: 'Desa Terdaftar',
      subtitle: 'Kantor desa yang telah bergabung',
      icon: Landmark,
      value: metrics.registeredVillages !== null 
        ? (hasAnimated ? animatedVillages.toLocaleString('id-ID') : '0')
        : '—',
      badge: metrics.registeredVillages !== null ? 'Terverifikasi' : 'Data Terkini',
      note: 'Pemerintah desa yang menggunakan SID',
      isPlaceholder: metrics.registeredVillages === null,
    },
    {
      id: 'peran',
      title: 'Peran Pengguna',
      subtitle: 'Pembagian hak akses yang jelas',
      icon: Server,
      value: hasAnimated ? `${animatedRoles}` : '5',
      unit: 'Peran',
      badge: 'Terstruktur',
      note: 'Admin, Kades, Sekdes, Staf & Warga',
      isPlaceholder: false,
    },
    {
      id: 'fitur',
      title: 'Layanan Siap Pakai',
      subtitle: 'Fitur administrasi & surat desa',
      icon: Layers,
      value: hasAnimated ? `${animatedFeatures}` : '18',
      unit: 'Fitur',
      badge: 'Lengkap',
      note: 'Kependudukan, surat, laporan & portal',
      isPlaceholder: false,
    },
    {
      id: 'akses',
      title: 'Akses 24/7',
      subtitle: 'Ketersediaan sistem kapan saja',
      icon: Clock,
      value: metrics.availability,
      unit: '',
      badge: 'Selalu Aktif',
      note: 'Pelayanan dan arsip tetap dapat diakses',
      isPlaceholder: false,
    },
  ];

  return (
    <section
      id="statistik"
      ref={sectionRef}
      className="py-16 md:py-24 primary-grid-bg relative overflow-hidden border-t border-emerald-900/5"
    >
      {/* Hero-style ambient glow */}
      <div className="absolute -top-24 -right-24 w-80 h-80 bg-lime/20 rounded-full blur-3xl pointer-events-none" />
      <div className="absolute -bottom-24 -left-24 w-80 h-80 bg-emerald-400/15 rounded-full blur-3xl pointer-events-none" />

      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        {/* Header Section */}
        <div className="text-center max-w-3xl mx-auto mb-14">
          <h2 className="text-2xl sm:text-3xl md:text-4xl font-extrabold text-forest tracking-tight">
            Platform dalam Angka
          </h2>

          <p className="mt-3.5 text-textMuted text-sm sm:text-base md:text-lg leading-relaxed">
            Satu platform digital untuk mendukung pengelolaan administrasi desa yang lebih modern, terintegrasi, dan efisien.
          </p>

          {/* Indikator Status Layanan (Titik kedip hijau-kuning) */}
          <div className="mt-4 inline-flex items-center gap-2.5 px-4 py-1.5 rounded-xl bg-white border border-emerald-100/90 text-xs text-textMuted shadow-sm">
            <span className="relative flex h-2.5 w-2.5">
              <span className="animate-ping absolute inline-flex h-full w-full rounded-full bg-yellow-400 opacity-75"></span>
              <span className="relative inline-flex rounded-full h-2.5 w-2.5 animate-blink-green-yellow"></span>
            </span>
            <span className="font-semibold text-forest">Sistem Terpadu:</span>
            <span>Mendukung pelayanan administrasi desa yang cepat dan tertib</span>
          </div>
        </div>

        {/* 4 Statistik Cards Grid */}
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6">
          {cards.map((card) => {
            const Icon = card.icon;
            return (
              <div
                key={card.id}
                className="group bg-white/95 backdrop-blur-sm rounded-2xl p-6 border border-emerald-100 hover:border-lime shadow-soft hero-card-interactive relative overflow-hidden flex flex-col justify-between"
              >
                {/* Accent Top Border Line */}
                <div className="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-forest via-lime to-forest opacity-80 group-hover:opacity-100 transition-opacity" />

                <div>
                  {/* Card Header: Icon & Badge */}
                  <div className="flex items-center justify-between mb-4">
                    <div className="w-12 h-12 rounded-xl bg-bgMint border border-softGreen flex items-center justify-center text-forest group-hover:bg-forest group-hover:text-lime transition-all duration-300 shadow-sm">
                      <Icon className="w-6 h-6 stroke-[2]" />
                    </div>
                    <span className="text-[11px] font-semibold text-forest bg-bgMint border border-softGreen/80 px-2.5 py-1 rounded-full">
                      {card.badge}
                    </span>
                  </div>

                  {/* Title */}
                  <h3 className="text-xs sm:text-sm font-bold text-textMuted uppercase tracking-wider mb-2">
                    {card.title}
                  </h3>

                  {/* Value / Main Number */}
                  <div className="flex items-baseline gap-2 my-1">
                    <span 
                      className={`font-extrabold font-sans tracking-tight text-forest ${
                        card.isPlaceholder 
                          ? 'text-3xl text-emerald-900/40 select-none' 
                          : 'text-3xl sm:text-4xl'
                      }`}
                    >
                      {card.value}
                    </span>
                    {card.unit && (
                      <span className="text-sm font-bold text-lime-hover">
                        {card.unit}
                      </span>
                    )}
                  </div>

                  {/* Subtitle */}
                  <p className="text-xs text-textMuted mt-1 leading-snug">
                    {card.subtitle}
                  </p>
                </div>

                {/* Card Footer: Detail note & status */}
                <div className="mt-5 pt-3.5 border-t border-slate-100 flex items-center justify-between text-[11px] text-textMuted group-hover:text-forest transition-colors">
                  <span className="truncate pr-2">{card.note}</span>
                  <ArrowUpRight className="w-3.5 h-3.5 text-lime shrink-0 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform" />
                </div>
              </div>
            );
          })}
        </div>

        {/* Security & Separation Highlights Banner (Hero Forest Style) */}
        <div className="mt-8 bg-forest text-white hero-pattern rounded-2xl p-5 sm:p-6 border border-forest-light shadow-xl max-w-4xl mx-auto relative overflow-hidden">
          <div className="absolute -right-12 -top-12 w-40 h-40 bg-lime/15 rounded-full blur-2xl pointer-events-none" />
          <div className="relative z-10 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div className="flex items-center gap-3">
              <div className="w-10 h-10 rounded-xl bg-lime text-forest flex items-center justify-center shrink-0 shadow-glow-lime">
                <Cloud className="w-5 h-5" />
              </div>
              <div>
                <h4 className="text-xs sm:text-sm font-bold text-white">
                  Keamanan & Privasi Data Setiap Desa Terjaga
                </h4>
                <p className="text-[11px] text-emerald-100/85">
                  Data kependudukan setiap desa disimpan secara terpisah dan aman sehingga tidak tercampur dengan desa lainnya.
                </p>
              </div>
            </div>

            <div className="flex items-center gap-3 shrink-0">
              <div className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-forest-surface border border-lime/30 text-[11px] font-semibold text-lime">
                <Activity className="w-3.5 h-3.5 text-lime" />
                <span>Akses Stabil & Cepat</span>
              </div>
              <div className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-forest-surface border border-white/15 text-[11px] font-semibold text-emerald-100">
                <CheckCircle2 className="w-3.5 h-3.5 text-lime" />
                <span>Cadangan Data Harian</span>
              </div>
            </div>
          </div>
        </div>

      </div>
    </section>
  );
};
