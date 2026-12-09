import React, { useState } from 'react';
import {
  ArrowRight,
  Calendar,
  CheckCircle2,
  Clock,
  FileText,
  Landmark,
  Megaphone,
  UserCheck,
  Users,
  X,
} from 'lucide-react';
import {
  PengumumanItem,
  PortalDesaData,
} from '../services/portalService';

interface PortalDesaSectionsProps {
  portalData: PortalDesaData | null;
  isLoading?: boolean;
  onOpenLogin?: () => void;
}

function getInitials(name: string): string {
  return name
    .split(/\s+/)
    .filter(Boolean)
    .slice(0, 2)
    .map((part) => part[0]?.toUpperCase() || '')
    .join('');
}

export const PortalDesaSections: React.FC<PortalDesaSectionsProps> = ({
  portalData,
  isLoading = false,
  onOpenLogin,
}) => {
  const [selectedPengumuman, setSelectedPengumuman] = useState<PengumumanItem | null>(null);

  const perangkat = portalData?.perangkat_desa ?? [];
  const pengumuman = portalData?.pengumuman ?? [];
  const layanan = portalData?.layanan_surat ?? [];
  const tentang = portalData?.tentang;
  const hasTentangDetails = Boolean(
    tentang?.sejarah ||
      tentang?.visi ||
      (tentang?.misi && tentang.misi.length > 0) ||
      tentang?.potensi
  );

  return (
    <>
      {/* 1. Profil, Sejarah, Visi Misi & Potensi Desa (jika tersedia dari backend) */}
      {hasTentangDetails && (
        <section id="profil-desa" className="py-16 md:py-20 bg-bgMint border-t border-emerald-100/80">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div className="text-center max-w-2xl mx-auto mb-12">
              <span className="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-forest bg-softGreen px-3 py-1 rounded-full mb-3">
                <Landmark className="w-3.5 h-3.5" />
                Profil & Potensi Desa
              </span>
              <h2 className="text-2xl sm:text-3xl font-extrabold text-forest tracking-tight">
                {tentang?.judul || portalData?.nama_desa || 'Profil Desa'}
              </h2>
              {tentang?.deskripsi && (
                <p className="mt-3 text-textMuted text-sm sm:text-base leading-relaxed">
                  {tentang.deskripsi}
                </p>
              )}
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
              {tentang?.sejarah && (
                <div className="bg-white rounded-2xl p-6 border border-emerald-100 shadow-soft">
                  <h3 className="text-base font-bold text-forest mb-2">Sejarah Desa</h3>
                  <p className="text-sm text-textMuted leading-relaxed whitespace-pre-line">
                    {tentang.sejarah}
                  </p>
                </div>
              )}

              {tentang?.potensi && (
                <div className="bg-white rounded-2xl p-6 border border-emerald-100 shadow-soft">
                  <h3 className="text-base font-bold text-forest mb-2">Potensi Desa</h3>
                  <p className="text-sm text-textMuted leading-relaxed whitespace-pre-line">
                    {tentang.potensi}
                  </p>
                </div>
              )}

              {tentang?.visi && (
                <div className="bg-white rounded-2xl p-6 border border-emerald-100 shadow-soft">
                  <h3 className="text-base font-bold text-forest mb-2">Visi</h3>
                  <p className="text-sm text-textMuted leading-relaxed">
                    {tentang.visi}
                  </p>
                </div>
              )}

              {tentang?.misi && tentang.misi.length > 0 && (
                <div className="bg-white rounded-2xl p-6 border border-emerald-100 shadow-soft">
                  <h3 className="text-base font-bold text-forest mb-3">Misi</h3>
                  <ul className="space-y-2">
                    {tentang.misi.map((item, idx) => (
                      <li key={idx} className="flex items-start gap-2.5 text-sm text-textMuted">
                        <CheckCircle2 className="w-4 h-4 text-forest shrink-0 mt-0.5" />
                        <span>{item}</span>
                      </li>
                    ))}
                  </ul>
                </div>
              )}
            </div>
          </div>
        </section>
      )}

      {/* 2. Pengumuman Resmi Desa */}
      <section id="pengumuman" className="py-16 md:py-20 bg-white border-t border-emerald-100/80">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
              <span className="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-forest bg-softGreen px-3 py-1 rounded-full mb-3">
                <Megaphone className="w-3.5 h-3.5" />
                Informasi Publik
              </span>
              <h2 className="text-2xl sm:text-3xl font-extrabold text-forest tracking-tight">
                Pengumuman Resmi Desa
              </h2>
            </div>
            <p className="text-xs sm:text-sm text-textMuted max-w-md">
              Informasi kegiatan, jadwal pelayanan, dan pemberitahuan resmi yang dikelola oleh pemerintah desa.
            </p>
          </div>

          {isLoading ? (
            <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
              {[1, 2, 3].map((n) => (
                <div key={n} className="h-44 rounded-2xl bg-bgMint/70 animate-pulse border border-emerald-100" />
              ))}
            </div>
          ) : pengumuman.length > 0 ? (
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
              {pengumuman.map((item) => (
                <article
                  key={item.id}
                  className="group bg-bgMint/40 rounded-2xl border border-emerald-100 overflow-hidden shadow-soft hover:shadow-card-hover hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between"
                >
                  <div>
                    {item.gambar_url && (
                      <div className="aspect-video w-full overflow-hidden bg-emerald-50">
                        <img
                          src={item.gambar_url}
                          alt={item.judul}
                          className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                        />
                      </div>
                    )}
                    <div className="p-6">
                      <div className="flex flex-wrap items-center gap-2 mb-3">
                        <span className="text-[11px] font-bold uppercase tracking-wider text-forest bg-lime/30 px-2.5 py-0.5 rounded-full">
                          {item.label || 'Pengumuman'}
                        </span>
                        {item.tanggal && (
                          <span className="inline-flex items-center gap-1 text-xs text-textMuted">
                            <Calendar className="w-3.5 h-3.5" />
                            {item.tanggal}
                          </span>
                        )}
                        {item.waktu && (
                          <span className="inline-flex items-center gap-1 text-xs text-textMuted">
                            <Clock className="w-3.5 h-3.5" />
                            {item.waktu}
                          </span>
                        )}
                      </div>

                      <h3 className="text-base sm:text-lg font-bold text-forest mb-2 leading-snug">
                        {item.judul}
                      </h3>
                      {item.ringkasan && (
                        <p className="text-sm text-textMuted leading-relaxed line-clamp-3">
                          {item.ringkasan}
                        </p>
                      )}
                    </div>
                  </div>

                  {item.isi && (
                    <div className="px-6 pb-5 pt-2">
                      <button
                        type="button"
                        onClick={() => setSelectedPengumuman(item)}
                        className="inline-flex items-center gap-1.5 text-xs font-bold text-forest hover:text-lime-hover transition-colors cursor-pointer"
                      >
                        <span>Baca Selengkapnya</span>
                        <ArrowRight className="w-3.5 h-3.5" />
                      </button>
                    </div>
                  )}
                </article>
              ))}
            </div>
          ) : (
            <div className="rounded-2xl border border-dashed border-emerald-200 bg-bgMint/40 p-8 text-center">
              <Megaphone className="w-8 h-8 text-forest/50 mx-auto mb-2" />
              <p className="text-sm font-semibold text-forest">
                Belum ada pengumuman aktif yang dipublikasikan.
              </p>
              <p className="text-xs text-textMuted mt-1">
                Pengumuman resmi akan tampil otomatis setelah dipublikasikan melalui pengaturan portal desa.
              </p>
            </div>
          )}
        </div>
      </section>

      {/* 3. Struktur Organisasi / Perangkat Desa Aktif */}
      <section id="perangkat" className="py-16 md:py-20 bg-bgMint border-t border-emerald-100/80">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="text-center max-w-2xl mx-auto mb-12">
            <span className="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-forest bg-softGreen px-3 py-1 rounded-full mb-3">
              <Users className="w-3.5 h-3.5" />
              Pemerintahan Desa
            </span>
            <h2 className="text-2xl sm:text-3xl font-extrabold text-forest tracking-tight">
              Struktur Perangkat Desa Aktif
            </h2>
            <p className="mt-2.5 text-sm sm:text-base text-textMuted">
              Daftar perangkat desa aktif yang melayani administrasi dan tata kelola pemerintahan desa.
            </p>
          </div>

          {isLoading ? (
            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
              {[1, 2, 3, 4].map((n) => (
                <div key={n} className="h-52 rounded-2xl bg-white/80 animate-pulse border border-emerald-100" />
              ))}
            </div>
          ) : perangkat.length > 0 ? (
            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
              {perangkat.map((item) => (
                <div
                  key={item.id}
                  className="bg-white rounded-2xl p-6 border border-emerald-100 shadow-soft hover:shadow-card-hover hover:-translate-y-1 transition-all duration-300 text-center"
                >
                  <div className="w-20 h-20 rounded-2xl mx-auto mb-4 overflow-hidden bg-forest text-lime flex items-center justify-center font-extrabold text-xl shadow-sm">
                    {item.foto_url ? (
                      <img
                        src={item.foto_url}
                        alt={item.nama}
                        className="w-full h-full object-cover"
                      />
                    ) : (
                      <span>{getInitials(item.nama) || <UserCheck className="w-7 h-7" />}</span>
                    )}
                  </div>
                  <h3 className="text-base font-bold text-forest leading-snug">
                    {item.nama}
                  </h3>
                  <p className="mt-1 text-xs font-semibold text-textMuted uppercase tracking-wide">
                    {item.jabatan}
                  </p>
                </div>
              ))}
            </div>
          ) : (
            <div className="rounded-2xl border border-dashed border-emerald-200 bg-white/80 p-8 text-center">
              <Users className="w-8 h-8 text-forest/50 mx-auto mb-2" />
              <p className="text-sm font-semibold text-forest">
                Data struktur perangkat desa belum tersedia untuk ditampilkan.
              </p>
              <p className="text-xs text-textMuted mt-1">
                Hanya perangkat desa aktif yang diizinkan tampil di portal publik yang akan muncul di sini.
              </p>
            </div>
          )}
        </div>
      </section>

      {/* 4. Layanan Surat Aktif */}
      <section id="layanan-desa" className="py-16 md:py-20 bg-white border-t border-emerald-100/80">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
              <span className="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-forest bg-softGreen px-3 py-1 rounded-full mb-3">
                <FileText className="w-3.5 h-3.5" />
                Layanan Administrasi
              </span>
              <h2 className="text-2xl sm:text-3xl font-extrabold text-forest tracking-tight">
                Layanan Surat Aktif
              </h2>
            </div>
            <p className="text-xs sm:text-sm text-textMuted max-w-md">
              Jenis surat resmi yang aktif dan dapat diajukan secara mandiri oleh warga desa.
            </p>
          </div>

          {isLoading ? (
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
              {[1, 2, 3].map((n) => (
                <div key={n} className="h-48 rounded-2xl bg-bgMint/70 animate-pulse border border-emerald-100" />
              ))}
            </div>
          ) : layanan.length > 0 ? (
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
              {layanan.map((item) => (
                <div
                  key={item.id}
                  className="bg-bgMint/40 rounded-2xl p-6 border border-emerald-100 shadow-soft hover:shadow-card-hover hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between"
                >
                  <div>
                    <div className="flex items-center justify-between gap-2 mb-3">
                      <div className="w-10 h-10 rounded-xl bg-forest text-lime flex items-center justify-center">
                        <FileText className="w-5 h-5" />
                      </div>
                      {item.kode_surat && (
                        <span className="text-[11px] font-bold uppercase tracking-wider bg-softGreen text-forest px-2.5 py-1 rounded-full">
                          {item.kode_surat}
                        </span>
                      )}
                    </div>
                    <h3 className="text-base sm:text-lg font-bold text-forest mb-2">
                      {item.nama_surat}
                    </h3>
                    {item.deskripsi && (
                      <p className="text-xs sm:text-sm text-textMuted leading-relaxed mb-4">
                        {item.deskripsi}
                      </p>
                    )}

                    {item.persyaratan && item.persyaratan.length > 0 && (
                      <div className="pt-3 border-t border-emerald-100/80">
                        <p className="text-[11px] font-bold uppercase tracking-wider text-forest mb-2">
                          Persyaratan
                        </p>
                        <ul className="space-y-1.5">
                          {item.persyaratan.slice(0, 4).map((syarat, idx) => (
                            <li key={idx} className="flex items-start gap-2 text-xs text-textMuted">
                              <CheckCircle2 className="w-3.5 h-3.5 text-forest shrink-0 mt-0.5" />
                              <span>{syarat}</span>
                            </li>
                          ))}
                        </ul>
                      </div>
                    )}
                  </div>

                  <div className="mt-5 pt-4 border-t border-emerald-100/80">
                    <button
                      type="button"
                      onClick={onOpenLogin}
                      className="w-full py-2.5 px-4 rounded-xl bg-forest text-lime font-bold text-xs sm:text-sm hover:bg-forest-light transition-colors flex items-center justify-center gap-2 cursor-pointer"
                    >
                      <span>Ajukan Surat</span>
                      <ArrowRight className="w-4 h-4" />
                    </button>
                  </div>
                </div>
              ))}
            </div>
          ) : (
            <div className="rounded-2xl border border-dashed border-emerald-200 bg-bgMint/40 p-8 text-center">
              <FileText className="w-8 h-8 text-forest/50 mx-auto mb-2" />
              <p className="text-sm font-semibold text-forest">
                Daftar layanan surat aktif belum tersedia.
              </p>
              <p className="text-xs text-textMuted mt-1">
                Layanan surat yang berstatus aktif pada database desa akan ditampilkan di bagian ini.
              </p>
            </div>
          )}
        </div>
      </section>

      {/* Modal Detail Pengumuman */}
      {selectedPengumuman && (
        <div
          className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#04221C]/80 backdrop-blur-sm"
          role="dialog"
          aria-modal="true"
          aria-label={selectedPengumuman.judul}
          onClick={() => setSelectedPengumuman(null)}
        >
          <div
            className="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-8 shadow-2xl border border-emerald-100 relative max-h-[85vh] overflow-y-auto"
            onClick={(e) => e.stopPropagation()}
          >
            <button
              type="button"
              onClick={() => setSelectedPengumuman(null)}
              className="absolute top-5 right-5 w-9 h-9 rounded-xl bg-bgMint text-forest hover:bg-softGreen flex items-center justify-center cursor-pointer"
              aria-label="Tutup pengumuman"
            >
              <X className="w-5 h-5" />
            </button>

            <span className="inline-block text-[11px] font-bold uppercase tracking-wider bg-lime/30 text-forest px-2.5 py-0.5 rounded-full mb-3">
              {selectedPengumuman.label || 'Pengumuman'}
            </span>
            <h3 className="text-xl font-extrabold text-forest pr-8">
              {selectedPengumuman.judul}
            </h3>
            {(selectedPengumuman.tanggal || selectedPengumuman.waktu) && (
              <div className="flex flex-wrap items-center gap-3 mt-2 text-xs text-textMuted">
                {selectedPengumuman.tanggal && (
                  <span className="inline-flex items-center gap-1">
                    <Calendar className="w-3.5 h-3.5" />
                    {selectedPengumuman.tanggal}
                  </span>
                )}
                {selectedPengumuman.waktu && (
                  <span className="inline-flex items-center gap-1">
                    <Clock className="w-3.5 h-3.5" />
                    {selectedPengumuman.waktu}
                  </span>
                )}
              </div>
            )}

            {selectedPengumuman.gambar_url && (
              <img
                src={selectedPengumuman.gambar_url}
                alt={selectedPengumuman.judul}
                className="w-full rounded-2xl mt-4 object-cover max-h-64"
              />
            )}

            <p className="mt-4 text-sm text-textMuted leading-relaxed whitespace-pre-line">
              {selectedPengumuman.isi || selectedPengumuman.ringkasan}
            </p>
          </div>
        </div>
      )}
    </>
  );
};
