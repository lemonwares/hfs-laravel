@extends('layouts.app')

@section('content')
<div class="min-h-screen flex flex-col bg-[#f7f9fd]">

  {{-- Minimal header --}}
  <header class="w-full bg-white border-b border-[#B9C7E8]/20">
    <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
      <a href="{{ url('/') }}" aria-label="HFS Consult Home">
        <img src="{{ asset('images/logo.png') }}" alt="HFS Consult" class="h-12 object-contain">
      </a>
      <a href="{{ url('/') }}" class="rounded-full bg-[#0D21A5] hover:bg-[#0D21A5]/85 text-white font-bold text-xs px-5 py-2.5 transition-colors">
        Back to Home
      </a>
    </div>
  </header>

  {{-- Main content --}}
  <main class="flex-1 flex items-center justify-center px-6 py-20">
    <div class="max-w-xl w-full text-center flex flex-col items-center gap-8">

      <img src="{{ asset('images/logo.png') }}" alt="HFS Consult" class="h-20 object-contain opacity-80">

      {{-- 404 badge --}}
      <div class="space-y-3">
        <span class="text-[10px] font-black uppercase tracking-widest text-[#0D21A5] bg-[#B9C7E8]/35 px-4 py-1.5 rounded-full inline-block">
          Error 404
        </span>
        <h1 class="text-5xl sm:text-6xl font-black text-[#0D21A5] tracking-tight leading-none">
          Page Not Found
        </h1>
        <p class="text-zinc-500 text-sm font-semibold leading-relaxed max-w-sm mx-auto">
          The page you're looking for doesn't exist or may have been moved. Let's get you back on track.
        </p>
      </div>

      {{-- Philosophy quote --}}
      <div class="bg-[#D1D067]/10 border border-[#D1D067]/20 px-6 py-4 rounded-2xl max-w-sm w-full">
        <p class="text-xs italic font-bold text-zinc-700 text-center">
          &ldquo;Preserve capital, optimize returns, and build wealth that lasts.&rdquo;
        </p>
      </div>

      {{-- Actions --}}
      <div class="flex flex-wrap items-center justify-center gap-4">
        <a href="{{ url('/') }}"
          class="rounded-full bg-[#0D21A5] hover:bg-[#0D21A5]/85 px-8 py-3.5 text-xs font-bold text-white transition-colors">
          Go to Homepage
        </a>
        <a href="{{ url('/#contact') }}"
          class="rounded-full bg-[#B9C7E8]/20 hover:bg-[#B9C7E8]/40 border border-[#B9C7E8]/30 px-8 py-3.5 text-xs font-bold text-[#0D21A5] transition-colors">
          Contact Us
        </a>
      </div>

    </div>
  </main>

  {{-- Footer --}}
  <footer class="w-full bg-white border-t border-[#B9C7E8]/20 py-6">
    <div class="max-w-6xl mx-auto px-6 flex items-center justify-center">
      <span class="text-[10px] font-bold text-zinc-400">
        &copy; {{ date('Y') }} HFS Consult Limited. All rights reserved.
      </span>
    </div>
  </footer>

</div>
@endsection
