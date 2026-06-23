<?php
/*
 * This file is part of the CLIENTXCMS project.
 * It is the property of the CLIENTXCMS association.
 */
?>
@php($container = $container ?? 'max-w-md')
<!doctype html>
<html class="dark" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <title>@yield('title') {{ setting('seo_site_title') }}</title>
    @yield('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite('resources/themes/default/js/app.js')
    @vite('resources/themes/gamerack/css/app.scss')
    {!! app('seo')->head('auth', $meta_append ?? null) !!}
    {!! app('seo')->favicon('auth') !!}
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width">
</head>
<body class="gamerack-front dark" style="min-height:100vh;display:flex;align-items:flex-start;justify-content:center;background:#0a0a14;font-family:'Outfit',sans-serif;padding:3rem 1rem;position:relative;overflow-y:auto;">

{{-- Glow background --}}
<div id="gr-cursor-glow" style="position:fixed;inset:0;pointer-events:none;z-index:0;background:radial-gradient(circle 700px at var(--cx,-200px) var(--cy,-200px),rgba(139,92,246,.15) 0%,transparent 70%);"></div>
<div style="position:fixed;top:-20%;left:-10%;width:500px;height:500px;background:radial-gradient(circle,rgba(109,40,217,.12) 0%,transparent 65%);pointer-events:none;z-index:0;"></div>

<main class="w-full {{ $container }} mx-auto relative" style="z-index:1;">
    {{-- Logo --}}
    <div class="text-center mb-6">
        <a href="/">
            @if(setting('theme_header_logo', false))
                <img class="mx-auto h-10 w-auto" src="{{ setting('app_logo_text', asset('images/logo.png')) }}" alt="{{ setting('app_name') }}" height="40">
            @else
                <span style="font-size:1.6rem;font-weight:800;color:#fff;letter-spacing:-0.03em;">{{ setting('app_name', 'GameRack') }}</span>
            @endif
        </a>
    </div>

    {{-- Card --}}
    <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(139,92,246,0.2);border-radius:16px;box-shadow:0 24px 60px rgba(0,0,0,0.5),0 0 40px rgba(139,92,246,0.08);backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);padding:2rem;">
        @yield('content')
    </div>

    {{-- Back link --}}
    <p class="text-center mt-4" style="font-size:.85rem;color:rgba(255,255,255,.4);">
        <a href="/" style="color:rgba(139,92,246,.8);text-decoration:none;" onmouseover="this.style.color='#8b5cf6'" onmouseout="this.style.color='rgba(139,92,246,.8)'">← Retour à l'accueil</a>
    </p>
</main>

@yield('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(function(){
    var el=document.getElementById('gr-cursor-glow');
    if(!el)return;
    document.addEventListener('mousemove',function(e){
        el.style.setProperty('--cx',e.clientX+'px');
        el.style.setProperty('--cy',e.clientY+'px');
    });
})();
</script>
<script>
    document.querySelectorAll('.confirmation-popup').forEach(function(element){
        element.addEventListener('submit',function(event){
            event.preventDefault();
            Swal.fire({
                text: element.getAttribute('data-text')?? '{{ __('admin.doyouwantreally') }}',
                icon: element.getAttribute('data-icon')?? 'warning',
                confirmButtonText: element.getAttribute('data-confirm-button-text')?? '{{ __('global.delete') }}',
                showCancelButton: true,
                cancelButtonText: '{{ __('global.cancel') }}',
                confirmButtonColor:'#d33',
                cancelButtonColor:'#3085d6',
            }).then(function(result){ if(result.isConfirmed) element.submit(); });
        });
    });
</script>
</body>
</html>
