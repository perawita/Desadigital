import React from 'react';
import { 
  PackagePricingConfig, 
  BillingDuration 
} from '../Pricing';
import { 
  Check, 
  ArrowRight, 
  ArrowLeft, 
  X, 
  ShieldCheck, 
  MessageCircle, 
  FileText
} from 'lucide-react';
import { PaymentMethodOption } from '../../types/checkout';

interface OrderSummaryCardProps {
  pkg: PackagePricingConfig;
  duration: BillingDuration;
  onDurationChange: (duration: BillingDuration) => void;
  budgetAmount?: string;
  onBudgetChange?: (value: string) => void;
  subdomain?: string;
  selectedPayment?: PaymentMethodOption;
  onPayNow: () => void; // Triggers action or WhatsApp redirect
  onBackToPricing: () => void;
  onCancelOrder: () => void;
  isProcessing?: boolean;
  step?: 2 | 3 | 4;
  onNextStep?: () => void;
  onPrevStep?: () => void;
}

export const OrderSummaryCard: React.FC<OrderSummaryCardProps> = ({
  pkg: _pkg,
  duration,
  onDurationChange: _onDurationChange,
  budgetAmount,
  onBudgetChange,
  subdomain,
  onPayNow,
  onBackToPricing,
  onCancelOrder,
  isProcessing = false,
  step = 2,
  onNextStep,
  onPrevStep,
}) => {
  const parsedBudget = Number((budgetAmount || '').replace(/[^0-9]/g, '')) || 0;

  const formatRupiah = (num: number) => {
    return 'Rp' + num.toLocaleString('id-ID');
  };

  return (
    <div className="bg-white rounded-2xl border border-slate-200 p-4 sm:p-6 shadow-soft lg:sticky lg:top-24">
      {/* Header Ringkasan Pengajuan */}
      <div className="pb-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
        <div>
          <h3 className="text-lg font-extrabold text-forest">Ringkasan Pengajuan</h3>
          <p className="text-xs text-textMuted mt-0.5">Pengajuan SK &amp; Pendaftaran Tenant Desa</p>
        </div>
        <span className="text-[10px] font-extrabold uppercase px-2.5 py-1 rounded-full bg-softGreen text-forest border border-lime/50">
          Multi-Tenant
        </span>
      </div>

      {/* Detail Pengajuan */}
      <div className="py-4 border-b border-slate-100">
        <div>
          <h4 className="text-base font-extrabold text-forest">Sewa Web Sistem Desa Terpadu</h4>
          <p className="text-xs text-textMuted mt-1 leading-relaxed">
            Ajukan permohonan aktivasi subdomain desa dan cantumkan nilai anggaran sewa web yang dimiliki desa.
          </p>
          {subdomain && (
            <p className="text-xs font-mono font-bold text-emerald-700 mt-2">
              {subdomain}.desaku.store
            </p>
          )}
        </div>

        {/* Durasi Sewa: Hanya Per Tahun */}
        <div className="mt-4">
          <label className="text-xs font-bold text-forest block mb-2">
            Durasi Sewa Web:
          </label>
          <div className="py-2.5 px-3 rounded-xl text-xs font-bold bg-forest text-lime border-2 border-forest shadow-sm flex items-center justify-between">
            <span>12 Bulan (Per Tahun)</span>
            <span className="text-[10px] font-extrabold uppercase">Tahunan</span>
          </div>
        </div>
      </div>

      {/* Rincian Anggaran Sewa Web */}
      <div className="py-4 border-b border-slate-100 space-y-2.5 text-xs">
        <div className="flex justify-between items-center text-textMuted">
          <span>Durasi Pengajuan</span>
          <span className="font-semibold text-forest">{duration === '12' ? '12 Bulan (Tahunan)' : `${duration} Bulan`}</span>
        </div>

        <div className="flex justify-between items-center text-textMuted">
          <span>Konsultasi &amp; Setup Instansi SID</span>
          <span className="font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded">
            GRATIS
          </span>
        </div>

        <div className="pt-2 border-t border-dashed border-slate-200 space-y-2">
          <div className="flex justify-between items-baseline">
            <span className="text-sm font-extrabold text-forest">Nilai Anggaran Desa</span>
            <span className="text-xl sm:text-2xl font-black text-forest">
              {parsedBudget > 0 ? formatRupiah(parsedBudget) : 'Rp0'}
            </span>
          </div>
          {onBudgetChange && (
            <div className="flex items-center">
              <span className="px-2.5 py-2 rounded-l-xl border border-r-0 border-slate-200 bg-slate-100 text-xs font-bold text-forest">
                Rp
              </span>
              <input
                type="text"
                inputMode="numeric"
                value={budgetAmount ? Number(budgetAmount).toLocaleString('id-ID') : ''}
                onChange={(e) => onBudgetChange(e.target.value.replace(/[^0-9]/g, ''))}
                placeholder="Masukkan nominal anggaran sewa"
                className="w-full px-3 py-2 rounded-r-xl border border-slate-200 focus:border-forest focus:ring-2 focus:ring-lime/30 bg-slate-50/50 focus:bg-white text-xs font-mono font-bold outline-none text-forest"
              />
            </div>
          )}
        </div>

        {/* Metode Saluran: WhatsApp Official */}
        <div className="mt-3 p-3 rounded-xl bg-emerald-50/80 border border-emerald-200 flex items-center justify-between">
          <div className="flex items-center gap-2.5">
            <div className="w-8 h-8 rounded-lg bg-[#25D366] text-white flex items-center justify-center shrink-0 shadow-xs">
              <MessageCircle className="w-5 h-5 fill-white text-[#25D366]" />
            </div>
            <div>
              <span className="text-xs font-extrabold text-forest block leading-none">
                WhatsApp Official Desa
              </span>
              <span className="text-[10px] text-emerald-700 font-semibold mt-0.5 block">
                Konfirmasi & Invoice Manual
              </span>
            </div>
          </div>
          <span className="text-[10px] text-emerald-700 font-bold bg-white px-2 py-1 rounded-md border border-emerald-200 flex items-center gap-1 shrink-0">
            <Check className="w-3 h-3 stroke-[3]" /> Terpilih
          </span>
        </div>
      </div>

      {/* Tombol Aksi Utama Sesuai Tahap */}
      <div className="pt-5 space-y-2.5">
        {step === 2 ? (
          <button
            type="button"
            onClick={onNextStep || onPayNow}
            disabled={isProcessing}
            className="w-full py-4 px-4 rounded-xl bg-forest hover:bg-forest/90 text-lime font-black text-sm transition-all duration-200 shadow-md shadow-forest/20 flex items-center justify-center gap-2.5 cursor-pointer group disabled:opacity-60"
          >
            {isProcessing ? (
              <div className="flex items-center gap-2">
                <div className="w-4 h-4 border-2 border-lime border-t-transparent rounded-full animate-spin" />
                <span>Menyimpan Data User...</span>
              </div>
            ) : (
              <>
                <span>Lanjutkan ke Konfirmasi Desa</span>
                <ArrowRight className="w-4 h-4 group-hover:translate-x-1 transition-transform" />
              </>
            )}
          </button>
        ) : step === 3 ? (
          <button
            type="button"
            onClick={onNextStep || onPayNow}
            disabled={isProcessing}
            className="w-full py-4 px-4 rounded-xl bg-forest hover:bg-forest/90 text-lime font-black text-sm transition-all duration-200 shadow-md shadow-forest/20 flex items-center justify-center gap-2.5 cursor-pointer group disabled:opacity-60"
          >
            {isProcessing ? (
              <div className="flex items-center gap-2">
                <div className="w-4 h-4 border-2 border-lime border-t-transparent rounded-full animate-spin" />
                <span>Mendaftarkan Instansi...</span>
              </div>
            ) : (
              <>
                <span>Lanjutkan ke Buat Password</span>
                <ArrowRight className="w-4 h-4 group-hover:translate-x-1 transition-transform" />
              </>
            )}
          </button>
        ) : (
          <button
            type="button"
            onClick={onPayNow}
            disabled={isProcessing}
            className="w-full py-4 px-4 rounded-xl bg-[#25D366] hover:bg-[#20ba59] text-white font-black text-sm transition-all duration-200 shadow-md shadow-emerald-500/20 flex items-center justify-center gap-2.5 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed group"
          >
            {isProcessing ? (
              <div className="flex items-center gap-2">
                <div className="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin" />
                <span>Menyimpan Password & Selesai...</span>
              </div>
            ) : (
              <>
                <MessageCircle className="w-5 h-5 fill-white text-[#25D366]" />
                <span>Simpan &amp; Ajukan ({formatRupiah(parsedBudget)})</span>
                <ArrowRight className="w-4 h-4 group-hover:translate-x-1 transition-transform" />
              </>
            )}
          </button>
        )}

        {/* Tombol Navigasi Sekunder */}
        <div className="grid grid-cols-2 gap-2 pt-1">
          {step === 4 ? (
            <button
              type="button"
              onClick={onPrevStep}
              className="w-full py-2.5 px-3 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition-colors flex items-center justify-center gap-1.5 cursor-pointer"
            >
              <ArrowLeft className="w-3.5 h-3.5" />
              <span>Data Instansi</span>
            </button>
          ) : step === 3 ? (
            <button
              type="button"
              onClick={onPrevStep}
              className="w-full py-2.5 px-3 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition-colors flex items-center justify-center gap-1.5 cursor-pointer"
            >
              <ArrowLeft className="w-3.5 h-3.5" />
              <span>Data User</span>
            </button>
          ) : (
            <button
              type="button"
              onClick={onBackToPricing}
              className="w-full py-2.5 px-3 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition-colors flex items-center justify-center gap-1.5 cursor-pointer"
            >
              <ArrowLeft className="w-3.5 h-3.5" />
              <span>Pilih Paket</span>
            </button>
          )}

          <button
            type="button"
            onClick={onCancelOrder}
            className="w-full py-2.5 px-3 rounded-lg border border-rose-200 bg-rose-50/50 hover:bg-rose-100/60 text-rose-700 text-xs font-bold transition-colors flex items-center justify-center gap-1.5 cursor-pointer"
          >
            <X className="w-3.5 h-3.5" />
            <span>Batalkan</span>
          </button>
        </div>
      </div>

      {/* Informasi Layanan Platform */}
      <div className="mt-5 pt-4 border-t border-slate-100 space-y-2 text-[11px] text-textMuted">
        <div className="flex items-center gap-2 text-emerald-700 font-medium">
          <ShieldCheck className="w-4 h-4 text-emerald-600 shrink-0" />
          <span>Terhubung langsung dengan Tim Teknis &amp; Layanan Desaku</span>
        </div>
        <div className="flex items-center gap-2 text-slate-600 font-medium">
          <FileText className="w-4 h-4 text-slate-500 shrink-0" />
          <span>Invoice &amp; bukti transaksi layanan diterbitkan oleh penyedia platform</span>
        </div>
      </div>
    </div>
  );
};
