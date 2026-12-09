import React from 'react';
import { FilePlus2, ClipboardCheck, Stamp, QrCode, ArrowRight } from 'lucide-react';

export const Workflow: React.FC = () => {
  const steps = [
    {
      step: '01',
      title: 'Pengajuan Masyarakat',
      desc: 'Warga login dengan NIK & PIN, memilih jenis surat, memvalidasi kelayakan, dan mengunggah berkas persyaratan (status Menunggu).',
      icon: FilePlus2,
      tag: 'Masyarakat',
    },
    {
      step: '02',
      title: 'Verifikasi Sekretariat',
      desc: 'Sekretariat Desa memeriksa kelengkapan berkas lalu meneruskan ke Kepala Desa, mengembalikan untuk perbaikan, atau menolak pengajuan.',
      icon: ClipboardCheck,
      tag: 'Sekdes / Staf',
    },
    {
      step: '03',
      title: 'Persetujuan Kepala Desa',
      desc: 'Kepala Desa meninjau pengajuan Menunggu Kades dan memberikan persetujuan akhir untuk menerbitkan nomor surat, PDF, dan QR Code resmi.',
      icon: Stamp,
      tag: 'Kepala Desa',
    },
    {
      step: '04',
      title: 'Unduh & Verifikasi QR',
      desc: 'Warga mengunduh PDF surat resmi berstatus Disetujui, sementara keaslian surat dapat diperiksa publik melalui halaman verifikasi QR.',
      icon: QrCode,
      tag: 'Publik & Arsip',
    },
  ];

  return (
    <section id="alur" className="py-20 md:py-28 primary-grid-bg relative overflow-hidden border-t border-emerald-900/5">
      <div className="absolute -bottom-24 -right-24 w-80 h-80 bg-lime/20 rounded-full blur-3xl pointer-events-none" />
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        {/* Section Header */}
        <div className="text-center max-w-2xl mx-auto mb-16">
          <h2 className="text-2xl sm:text-3xl md:text-4xl font-extrabold text-forest tracking-tight">
            Proses Administrasi yang Lebih Terstruktur
          </h2>
          <p className="mt-3 text-textMuted text-sm sm:text-base leading-relaxed">
            Empat tahapan terpadu yang memastikan data penduduk terkelola dengan tertib, aman, dan dapat dipertanggungjawabkan.
          </p>
        </div>

        {/* Workflow Steps Container with Connecting Line */}
        <div className="relative">
          {/* Desktop Connecting Line */}
          <div className="hidden lg:block absolute top-1/2 left-12 right-12 h-1 bg-gradient-to-r from-forest via-lime to-forest -translate-y-12 z-0 opacity-40"></div>

          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 relative z-10">
            {steps.map((item, index) => {
              const Icon = item.icon;
              return (
                <div
                  key={index}
                  className="group bg-white/95 backdrop-blur-sm rounded-2xl p-6 border border-emerald-100 hover:border-lime shadow-soft hero-card-interactive flex flex-col justify-between relative overflow-hidden"
                >
                  <div className="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-forest via-lime to-forest opacity-0 group-hover:opacity-100 transition-opacity" />
                  <div>
                    {/* Step Number & Icon */}
                    <div className="flex items-center justify-between mb-5">
                      <span className="text-2xl sm:text-3xl font-extrabold font-mono text-lime-hover group-hover:text-forest transition-colors">
                        {item.step}
                      </span>
                      <div className="w-12 h-12 rounded-xl bg-forest text-lime flex items-center justify-center shadow-md group-hover:scale-110 transition-transform">
                        <Icon className="w-5 h-5 stroke-[2.2]" />
                      </div>
                    </div>

                    {/* Step Badge */}
                    <span className="inline-block text-[10px] font-bold uppercase tracking-wider text-forest bg-bgMint px-2.5 py-1 rounded-md mb-2.5 border border-softGreen">
                      {item.tag}
                    </span>

                    {/* Title */}
                    <h3 className="text-base sm:text-lg font-bold text-forest mb-2">
                      {item.title}
                    </h3>

                    {/* Description */}
                    <p className="text-xs sm:text-sm text-textMuted leading-relaxed">
                      {item.desc}
                    </p>
                  </div>

                  {/* Flow Arrow (Mobile / Card indicator) */}
                  <div className="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-textMuted group-hover:text-forest transition-colors">
                    <span>Langkah {item.step}</span>
                    <ArrowRight className="w-4 h-4 text-lime group-hover:translate-x-1 transition-transform" />
                  </div>
                </div>
              );
            })}
          </div>
        </div>

      </div>
    </section>
  );
};

