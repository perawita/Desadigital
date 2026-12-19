import React from 'react';
import { MapPin, Mail, Phone, Clock, ShieldCheck } from 'lucide-react';
import { PortalDesaData } from '../services/portalService';

interface FooterProps {
  portalData?: PortalDesaData | null;
}

export const Footer: React.FC<FooterProps> = ({ portalData }) => {
  return (
    <footer id="kontak" className="bg-forest-dark text-white border-t border-forest-light relative overflow-hidden">
      {/* Decorative Glow */}
      <div className="absolute bottom-0 right-0 w-96 h-96 bg-lime/5 rounded-full blur-3xl pointer-events-none"></div>

      <div className="w-full px-4 sm:px-6 lg:px-8 xl:px-10 py-10 lg:py-12 relative z-10">
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-8">
          
          {/* Kolom 1: Logo, Nama, Deskripsi */}
          <div className="lg:col-span-5 space-y-5">
            <div className="flex items-center gap-3">
              <img 
                src="/images/logo.png" 
                alt="Logo Sistem Desa Terpadu" 
                className="w-11 h-11 rounded-xl object-contain shadow-glow-lime shrink-0"
              />
              <div className="flex flex-col">
                <span className="font-extrabold text-xl text-white tracking-tight">
                  {portalData?.footer?.nama || portalData?.nama_desa || 'Sistem Desa Terpadu'}
                </span>
                <span className="text-xs text-lime font-medium tracking-wider uppercase">
                  Pemerintahan & Kependudukan
                </span>
              </div>
            </div>

            <p className="text-emerald-100/80 text-sm leading-relaxed max-w-sm">
              Platform tata kelola digital administrasi desa dan kependudukan untuk mewujudkan pelayanan publik yang cepat, transparan, dan akuntabel.
            </p>

            <div className="pt-2 flex items-center gap-3 text-xs text-emerald-200/70">
              <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-forest-surface border border-forest-light text-lime">
                <ShieldCheck className="w-3.5 h-3.5" />
                Sertifikasi Keamanan Data SIAK Desa
              </span>
            </div>
          </div>

          {/* Kolom 2: Navigasi */}
          <div className="lg:col-span-3 space-y-4">
            <h4 className="text-xs font-bold text-lime uppercase tracking-widest">
              Navigasi Halaman
            </h4>
            <ul className="space-y-2.5 text-sm">
              <li>
                <a 
                  href="#beranda" 
                  className="text-emerald-100/80 hover:text-white hover:translate-x-1 inline-flex items-center gap-1 transition-all"
                >
                  <span>Beranda</span>
                </a>
              </li>
              <li>
                <a 
                  href="#tentang" 
                  className="text-emerald-100/80 hover:text-white hover:translate-x-1 inline-flex items-center gap-1 transition-all"
                >
                  <span>Tentang Sistem</span>
                </a>
              </li>
              <li>
                <a 
                  href="#fitur" 
                  className="text-emerald-100/80 hover:text-white hover:translate-x-1 inline-flex items-center gap-1 transition-all"
                >
                  <span>Fitur Unggulan</span>
                </a>
              </li>
              <li>
                <a 
                  href="#keunggulan" 
                  className="text-emerald-100/80 hover:text-white hover:translate-x-1 inline-flex items-center gap-1 transition-all"
                >
                  <span>Keunggulan</span>
                </a>
              </li>
              <li>
                <a 
                  href="#statistik" 
                  className="text-emerald-100/80 hover:text-white hover:translate-x-1 inline-flex items-center gap-1 transition-all"
                >
                  <span>Statistik Desa</span>
                </a>
              </li>
              <li>
                <a 
                  href="#alur" 
                  className="text-emerald-100/80 hover:text-white hover:translate-x-1 inline-flex items-center gap-1 transition-all"
                >
                  <span>Alur Pelayanan</span>
                </a>
              </li>
              <li>
                <a 
                  href="/checkout" 
                  className="text-emerald-100/80 hover:text-white hover:translate-x-1 inline-flex items-center gap-1 transition-all"
                >
                  <span>Daftar Desa</span>
                </a>
              </li>
            </ul>
          </div>

          {/* Kolom 3: Informasi */}
          <div className="lg:col-span-4 space-y-4">
            <h4 className="text-xs font-bold text-lime uppercase tracking-widest">
              Informasi
            </h4>
            <ul className="space-y-3.5 text-sm text-emerald-100/90">
              <li className="flex items-start gap-3">
                <MapPin className="w-5 h-5 text-lime shrink-0 mt-0.5" />
                <div>
                  <span className="font-semibold block text-white">Alamat:</span>
                  <span>
                    {portalData?.footer?.alamat ||
                      'Cakranegara, Bandarusin, Banjar Pande Selatan'}
                  </span>
                </div>
              </li>
              <li className="flex items-center gap-3">
                <Mail className="w-5 h-5 text-lime shrink-0" />
                <div>
                  <span className="font-semibold block text-white">Email Resmi:</span>
                  <a
                    href={`mailto:${portalData?.footer?.email || 'kontak@desaku.store'}`}
                    className="hover:text-lime transition-colors"
                  >
                    {portalData?.footer?.email || 'kontak@desaku.store'}
                  </a>
                </div>
              </li>
              <li className="flex items-center gap-3">
                <Phone className="w-5 h-5 text-lime shrink-0" />
                <div>
                  <span className="font-semibold block text-white">Layanan Dukungan:</span>
                  <a
                    href={`https://wa.me/${(portalData?.footer?.telepon || '6285111247285').replace(/[^0-9]/g, '')}`}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="hover:text-lime transition-colors"
                  >
                    {portalData?.footer?.telepon || '6285111247285'}
                  </a>
                </div>
              </li>
              <li className="flex items-start gap-3 pt-1">
                <Clock className="w-5 h-5 text-lime shrink-0 mt-0.5" />
                <div>
                  <span className="font-semibold block text-white">Jam Layanan Dukungan:</span>
                  <span>Senin – Jumat : 08.00 – 15.00 WIB</span>
                </div>
              </li>
            </ul>
          </div>

        </div>

        {/* Bottom Bar: Copyright */}
        <div className="mt-14 pt-8 border-t border-forest-light flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-emerald-200/60">
          <p>
            {portalData?.footer?.copyright ||
              'Copyright © 2026 Sistem Desa Terpadu. All Rights Reserved.'}
          </p>
          <div className="flex items-center gap-6">
            <span className="hover:text-emerald-100 transition-colors">
              Kebijakan Privasi Data Kependudukan
            </span>
            <span className="hover:text-emerald-100 transition-colors">
              Syarat & Ketentuan Layanan
            </span>
          </div>
        </div>

      </div>
    </footer>
  );
};
