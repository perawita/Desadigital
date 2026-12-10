import React, { useState, useRef, useEffect } from 'react';
import { 
  QrCode, 
  Database, 
  ShieldCheck, 
  Layers, 
  Sparkles, 
  Stamp, 
  Fingerprint, 
  Zap, 
  TrendingUp 
} from 'lucide-react';

export const DigitalDocumentWallet: React.FC = () => {
  const containerRef = useRef<HTMLDivElement>(null);
  const [tilt, setTilt] = useState({ x: 0, y: 0 });
  const baseAngleRef = useRef(0);

  // Refs untuk 9 ikon yang bergerak pada orbit terluar
  const orbitIconRefs = useRef<(HTMLDivElement | null)[]>([]);

  // Sembilan Ikon 3D Bulat Sesuai Spesifikasi Prompt
  const orbitIconsData = [
    {
      id: 'shield',
      name: 'Shield Check',
      icon: <ShieldCheck className="w-5 h-5 text-emerald-800" />,
      bg: 'bg-gradient-to-tr from-white via-emerald-50 to-lime/40',
      border: 'border-2 border-lime/80',
      glow: 'shadow-[0_0_22px_rgba(165,206,88,0.7),0_10px_25px_rgba(0,0,0,0.45)]',
    },
    {
      id: 'stamp',
      name: 'Stempel',
      icon: <Stamp className="w-4 h-4 text-forest" />,
      bg: 'bg-gradient-to-tr from-[#A5CE58] to-emerald-400',
      border: 'border-2 border-white/90',
      glow: 'shadow-[0_0_22px_rgba(165,206,88,0.75),0_10px_25px_rgba(0,0,0,0.45)]',
    },
    {
      id: 'sparkles',
      name: 'Sparkles',
      icon: <Sparkles className="w-4 h-4 text-forest" />,
      bg: 'bg-gradient-to-tr from-[#A5CE58] to-yellow-300',
      border: 'border-2 border-white/90',
      glow: 'shadow-[0_0_22px_rgba(250,204,21,0.7),0_10px_25px_rgba(0,0,0,0.45)]',
    },
    {
      id: 'fingerprint',
      name: 'Fingerprint',
      icon: <Fingerprint className="w-4 h-4 text-forest" />,
      bg: 'bg-gradient-to-tr from-white to-emerald-200',
      border: 'border-2 border-lime/75',
      glow: 'shadow-[0_0_20px_rgba(165,206,88,0.65),0_10px_25px_rgba(0,0,0,0.45)]',
    },
    {
      id: 'database',
      name: 'Database',
      icon: <Database className="w-4 h-4 text-emerald-900" />,
      bg: 'bg-gradient-to-tr from-emerald-100 to-lime/50',
      border: 'border-2 border-lime/75',
      glow: 'shadow-[0_0_20px_rgba(16,185,129,0.65),0_10px_25px_rgba(0,0,0,0.45)]',
    },
    {
      id: 'trending',
      name: 'Grafik Statistik',
      icon: <TrendingUp className="w-4 h-4 text-emerald-950" />,
      bg: 'bg-gradient-to-tr from-yellow-200 via-lime to-emerald-200',
      border: 'border-2 border-white/90',
      glow: 'shadow-[0_0_22px_rgba(165,206,88,0.7),0_10px_25px_rgba(0,0,0,0.45)]',
    },
    {
      id: 'qrcode',
      name: 'QR Code',
      icon: <QrCode className="w-4 h-4 text-emerald-900" />,
      bg: 'bg-gradient-to-tr from-lime/50 via-white to-emerald-200',
      border: 'border-2 border-lime/75',
      glow: 'shadow-[0_0_20px_rgba(165,206,88,0.65),0_10px_25px_rgba(0,0,0,0.45)]',
    },
    {
      id: 'layers',
      name: 'Layers',
      icon: <Layers className="w-4 h-4 text-forest" />,
      bg: 'bg-gradient-to-tr from-[#A5CE58] via-emerald-300 to-lime',
      border: 'border-2 border-white/90',
      glow: 'shadow-[0_0_24px_rgba(165,206,88,0.8),0_10px_25px_rgba(0,0,0,0.45)]',
    },
    {
      id: 'zap',
      name: 'Lightning',
      icon: <Zap className="w-4 h-4 text-forest" />,
      bg: 'bg-gradient-to-tr from-[#A5CE58] to-yellow-300',
      border: 'border-2 border-white/90',
      glow: 'shadow-[0_0_22px_rgba(250,204,21,0.7),0_10px_25px_rgba(0,0,0,0.45)]',
    },
  ];

  // Animasi Orbit Kontinu di Sekeliling Wallet
  useEffect(() => {
    let animId: number;

    const animate = () => {
      baseAngleRef.current = (baseAngleRef.current + 0.0038) % (Math.PI * 2);
      const baseAngle = baseAngleRef.current;

      const rx = 335;
      const ry = 195;

      orbitIconsData.forEach((_, idx) => {
        const el = orbitIconRefs.current[idx];
        if (!el) return;

        // Distribusi 9 ikon merata 360 derajat (2π / 9)
        const angle = baseAngle + (idx * ((Math.PI * 2) / orbitIconsData.length));
        
        // Koordinat parametrik elips
        const x = Math.cos(angle) * rx;
        const y = Math.sin(angle) * ry;
        
        // Efek kedalaman 3D: z bervariasi sesuai posisi orbital
        const z = Math.sin(angle) * 45 + 50;
        
        // Orientasi tetap tegak dengan kemiringan 3D halus menghadap sudut kamera
        const rotY = Math.cos(angle) * 12;
        const rotX = -Math.sin(angle) * 8;
        
        // Ukuran sedikit membesar di foreground (+z) dan mengecil di background (-z)
        const scale = 0.94 + ((Math.sin(angle) + 1) * 0.12);

        el.style.transform = `translate3d(${x}px, ${y}px, ${z}px) rotateY(${rotY}deg) rotateX(${rotX}deg) scale(${scale})`;
        el.style.opacity = '0.95';
        el.style.zIndex = z > 35 ? '48' : '18';
      });

      animId = requestAnimationFrame(animate);
    };

    animId = requestAnimationFrame(animate);
    return () => cancelAnimationFrame(animId);
  }, []);

  // Parallax tilt mengikuti kursor mouse saat bergerak
  const handleMouseMove = (e: React.MouseEvent<HTMLDivElement>) => {
    if (!containerRef.current) return;
    const rect = containerRef.current.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const y = e.clientY - rect.top;
    
    const centerX = rect.width / 2;
    const centerY = rect.height / 2;
    
    const rotateY = ((x - centerX) / centerX) * 10;
    const rotateX = -((y - centerY) / centerY) * 10;
    
    setTilt({ x: rotateX, y: rotateY });
  };

  const handleMouseLeave = () => {
    setTilt({ x: 0, y: 0 });
  };

  return (
    <div 
      ref={containerRef}
      onMouseMove={handleMouseMove}
      onMouseLeave={handleMouseLeave}
      className="relative w-full min-h-[300px] xs:min-h-[360px] sm:min-h-[460px] md:min-h-[520px] lg:min-h-[580px] flex items-center justify-center select-none py-2 mt-0 lg:-mt-6 overflow-visible group"
      style={{ perspective: '1400px' }}
    >
      {/* 
        AMBIENT ATMOSPHERE & GLOWING BACKDROP
        Cahaya volumetrik lembut di belakang panggung
      */}
      <div 
        className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[380px] h-[380px] sm:w-[520px] sm:h-[520px] bg-gradient-to-tr from-lime/25 via-emerald-500/20 to-transparent rounded-full blur-3xl pointer-events-none transition-all duration-700 ease-out opacity-60"
      />
      <div className="absolute top-1/3 left-1/3 w-64 h-64 bg-emerald-400/10 rounded-full blur-2xl pointer-events-none" />

      {/* 
        NEON ORBITAL RINGS & ENERGY LINES BACKGROUND
        Garis orbit melingkar elips dengan aksen Lime Green (#A5CE58).
      */}
      <svg 
        className="absolute inset-0 w-full h-full pointer-events-none overflow-visible z-0" 
        viewBox="0 0 900 660" 
        fill="none"
      >
        <defs>
          <linearGradient id="walletNeonLime" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stopColor="#A5CE58" stopOpacity="0.9" />
            <stop offset="50%" stopColor="#10B981" stopOpacity="0.65" />
            <stop offset="100%" stopColor="#A5CE58" stopOpacity="0.2" />
          </linearGradient>
          <filter id="neonBlur" x="-20%" y="-20%" width="140%" height="140%">
            <feGaussianBlur stdDeviation="4" result="blur" />
            <feComposite in="SourceGraphic" in2="blur" operator="over" />
          </filter>
        </defs>

        {/* Orbit Terluar: Lintasan 9 Ikon 3D Berputar */}
        <ellipse 
          cx="450" 
          cy="330" 
          rx="380" 
          ry="260" 
          stroke="url(#walletNeonLime)" 
          strokeWidth="2.5" 
          strokeDasharray="14 10"
          filter="url(#neonBlur)"
          className="opacity-45" 
        />

        {/* Orbit Tengah Pendukung */}
        <ellipse 
          cx="450" 
          cy="330" 
          rx="300" 
          ry="195" 
          stroke="#A5CE58" 
          strokeWidth="1.2" 
          strokeDasharray="6 6" 
          opacity={0.25} 
        />

        {/* Orbit Dalam Pendukung */}
        <ellipse 
          cx="450" 
          cy="330" 
          rx="220" 
          ry="130" 
          stroke="#10B981" 
          strokeWidth="1" 
          opacity={0.18} 
        />
      </svg>

      {/* 
        PANGGUNG UTAMA 3D (3D SCENE STAGE)
      */}
      <div className="relative z-10 w-full max-w-[500px] sm:max-w-[560px] h-[400px] sm:h-[440px] flex items-center justify-center transform scale-[0.52] xs:scale-[0.62] sm:scale-[0.78] md:scale-[0.88] lg:scale-100">
        <div className="relative w-full h-full flex items-center justify-center animate-wallet-idle">
        <div 
          className="relative w-full h-full flex items-center justify-center transition-transform duration-300 ease-out"
          style={{
            transformStyle: 'preserve-3d',
            transform: `rotateX(${tilt.x - 2}deg) rotateY(${tilt.y + 4}deg) translateZ(0px)`,
          }}
        >

          {/* 9 IKON 3D BULAT YANG MENGORBIT SECARA KONTINU */}
          {orbitIconsData.map((item, idx) => (
            <div
              key={item.id}
              ref={el => { orbitIconRefs.current[idx] = el; }}
              className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 select-none will-change-transform pointer-events-none"
              style={{
                transformStyle: 'preserve-3d',
              }}
              title={item.name}
            >
              <div 
                className={`relative w-11 h-11 sm:w-12 sm:h-12 rounded-full ${item.bg} ${item.border} ${item.glow} flex items-center justify-center text-forest font-black backdrop-blur-xs`}
              >
                {item.icon}
                <div className="absolute top-0.5 left-1.5 right-1.5 h-3 bg-gradient-to-b from-white/70 to-transparent rounded-t-full pointer-events-none" />
              </div>
            </div>
          ))}

          {/* OBJEK UTAMA: DIGITAL DOCUMENT WALLET */}
          <div 
            className="relative w-[270px] sm:w-[300px] h-[165px] sm:h-[180px] transition-transform duration-600 ease-out z-25"
            style={{
              transformStyle: 'preserve-3d',
              transform: 'translate3d(0px, 15px, 0px) rotateX(12deg)',
            }}
          >
            {/* PELAT BELAKANG */}
            <div 
              className="absolute inset-0 rounded-2xl border-2 border-white/20 overflow-hidden"
              style={{
                transform: 'translate3d(0px, 0px, -15px)',
                background: 'linear-gradient(145deg, #052620 0%, #07352D 50%, #031713 100%)',
                boxShadow: '0 30px 60px rgba(0, 0, 0, 0.7), inset 0 2px 4px rgba(255, 255, 255, 0.2)',
              }}
            >
              <div className="absolute inset-x-0 bottom-0 h-12 bg-white/5 border-t border-white/10" />
              <div className="absolute top-3 left-4 text-[9px] font-mono text-lime/50 tracking-widest uppercase">
                SID STORAGE SYSTEM • SECURE VAULT
              </div>
            </div>

            {/* ELASTIC STRAP / TENSION BAND */}
            <div 
              className="absolute inset-x-0 top-1/2 -translate-y-1/2 h-7 sm:h-8 z-30 pointer-events-none"
              style={{
                transform: 'translate3d(0px, 0px, 8px)',
              }}
            >
              <div 
                className="w-full h-full rounded-md flex items-center justify-between px-3 border"
                style={{
                  background: 'linear-gradient(90deg, rgba(7,53,45,0.9), rgba(24,61,53,0.95))',
                  borderColor: 'rgba(165,206,88,0.5)',
                  boxShadow: '0 4px 12px rgba(0, 0, 0, 0.4)',
                }}
              >
                <div className="flex items-center gap-1.5">
                  <span className="w-2 h-2 rounded-full bg-lime" />
                  <span className="text-[10px] font-extrabold tracking-wider uppercase text-lime">
                    KANTOR DESA DIGITAL
                  </span>
                </div>
                <div className="text-[10px] font-black text-white">
                  24/7 AKTIF
                </div>
              </div>
            </div>

            {/* PELAT DEPAN / PENUTUP FOLDER (Glossy Front Plate) */}
            <div 
              className="absolute inset-0 rounded-2xl border-2 border-white/30 overflow-hidden z-20"
              style={{
                transformOrigin: 'bottom center',
                transform: 'translate3d(0px, 0px, 15px)',
                background: 'linear-gradient(135deg, #0e5c4e 0%, #07352D 45%, #052620 100%)',
                boxShadow: '0 20px 45px rgba(0,0,0,0.6), inset 0 2px 6px rgba(255, 255, 255, 0.3)',
              }}
            >
              <div className="absolute inset-0 bg-gradient-to-tr from-transparent via-white/10 to-transparent pointer-events-none" />
              <div className="absolute -top-12 -left-12 w-40 h-40 bg-lime/20 rounded-full blur-xl pointer-events-none" />

              <div className="relative h-full flex flex-col justify-between p-4 sm:p-5">
                <div className="flex items-center justify-between">
                  <div className="flex items-center gap-2">
                    <div className="w-8 h-8 rounded-lg bg-lime text-forest flex items-center justify-center font-black shadow-glow-lime">
                      <Layers className="w-4 h-4" />
                    </div>
                    <div>
                      <span className="text-[11px] font-black tracking-tight text-white block leading-none">
                        SID WALLET
                      </span>
                      <span className="text-[8px] font-mono text-emerald-300 font-bold tracking-wider">
                        VILLAGE E-GOV
                      </span>
                    </div>
                  </div>

                  <div className="w-7 h-7 rounded-full bg-forest-surface/80 border border-lime/40 flex items-center justify-center text-lime shadow-inner">
                    <ShieldCheck className="w-4 h-4" />
                  </div>
                </div>

                <div className="flex items-end justify-between">
                  <div>
                    <div className="w-9 h-7 rounded bg-gradient-to-tr from-amber-300 via-yellow-400 to-amber-200 border border-yellow-200 shadow-md flex items-center justify-center mb-2">
                      <div className="w-6 h-4 border border-amber-600/50 rounded-xs grid grid-cols-2 gap-0.5">
                        <div className="border-r border-amber-600/40" />
                        <div />
                      </div>
                    </div>
                    <div className="text-[10px] font-mono font-bold text-white/90 tracking-widest">
                      SISTEM DESA TERPADU
                    </div>
                  </div>

                  <div className="text-right">
                    <span className="text-[9px] font-semibold text-emerald-200 block">
                      Data &amp; Surat
                    </span>
                    <div className="flex items-center justify-end gap-1 mt-0.5 text-lime font-bold text-[10px]">
                      <span>TERINTEGRASI</span>
                    </div>
                  </div>
                </div>
              </div>

              <div className="absolute inset-x-0 bottom-0 h-1.5 bg-gradient-to-r from-transparent via-lime to-transparent" />
            </div>

          </div>

        </div>
        </div>
      </div>

    </div>
  );
};
