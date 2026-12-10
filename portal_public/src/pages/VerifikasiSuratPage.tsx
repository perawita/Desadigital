import React, { useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import {
  ArrowLeft,
  CheckCircle2,
  FileCheck2,
  QrCode,
  Search,
  ShieldAlert,
  ShieldCheck,
  XCircle,
} from 'lucide-react';
import { verifySuratByKode, VerifikasiSuratResult } from '../services/verifikasiService';

export const VerifikasiSuratPage: React.FC = () => {
  const { kode } = useParams<{ kode?: string }>();
  const navigate = useNavigate();

  const [inputKode, setInputKode] = useState<string>(kode || '');
  const [loading, setLoading] = useState<boolean>(false);
  const [result, setResult] = useState<VerifikasiSuratResult | null>(null);

  useEffect(() => {
    if (kode && kode.trim()) {
      setInputKode(kode);
      void runVerification(kode);
    } else {
      setResult(null);
    }
  }, [kode]);

  const runVerification = async (targetKode: string) => {
    setLoading(true);
    try {
      const res = await verifySuratByKode(targetKode);
      setResult(res);
    } finally {
      setLoading(false);
    }
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    const cleaned = inputKode.trim();
    if (!cleaned) return;
    if (cleaned === kode) {
      void runVerification(cleaned);
    } else {
      navigate(`/verifikasi/${encodeURIComponent(cleaned)}`);
    }
  };

  return (
    <div className="min-h-screen bg-bgMint flex flex-col font-sans selection:bg-lime selection:text-forest">
      {/* Top Bar */}
      <header className="bg-forest border-b border-white/10 py-4 px-4 sm:px-6 lg:px-8 xl:px-10">
        <div className="w-full flex items-center justify-between">
          <button
            type="button"
            onClick={() => navigate('/')}
            className="flex items-center gap-2 text-xs sm:text-sm font-bold text-emerald-100 hover:text-white transition-colors cursor-pointer group"
          >
            <ArrowLeft className="w-4 h-4 group-hover:-translate-x-1 transition-transform" />
            <span>Kembali ke Beranda</span>
          </button>

          <div className="flex items-center gap-2">
            <QrCode className="w-4 h-4 text-lime" />
            <span className="text-xs text-lime font-semibold">
              Verifikasi Keaslian Surat QR
            </span>
          </div>
        </div>
      </header>

      {/* Main Content */}
      <main className="flex-1 flex items-center justify-center p-4 sm:p-6 lg:p-8 relative overflow-hidden">
        <div className="absolute top-1/4 left-1/4 w-96 h-96 bg-lime/10 rounded-full blur-3xl pointer-events-none" />
        <div className="absolute bottom-1/4 right-1/4 w-96 h-96 bg-emerald-700/10 rounded-full blur-3xl pointer-events-none" />

        <div className="relative z-10 w-full max-w-2xl space-y-6">
          {/* Header & Lookup Form */}
          <div className="bg-white rounded-3xl p-6 sm:p-8 border border-emerald-100 shadow-soft">
            <div className="flex items-center gap-3 mb-4">
              <div className="w-11 h-11 rounded-2xl bg-forest text-lime flex items-center justify-center shadow-sm">
                <ShieldCheck className="w-6 h-6" />
              </div>
              <div>
                <h1 className="text-xl sm:text-2xl font-extrabold text-forest tracking-tight">
                  Verifikasi Keaslian Surat Desa
                </h1>
                <p className="text-xs sm:text-sm text-textMuted">
                  Periksa keabsahan dokumen resmi yang diterbitkan melalui QR Code.
                </p>
              </div>
            </div>

            <form onSubmit={handleSubmit} className="mt-5 flex flex-col sm:flex-row gap-3">
              <div className="relative flex-1">
                <Search className="w-4 h-4 text-textMuted absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
                <input
                  type="text"
                  value={inputKode}
                  onChange={(e) => setInputKode(e.target.value)}
                  placeholder="Masukkan kode verifikasi QR surat..."
                  className="w-full pl-10 pr-4 py-3 rounded-xl border border-emerald-200 bg-bgMint/40 text-sm text-forest font-medium focus:outline-none focus:ring-2 focus:ring-forest/30 focus:border-forest"
                />
              </div>
              <button
                type="submit"
                disabled={loading || !inputKode.trim()}
                className="px-6 py-3 rounded-xl bg-forest text-lime font-bold text-sm hover:bg-forest-light disabled:opacity-50 transition-all cursor-pointer shrink-0"
              >
                {loading ? 'Memeriksa...' : 'Verifikasi'}
              </button>
            </form>
          </div>

          {/* Result Card */}
          {loading && (
            <div className="bg-white rounded-3xl p-8 border border-emerald-100 shadow-soft text-center space-y-3">
              <div className="w-10 h-10 border-4 border-forest/20 border-t-forest rounded-full animate-spin mx-auto" />
              <p className="text-sm font-semibold text-forest">
                Memeriksa keaslian dokumen pada server...
              </p>
            </div>
          )}

          {!loading && result && result.valid && result.data && (
            <div className="bg-white rounded-3xl p-6 sm:p-8 border-2 border-emerald-500/40 shadow-card-hover space-y-6">
              <div className="flex items-start gap-3.5 pb-5 border-b border-slate-100">
                <div className="w-11 h-11 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                  <CheckCircle2 className="w-6 h-6" />
                </div>
                <div>
                  <span className="inline-block text-[11px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800 px-2.5 py-0.5 rounded-full mb-1">
                    Dokumen Terverifikasi Asli
                  </span>
                  <h2 className="text-lg font-extrabold text-forest">
                    Surat Resmi Terdaftar di Sistem
                  </h2>
                  <p className="text-xs text-textMuted mt-0.5">{result.message}</p>
                </div>
              </div>

              <dl className="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div className="p-3.5 rounded-xl bg-bgMint/60 border border-emerald-100">
                  <dt className="text-[11px] font-bold uppercase tracking-wider text-textMuted">
                    Nomor Surat
                  </dt>
                  <dd className="mt-1 font-bold text-forest break-all">
                    {result.data.nomor_surat}
                  </dd>
                </div>

                <div className="p-3.5 rounded-xl bg-bgMint/60 border border-emerald-100">
                  <dt className="text-[11px] font-bold uppercase tracking-wider text-textMuted">
                    Jenis Surat
                  </dt>
                  <dd className="mt-1 font-bold text-forest">
                    {result.data.jenis_surat}
                  </dd>
                </div>

                <div className="p-3.5 rounded-xl bg-bgMint/60 border border-emerald-100">
                  <dt className="text-[11px] font-bold uppercase tracking-wider text-textMuted">
                    Tanggal Penerbitan
                  </dt>
                  <dd className="mt-1 font-bold text-forest">
                    {result.data.tanggal_terbit}
                  </dd>
                </div>

                <div className="p-3.5 rounded-xl bg-bgMint/60 border border-emerald-100">
                  <dt className="text-[11px] font-bold uppercase tracking-wider text-textMuted">
                    Pejabat Penerbit
                  </dt>
                  <dd className="mt-1 font-bold text-forest">
                    {result.data.pejabat_penerbit}
                  </dd>
                  {result.data.jabatan_pejabat && (
                    <span className="text-[11px] text-textMuted">
                      {result.data.jabatan_pejabat}
                    </span>
                  )}
                </div>
              </dl>

              <div className="flex items-center gap-2 text-xs text-textMuted bg-slate-50 px-4 py-3 rounded-xl border border-slate-100">
                <FileCheck2 className="w-4 h-4 text-forest shrink-0" />
                <span>
                  Demi privasi penduduk, data sensitif seperti NIK dan alamat lengkap tidak ditampilkan pada halaman verifikasi publik.
                </span>
              </div>
            </div>
          )}

          {!loading && result && !result.valid && (
            <div className="bg-white rounded-3xl p-6 sm:p-8 border-2 border-rose-200 shadow-soft">
              <div className="flex items-start gap-3.5">
                <div className="w-11 h-11 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                  {result.isOffline ? (
                    <ShieldAlert className="w-6 h-6" />
                  ) : (
                    <XCircle className="w-6 h-6" />
                  )}
                </div>
                <div>
                  <span className="inline-block text-[11px] font-bold uppercase tracking-wider bg-rose-100 text-rose-700 px-2.5 py-0.5 rounded-full mb-1">
                    {result.isOffline ? 'Koneksi Terkendala' : 'Tidak Valid / Tidak Ditemukan'}
                  </span>
                  <h2 className="text-lg font-extrabold text-slate-900">
                    {result.isOffline
                      ? 'Gagal Menghubungi Server Verifikasi'
                      : 'Surat Tidak Terdaftar atau Tidak Valid'}
                  </h2>
                  <p className="text-sm text-textMuted mt-1 leading-relaxed">
                    {result.message}
                  </p>
                </div>
              </div>
            </div>
          )}
        </div>
      </main>

      {/* Simple Footer */}
      <footer className="bg-forest-dark text-white/70 py-4 px-4 sm:px-6 lg:px-8 xl:px-10 text-center text-xs border-t border-white/5">
        <div className="w-full flex flex-col sm:flex-row items-center justify-between gap-2">
          <span>Copyright © 2026 Sistem Desa Terpadu. Verifikasi Dokumen Resmi Desa.</span>
          <span className="text-lime text-[11px] font-medium">Akses Publik Tanpa Login</span>
        </div>
      </footer>
    </div>
  );
};
