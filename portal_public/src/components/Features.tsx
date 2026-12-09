import React, { useEffect, useRef, useState } from 'react';
import { Link } from 'react-router-dom';
import {
  ArrowRight,
  CheckCircle2,
  ChevronDown,
  ChevronUp,
  ExternalLink,
  ImageOff,
  ShieldCheck,
  Users,
  X,
} from 'lucide-react';
import {
  FEATURES_DOCS,
  FeatureDocItem,
  FilterKey,
} from '../data/featuresDocs';

const FILTER_TABS: { key: FilterKey; label: string }[] = [
  { key: 'all', label: 'Semua Fitur' },
  { key: 'unggulan', label: 'Unggulan' },
  { key: 'kependudukan', label: 'Data Kependudukan' },
  { key: 'administrasi', label: 'Administrasi Digital' },
  { key: 'keamanan', label: 'Keamanan Dokumen' },
  { key: 'manajemen', label: 'Manajemen Desa' },
  { key: 'mendatang', label: 'Akan Datang' },
];

export const Features: React.FC = () => {
  const [activeFilter, setActiveFilter] = useState<FilterKey>('all');
  const [isExpanded, setIsExpanded] = useState<boolean>(false);
  const [selectedFeature, setSelectedFeature] = useState<FeatureDocItem | null>(null);
  const [isVisible, setIsVisible] = useState<boolean>(false);
  const sectionRef = useRef<HTMLElement | null>(null);

  useEffect(() => {
    const el = sectionRef.current;
    if (!el || typeof IntersectionObserver === 'undefined') {
      setIsVisible(true);
      return;
    }

    const observer = new IntersectionObserver(
      (entries) => {
        if (entries.some((entry) => entry.isIntersecting)) {
          setIsVisible(true);
          observer.disconnect();
        }
      },
      { threshold: 0.08 }
    );

    observer.observe(el);
    return () => observer.disconnect();
  }, []);

  useEffect(() => {
    if (!selectedFeature) return;
    const onKeyDown = (e: KeyboardEvent) => {
      if (e.key === 'Escape') setSelectedFeature(null);
    };
    window.addEventListener('keydown', onKeyDown);
    return () => window.removeEventListener('keydown', onKeyDown);
  }, [selectedFeature]);

  const filteredFeatures = FEATURES_DOCS.filter((item) => {
    if (activeFilter === 'all') return true;
    if (activeFilter === 'unggulan') return Boolean(item.isHighlight);
    if (activeFilter === 'mendatang') return Boolean(item.isUpcoming);
    return !item.isUpcoming && item.categoryKey === activeFilter;
  });

  const PREVIEW_LIMIT = 6;
  const canToggleExpand = filteredFeatures.length > PREVIEW_LIMIT;
  const displayedFeatures =
    canToggleExpand && !isExpanded
      ? filteredFeatures.slice(0, PREVIEW_LIMIT)
      : filteredFeatures;

  return (
    <section
      id="fitur"
      ref={sectionRef}
      className="py-20 md:py-28 primary-grid-bg relative overflow-hidden border-t border-emerald-900/5"
    >
      <div className="absolute top-20 -right-24 w-80 h-80 bg-lime/20 rounded-full blur-3xl pointer-events-none" />
      <div className="absolute bottom-20 -left-24 w-80 h-80 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none" />
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        {/* Section Header */}
        <div
          className={`text-center max-w-3xl mx-auto mb-10 transition-all duration-700 ${
            isVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'
          }`}
        >
          <h2 className="text-2xl sm:text-3xl md:text-4xl font-extrabold text-forest tracking-tight">
            Semua Kebutuhan Administrasi Desa dalam Satu Sistem Terpadu
          </h2>
          <p className="mt-3.5 text-textMuted text-base sm:text-lg leading-relaxed">
            Katalog informasi fitur Sistem Desa Terpadu yang dirancang untuk mempermudah digitalisasi administrasi desa, pelayanan masyarakat, dan pengelolaan kependudukan.
          </p>
        </div>

        {/* Filter Kategori */}
        <div
          className={`flex flex-wrap items-center justify-center gap-2 mb-12 transition-all duration-700 delay-100 ${
            isVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'
          }`}
        >
          {FILTER_TABS.map((tab) => {
            const isActive = activeFilter === tab.key;
            return (
              <button
                key={tab.key}
                type="button"
                onClick={() => {
                  setActiveFilter(tab.key);
                  setIsExpanded(false);
                }}
                className={`px-4 py-2 rounded-full text-xs sm:text-sm font-bold transition-all duration-200 cursor-pointer ${
                  isActive
                    ? 'bg-forest text-lime shadow-sm'
                    : 'bg-white text-textMuted border border-emerald-100 hover:border-lime hover:text-forest'
                }`}
              >
                {tab.label}
              </button>
            );
          })}
        </div>

        {/* Feature Cards Grid: 3 columns desktop, 2 columns tablet, 1 column mobile */}
        <div
          className={`grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 transition-all duration-700 delay-150 ${
            isVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'
          }`}
        >
          {displayedFeatures.map((feature) => {
            const Icon = feature.icon;
            return (
              <div
                key={feature.id}
                onClick={() => setSelectedFeature(feature)}
                role="button"
                tabIndex={0}
                onKeyDown={(e) => {
                  if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    setSelectedFeature(feature);
                  }
                }}
                className={`group bg-white/95 backdrop-blur-sm rounded-2xl p-6 sm:p-7 border shadow-soft hero-card-interactive flex flex-col justify-between relative overflow-hidden cursor-pointer ${
                  feature.isHighlight
                    ? 'border-emerald-200 hover:border-lime'
                    : feature.isUpcoming
                      ? 'border-dashed border-emerald-200 hover:border-forest'
                      : 'border-emerald-100/90 hover:border-lime'
                }`}
              >
                {/* Top indicator hover line */}
                <div className="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-forest via-lime to-forest opacity-0 group-hover:opacity-100 transition-opacity" />

                <div>
                  {/* Screenshot / Visual Preview Area */}
                  <div className="mb-5 rounded-xl overflow-hidden border border-emerald-100 bg-bgMint/70 aspect-[16/9] flex items-center justify-center relative">
                    {feature.screenshotUrl ? (
                      <img
                        src={feature.screenshotUrl}
                        alt={`Screenshot ${feature.title}`}
                        className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                      />
                    ) : (
                      <div className="flex flex-col items-center justify-center text-center px-4">
                        <div className="w-11 h-11 rounded-xl bg-white border border-softGreen flex items-center justify-center text-forest group-hover:bg-forest group-hover:text-lime group-hover:scale-110 transition-all duration-300 shadow-sm mb-2">
                          <Icon className="w-5 h-5 stroke-[2]" />
                        </div>
                        <span className="inline-flex items-center gap-1 text-[11px] font-medium text-textMuted">
                          <ImageOff className="w-3 h-3" />
                          Screenshot perlu dilengkapi
                        </span>
                      </div>
                    )}
                  </div>

                  {/* Badges */}
                  <div className="flex flex-wrap items-center gap-1.5 mb-3">
                    {feature.isHighlight && (
                      <span className="text-[10px] font-bold tracking-wide text-forest bg-lime/40 px-2.5 py-0.5 rounded-full">
                        Unggulan
                      </span>
                    )}
                    {feature.isUpcoming && (
                      <span className="text-[10px] font-bold tracking-wide text-forest bg-lime/30 px-2.5 py-0.5 rounded-full">
                        Segera Hadir
                      </span>
                    )}
                    {!feature.isUpcoming && (
                      <span className="text-[11px] font-semibold tracking-wide text-forest bg-softGreen/70 px-2.5 py-0.5 rounded-full">
                        {feature.categoryLabel}
                      </span>
                    )}
                  </div>

                  {/* Title */}
                  <h3 className="text-lg font-bold text-forest mb-2">
                    {feature.title}
                  </h3>

                  {/* Short Description */}
                  <p className="text-sm text-textMuted leading-relaxed line-clamp-3">
                    {feature.desc}
                  </p>
                </div>

                {/* Bottom link preview */}
                <div className="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-forest group-hover:text-lime-hover transition-colors">
                  <span>Lihat Detail Informasi</span>
                  <ArrowRight className="w-4 h-4 group-hover:translate-x-1 transition-transform" />
                </div>
              </div>
            );
          })}
        </div>

        {/* Tombol Lihat Semua / Minimize */}
        {canToggleExpand && (
          <div className="mt-10 text-center">
            <button
              type="button"
              onClick={() => setIsExpanded((prev) => !prev)}
              className="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-white text-forest font-bold text-sm border border-emerald-200 hover:border-lime hover:bg-forest hover:text-lime shadow-soft hover:shadow-card-hover transition-all duration-200 cursor-pointer"
            >
              {isExpanded ? (
                <>
                  <span>Tampilkan Lebih Sedikit</span>
                  <ChevronUp className="w-4 h-4" />
                </>
              ) : (
                <>
                  <span>Lihat Semua ({filteredFeatures.length} Fitur)</span>
                  <ChevronDown className="w-4 h-4" />
                </>
              )}
            </button>
          </div>
        )}
      </div>

      {/* Modal Detail Informasi Fitur (Dokumentasi Saja, Tanpa Akses Operasional) */}
      {selectedFeature && (
        <div
          className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#04221C]/80 backdrop-blur-sm"
          role="dialog"
          aria-modal="true"
          aria-label={selectedFeature.title}
          onClick={() => setSelectedFeature(null)}
        >
          <div
            className="bg-white rounded-3xl max-w-2xl w-full shadow-2xl border border-emerald-100 relative max-h-[88vh] overflow-y-auto"
            onClick={(e) => e.stopPropagation()}
          >
            {/* Header Modal */}
            <div className="bg-forest text-white hero-pattern p-6 sm:p-7 rounded-t-3xl relative">
              <button
                type="button"
                onClick={() => setSelectedFeature(null)}
                className="absolute top-5 right-5 w-9 h-9 rounded-xl bg-forest-surface text-emerald-100 hover:text-white hover:bg-forest-light flex items-center justify-center cursor-pointer"
                aria-label="Tutup detail fitur"
              >
                <X className="w-5 h-5" />
              </button>

              <div className="flex flex-wrap items-center gap-2 mb-3">
                <span className="text-[11px] font-bold uppercase tracking-wider bg-forest-surface border border-lime/40 text-lime px-2.5 py-0.5 rounded-full">
                  {selectedFeature.categoryLabel}
                </span>
                {selectedFeature.isHighlight && (
                  <span className="text-[11px] font-bold uppercase tracking-wider bg-lime text-forest px-2.5 py-0.5 rounded-full">
                    Unggulan
                  </span>
                )}
                {selectedFeature.isUpcoming && (
                  <span className="text-[11px] font-bold uppercase tracking-wider bg-white/15 text-lime px-2.5 py-0.5 rounded-full">
                    Segera Hadir
                  </span>
                )}
              </div>

              <div className="flex items-start gap-3.5 pr-8">
                <div className="w-11 h-11 rounded-xl bg-lime text-forest flex items-center justify-center shrink-0">
                  <selectedFeature.icon className="w-6 h-6" />
                </div>
                <div>
                  <h3 className="text-xl font-extrabold">{selectedFeature.title}</h3>
                  <p className="text-xs sm:text-sm text-emerald-100/90 mt-1">
                    {selectedFeature.desc}
                  </p>
                </div>
              </div>
            </div>

            {/* Body Modal */}
            <div className="p-6 sm:p-7 space-y-5">
              {/* Screenshot Area */}
              {selectedFeature.screenshotUrl ? (
                <div className="rounded-2xl overflow-hidden border border-emerald-100 bg-bgMint">
                  <img
                    src={selectedFeature.screenshotUrl}
                    alt={`Screenshot ${selectedFeature.title}`}
                    className="w-full h-auto object-cover"
                  />
                </div>
              ) : (
                <div className="rounded-2xl border border-dashed border-emerald-200 bg-bgMint/60 p-6 text-center">
                  <ImageOff className="w-7 h-7 text-forest/45 mx-auto mb-1.5" />
                  <p className="text-xs sm:text-sm font-semibold text-forest">
                    Screenshot fitur belum tersedia
                  </p>
                  <p className="text-[11px] text-textMuted mt-0.5">
                    Perlu dilengkapi dengan tangkapan layar asli dari aplikasi Sistem Terpadu.
                  </p>
                </div>
              )}

              <div>
                <h4 className="text-sm font-extrabold text-forest mb-1.5">
                  Fungsi & Kegunaan
                </h4>
                <p className="text-sm text-textMuted leading-relaxed">
                  {selectedFeature.functionExplanation}
                </p>
              </div>

              <div>
                <h4 className="text-sm font-extrabold text-forest mb-2">
                  Poin Informasi Utama
                </h4>
                <ul className="space-y-2">
                  {selectedFeature.benefits.map((point, idx) => (
                    <li key={idx} className="flex items-start gap-2 text-sm text-textMuted">
                      <CheckCircle2 className="w-4 h-4 text-forest shrink-0 mt-0.5" />
                      <span>{point}</span>
                    </li>
                  ))}
                </ul>
              </div>

              <div className="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div className="flex flex-wrap items-center gap-1.5">
                  <Users className="w-4 h-4 text-forest mr-1" />
                  {selectedFeature.roles.map((role, idx) => (
                    <span
                      key={idx}
                      className="text-[11px] font-semibold text-forest bg-bgMint border border-softGreen px-2.5 py-1 rounded-full"
                    >
                      {role}
                    </span>
                  ))}
                </div>

                <Link
                  to={`/fitur/${selectedFeature.slug}`}
                  className="inline-flex items-center gap-1.5 text-xs font-bold text-forest hover:text-lime-hover shrink-0"
                >
                  <span>Buka Halaman Detail</span>
                  <ExternalLink className="w-3.5 h-3.5" />
                </Link>
              </div>

              <div className="flex items-center gap-2 text-[11px] text-textMuted bg-slate-50 px-3.5 py-2.5 rounded-xl border border-slate-100">
                <ShieldCheck className="w-4 h-4 text-forest shrink-0" />
                <span>
                  Tampilan ini hanya menyajikan informasi dan dokumentasi fitur, bukan halaman operasional sistem.
                </span>
              </div>
            </div>
          </div>
        </div>
      )}
    </section>
  );
};
