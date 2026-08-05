@extends('layouts.app')

@section('content')
<div class="min-h-screen flex flex-col bg-[#f7f9fd] font-sans antialiased">

  {{-- ── STICKY NAVBAR ────────────────────────────────────────────────────── --}}
  <header class="w-full bg-white border-b border-[#B9C7E8]/20 sticky top-0 z-50">
    <nav class="max-w-6xl mx-auto flex items-center justify-between px-6 h-16 w-full">
      <a href="#" aria-label="HFS Consult Home">
        <img src="{{ asset('images/logo.png') }}" alt="HFS Consult" class="h-12 object-contain">
      </a>

      {{-- Desktop Links --}}
      <div class="hidden md:flex items-center gap-1">
        <a href="#about"           class="px-4 py-2 rounded-lg text-xs font-bold text-zinc-500 hover:text-[#0D21A5] hover:bg-zinc-50 transition-colors">About HFS</a>
        <a href="#services"        class="px-4 py-2 rounded-lg text-xs font-bold text-zinc-500 hover:text-[#0D21A5] hover:bg-zinc-50 transition-colors">Our Services</a>
        <a href="#vision"          class="px-4 py-2 rounded-lg text-xs font-bold text-zinc-500 hover:text-[#0D21A5] hover:bg-zinc-50 transition-colors">Vision & Mission</a>
        <a href="#managing-partner" class="px-4 py-2 rounded-lg text-xs font-bold text-zinc-500 hover:text-[#0D21A5] hover:bg-zinc-50 transition-colors">Managing Partner</a>
        <a href="#contact"         class="px-4 py-2 rounded-lg text-xs font-bold text-zinc-500 hover:text-[#0D21A5] hover:bg-zinc-50 transition-colors">Contact</a>
      </div>

      <div class="hidden md:flex">
        <a href="#planner" class="rounded-full bg-[#0D21A5] hover:bg-[#0D21A5]/85 text-white font-bold text-xs px-5 py-2.5 transition-colors">Analyze Strategy</a>
      </div>

      {{-- Mobile Hamburger --}}
      <button id="menu-toggle" class="md:hidden flex flex-col gap-1.5 p-2 focus:outline-none" aria-label="Toggle menu">
        <span class="block h-0.5 w-5 bg-zinc-900 transition-all duration-200" id="bar1"></span>
        <span class="block h-0.5 w-5 bg-zinc-900 transition-opacity duration-200" id="bar2"></span>
        <span class="block h-0.5 w-5 bg-zinc-900 transition-all duration-200" id="bar3"></span>
      </button>
    </nav>

    {{-- Mobile Menu --}}
    <div id="mobile-menu" class="hidden md:hidden border-t border-zinc-100 bg-white px-6 py-4 flex-col gap-1 w-full text-left">
      <a href="#about"            class="block px-3 py-2.5 text-xs font-bold text-zinc-500 hover:text-[#0D21A5] hover:bg-zinc-50 rounded-lg transition-colors">About HFS</a>
      <a href="#services"         class="block px-3 py-2.5 text-xs font-bold text-zinc-500 hover:text-[#0D21A5] hover:bg-zinc-50 rounded-lg transition-colors">Our Services</a>
      <a href="#vision"           class="block px-3 py-2.5 text-xs font-bold text-zinc-500 hover:text-[#0D21A5] hover:bg-zinc-50 rounded-lg transition-colors">Vision & Mission</a>
      <a href="#managing-partner" class="block px-3 py-2.5 text-xs font-bold text-zinc-500 hover:text-[#0D21A5] hover:bg-zinc-50 rounded-lg transition-colors">Managing Partner</a>
      <a href="#contact"          class="block px-3 py-2.5 text-xs font-bold text-zinc-500 hover:text-[#0D21A5] hover:bg-zinc-50 rounded-lg transition-colors">Contact</a>
      <a href="#planner"          class="flex items-center justify-center rounded-full bg-[#0D21A5] px-5 py-3 text-xs font-bold text-white hover:bg-[#0D21A5]/85 transition-colors mt-2">Analyze Strategy</a>
    </div>
  </header>

  {{-- ── MAIN CONTENT ─────────────────────────────────────────────────────── --}}
  <main class="flex-1 w-full max-w-6xl mx-auto px-6 md:px-10 py-10 flex flex-col gap-16">

    {{-- ── HERO ──────────────────────────────────────────────────────────── --}}
    <section class="flex flex-col lg:flex-row items-center pt-4 pb-4 gap-12 relative">
      <div class="w-full lg:w-1/2 flex flex-col items-start gap-6 text-left">
        <div class="space-y-2">
          <h1 class="leading-tight tracking-tight text-zinc-900">
            <span class="block text-4xl sm:text-5xl md:text-6xl font-light text-zinc-500">Investing with</span>
            <strong class="block text-4xl sm:text-5xl md:text-6xl font-extrabold text-[#0D21A5]">Clarity & Confidence</strong>
          </h1>
        </div>
        <p class="text-zinc-500 text-sm sm:text-base leading-relaxed font-semibold max-w-lg">
          We empower individuals and institutions to preserve corporate capital, optimize yield opportunities, and build sustainable multi-generational wealth.
        </p>
        <div class="flex flex-wrap items-center gap-4 mt-2">
          <a href="#planner" class="rounded-full bg-[#0D21A5] hover:bg-[#0D21A5]/85 px-8 py-3.5 text-xs font-bold text-white transition-colors">Plan Your Strategy</a>
          <a href="#about"   class="rounded-full bg-[#B9C7E8]/20 hover:bg-[#B9C7E8]/40 border border-[#B9C7E8]/30 px-8 py-3.5 text-xs font-bold text-[#0D21A5] transition-colors">Explore Philosophy</a>
        </div>
      </div>
      <div class="w-full lg:w-1/2 flex items-center justify-center p-2">
        <div class="w-full max-w-112.5 aspect-square relative rounded-2xl overflow-hidden border border-[#B9C7E8]/35">
          <img src="{{ asset('images/woman.jpg') }}" alt="Elizabeth O. Nwankwo — Managing Partner, HFS Consult" class="w-full h-full object-cover object-center">
          <div class="absolute inset-0 bg-linear-to-t from-[#0D21A5]/75 via-transparent to-transparent"></div>
        </div>
      </div>
    </section>

    {{-- ── PHILOSOPHY TRUST BAR ─────────────────────────────────────────── --}}
    <section class="w-full">
      <div class="bg-[#0D21A5] text-white py-6 px-8 rounded-2xl flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="space-y-1 text-center md:text-left">
          <span class="text-[9px] font-black uppercase text-[#B9C7E8] tracking-widest block">Corporate philosophy</span>
          <p class="text-base sm:text-lg italic font-extrabold text-white tracking-wide">&ldquo;Preserve capital, optimize returns, and build wealth that lasts.&rdquo;</p>
        </div>
        <div class="shrink-0 bg-white/10 px-4 py-2.5 rounded-full border border-white/10">
          <span class="text-[9.5px] font-black uppercase tracking-wider text-[#B9C7E8]">Disciplined & Insight-Driven</span>
        </div>
      </div>
    </section>

    {{-- ── STRATEGY PLANNER ────────────────────────────────────────────── --}}
    <section id="planner" class="py-4 text-center">
      <div class="max-w-4xl mx-auto space-y-6">
        <div class="space-y-2">
          <span class="text-[10px] font-black uppercase tracking-widest text-[#0D21A5] bg-[#B9C7E8]/35 px-4 py-1.5 rounded-full inline-block">Interactive Advisory Tool</span>
          <h2 class="text-3xl font-extrabold text-zinc-900 tracking-tight">Plan Your Investment Direction</h2>
          <p class="text-zinc-500 text-xs font-semibold max-w-sm mx-auto">Align your investment profile and goal with the ideal HFS strategic advice in real-time.</p>
        </div>

        <div class="bg-white rounded-2xl border border-[#B9C7E8]/35 p-2 flex flex-col md:flex-row items-stretch md:items-center gap-2">
          {{-- Profile --}}
          <div class="flex-1 flex items-center px-4 py-3 border-b md:border-b-0 md:border-r border-[#B9C7E8]/20">
            <div class="flex flex-col gap-1 w-full text-left">
              <span class="text-[9px] font-black uppercase tracking-widest text-zinc-400">I am a...</span>
              <select id="sel-profile" class="bg-transparent text-xs sm:text-sm font-extrabold outline-none cursor-pointer text-zinc-800 w-full mt-1 border-0 p-0 focus:ring-0">
                <option>Retail Investor</option>
                <option>High-Net-Worth Individual (HNI)</option>
                <option>Institution</option>
              </select>
            </div>
          </div>
          {{-- Goal --}}
          <div class="flex-1 flex items-center px-4 py-3 border-b md:border-b-0 md:border-r border-[#B9C7E8]/20">
            <div class="flex flex-col gap-1 w-full text-left">
              <span class="text-[9px] font-black uppercase tracking-widest text-zinc-400">My Primary Goal is...</span>
              <select id="sel-goal" class="bg-transparent text-xs sm:text-sm font-extrabold outline-none cursor-pointer text-zinc-800 w-full mt-1 border-0 p-0 focus:ring-0">
                <option>Capital Preservation</option>
                <option>Optimizing Returns</option>
                <option>Long-term Wealth Building</option>
              </select>
            </div>
          </div>
          {{-- Asset --}}
          <div class="flex-1 flex items-center px-4 py-3">
            <div class="flex flex-col gap-1 w-full text-left">
              <span class="text-[9px] font-black uppercase tracking-widest text-zinc-400">Asset Interest</span>
              <select id="sel-asset" class="bg-transparent text-xs sm:text-sm font-extrabold outline-none cursor-pointer text-zinc-800 w-full mt-1 border-0 p-0 focus:ring-0">
                <option>Government Securities</option>
                <option>Commercial Papers</option>
                <option>Real Estate Syndicates</option>
                <option>Equities</option>
              </select>
            </div>
          </div>
          {{-- Button --}}
          <button id="analyze-btn" class="h-14 md:w-14 rounded-xl bg-[#0D21A5] text-white flex items-center justify-center shrink-0 hover:bg-[#0D21A5]/85 transition-colors self-center px-6 md:px-0" aria-label="Analyze strategy">
            <span class="md:hidden text-xs font-bold mr-2">Generate Advice</span>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          </button>
        </div>
      </div>
    </section>

    {{-- ── ABOUT HFS ───────────────────────────────────────────────────── --}}
    <section id="about" class="py-6 border-t border-[#B9C7E8]/10 text-left">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
        <div class="lg:col-span-7 space-y-6">
          <span class="text-[10px] font-black uppercase tracking-widest text-[#0D21A5] bg-[#B9C7E8]/35 px-4 py-1.5 rounded-full inline-block">Corporate Profile</span>
          <h2 class="text-3xl font-extrabold text-[#0D21A5] tracking-tight">About HFS Consult</h2>
          <div class="space-y-4 text-zinc-600 text-sm leading-relaxed font-semibold">
            <p>HFS is a premier consulting firm that delivers tailored investment advisory services to retail investors, high-net-worth individuals (HNIs), and institutional clients. The firm is committed to providing strategic guidance across diverse asset classes, helping clients make informed decisions that align with their financial goals and risk appetite.</p>
            <p>Leveraging deep market insight and a disciplined investment approach, HFS identifies and recommends high-quality opportunities across instruments such as government securities, commercial papers, real estate, and equities. By combining rigorous analysis with a client-centric philosophy, HFS aims to preserve capital, optimize returns, and build sustainable wealth over the long term.</p>
          </div>
          <div class="grid grid-cols-3 gap-4 pt-4 border-t border-[#B9C7E8]/20">
            <div><span class="block text-xl font-black text-[#0D21A5]">Tailored</span><span class="text-[9px] font-bold text-zinc-400 uppercase tracking-wider">Guidance</span></div>
            <div><span class="block text-xl font-black text-[#0D21A5]">Disciplined</span><span class="text-[9px] font-bold text-zinc-400 uppercase tracking-wider">Analysis</span></div>
            <div><span class="block text-xl font-black text-[#0D21A5]">Risk</span><span class="text-[9px] font-bold text-zinc-400 uppercase tracking-wider">Protection</span></div>
          </div>
        </div>
        <div class="lg:col-span-5 flex flex-col gap-4">
          <span class="text-[10px] font-black text-[#D1D067] uppercase tracking-widest">WHO WE SERVE</span>
          <div class="bg-white p-5 rounded-2xl border border-[#B9C7E8]/25 text-left">
            <div class="flex items-center gap-3">
              <span class="h-8 w-8 rounded-lg bg-[#0D21A5]/5 text-[#0D21A5] flex items-center justify-center font-black text-xs">1</span>
              <h3 class="font-extrabold text-[#0D21A5] text-sm">Retail Investors</h3>
            </div>
            <p class="text-xs text-zinc-500 mt-2 font-semibold leading-relaxed">Compounding models built to make structured, safe, wealth-building accessible and understandable for everyone.</p>
          </div>
          <div class="bg-white p-5 rounded-2xl border border-[#B9C7E8]/25 text-left">
            <div class="flex items-center gap-3">
              <span class="h-8 w-8 rounded-lg bg-[#D1D067]/10 text-zinc-800 flex items-center justify-center font-black text-xs">2</span>
              <h3 class="font-extrabold text-[#0D21A5] text-sm">High-Net-Worth Individuals (HNIs)</h3>
            </div>
            <p class="text-xs text-zinc-500 mt-2 font-semibold leading-relaxed">Sophisticated, private wealth preservation models utilizing prime sovereign debt issuances and prime property syndicates.</p>
          </div>
          <div class="bg-white p-5 rounded-2xl border border-[#B9C7E8]/25 text-left">
            <div class="flex items-center gap-3">
              <span class="h-8 w-8 rounded-lg bg-[#6D85B3]/10 text-zinc-800 flex items-center justify-center font-black text-xs">3</span>
              <h3 class="font-extrabold text-[#0D21A5] text-sm">Institutions</h3>
            </div>
            <p class="text-xs text-zinc-500 mt-2 font-semibold leading-relaxed">Corporate treasury solutions focused on hedging excess liquidity with short-term bills, deposits, and prime corporate notes.</p>
          </div>
        </div>
      </div>
    </section>

    {{-- ── SERVICES ───────────────────────────────────────────────────── --}}
    <section id="services" class="py-6 text-left">
      <div class="max-w-3xl space-y-3 mb-10">
        <span class="text-[10px] font-black uppercase tracking-widest text-[#0D21A5] bg-[#B9C7E8]/35 px-4 py-1.5 rounded-full inline-block">Core Capabilities</span>
        <h2 class="text-3xl font-extrabold text-[#0D21A5] tracking-tight">Strategic Services We Deliver</h2>
        <p class="text-zinc-500 text-xs font-semibold">Combining active research, disciplined portfolio analysis, and risk structures to achieve strategic goals.</p>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-[#B9C7E8]/25 flex flex-col justify-between">
          <div class="space-y-4 pl-1">
            <div class="h-9 w-9 rounded-lg bg-[#0D21A5]/5 text-[#0D21A5] flex items-center justify-center">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
            </div>
            <h3 class="text-base font-black text-[#0D21A5]">Data-Backed Investment Advisory</h3>
            <p class="text-xs text-zinc-500 leading-relaxed font-semibold">We deploy rigorous asset analysis to deliver data-backed advisory advice. Every opportunity goes through stress testing to safeguard client funds.</p>
          </div>
          <a href="#contact" class="mt-6 text-[9px] font-black text-[#0D21A5] hover:text-[#D1D067] uppercase tracking-widest flex items-center gap-1.5">Inquire Service →</a>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-[#B9C7E8]/25 flex flex-col justify-between">
          <div class="space-y-4 pl-1">
            <div class="h-9 w-9 rounded-lg bg-[#D1D067]/10 text-zinc-800 flex items-center justify-center">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
            </div>
            <h3 class="text-base font-black text-[#0D21A5]">Market Opportunity Discovery</h3>
            <p class="text-xs text-zinc-500 leading-relaxed font-semibold">We discover and screen high-quality commercial opportunities across diverse asset classes, including government instruments, commercial papers, and premium properties.</p>
          </div>
          <a href="#contact" class="mt-6 text-[9px] font-black text-[#D1D067] hover:text-[#0D21A5] uppercase tracking-widest flex items-center gap-1.5">Inquire Service →</a>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-[#B9C7E8]/25 flex flex-col justify-between">
          <div class="space-y-4 pl-1">
            <div class="h-9 w-9 rounded-lg bg-[#B9C7E8]/20 text-[#0D21A5] flex items-center justify-center">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <h3 class="text-base font-black text-[#0D21A5]">Portfolio Goal Alignment</h3>
            <p class="text-xs text-zinc-500 leading-relaxed font-semibold">We perfectly align asset allocations with each client's specific liquidity timelines and risk tolerance limits to deliver maximum balance sheet efficiency.</p>
          </div>
          <a href="#contact" class="mt-6 text-[9px] font-black text-[#0D21A5] hover:text-[#D1D067] uppercase tracking-widest flex items-center gap-1.5">Inquire Service →</a>
        </div>
      </div>
    </section>

    {{-- ── VISION & MISSION ────────────────────────────────────────────── --}}
    <section id="vision" class="py-6 text-left">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-[#0D21A5] text-white p-8 rounded-2xl flex flex-col justify-between min-h-65">
          <div class="space-y-4">
            <span class="text-[9px] font-black uppercase tracking-widest text-[#B9C7E8]">Our Vision</span>
            <h3 class="text-2xl font-black text-[#D1D067] tracking-tight">A Trusted Wealth Catalyst</h3>
          </div>
          <p class="text-sm text-zinc-100 leading-relaxed font-semibold mt-4">&ldquo;To become a trusted catalyst for wealth creation, empowering individuals and institutions to achieve lasting financial prosperity.&rdquo;</p>
        </div>
        <div class="bg-[#B9C7E8]/15 p-8 rounded-2xl flex flex-col justify-between min-h-65">
          <div class="space-y-4">
            <span class="text-[9.5px] font-black uppercase tracking-widest text-[#B9C7E8]">Our Mission</span>
            <h3 class="text-2xl font-black tracking-tight text-[#0D21A5]">Disciplined Asset Strategies</h3>
          </div>
          <p class="text-sm leading-relaxed font-semibold mt-4 text-zinc-600">&ldquo;To deliver disciplined, insight-driven investment strategies that preserve capital, optimize returns, and make wealth-building accessible to all.&rdquo;</p>
          <div class="mt-6 flex items-center gap-2">
            <span class="h-1.5 w-8 rounded-full bg-[#D1D067]"></span>
            <span class="h-1.5 w-4 rounded-full bg-[#B9C7E8]"></span>
            <span class="h-1.5 w-2 rounded-full bg-[#B9C7E8]/50"></span>
          </div>
        </div>
      </div>
    </section>

    {{-- ── MANAGING PARTNER ─────────────────────────────────────────────── --}}
    <section id="managing-partner" class="py-6 text-left">
      <div class="bg-white rounded-2xl border border-[#B9C7E8]/20 p-8 sm:p-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
          <div class="lg:col-span-5 flex flex-col items-center">
            <div class="relative w-60 h-72 rounded-2xl overflow-hidden border border-[#B9C7E8]/30">
              <img src="{{ asset('images/ceo.jpeg') }}" alt="Elizabeth O. Nwankwo — Managing Partner, HFS Consult" class="w-full h-full object-cover object-top">
              <div class="absolute inset-0 flex flex-col items-center justify-end p-4 bg-linear-to-t from-black/60 to-transparent">
                <span class="text-white text-sm font-black tracking-tight leading-none">Elizabeth O. Nwankwo</span>
                <span class="text-[#D1D067] text-[9px] font-black uppercase tracking-widest mt-1">Managing Partner</span>
              </div>
            </div>
          </div>
          <div class="lg:col-span-7 space-y-5">
            <div class="space-y-2">
              <span class="text-[10px] font-black uppercase tracking-widest text-[#0D21A5] bg-[#B9C7E8]/35 px-4 py-1.5 rounded-full inline-block">Executive Profile</span>
              <h3 class="text-2xl font-extrabold text-[#0D21A5] tracking-tight">Elizabeth O. Nwankwo</h3>
              <span class="block text-xs font-bold text-zinc-400 italic">Managing Partner, HFS Consult Limited</span>
            </div>
            <div class="text-zinc-600 text-sm leading-relaxed font-semibold space-y-4">
              <p>A visionary with over a decade of cross-disciplinary expertise, Elizabeth strategically bridges human capital and wealth management, transforming people&apos;s potential into sustainable value. Under her strategic leadership, HFS Consult operates on a rigid, client-centric framework designed to yield resilient investment strategies.</p>
              <p>Elizabeth and the team focus on navigating capital preservation goals for HNIs and retail partners across sub-Saharan corporate and federal debt markets.</p>
              <blockquote class="pl-4 text-xs italic font-bold text-zinc-700 bg-[#D1D067]/10 p-3 rounded-xl">&ldquo;Our commitment is to guide our clients towards sustainable wealth creation with complete clarity and absolute confidence.&rdquo;</blockquote>
            </div>
            <div class="flex flex-wrap items-center gap-4 pt-2">
              <a href="mailto:info@hfsconsult.org" class="rounded-full bg-[#0D21A5] hover:bg-[#0D21A5]/85 text-white font-bold text-xs px-6 py-3.5 flex items-center gap-2 transition-colors">Send Email</a>
              <a href="https://wa.me/2348032548135" target="_blank" rel="noopener noreferrer" class="rounded-full bg-[#B9C7E8]/20 hover:bg-[#B9C7E8]/40 border border-[#B9C7E8]/35 text-[#0D21A5] font-bold text-xs px-6 py-3.5 flex items-center gap-2 transition-colors">WhatsApp Elizabeth</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    {{-- ── CONTACT ──────────────────────────────────────────────────────── --}}
    <section id="contact" class="py-6 border-t border-[#B9C7E8]/10 text-left">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
        {{-- Form --}}
        <div class="lg:col-span-6 bg-white p-6 sm:p-8 rounded-2xl border border-[#B9C7E8]/20">
          <span class="text-[10px] font-black uppercase tracking-widest text-[#0D21A5] bg-[#B9C7E8]/35 px-4 py-1.5 rounded-full inline-block mb-4">Get In Touch</span>
          <h3 class="text-2xl font-black text-[#0D21A5] tracking-tight mb-1">Request a Consultation</h3>
          <p class="text-zinc-400 text-xs font-semibold mb-6">Fill in your details and our team will get back to you within 24 business hours.</p>

          @if(session('success'))
            <div class="mb-4 bg-green-50 border border-green-200 text-green-800 text-xs font-bold px-4 py-3 rounded-xl">
              {{ session('success') }}
            </div>
          @endif

          <form id="contact-form" action="{{ route('contact.submit') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="form_loaded_at" value="{{ time() }}">
            {{-- Honeypot: hidden from humans, bots often fill it --}}
            <div aria-hidden="true" style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;">
              <label for="website">Website</label>
              <input type="text" name="website" id="website" value="" tabindex="-1" autocomplete="off">
            </div>
            <div>
              <label class="block text-[9.5px] font-black text-zinc-400 uppercase tracking-widest mb-1.5">Your Full Name</label>
              <input type="text" name="name" required value="{{ old('name') }}" placeholder="e.g. John Doe"
                class="w-full bg-zinc-50 border border-zinc-100 rounded-xl px-4 py-3 text-xs sm:text-sm outline-none focus:border-[#B9C7E8] focus:bg-white transition-all text-zinc-800 @error('name')  @enderror">
              @error('name')<p class="text-red-500 text-[10px] mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
              <label class="block text-[9.5px] font-black text-zinc-400 uppercase tracking-widest mb-1.5">Your Email Address</label>
              <input type="email" name="email" required value="{{ old('email') }}" placeholder="e.g. johndoe@company.com"
                class="w-full bg-zinc-50 border rounded-xl px-4 py-3 text-xs sm:text-sm outline-none focus:border-[#B9C7E8] focus:bg-white transition-all text-zinc-800 @error('email') border-zinc-100 @enderror">
              @error('email')<p class="text-red-500 text-[10px] mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
              <label class="block text-[9.5px] font-black text-zinc-400 uppercase tracking-widest mb-1.5">Your Message / Parameters</label>
              <textarea name="message" required rows="4" placeholder="Please briefly describe your wealth objectives..."
                class="w-full bg-zinc-50 border border-zinc-100 rounded-xl px-4 py-3 text-xs sm:text-sm outline-none focus:border-[#B9C7E8] focus:bg-white transition-all text-zinc-800 resize-none @error('message') @enderror">{{ old('message') }}</textarea>
              @error('message')<p class="text-red-500 text-[10px] mt-1">{{ $message }}</p>@enderror
            </div>
            <button id="contact-submit-btn" type="submit"
              class="w-full bg-[#0D21A5] hover:bg-[#0D21A5]/85 disabled:opacity-70 disabled:cursor-not-allowed text-white font-bold text-xs py-3.5 px-6 rounded-full transition-all text-center flex items-center justify-center gap-2">
              {{-- Spinner (hidden by default) --}}
              <svg id="contact-spinner" class="hidden animate-spin h-3.5 w-3.5 text-white shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
              </svg>
              <span id="contact-btn-text">Submit Advisory Request</span>
            </button>
          </form>
        </div>

        {{-- Contact Details --}}
        <div class="lg:col-span-6 flex flex-col justify-center gap-6">
          <span class="text-[10px] font-black text-[#D1D067] uppercase tracking-widest">REACH US DIRECTLY</span>
          <div class="flex flex-col gap-4">
            <a href="tel:+2348032548135" class="flex items-center gap-4 bg-white rounded-2xl border border-[#B9C7E8]/25 p-5 hover:border-[#0D21A5]/30 transition-colors group">
              <span class="h-10 w-10 rounded-xl bg-[#0D21A5]/5 text-[#0D21A5] flex items-center justify-center shrink-0 group-hover:bg-[#0D21A5] group-hover:text-white transition-colors">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.07 12 19.79 19.79 0 0 1 1 3.18 2 2 0 0 1 2.98 1h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.09 8.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
              </span>
              <div>
                <span class="block text-[9px] font-black uppercase tracking-widest text-zinc-400 mb-0.5">Phone</span>
                <span class="block text-sm font-bold text-zinc-800">+234 803 254 8135</span>
              </div>
            </a>
            <a href="mailto:info@hfsconsult.org" class="flex items-center gap-4 bg-white rounded-2xl border border-[#B9C7E8]/25 p-5 hover:border-[#0D21A5]/30 transition-colors group">
              <span class="h-10 w-10 rounded-xl bg-[#0D21A5]/5 text-[#0D21A5] flex items-center justify-center shrink-0 group-hover:bg-[#0D21A5] group-hover:text-white transition-colors">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
              </span>
              <div>
                <span class="block text-[9px] font-black uppercase tracking-widest text-zinc-400 mb-0.5">Email</span>
                <span class="block text-sm font-bold text-zinc-800">info@hfsconsult.org</span>
                <span class="block text-xs font-semibold text-zinc-400">hfs0consult@gmail.com</span>
              </div>
            </a>
            <a href="https://wa.me/2348032548135" target="_blank" rel="noopener noreferrer" class="flex items-center gap-4 bg-white rounded-2xl border border-[#B9C7E8]/25 p-5 hover:border-[#0D21A5]/30 transition-colors group">
              <span class="h-10 w-10 rounded-xl bg-[#0D21A5]/5 text-[#0D21A5] flex items-center justify-center shrink-0 group-hover:bg-[#0D21A5] group-hover:text-white transition-colors">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
              </span>
              <div>
                <span class="block text-[9px] font-black uppercase tracking-widest text-zinc-400 mb-0.5">WhatsApp</span>
                <span class="block text-sm font-bold text-zinc-800">Message Us on WhatsApp</span>
                <span class="block text-xs font-semibold text-zinc-400">Typically responds within hours</span>
              </div>
            </a>
            <a href="https://maps.google.com/?q=No+4,+Carter+Street,+Adekunle,+Yaba,+Lagos,+Nigeria" target="_blank" rel="noopener noreferrer" class="flex items-center gap-4 bg-white rounded-2xl border border-[#B9C7E8]/25 p-5 hover:border-[#0D21A5]/30 transition-colors group">
              <span class="h-10 w-10 rounded-xl bg-[#0D21A5]/5 text-[#0D21A5] flex items-center justify-center shrink-0 group-hover:bg-[#0D21A5] group-hover:text-white transition-colors">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
              </span>
              <div>
                <span class="block text-[9px] font-black uppercase tracking-widest text-zinc-400 mb-0.5">Office Address</span>
                <span class="block text-sm font-bold text-zinc-800">No 4, Carter Street, Adekunle</span>
                <span class="block text-xs font-semibold text-zinc-400">Yaba, Lagos State, Nigeria</span>
              </div>
            </a>
          </div>
        </div>
      </div>
    </section>
  </main>

  {{-- ── FOOTER ──────────────────────────────────────────────────────────── --}}
  <footer class="w-full bg-white border-t border-[#B9C7E8]/20 py-8">
    <div class="max-w-6xl mx-auto px-6 md:px-10 flex flex-col sm:flex-row items-center justify-between gap-4 w-full">
      <img src="{{ asset('images/logo.png') }}" alt="HFS Consult" class="h-12 object-contain">
      <span class="text-[10px] font-bold text-zinc-400">&copy; {{ date('Y') }} HFS Consult Limited. All rights reserved.</span>
      <button onclick="window.scrollTo({top:0,behavior:'smooth'})" class="rounded-lg bg-zinc-50 border border-zinc-200 h-8 w-8 flex items-center justify-center text-zinc-400 hover:text-[#0D21A5] hover:bg-[#B9C7E8]/20 transition-all" aria-label="Back to top">↑</button>
    </div>
  </footer>

  {{-- ── STRATEGY MODAL ────────────────────────────────────────────────── --}}
  <div id="strategy-modal" class="hidden fixed inset-0 z-50 items-center justify-center bg-black/60 p-4 backdrop-blur-md animate-fade-in">
    <div class="relative w-full max-w-2xl rounded-2xl bg-white border border-[#B9C7E8]/35 p-8 sm:p-10 overflow-hidden max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
      <div class="absolute top-0 right-0 w-48 h-48 bg-[#B9C7E8] rounded-full blur-3xl opacity-20 -z-10"></div>
      <div class="absolute bottom-0 left-0 w-48 h-48 bg-[#D1D067] rounded-full blur-3xl opacity-15 -z-10"></div>

      <div class="flex items-start justify-between border-b border-[#B9C7E8]/20 pb-5 mb-6">
        <div>
          <span class="text-[10px] font-black uppercase tracking-widest text-[#D1D067] bg-[#D1D067]/10 px-3 py-1 rounded-full">HFS Strategy Alignment</span>
          <h2 id="modal-title" class="text-2xl sm:text-3xl font-extrabold text-[#0D21A5] mt-2 leading-tight"></h2>
        </div>
        <button id="modal-close" class="flex items-center justify-center h-10 w-10 rounded-full bg-zinc-50 border border-zinc-100 text-zinc-400 hover:text-[#0D21A5] hover:bg-[#B9C7E8]/20 transition-all" aria-label="Close modal">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="bg-[#f7f9fd] p-5 rounded-2xl border border-[#B9C7E8]/20 flex flex-col justify-between">
          <div>
            <span class="text-[10px] font-bold text-zinc-400 uppercase tracking-widest block">Target Profile</span>
            <span id="modal-profile" class="text-sm font-bold text-[#0D21A5] block mt-0.5"></span>
            <span class="text-[10px] font-bold text-zinc-400 uppercase tracking-widest block mt-4">Primary Asset Target</span>
            <span id="modal-asset" class="text-sm font-bold text-zinc-800 block mt-0.5"></span>
          </div>
          <div class="mt-4 pt-4 border-t border-[#B9C7E8]/10 flex items-center justify-between">
            <div>
              <span class="text-[10px] font-bold text-zinc-400 uppercase tracking-widest block">Assessed Risk Profile</span>
              <span id="modal-risk" class="text-sm font-extrabold text-[#0D21A5]"></span>
            </div>
            <div class="h-2 w-16 bg-[#B9C7E8]/30 rounded-full overflow-hidden">
              <div id="modal-risk-bar" class="h-full bg-[#0D21A5]"></div>
            </div>
          </div>
        </div>
        <div class="bg-[#0D21A5]/5 p-5 rounded-2xl border border-[#0D21A5]/10">
          <span class="text-[10px] font-bold text-[#0D21A5] uppercase tracking-widest block mb-3">Recommended Model Allocation</span>
          <div class="space-y-3">
            <div class="flex items-center justify-between">
              <span class="text-xs font-semibold text-zinc-600 flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-[#0D21A5]"></span>Primary Pillar:</span>
              <span id="modal-primary" class="text-xs font-bold text-[#0D21A5]"></span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-xs font-semibold text-zinc-600 flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-[#D1D067]"></span>Secondary Pillar:</span>
              <span id="modal-secondary" class="text-xs font-bold text-zinc-800"></span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-xs font-semibold text-zinc-600 flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-[#B9C7E8]"></span>Strategic Reserves:</span>
              <span id="modal-alt" class="text-xs font-bold text-zinc-500"></span>
            </div>
          </div>
        </div>
      </div>

      <div class="space-y-4 mb-8">
        <div>
          <span class="text-[10px] font-bold text-zinc-400 uppercase tracking-widest block mb-1">Advisory Analysis</span>
          <p id="modal-description" class="text-sm text-zinc-600 leading-relaxed font-medium"></p>
        </div>
        <div class="bg-[#D1D067]/10 p-4 rounded-xl border border-[#D1D067]/20">
          <p class="text-xs italic text-zinc-800 leading-relaxed font-bold text-center">&ldquo;Preserve capital, optimize returns, and build wealth that lasts.&rdquo;</p>
        </div>
      </div>

      <div class="flex flex-col sm:flex-row items-center gap-4 border-t border-[#B9C7E8]/20 pt-6">
        <a id="modal-wa-link" href="#" target="_blank" rel="noopener noreferrer"
          class="w-full sm:flex-1 text-center bg-[#0D21A5] text-white text-xs font-bold py-4 px-6 rounded-full hover:bg-[#0D21A5]/80 transition-colors shadow-md flex items-center justify-center gap-2">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.625 1.45 5.489.002 9.961-4.47 9.964-9.964.002-2.661-1.026-5.163-2.897-7.036A9.873 9.873 0 0 0 11.992 1.09c-5.492 0-9.965 4.471-9.968 9.965-.001 1.838.503 3.633 1.462 5.222l-.994 3.634 3.738-.98a9.839 9.839 0 0 0 4.417 1.022z"/></svg>
          Consult with Elizabeth on WhatsApp
        </a>
        <button id="modal-modify" class="w-full sm:w-auto text-xs font-bold text-zinc-500 hover:text-[#0D21A5] transition-colors py-4 px-6 rounded-full border border-zinc-200 hover:bg-zinc-50">
          Modify Selections
        </button>
      </div>
    </div>
  </div>

</div>
@endsection
@push('scripts')
<script>
// ── Contact form — AJAX submit (stays in place, no page reload) ────────────
const contactForm   = document.getElementById('contact-form');
const submitBtn     = document.getElementById('contact-submit-btn');
const submitSpinner = document.getElementById('contact-spinner');
const submitBtnText = document.getElementById('contact-btn-text');

if (contactForm && submitBtn) {
    contactForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        // Loading state
        submitBtn.disabled = true;
        submitSpinner.classList.remove('hidden');
        submitBtnText.textContent = 'Sending request...';

        // Remove any previous messages
        contactForm.querySelectorAll('.js-form-msg').forEach(el => el.remove());

        try {
            const formData = new FormData(contactForm);
            const response = await fetch(contactForm.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: formData,
            });

            const data = await response.json();

            if (response.ok && data.success) {
                // Show success message above the form
                const msg = document.createElement('div');
                msg.className = 'js-form-msg mb-4 bg-green-50 border border-green-200 text-green-800 text-xs font-bold px-4 py-3 rounded-xl flex items-center gap-2';
                msg.innerHTML = `<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="shrink-0"><polyline points="20 6 9 17 4 12"/></svg>${data.message}`;
                contactForm.prepend(msg);

                // Reset form fields but keep a fresh timing token
                contactForm.reset();
                const loadedAt = contactForm.querySelector('[name="form_loaded_at"]');
                if (loadedAt) loadedAt.value = Math.floor(Date.now() / 1000);

                // Scroll the message into view smoothly
                msg.scrollIntoView({ behavior: 'smooth', block: 'center' });
            } else {
                // Validation / rate-limit errors
                let errors = 'Something went wrong. Please try again.';
                if (response.status === 429) {
                    errors = 'Too many requests. Please wait a minute and try again.';
                } else if (data.message) {
                    errors = data.message;
                } else if (data.errors) {
                    errors = Object.values(data.errors).flat().join(' ');
                }
                const msg = document.createElement('div');
                msg.className = 'js-form-msg mb-4 bg-red-50 border border-red-200 text-red-700 text-xs font-bold px-4 py-3 rounded-xl';
                msg.textContent = errors;
                contactForm.prepend(msg);
            }
        } catch (err) {
            const msg = document.createElement('div');
            msg.className = 'js-form-msg mb-4 bg-red-50 border border-red-200 text-red-700 text-xs font-bold px-4 py-3 rounded-xl';
            msg.textContent = 'Network error. Please check your connection and try again.';
            contactForm.prepend(msg);
        } finally {
            // Restore button
            submitBtn.disabled = false;
            submitSpinner.classList.add('hidden');
            submitBtnText.textContent = 'Submit Advisory Request';
        }
    });
}

// ── Mobile menu toggle ──────────────────────────────────────────────────────
const menuToggle = document.getElementById('menu-toggle');
const mobileMenu = document.getElementById('mobile-menu');
const bar1 = document.getElementById('bar1');
const bar2 = document.getElementById('bar2');
const bar3 = document.getElementById('bar3');

menuToggle.addEventListener('click', () => {
    const isOpen = !mobileMenu.classList.contains('hidden');
    mobileMenu.classList.toggle('hidden');
    mobileMenu.classList.toggle('flex');
    bar1.style.transform = isOpen ? '' : 'rotate(45deg) translateY(8px)';
    bar2.style.opacity   = isOpen ? '' : '0';
    bar3.style.transform = isOpen ? '' : 'rotate(-45deg) translateY(-8px)';
});

// Close mobile menu on link click
mobileMenu.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', () => {
        mobileMenu.classList.add('hidden');
        mobileMenu.classList.remove('flex');
        bar1.style.transform = '';
        bar2.style.opacity   = '';
        bar3.style.transform = '';
    });
});

// ── Smooth scroll with header offset ───────────────────────────────────────
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        const href = this.getAttribute('href');
        if (href === '#') return;
        const target = document.querySelector(href);
        if (target) {
            e.preventDefault();
            const offset = 64;
            window.scrollTo({ top: target.getBoundingClientRect().top + window.scrollY - offset, behavior: 'smooth' });
        }
    });
});

// ── Strategy planner modal ──────────────────────────────────────────────────
const modal       = document.getElementById('strategy-modal');
const analyzeBtn  = document.getElementById('analyze-btn');
const modalClose  = document.getElementById('modal-close');
const modalModify = document.getElementById('modal-modify');

function closeModal() { modal.classList.add('hidden'); }
function openModal()  { modal.classList.remove('hidden'); }

modalClose.addEventListener('click', closeModal);
modalModify.addEventListener('click', closeModal);
modal.addEventListener('click', closeModal);

analyzeBtn.addEventListener('click', () => {
    const profile = document.getElementById('sel-profile').value;
    const goal    = document.getElementById('sel-goal').value;
    const asset   = document.getElementById('sel-asset').value;

    fetch('{{ route("strategy.analyze") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        },
        body: JSON.stringify({ profile, goal, asset }),
    })
    .then(r => r.json())
    .then(data => {
        document.getElementById('modal-title').textContent       = data.title;
        document.getElementById('modal-profile').textContent     = data.profile;
        document.getElementById('modal-asset').textContent       = data.asset;
        document.getElementById('modal-risk').textContent        = data.risk;
        document.getElementById('modal-primary').textContent     = data.primary;
        document.getElementById('modal-secondary').textContent   = data.secondary;
        document.getElementById('modal-alt').textContent         = data.alternative;
        document.getElementById('modal-description').textContent = data.description;

        // Risk bar width
        let riskPct = '20%';
        if (data.risk.includes('High'))   riskPct = '80%';
        else if (data.risk.includes('Medium')) riskPct = '50%';
        document.getElementById('modal-risk-bar').style.width = riskPct;

        // WhatsApp link
        const waMsg = `Hello Elizabeth, I ran the HFS Strategy Planner on your website for a ${data.profile} with a goal of ${data.goal} in ${data.asset}. I would like to schedule a private advisory consultation.`;
        document.getElementById('modal-wa-link').href = `https://wa.me/2348032548135?text=${encodeURIComponent(waMsg)}`;

        openModal();
    })
    .catch(() => alert('Could not load strategy. Please try again.'));
});
</script>
@endpush
