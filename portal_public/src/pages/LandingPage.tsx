import React, { useEffect, useState } from 'react';
import { Navbar } from '../components/Navbar';
import { Hero } from '../components/Hero';
import { Stats } from '../components/Stats';
import { About } from '../components/About';
import { Features } from '../components/Features';
import { Advantages } from '../components/Advantages';
import { Workflow } from '../components/Workflow';
import { CTA } from '../components/CTA';
import { Footer } from '../components/Footer';
import { LoginModal } from '../components/LoginModal';
import { fetchPortalDesaData, PortalDesaData } from '../services/portalService';

export const LandingPage: React.FC = () => {
  const [isLoginModalOpen, setIsLoginModalOpen] = useState(false);
  const [portalData, setPortalData] = useState<PortalDesaData | null>(null);

  useEffect(() => {
    let active = true;
    fetchPortalDesaData()
      .then((res) => {
        if (active && res.data) {
          setPortalData(res.data);
        }
      });
    return () => {
      active = false;
    };
  }, []);

  const handleOpenLogin = () => {
    setIsLoginModalOpen(true);
  };

  const handleCloseLogin = () => {
    setIsLoginModalOpen(false);
  };

  return (
    <div className="min-h-screen bg-[#F5F7F0] flex flex-col font-sans selection:bg-lime selection:text-forest">
      {/* Sticky Modern Navbar */}
      <Navbar 
        onOpenLogin={handleOpenLogin} 
      />

      {/* Main Landing Page Content */}
      <main className="flex-grow primary-grid-bg overflow-x-clip">
        {/* 1. Hero Section */}
        <Hero onOpenLogin={handleOpenLogin} portalData={portalData} />

        {/* 2. Platform dalam Angka */}
        <Stats />

        {/* 3. Tentang Sistem */}
        <About />

        {/* 4. Fitur Unggulan */}
        <Features />

        {/* 5. Keunggulan */}
        <Advantages />

        {/* 6. Alur Sistem */}
        <Workflow />

        {/* 7. Call To Action */}
        <CTA />
      </main>

      {/* 9. Footer */}
      <Footer portalData={portalData} />

      {/* Access Portal / Login Gateway Modal */}
      <LoginModal 
        isOpen={isLoginModalOpen} 
        onClose={handleCloseLogin} 
      />
    </div>
  );
};

