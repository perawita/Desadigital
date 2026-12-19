import React, { useState, useEffect, useRef } from 'react';
import { Menu, X, ArrowUpRight, LogIn } from 'lucide-react';

interface NavbarProps {
  onOpenLogin?: () => void;
}

export const Navbar: React.FC<NavbarProps> = ({ onOpenLogin }) => {
  const [isScrolled, setIsScrolled] = useState(false);
  const [isPillHovered, setIsPillHovered] = useState(false);
  const [activeSection, setActiveSection] = useState('beranda');
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
  const hoverTimeoutRef = useRef<number | null>(null);

  const handlePillEnter = () => {
    if (hoverTimeoutRef.current !== null) {
      window.clearTimeout(hoverTimeoutRef.current);
      hoverTimeoutRef.current = null;
    }
    setIsPillHovered(true);
  };

  const handlePillLeave = () => {
    if (hoverTimeoutRef.current !== null) {
      window.clearTimeout(hoverTimeoutRef.current);
    }
    hoverTimeoutRef.current = window.setTimeout(() => {
      setIsPillHovered(false);
    }, 160);
  };

  useEffect(() => {
    const handleScroll = () => {
      if (window.scrollY > 40) {
        setIsScrolled(true);
      } else {
        setIsScrolled(false);
      }

      // Determine active section based on scroll position
      const sections = ['beranda', 'tentang', 'fitur', 'keunggulan', 'statistik', 'alur', 'layanan-desa', 'paket', 'kontak'];
      const scrollPosition = window.scrollY + 120;

      for (const section of sections) {
        const el = document.getElementById(section);
        if (el) {
          const top = el.offsetTop;
          const height = el.offsetHeight;
          if (scrollPosition >= top && scrollPosition < top + height) {
            setActiveSection(section);
            break;
          }
        }
      }
    };

    window.addEventListener('scroll', handleScroll, { passive: true });
    return () => window.removeEventListener('scroll', handleScroll);
  }, []);

  const navItems = [
    { label: 'Beranda', href: '#beranda', id: 'beranda' },
    { label: 'Tentang', href: '#tentang', id: 'tentang' },
    { label: 'Fitur', href: '#fitur', id: 'fitur' },
    { label: 'Statistik', href: '#statistik', id: 'statistik' },
    { label: 'Daftar', href: '/checkout', id: 'daftar' },
    { label: 'Kontak', href: '#kontak', id: 'kontak' },
  ];

  const showExpandedNav = !isScrolled || isPillHovered;

  return (
    <header
      className={`fixed top-0 left-0 right-0 z-40 transition-all duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] ${
        isScrolled
          ? 'pt-3 sm:pt-4 px-4 pointer-events-none bg-transparent border-b border-transparent'
          : 'pt-0 bg-forest/95 backdrop-blur-sm lg:bg-transparent py-3.5 sm:py-4 lg:py-5 border-b border-white/10 lg:border-transparent'
      }`}
    >
      <div
        onMouseEnter={handlePillEnter}
        onMouseLeave={handlePillLeave}
        className={`mx-auto w-full transition-all duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] pointer-events-auto ${
          isScrolled
            ? `rounded-full bg-white/95 backdrop-blur-md shadow-[0_12px_36px_-10px_rgba(7,53,45,0.28)] border border-emerald-200/90 hover:border-lime/80 px-4 py-2 ${
                isPillHovered ? 'max-w-[96vw]' : 'max-w-[295px] lg:max-w-[250px]'
              }`
            : 'max-w-none rounded-2xl bg-transparent border border-transparent px-4 sm:px-6 lg:px-8 xl:px-10 py-0'
        }`}
      >
        <div
          className={`flex items-center justify-between transition-[gap] duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] ${
            showExpandedNav ? 'gap-3 lg:gap-5' : 'gap-2 lg:gap-0'
          }`}
        >
          {/* Logo & Nama Aplikasi */}
          <a
            href="#beranda"
            className="flex items-center gap-2.5 sm:gap-3 group transition-transform duration-300 hover:scale-[1.01] min-w-0 shrink-0"
          >
            <img 
              src="/images/logo.png" 
              alt="Logo Sistem Desa Terpadu" 
              className="w-9 h-9 sm:w-10 sm:h-10 rounded-xl object-contain shadow-sm shrink-0"
            />
            <div className="flex flex-col min-w-0">
              <span
                className={`font-bold tracking-tight text-base sm:text-lg transition-colors duration-300 leading-tight truncate ${
                  isScrolled ? 'text-forest' : 'text-white'
                }`}
              >
                Sistem Desa Terpadu
              </span>
              <span
                className={`text-[10px] sm:text-[11px] font-medium tracking-wider uppercase truncate text-emerald-200/80 overflow-hidden transition-all duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] ${
                  isScrolled ? 'max-h-0 opacity-0' : 'max-h-5 opacity-100'
                }`}
              >
                Pemerintahan & Kependudukan
              </span>
            </div>
          </a>

          {/* Desktop Navigation Links (Smooth Grid Collapse/Expand) */}
          <div
            className={`hidden lg:grid transition-[grid-template-columns,opacity,transform] duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] ${
              showExpandedNav
                ? 'grid-cols-[1fr] opacity-100 translate-x-0'
                : 'grid-cols-[0fr] opacity-0 -translate-x-2 pointer-events-none'
            }`}
          >
            <nav className="min-w-0 overflow-hidden flex items-center space-x-1 xl:space-x-2">
              {navItems.map((item) => {
                const isActive = activeSection === item.id;
                return (
                  <a
                    key={item.id}
                    href={item.href}
                    className={`relative px-3.5 py-2 rounded-lg text-sm font-semibold transition-all duration-200 whitespace-nowrap ${
                      isScrolled
                        ? isActive
                          ? 'text-forest font-bold'
                          : 'text-textMuted hover:text-forest hover:bg-bgMint'
                        : isActive
                          ? 'text-white font-bold'
                          : 'text-emerald-100/80 hover:text-white hover:bg-white/10'
                    }`}
                  >
                    {item.label}
                    {isActive && (
                      <span
                        className="absolute bottom-0.5 left-3.5 right-3.5 h-[3px] bg-lime rounded-full transition-all"
                      />
                    )}
                  </a>
                );
              })}
            </nav>
          </div>

          {/* Right Action: CTA Buttons (Smooth Grid Collapse/Expand) */}
          <div
            className={`hidden lg:grid transition-[grid-template-columns,opacity,transform] duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] ${
              showExpandedNav
                ? 'grid-cols-[1fr] opacity-100 translate-x-0'
                : 'grid-cols-[0fr] opacity-0 translate-x-2 pointer-events-none'
            }`}
          >
            <div className="min-w-0 overflow-hidden flex items-center space-x-2 xl:space-x-3 whitespace-nowrap">
            <button
              type="button"
              onClick={onOpenLogin}
              className={`group flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs sm:text-sm font-bold transition-all duration-200 cursor-pointer ${
                isScrolled
                  ? 'text-forest hover:bg-bgMint border border-emerald-200 hover:border-forest/40'
                  : 'text-white hover:bg-white/10 border border-white/20 hover:border-lime/60'
              }`}
              title="Masuk ke Portal Aplikasi SID"
            >
              <LogIn className="w-3.5 h-3.5 text-lime" />
              <span>Masuk Aplikasi</span>
            </button>

            <a
              href="/checkout"
              className={`group flex items-center gap-2 px-4 lg:px-5 py-2 lg:py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all duration-200 shadow-sm ${
                isScrolled
                  ? 'bg-forest text-lime hover:bg-forest-light hover:shadow-md'
                  : 'bg-lime text-forest hover:bg-lime-hover hover:shadow-glow-lime'
              }`}
            >
              <span>Mulai Sekarang</span>
              <ArrowUpRight className="w-4 h-4 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform" />
            </a>
            </div>
          </div>

          {/* Mobile & Tablet Hamburger Button */}
          <div className="flex items-center lg:hidden shrink-0">
            <button
              onClick={() => setMobileMenuOpen(!mobileMenuOpen)}
              className={`p-2 rounded-xl transition-colors ${
                isScrolled
                  ? 'text-forest hover:bg-bgMint'
                  : 'text-white hover:bg-white/10'
              }`}
              aria-label="Buka menu navigasi"
            >
              {mobileMenuOpen ? <X className="w-6 h-6" /> : <Menu className="w-6 h-6" />}
            </button>
          </div>
        </div>
      </div>

      {/* Mobile & Tablet Menu Dropdown */}
      {mobileMenuOpen && (
        <div className="lg:hidden pointer-events-auto bg-white border-b border-emerald-100 shadow-xl px-4 sm:px-6 pt-4 pb-6 mt-3 mx-auto max-w-2xl rounded-2xl max-h-[calc(100dvh-76px)] overflow-y-auto animate-in slide-in-from-top-2 duration-200">
          <div className="flex flex-col space-y-1">
            {navItems.map((item) => {
              const isActive = activeSection === item.id;
              return (
                <a
                  key={item.id}
                  href={item.href}
                  onClick={() => setMobileMenuOpen(false)}
                  className={`flex items-center justify-between px-4 py-3 rounded-xl text-sm font-semibold transition-colors ${
                    isActive
                      ? 'bg-bgMint text-forest border-l-4 border-lime'
                      : 'text-textMuted hover:bg-bgMint/60 hover:text-forest'
                  }`}
                >
                  <span>{item.label}</span>
                  {isActive && (
                    <span className="w-2 h-2 rounded-full bg-lime"></span>
                  )}
                </a>
              );
            })}
            <div className="pt-3 space-y-2">
              <button
                type="button"
                onClick={() => {
                  setMobileMenuOpen(false);
                  if (onOpenLogin) onOpenLogin();
                }}
                className="w-full flex items-center justify-center gap-2 py-3 px-4 bg-forest text-lime font-bold rounded-xl text-sm shadow-md hover:bg-forest-light transition-all cursor-pointer border border-lime/30"
              >
                <LogIn className="w-4 h-4 text-lime" />
                <span>Masuk ke Aplikasi SID</span>
              </button>

              <a
                href="/checkout"
                onClick={() => setMobileMenuOpen(false)}
                className="w-full flex items-center justify-center gap-2 py-3 px-4 bg-lime text-forest font-bold rounded-xl text-sm shadow-md hover:bg-lime-hover transition-all"
              >
                <span>Mulai Sekarang</span>
                <ArrowUpRight className="w-4 h-4" />
              </a>
            </div>
          </div>
        </div>
      )}
    </header>
  );
};

