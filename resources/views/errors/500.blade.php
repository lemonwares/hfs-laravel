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

      {{-- 500 badge --}}
      <div class="space-y-3">
        <span class="text-[10px] font-black uppercase tracking-widest text-[#0D21A5] bg-[#B9C7E8]/35 px-4 py-1.5 rounded-full inline-block">
          Error 500
        </span>
        <h1 class="text-5xl sm:text-6xl font-black text-[#0D21A5] tracking-tight leading-none">
          Server Error
        </h1>
        <p class="text-zinc-500 text-sm font-semibold leading-relaxed max-w-sm mx-auto">
          Something went wrong on our end. Our team has been notified and is working to resolve it. Please try again shortly.
        </p>
      </div>

      {{-- Status card --}}
      <div class="bg-white border border-[#B9C7E8]/25 rounded-2xl p-6 w-full max-w-sm space-y-3">
        <span class="text-[9px] font-black uppercase tracking-widest text-zinc-400 block">What you can do</span>
        <div class="space-y-2 text-left">
          <div class="flex items-center gap-3">
            <span class="h-1.5 w-1.5 rounded-full bg-[#D1D067] shrink-0"></span>
            <span class="text-xs font-semibold text-zinc-600">Refresh the page and try again</span>
          </div>
          <div class="flex items-center gap-3">
            <span class="h-1.5 w-1.5 rounded-full bg-[#B9C7E8] shrink-0"></span>
            <span class="text-xs font-semibold text-zinc-600">Return to the homepage</span>
          </div>
          <div class="flex items-center gap-3">
            <span class="h-1.5 w-1.5 rounded-full bg-[#6D85B3] shrink-0"></span>
            <span class="text-xs font-semibold text-zinc-600">
              Reach us directly at
              <a href="mailto:info@hfsconsult.org" class="text-[#0D21A5] font-bold hover:underline">info@hfsconsult.org</a>
            </span>
          </div>
        </div>
      </div>

      {{-- Actions --}}
      <div class="flex flex-wrap items-center justify-center gap-4">
        <a href="{{ url('/') }}"
          class="rounded-full bg-[#0D21A5] hover:bg-[#0D21A5]/85 px-8 py-3.5 text-xs font-bold text-white transition-colors">
          Go to Homepage
        </a>
        <button onclick="window.location.reload()"
          class="rounded-full bg-[#B9C7E8]/20 hover:bg-[#B9C7E8]/40 border border-[#B9C7E8]/30 px-8 py-3.5 text-xs font-bold text-[#0D21A5] transition-colors cursor-pointer">
          Try Again
        </button>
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
