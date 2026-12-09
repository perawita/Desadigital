import React from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import {
  ArrowLeft,
  CheckCircle2,
  ImageOff,
  Info,
  ShieldCheck,
  Users,
} from 'lucide-react';
import { FEATURES_DOCS } from '../data/featuresDocs';

export const FeatureDetailPage: React.FC = () => {
  const { slug } = useParams<{ slug?: string }>();
  const navigate = useNavigate();

  const feature = FEATURES_DOCS.find((f) => f.slug === slug);

  return (
    <div className="min-h-screen bg-bgMint flex flex-col font-sans selection:bg-lime selection:text-forest">
      {/* Top Bar */}
      <header className="bg-forest border-b border-white/10 py-4 px-4 sm:px-6 lg:px-8">
        <div className="max-w-6xl mx-auto flex items-center justify-between">
          <button
            type="button"
            onClick={() => navigate('/#fitur')}
            className="flex items-center gap-2 text-xs sm:text-sm font-bold text-emerald-100 hover:text-white transition-colors cursor-pointer group"
          >
            <ArrowLeft className="w-4 h-4 group-hover:-translate-x-1 transition-transform" />
            <span>Kembali ke Katalog Fitur</span>
          </button>

          <span className="text-xs text-lime font-semibold">
            Dokumentasi Sistem Desa Terpadu
          </span>
        </div>
      </header>

      <main className="flex-1 py-10 sm:py-14 px-4 sm:px-6 lg:px-8">
        <div className="max-w-4xl mx-auto">
          {!feature ? (
            <div className="bg-white rounded-3xl p-8 sm:p-10 border border-emerald-100 shadow-soft text-center space-y-4">
              <Info className="w-10 h-10 text-forest/60 mx-auto" />
              <h1 className="text-xl font-extrabold text-forest">
                Informasi Fitur Tidak Ditemukan
              </h1>
              <p className="text-sm text-textMuted">
                Dokumentasi fitur yang Anda cari tidak tersedia atau tautan tidak valid.
              </p>
              <button
                type="button"
                onClick={() => navigate('/')}
                className="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-forest text-lime font-bold text-sm hover:bg-forest-light transition-colors cursor-pointer"
              >
                <ArrowLeft className="w-4 h-4" />
                <span>Kembali ke Beranda</span>
              </button>
            </div>
          ) : (
            <article className="bg-white rounded-3xl border border-emerald-100 shadow-soft overflow-hidden">
              {/* Screenshot / Visual Header */}
              <div className="bg-forest text-white hero-pattern p-6 sm:p-8 border-b border-forest-light">
                <div className="flex flex-wrap items-center gap-2 mb-4">
                  <span className="text-[11px] font-bold uppercase tracking-wider bg-forest-surface border border-lime/40 text-lime px-3 py-1 rounded-full">
                    {feature.categoryLabel}
                  </span>
                  {feature.isHighlight && (
                    <span className="text-[11px] font-bold uppercase tracking-wider bg-lime text-forest px-3 py-1 rounded-full">
                      Fitur Unggulan
                    </span>
                  )}
                  {feature.isUpcoming && (
                    <span className="text-[11px] font-bold uppercase tracking-wider bg-white/15 text-lime px-3 py-1 rounded-full">
                      Segera Hadir
                    </span>
                  )}
                </div>

                <div className="flex items-start gap-4">
                  <div className="w-12 h-12 rounded-2xl bg-lime text-forest flex items-center justify-center shrink-0 shadow-glow-lime">
                    <feature.icon className="w-6 h-6" />
                  </div>
                  <div>
                    <h1 className="text-2xl sm:text-3xl font-extrabold tracking-tight">
                      {feature.title}
                    </h1>
                    <p className="mt-2 text-sm sm:text-base text-emerald-100/90 leading-relaxed">
                      {feature.desc}
                    </p>
                  </div>
                </div>
              </div>

              {/* Area Screenshot Fitur */}
              <div className="p-6 sm:p-8 space-y-8">
                <div>
                  <h2 className="text-xs font-bold uppercase tracking-wider text-textMuted mb-3">
                    Pratinjau / Screenshot Fitur
                  </h2>
                  {feature.screenshotUrl ? (
                    <div className="rounded-2xl overflow-hidden border border-emerald-100 bg-bgMint">
                      <img
                        src={feature.screenshotUrl}
                        alt={`Screenshot ${feature.title}`}
                        className="w-full h-auto object-cover"
                      />
                    </div>
                  ) : (
                    <div className="rounded-2xl border border-dashed border-emerald-200 bg-bgMint/60 p-8 text-center">
                      <ImageOff className="w-8 h-8 text-forest/45 mx-auto mb-2" />
                      <p className="text-sm font-semibold text-forest">
                        Screenshot fitur belum tersedia
                      </p>
                      <p className="text-xs text-textMuted mt-1">
                        Data gambar tampilan untuk fitur ini perlu dilengkapi dari aplikasi Sistem Terpadu.
                      </p>
                    </div>
                  )}
                </div>

                {/* Penjelasan Fungsi & Kegunaan */}
                <div>
                  <h2 className="text-base font-extrabold text-forest mb-2">
                    Fungsi & Kegunaan Fitur
                  </h2>
                  <p className="text-sm sm:text-base text-textMuted leading-relaxed">
                    {feature.functionExplanation}
                  </p>
                </div>

                {/* Poin Utama */}
                <div>
                  <h2 className="text-base font-extrabold text-forest mb-3">
                    Poin Informasi Utama
                  </h2>
                  <ul className="space-y-2.5">
                    {feature.benefits.map((point, idx) => (
                      <li key={idx} className="flex items-start gap-2.5 text-sm text-textMuted">
                        <CheckCircle2 className="w-4 h-4 text-forest shrink-0 mt-0.5" />
                        <span>{point}</span>
                      </li>
                    ))}
                  </ul>
                </div>

                {/* Peran Pengguna Terkait */}
                <div className="pt-5 border-t border-slate-100">
                  <div className="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-textMuted mb-3">
                    <Users className="w-4 h-4 text-forest" />
                    <span>Peran Pengguna Terkait</span>
                  </div>
                  <div className="flex flex-wrap gap-2">
                    {feature.roles.map((role, idx) => (
                      <span
                        key={idx}
                        className="text-xs font-semibold text-forest bg-bgMint border border-softGreen px-3 py-1.5 rounded-full"
                      >
                        {role}
                      </span>
                    ))}
                  </div>
                </div>

                <div className="flex items-center gap-2 text-xs text-textMuted bg-slate-50 px-4 py-3 rounded-xl border border-slate-100">
                  <ShieldCheck className="w-4 h-4 text-forest shrink-0" />
                  <span>
                    Halaman ini merupakan dokumentasi informasi fitur Sistem Desa Terpadu dan tidak menyediakan akses langsung ke modul operasional internal.
                  </span>
                </div>
              </div>
            </article>
          )}
        </div>
      </main>
    </div>
  );
};
