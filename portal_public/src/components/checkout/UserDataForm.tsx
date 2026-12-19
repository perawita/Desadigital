import React from 'react';
import { 
  User, 
  Mail, 
  Phone, 
  ArrowRight, 
  ArrowLeft,
  ShieldCheck,
  AlertCircle,
  Wallet
} from 'lucide-react';
import { BuyerInfo } from '../../types/checkout';

interface UserDataFormProps {
  buyerInfo: BuyerInfo;
  onChange: (field: keyof BuyerInfo, value: string) => void;
  errors?: Partial<Record<keyof BuyerInfo, string>>;
  onNext: () => void;
  onBackToPricing: () => void;
  onAutoFill?: (data: Partial<BuyerInfo>) => void;
  isSubmitting?: boolean;
  serverError?: string | null;
}

export const UserDataForm: React.FC<UserDataFormProps> = ({
  buyerInfo,
  onChange,
  errors = {},
  onNext,
  onBackToPricing,
  onAutoFill: _onAutoFill,
  isSubmitting = false,
  serverError = null,
}) => {
  return (
    <div className="bg-white rounded-2xl border border-slate-200 p-4 sm:p-6 lg:p-7 shadow-soft space-y-5 sm:space-y-6">
      {/* Header Tahap 2 */}
      <div className="pb-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
          <div className="flex flex-wrap items-center gap-2">
            <h3 className="text-base sm:text-lg font-extrabold text-forest">
              Data Pengguna & Pemesan
            </h3>
            <span className="text-[10px] font-extrabold uppercase px-2 py-0.5 bg-lime/20 text-forest rounded-full">
              Tahap 2 dari 5
            </span>
          </div>
          <p className="text-xs text-textMuted mt-1 leading-relaxed">
            Lengkapi data identitas pemohon untuk registrasi akun pengguna pengelola desa.
          </p>
        </div>
      </div>

      {/* Server Error Alert (jika ada respons error dari backend) */}
      {serverError && (
        <div className="p-3.5 rounded-xl bg-rose-50 border border-rose-200 flex items-start gap-2.5 text-xs text-rose-700 animate-fadeIn">
          <AlertCircle className="w-4 h-4 text-rose-500 shrink-0 mt-0.5" />
          <div className="space-y-0.5">
            <p className="font-bold">Gagal Mendaftarkan Pengguna:</p>
            <p className="text-rose-600 leading-relaxed">{serverError}</p>
          </div>
        </div>
      )}

      {/* Formulir Data User */}
      <div className="space-y-4 pt-1">
        {/* Row 1: Nama Depan (Wajib, maks 100 char) & Nama Belakang (Opsional, maks 100 char) */}
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
          {/* 1. Nama Depan (Required) */}
          <div className="space-y-1.5">
            <label className="text-xs font-bold text-forest flex items-center justify-between">
              <span className="flex items-center gap-1.5">
                <User className="w-3.5 h-3.5 text-textMuted" />
                <span>Nama Depan <span className="text-rose-500">*</span></span>
              </span>
              <span className="text-[10px] font-bold text-rose-500 bg-rose-50 px-2 py-0.5 rounded">Wajib</span>
            </label>
            <input
              type="text"
              maxLength={100}
              disabled={isSubmitting}
              value={buyerInfo.firstName}
              onChange={(e) => {
                const val = e.target.value;
                onChange('firstName', val);
                const full = `${val} ${buyerInfo.lastName || ''}`.trim();
                onChange('fullName', full);
              }}
              placeholder="Contoh: Budi"
              className={`w-full px-3.5 py-2.5 rounded-xl border text-xs sm:text-sm focus:outline-none focus:ring-2 transition-all ${
                errors.firstName
                  ? 'border-rose-400 bg-rose-50/30 focus:ring-rose-200'
                  : 'border-slate-200 focus:border-forest focus:ring-lime/30 bg-slate-50/50 focus:bg-white text-forest font-medium'
              } disabled:opacity-60`}
            />
            {errors.firstName ? (
              <p className="text-[11px] text-rose-500 font-medium">{errors.firstName}</p>
            ) : (
              <p className="text-[10px] text-textMuted">Disimpan ke kolom <code className="font-mono">nama_depan</code> & bagian depan <code className="font-mono">name</code></p>
            )}
          </div>

          {/* 2. Nama Belakang (Opsional) */}
          <div className="space-y-1.5">
            <label className="text-xs font-bold text-forest flex items-center justify-between">
              <span className="flex items-center gap-1.5">
                <User className="w-3.5 h-3.5 text-textMuted" />
                <span>Nama Belakang</span>
              </span>
              <span className="text-[10px] font-medium text-slate-500 bg-slate-100 px-2 py-0.5 rounded">Opsional</span>
            </label>
            <input
              type="text"
              maxLength={100}
              disabled={isSubmitting}
              value={buyerInfo.lastName || ''}
              onChange={(e) => {
                const val = e.target.value;
                onChange('lastName', val);
                const full = `${buyerInfo.firstName || ''} ${val}`.trim();
                onChange('fullName', full);
              }}
              placeholder="Contoh: Santoso"
              className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-forest focus:ring-2 focus:ring-lime/30 bg-slate-50/50 focus:bg-white text-xs sm:text-sm font-medium text-forest outline-none disabled:opacity-60"
            />
            <p className="text-[10px] text-textMuted">Disimpan ke kolom <code className="font-mono">nama_belakang</code> (bisa null)</p>
          </div>
        </div>

        {/* Row 2: Email (Wajib, format valid, unik) & Kontak (Wajib, maks 50 char) */}
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
          {/* 3. Email (Required) */}
          <div className="space-y-1.5">
            <label className="text-xs font-bold text-forest flex items-center justify-between">
              <span className="flex items-center gap-1.5">
                <Mail className="w-3.5 h-3.5 text-textMuted" />
                <span>Email Aktif <span className="text-rose-500">*</span></span>
              </span>
              <span className="text-[10px] font-bold text-rose-500 bg-rose-50 px-2 py-0.5 rounded">Wajib</span>
            </label>
            <input
              type="email"
              disabled={isSubmitting}
              value={buyerInfo.email}
              onChange={(e) => onChange('email', e.target.value)}
              placeholder="Contoh: budi.santoso@desa.id"
              className={`w-full px-3.5 py-2.5 rounded-xl border text-xs sm:text-sm focus:outline-none focus:ring-2 transition-all ${
                errors.email
                  ? 'border-rose-400 bg-rose-50/30 focus:ring-rose-200'
                  : 'border-slate-200 focus:border-forest focus:ring-lime/30 bg-slate-50/50 focus:bg-white text-forest font-medium'
              } disabled:opacity-60`}
            />
            {errors.email ? (
              <p className="text-[11px] text-rose-500 font-medium">{errors.email}</p>
            ) : (
              <p className="text-[10px] text-textMuted">Disimpan ke kolom <code className="font-mono">email</code> (harus unik di tabel users)</p>
            )}
          </div>

          {/* 4. Kontak / WhatsApp (Required, maks 50 char) */}
          <div className="space-y-1.5">
            <label className="text-xs font-bold text-forest flex items-center justify-between">
              <span className="flex items-center gap-1.5">
                <Phone className="w-3.5 h-3.5 text-textMuted" />
                <span>Kontak / WhatsApp <span className="text-rose-500">*</span></span>
              </span>
              <span className="text-[10px] font-bold text-rose-500 bg-rose-50 px-2 py-0.5 rounded">Wajib</span>
            </label>
            <input
              type="tel"
              maxLength={50}
              disabled={isSubmitting}
              value={buyerInfo.whatsapp}
              onChange={(e) => onChange('whatsapp', e.target.value)}
              placeholder="Contoh: 081234567890"
              className={`w-full px-3.5 py-2.5 rounded-xl border text-xs sm:text-sm focus:outline-none focus:ring-2 transition-all ${
                errors.whatsapp
                  ? 'border-rose-400 bg-rose-50/30 focus:ring-rose-200'
                  : 'border-slate-200 focus:border-forest focus:ring-lime/30 bg-slate-50/50 focus:bg-white text-forest font-medium'
              } disabled:opacity-60`}
            />
            {errors.whatsapp ? (
              <p className="text-[11px] text-rose-500 font-medium">{errors.whatsapp}</p>
            ) : (
              <p className="text-[10px] text-textMuted">Nomor aktif untuk koordinasi aktivasi layanan</p>
            )}
          </div>
        </div>

        {/* Row 3: Nilai Anggaran Sewa Web Desa */}
        <div className="space-y-1.5 pt-1">
          <label className="text-xs font-bold text-forest flex items-center justify-between">
            <span className="flex items-center gap-1.5">
              <Wallet className="w-3.5 h-3.5 text-textMuted" />
              <span>Nilai Anggaran Sewa Web Desa (Rp) <span className="text-rose-500">*</span></span>
            </span>
            <span className="text-[10px] font-bold text-rose-500 bg-rose-50 px-2 py-0.5 rounded">Wajib</span>
          </label>
          <div className="flex items-center">
            <span className="px-3 py-2.5 rounded-l-xl border border-r-0 border-slate-200 bg-slate-100 text-xs font-bold text-forest whitespace-nowrap">
              Rp
            </span>
            <input
              type="text"
              inputMode="numeric"
              disabled={isSubmitting}
              value={buyerInfo.budgetAmount ? Number(buyerInfo.budgetAmount).toLocaleString('id-ID') : ''}
              onChange={(e) => onChange('budgetAmount', e.target.value.replace(/[^0-9]/g, ''))}
              placeholder="Contoh: 5.000.000"
              className={`w-full px-3.5 py-2.5 rounded-r-xl border text-xs sm:text-sm font-mono font-bold focus:outline-none focus:ring-2 transition-all ${
                errors.budgetAmount
                  ? 'border-rose-400 bg-rose-50/30 focus:ring-rose-200'
                  : 'border-slate-200 focus:border-forest focus:ring-lime/30 bg-slate-50/50 focus:bg-white text-forest'
              } disabled:opacity-60`}
            />
          </div>
          {errors.budgetAmount ? (
            <p className="text-[11px] text-rose-500 font-medium">{errors.budgetAmount}</p>
          ) : (
            <p className="text-[10px] text-textMuted">Masukkan nilai anggaran yang dimiliki desa untuk menyewa web (per tahun).</p>
          )}
        </div>
      </div>

      {/* Security & Verification Banner */}
      <div className="p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex items-start gap-3 text-xs text-textMuted">
        <ShieldCheck className="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" />
        <p className="leading-relaxed text-[11px]">
          Akun user yang didaftarkan akan berstatus <strong>non-aktif (inactive)</strong> dengan peran <strong>tenant</strong> hingga proses aktivasi dan penerbitan faktur SID selesai diverifikasi.
        </p>
      </div>

      {/* Action Buttons */}
      <div className="pt-2 flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-slate-100">
        <button
          type="button"
          disabled={isSubmitting}
          onClick={onBackToPricing}
          className="w-full sm:w-auto px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition-all flex items-center justify-center gap-2 cursor-pointer disabled:opacity-50"
        >
          <ArrowLeft className="w-3.5 h-3.5" />
          <span>Kembali ke Beranda</span>
        </button>

        <button
          type="button"
          disabled={isSubmitting}
          onClick={onNext}
          className="w-full sm:w-auto px-6 py-3 rounded-xl bg-forest hover:bg-forest/90 text-lime font-black text-xs sm:text-sm shadow-md shadow-forest/20 flex items-center justify-center gap-2 transition-all cursor-pointer group disabled:opacity-70 disabled:cursor-not-allowed"
        >
          {isSubmitting ? (
            <div className="flex items-center gap-2">
              <div className="w-4 h-4 border-2 border-lime border-t-transparent rounded-full animate-spin" />
              <span>Menyimpan ke Database...</span>
            </div>
          ) : (
            <>
              <span>Lanjutkan ke Konfirmasi Desa</span>
              <ArrowRight className="w-4 h-4 group-hover:translate-x-1 transition-transform" />
            </>
          )}
        </button>
      </div>
    </div>
  );
};
