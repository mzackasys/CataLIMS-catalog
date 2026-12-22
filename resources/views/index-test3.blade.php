<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="CataLIMS connects laboratory samples, instrument data, quality decisions, and audit records in one controlled workflow.">
    <title>CataLIMS — Every sample, one unbroken record</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700&display=swap">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
        :root {
            --midnight: #01047b;
            --ocean: #0f7fc4;
            --acid: #def434;
            --ink: #0b1324;
            --paper: #f4f7fa;
        }
        body { background: #fff; color: var(--ink); }
        /* Page typeface: Sora everywhere (Space Grotesk as fallback). Elements with .data-font keep JetBrains Mono. */
        .display-font { font-family: 'Sora', 'Space Grotesk', system-ui, sans-serif; }
        .data-font { font-family: 'JetBrains Mono', monospace; }
        .graph-paper {
            background-color: #f6f9fc;
            background-image:
                linear-gradient(rgba(15,127,196,.065) 1px, transparent 1px),
                linear-gradient(90deg, rgba(15,127,196,.065) 1px, transparent 1px);
            background-size: 24px 24px;
        }
        .dark-grid {
            background-color: #07111b;
            background-image:
                linear-gradient(rgba(153,209,239,.055) 1px, transparent 1px),
                linear-gradient(90deg, rgba(153,209,239,.055) 1px, transparent 1px);
            background-size: 30px 30px;
        }
        .noise {
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 140 140' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='2' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='.025'/%3E%3C/svg%3E");
        }
        .hairline { background: linear-gradient(90deg, transparent, rgba(1,4,123,.22), transparent); }
        .flow-line { stroke-dasharray: 7 10; animation: data-flow 2.4s linear infinite; }
        .flow-line.delay-1 { animation-delay: -.8s; }
        .flow-line.delay-2 { animation-delay: -1.6s; }
        .core-ring { animation: core-pulse 3s ease-in-out infinite; transform-origin: center; }
        .scan-line { animation: scan 3.5s ease-in-out infinite; }
        .ticker-track { animation: ticker 32s linear infinite; }
        .reveal { opacity: 0; transform: translateY(24px); transition: opacity .7s ease, transform .7s ease; }
        .reveal.is-visible { opacity: 1; transform: translateY(0); }
        @keyframes data-flow { to { stroke-dashoffset: -34; } }
        @keyframes core-pulse { 0%, 100% { transform: scale(.98); opacity: .55; } 50% { transform: scale(1.04); opacity: 1; } }
        @keyframes scan { 0%, 100% { transform: translateY(0); opacity: 0; } 15%, 85% { opacity: .7; } 50% { transform: translateY(190px); opacity: .45; } }
        @keyframes ticker { to { transform: translateX(-50%); } }
        /* Cinematic sample lifecycle */
        .cinematic-anchor { scroll-margin-top: 96px; }
        .sample-cinema__stage,
        .daq-cinema__stage { height: 100vh; min-height: 760px; overflow: hidden; }
        .sample-cinema__stage {
            position: relative;
            color: #fff;
            background:
                radial-gradient(circle at 50% 48%, rgba(15,127,196,.19), transparent 35%),
                radial-gradient(circle at 14% 80%, rgba(222,244,52,.09), transparent 28%),
                #07111b;
        }
        .sample-cinema__stage::before,
        .daq-cinema__stage::before {
            content: '';
            position: absolute;
            inset: 0;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(137,216,255,.045) 1px, transparent 1px),
                linear-gradient(90deg, rgba(137,216,255,.045) 1px, transparent 1px);
            background-size: 42px 42px;
            mask-image: linear-gradient(to bottom, #000, transparent 90%);
        }
        .sample-cinema__header,
        .daq-cinema__header { position: absolute; z-index: 20; left: 3.5%; right: 3.5%; top: 104px; display: flex; align-items: center; justify-content: space-between; }
        .cinema-scroll-cue { display: flex; align-items: center; gap: 10px; color: rgba(255,255,255,.38); font: 600 9px/1 'JetBrains Mono', monospace; letter-spacing: .16em; text-transform: uppercase; }
        .cinema-scroll-cue::before { content: ''; width: 38px; height: 1px; background: currentColor; }
        .sample-copy-stack { position: absolute; z-index: 12; left: 3.5%; top: 28%; width: min(29vw, 410px); min-height: 330px; }
        .sample-copy { position: absolute; inset: 0; visibility: hidden; opacity: 0; transform: translateY(28px); pointer-events: none; transition: opacity .3s ease, transform .45s ease; }
        .sample-copy.is-active { visibility: visible; opacity: 1; transform: translateY(0); pointer-events: auto; }
        .sample-copy__number { font: 600 10px/1 'JetBrains Mono', monospace; letter-spacing: .18em; color: #def434; }
        .sample-copy h3 { margin-top: 22px; max-width: 390px; font-size: clamp(2.3rem, 3.5vw, 4.6rem); line-height: .94; letter-spacing: -.05em; font-weight: 600; }
        .sample-copy p { margin-top: 24px; max-width: 370px; color: rgba(255,255,255,.57); font-size: 15px; line-height: 1.75; }
        .sample-copy__status { display: inline-flex; align-items: center; gap: 8px; margin-top: 27px; border: 1px solid rgba(255,255,255,.13); border-radius: 999px; padding: 9px 12px; color: rgba(255,255,255,.72); font: 600 9px/1 'JetBrains Mono', monospace; letter-spacing: .1em; text-transform: uppercase; }
        .sample-copy__status::before { content: ''; width: 7px; height: 7px; border-radius: 50%; background: #def434; box-shadow: 0 0 14px rgba(222,244,52,.8); }
        .sample-world { position: absolute; z-index: 5; inset: 19% 26% 12% 27%; perspective: 1300px; transform-style: preserve-3d; }
        .sample-track { position: absolute; left: -28%; right: -28%; top: 50%; height: 220px; transform: translateY(-20%) rotateX(68deg) translateZ(-110px); transform-style: preserve-3d; border: 1px solid rgba(137,216,255,.13); background: linear-gradient(90deg, transparent, rgba(15,127,196,.13), rgba(222,244,52,.06), transparent); box-shadow: inset 0 0 80px rgba(15,127,196,.08); }
        .sample-track::before { content: ''; position: absolute; left: 0; right: 0; top: 50%; height: 1px; background: linear-gradient(90deg, transparent, #0f7fc4, #def434, transparent); box-shadow: 0 0 22px rgba(15,127,196,.7); }
        .sample-track::after { content: ''; position: absolute; inset: 0; background: repeating-linear-gradient(90deg, transparent 0 12.2%, rgba(255,255,255,.08) 12.3%, transparent 12.5% 25%); }
        .sample-station { --station-x: 50%; position: absolute; z-index: 2; left: var(--station-x); top: 54%; width: 76px; transform: translate(-50%,-50%) translateZ(-40px); text-align: center; transition: opacity .4s ease, filter .4s ease; opacity: .28; filter: saturate(.3); }
        .sample-station:nth-of-type(1) { --station-x: 5%; }
        .sample-station:nth-of-type(2) { --station-x: 27.5%; }
        .sample-station:nth-of-type(3) { --station-x: 50%; }
        .sample-station:nth-of-type(4) { --station-x: 72.5%; }
        .sample-station:nth-of-type(5) { --station-x: 95%; }
        .sample-station.is-active,
        .sample-station.is-complete { opacity: 1; filter: none; }
        .sample-station__node { position: relative; margin: 0 auto; width: 44px; height: 44px; border: 1px solid rgba(137,216,255,.45); border-radius: 50%; background: rgba(7,17,27,.88); display: grid; place-items: center; color: #89d8ff; font: 600 10px 'JetBrains Mono', monospace; box-shadow: 0 0 0 9px rgba(15,127,196,.04); }
        .sample-station.is-active .sample-station__node { border-color: #def434; color: #01047b; background: #def434; box-shadow: 0 0 0 10px rgba(222,244,52,.07), 0 0 35px rgba(222,244,52,.38); }
        .sample-station.is-complete .sample-station__node { background: #0f7fc4; color: white; }
        .sample-station span { display: block; margin-top: 12px; color: rgba(255,255,255,.54); font: 600 8px/1.4 'JetBrains Mono', monospace; letter-spacing: .08em; text-transform: uppercase; white-space: nowrap; }
        .sample-capsule { position: absolute; z-index: 8; left: 50%; top: 42%; width: 92px; height: 196px; margin: -98px 0 0 -46px; transform-style: preserve-3d; filter: drop-shadow(0 26px 28px rgba(0,0,0,.42)); will-change: transform; }
        .sample-capsule__cap { position: absolute; z-index: 3; left: 10px; right: 10px; top: 0; height: 34px; border-radius: 13px 13px 8px 8px; border: 1px solid rgba(255,255,255,.55); background: linear-gradient(90deg,#aec0cb,#fff 45%,#8ca2b0); box-shadow: inset 0 -7px 12px rgba(7,17,27,.2); }
        .sample-capsule__glass { position: absolute; inset: 27px 5px 0; overflow: hidden; border: 1px solid rgba(255,255,255,.55); border-radius: 16px 16px 38px 38px; background: linear-gradient(90deg,rgba(255,255,255,.08),rgba(255,255,255,.32) 35%,rgba(137,216,255,.09) 68%,rgba(255,255,255,.04)); box-shadow: inset 10px 0 18px rgba(255,255,255,.08), inset -12px 0 22px rgba(7,17,27,.3), 0 0 36px rgba(15,127,196,.18); backdrop-filter: blur(3px); }
        .sample-capsule__liquid { position: absolute; inset: 63% 0 0; border-radius: 0 0 34px 34px; background: linear-gradient(90deg,#765d24,#d3a638 45%,#604a1e); box-shadow: 0 -4px 10px rgba(222,244,52,.17), inset 12px 0 14px rgba(255,255,255,.14); }
        .sample-capsule__liquid::before { content: ''; position: absolute; left: 0; right: 0; top: -5px; height: 10px; border-radius: 50%; background: #d8b54c; }
        .sample-capsule__label { position: absolute; z-index: 2; left: 8px; right: 8px; top: 70px; border-radius: 3px; padding: 8px 5px; background: rgba(255,255,255,.9); color: #07111b; text-align: center; font: 600 7px/1.3 'JetBrains Mono', monospace; box-shadow: 0 3px 10px rgba(0,0,0,.15); }
        .sample-capsule__barcode { height: 17px; margin-top: 5px; background: repeating-linear-gradient(90deg,#07111b 0 1px,transparent 1px 3px,#07111b 3px 5px,transparent 5px 7px); }
        .sample-capsule__halo { position: absolute; left: 50%; top: 50%; width: 230px; height: 230px; border: 1px solid rgba(137,216,255,.17); border-radius: 50%; transform: translate(-50%,-50%) rotateX(72deg) translateZ(-30px); box-shadow: 0 0 70px rgba(15,127,196,.18); }
        .sample-custody { position: absolute; z-index: 11; right: 3.5%; top: 25%; width: min(25vw, 350px); transform-style: preserve-3d; border: 1px solid rgba(255,255,255,.12); border-radius: 18px; background: rgba(10,25,37,.75); padding: 20px; backdrop-filter: blur(18px); box-shadow: 0 30px 80px rgba(0,0,0,.3); }
        .sample-custody__row { display: grid; grid-template-columns: 34px 1fr auto; gap: 11px; align-items: center; padding: 12px 0; border-top: 1px solid rgba(255,255,255,.08); opacity: .24; transition: opacity .4s ease, transform .4s ease; transform: translateX(8px); }
        .sample-custody__row.is-active,
        .sample-custody__row.is-complete { opacity: 1; transform: translateX(0); }
        .sample-custody__row.is-active { color: #def434; }
        .sample-cinema__footer,
        .daq-cinema__footer { position: absolute; z-index: 20; left: 3.5%; right: 3.5%; bottom: 30px; }
        .sample-cinema__progress,
        .daq-cinema__progress { height: 2px; background: rgba(255,255,255,.12); overflow: hidden; }
        .sample-cinema__progress-fill,
        .daq-cinema__progress-fill { width: 100%; height: 100%; transform: scaleX(0); transform-origin: left; background: linear-gradient(90deg,#0f7fc4,#def434); box-shadow: 0 0 18px rgba(222,244,52,.4); }
        .cinema-chapters { display: grid; margin-top: 14px; }
        .cinema-chapters--five { grid-template-columns: repeat(5,1fr); }
        .cinema-chapters--four { grid-template-columns: repeat(4,1fr); }
        .cinema-chapter { color: rgba(255,255,255,.25); font: 600 8px/1.3 'JetBrains Mono', monospace; letter-spacing: .1em; text-transform: uppercase; transition: color .35s ease; }
        .cinema-chapter.is-active { color: #def434; }
        .cinema-chapter.is-complete { color: rgba(137,216,255,.7); }

        /* Cinematic DAQ */
        .daq-cinema__stage { position: relative; color: #fff; background: radial-gradient(circle at 60% 50%,rgba(15,127,196,.18),transparent 34%),#030a11; }
        .daq-copy-stack { position: absolute; z-index: 15; left: 3.5%; top: 27%; width: min(29vw,410px); min-height: 350px; }
        .daq-copy { position: absolute; inset: 0; visibility: hidden; opacity: 0; transform: translateY(26px); transition: opacity .3s ease, transform .45s ease; pointer-events: none; }
        .daq-copy.is-active { visibility: visible; opacity: 1; transform: translateY(0); pointer-events: auto; }
        .daq-copy h3 { margin-top: 22px; font-size: clamp(2.45rem,3.6vw,4.8rem); line-height: .92; letter-spacing: -.055em; font-weight: 600; }
        .daq-copy p { margin-top: 24px; max-width: 385px; color: rgba(255,255,255,.56); font-size: 15px; line-height: 1.75; }
        .daq-viewport { position: absolute; z-index: 5; inset: 16% 2.5% 10% 31%; perspective: 1400px; transform-style: preserve-3d; }
        .daq-horizon { position: absolute; inset: 20% -10% -15%; transform: rotateX(68deg) translateZ(-220px); transform-origin: center; border: 1px solid rgba(137,216,255,.1); background-image: linear-gradient(rgba(137,216,255,.07) 1px,transparent 1px),linear-gradient(90deg,rgba(137,216,255,.07) 1px,transparent 1px); background-size: 56px 56px; mask-image: linear-gradient(to top,#000,transparent 92%); }
        .daq-packet { position: absolute; z-index: 5; left: 2%; top: calc(21% + var(--packet-index) * 15%); width: 210px; min-height: 72px; transform-style: preserve-3d; border: 1px solid rgba(137,216,255,.2); border-radius: 12px; background: linear-gradient(135deg,rgba(255,255,255,.1),rgba(255,255,255,.025)); padding: 13px 14px; box-shadow: 0 16px 35px rgba(0,0,0,.2); backdrop-filter: blur(12px); will-change: transform,opacity; }
        .daq-packet::after { content: ''; position: absolute; right: -7px; top: 50%; width: 7px; height: 1px; background: #0f7fc4; box-shadow: 0 0 10px #0f7fc4; }
        .daq-packet strong { display: block; font-size: 12px; }
        .daq-packet span { display: block; margin-top: 5px; color: rgba(255,255,255,.4); font: 500 8px 'JetBrains Mono',monospace; }
        .daq-core-shell { position: absolute; z-index: 8; left: 51%; top: 48%; width: 230px; height: 230px; margin: -115px 0 0 -115px; transform-style: preserve-3d; will-change: transform; }
        .daq-core-3d { position: absolute; inset: 0; display: grid; place-items: center; border: 1px solid rgba(137,216,255,.48); border-radius: 50%; background: radial-gradient(circle at 34% 28%,#2c708f,#123247 38%,#071621 70%); box-shadow: inset -24px -30px 45px rgba(0,0,0,.38),inset 15px 16px 28px rgba(137,216,255,.12),0 0 80px rgba(15,127,196,.32); text-align: center; }
        .daq-core-3d::before,
        .daq-core-3d::after { content: ''; position: absolute; inset: -34px; border: 1px solid rgba(137,216,255,.18); border-radius: 50%; transform: rotateX(68deg); }
        .daq-core-3d::after { inset: -64px; border-color: rgba(222,244,52,.1); transform: rotateY(72deg); }
        .daq-core-3d strong { color: #def434; font: 600 10px 'JetBrains Mono',monospace; letter-spacing: .16em; text-transform: uppercase; }
        .daq-core-3d span { display: block; margin-top: 10px; font-size: 22px; font-weight: 600; }
        .daq-beams { position: absolute; inset: 0; width: 100%; height: 100%; overflow: visible; pointer-events: none; }
        .daq-beam { fill: none; stroke: url(#daqBeamGradient); stroke-width: 1.25; opacity: .62; }
        .daq-rule { position: absolute; z-index: 10; left: calc(51% + var(--rule-x)); top: calc(48% + var(--rule-y)); min-width: 118px; border: 1px solid rgba(222,244,52,.27); border-radius: 8px; background: rgba(7,17,27,.88); padding: 10px 12px; color: #def434; font: 600 8px/1.35 'JetBrains Mono',monospace; letter-spacing: .06em; text-align: center; box-shadow: 0 12px 30px rgba(0,0,0,.26); will-change: transform,opacity; }
        .daq-result { position: absolute; z-index: 11; right: 0; top: 24%; width: min(25vw,330px); transform-style: preserve-3d; border: 1px solid rgba(137,216,255,.28); border-radius: 16px; background: rgba(10,25,37,.9); padding: 20px; box-shadow: 0 32px 75px rgba(0,0,0,.38); backdrop-filter: blur(16px); will-change: transform,opacity; }
        .daq-result__bar { margin-top: 17px; height: 5px; overflow: hidden; border-radius: 99px; background: rgba(255,255,255,.1); }
        .daq-result__bar span { display: block; width: 86%; height: 100%; background: linear-gradient(90deg,#0f7fc4,#def434); }
        .daq-coa { position: absolute; z-index: 14; right: 3%; top: 16%; width: min(28vw,370px); min-height: 430px; transform-style: preserve-3d; border-radius: 10px; background: #f9fbfc; padding: 28px; color: #07111b; box-shadow: 0 45px 100px rgba(0,0,0,.55); will-change: transform,opacity; }
        .daq-coa::before { content: ''; position: absolute; inset: 10px; border: 1px solid rgba(1,4,123,.13); pointer-events: none; }
        .daq-coa__seal { display: grid; place-items: center; width: 68px; height: 68px; border: 1px solid #01047b; border-radius: 50%; color: #01047b; font: 700 9px 'JetBrains Mono',monospace; transform: rotate(-12deg); }
        .daq-coa__signature { margin-top: 26px; padding-top: 18px; border-top: 1px solid #dce3e8; color: #0f7fc4; font-family: cursive; font-size: 23px; }

        /* Static scrolling stories: preserve the technical backdrop without motion or 3D. */
        .sample-cinema__stage,
        .daq-cinema__stage { height: auto; min-height: 0; overflow: hidden; }
        .sample-cinema__stage { padding: 0 0 92px; }
        .daq-cinema__stage { padding: 0 0 96px; }
        .sample-cinema__header,
        .daq-cinema__header { position: relative; left: auto; right: auto; top: auto; padding: 108px 5% 44px; }
        .cinema-scroll-cue { display: none; }
        .sample-copy-stack,
        .daq-copy-stack { position: relative; left: auto; top: auto; width: min(1320px,90%); min-height: 0; margin: 0 auto; display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); border-top: 1px solid rgba(255,255,255,.13); }
        .sample-copy,
        .daq-copy { position: relative; inset: auto; visibility: visible; opacity: 1; transform: none; pointer-events: auto; min-height: 330px; padding: 42px 7% 48px 0; border-bottom: 1px solid rgba(255,255,255,.13); transition: none; }
        .sample-copy:nth-child(odd),
        .daq-copy:nth-child(odd) { border-right: 1px solid rgba(255,255,255,.13); padding-right: 8%; }
        .sample-copy:nth-child(even),
        .daq-copy:nth-child(even) { padding-left: 8%; }
        .sample-copy:last-child { grid-column: 1 / -1; min-height: 280px; padding-right: 50%; border-right: 0; }
        .sample-copy h3,
        .daq-copy h3 { font-size: clamp(2.25rem,3.5vw,4.25rem); }
        .sample-world,
        .daq-viewport,
        .sample-cinema__footer,
        .daq-cinema__footer { display: none; }
        .sample-custody { position: relative; right: auto; top: auto; width: min(900px,90%); margin: 64px auto 0; transform: none !important; opacity: 1 !important; }
        .sample-custody__row { opacity: 1; transform: none; }
        .sample-custody__row.is-active { color: inherit; }
        .sample-custody__row strong { color: rgba(255,255,255,.84); }
        .daq-static-map { position: relative; z-index: 4; width: min(1320px,90%); margin: 68px auto 0; display: grid; grid-template-columns: 1fr 64px 1fr 64px 1fr; align-items: stretch; border: 1px solid rgba(255,255,255,.14); border-radius: 22px; background: rgba(7,17,27,.72); box-shadow: 0 30px 80px rgba(0,0,0,.24); overflow: hidden; }
        .daq-static-column { padding: 28px; }
        .daq-static-column + .daq-static-column { border-left: 1px solid rgba(255,255,255,.1); }
        .daq-static-heading { color: rgba(255,255,255,.4); font: 600 9px/1 'JetBrains Mono',monospace; letter-spacing: .16em; text-transform: uppercase; }
        .daq-static-item { margin-top: 12px; border: 1px solid rgba(255,255,255,.1); border-radius: 10px; padding: 14px; background: rgba(255,255,255,.035); }
        .daq-static-item strong { display: block; color: rgba(255,255,255,.86); font-size: 13px; }
        .daq-static-item span { display: block; margin-top: 5px; color: rgba(255,255,255,.4); font: 500 9px/1.5 'JetBrains Mono',monospace; }
        .daq-static-item--accent { border-color: rgba(222,244,52,.3); background: rgba(222,244,52,.055); }
        .daq-static-item--accent strong { color: #def434; }
        .daq-static-arrow { display: grid; place-items: center; border-left: 1px solid rgba(255,255,255,.08); border-right: 1px solid rgba(255,255,255,.08); color: #def434; font-size: 22px; }
        .daq-static-note { width: min(1320px,90%); margin: 14px auto 0; color: rgba(255,255,255,.28); font: 500 8px/1.5 'JetBrains Mono',monospace; letter-spacing: .1em; text-align: right; text-transform: uppercase; }
        @media (max-width: 767px) {
            .sample-cinema__header,
            .daq-cinema__header { padding: 90px 5% 34px; }
            .sample-copy-stack,
            .daq-copy-stack { grid-template-columns: 1fr; }
            .sample-copy,
            .daq-copy,
            .sample-copy:nth-child(odd),
            .sample-copy:nth-child(even),
            .daq-copy:nth-child(odd),
            .daq-copy:nth-child(even),
            .sample-copy:last-child { grid-column: auto; min-height: 0; padding: 32px 0 38px; border-right: 0; }
            .sample-copy h3,
            .daq-copy h3 { font-size: 2.3rem; }
            .sample-custody { margin-top: 42px; }
            .daq-static-map { grid-template-columns: 1fr; }
            .daq-static-arrow { min-height: 48px; border: 0; border-top: 1px solid rgba(255,255,255,.08); border-bottom: 1px solid rgba(255,255,255,.08); transform: rotate(90deg); }
        }

        /* Brand typeface (same as the wordmark). Elements with .data-font keep JetBrains Mono. */
        .brand-font { font-family: 'Sora', 'Space Grotesk', system-ui, sans-serif; }
        /* Sora is wider than Space Grotesk, so the hero title is sized slightly smaller. */
        .hero-title { font-size: clamp(2.6rem, 5vw, 5.4rem); line-height: .95; letter-spacing: -.055em; }
        /* Wider hero: more room on both sides, with a larger share for the console. */
        @media (min-width: 1024px) {
            .hero-grid { max-width: 1380px; grid-template-columns: minmax(0, .8fr) minmax(0, 1.2fr); }
        }
        /* Keep the hero console clear of the sticky rail until the viewport is wide enough. */
        @media (min-width: 1024px) and (max-width: 1599px) {
            .hero-grid { padding-right: 96px; }
        }

        /* Hero before / after comparison */
        .ba { position: relative; }
        .ba__glow { position: absolute; inset: -20px; z-index: -1; border-radius: 3rem; background: rgba(1,4,123,.05); filter: blur(24px); }
        .ba__frame { overflow: hidden; border: 1px solid #cbd5e1; border-radius: 24px; background: #fff; box-shadow: 0 35px 90px -35px rgba(7,17,27,.35); }
        .ba__bar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; padding: 12px 16px; border-bottom: 1px solid #e2e8f0; background: rgba(248,250,252,.9); }
        .ba__toggle { position: relative; display: grid; grid-template-columns: 1fr 1fr; padding: 4px; border-radius: 999px; background: #e9eef4; }
        .ba__toggle-thumb { position: absolute; top: 4px; bottom: 4px; left: 4px; width: calc(50% - 4px); border-radius: 999px; background: #01047B; box-shadow: 0 6px 16px -6px rgba(1,4,123,.6); transition: transform .45s cubic-bezier(.2,.75,.2,1); }
        .ba__toggle-thumb.is-right { transform: translateX(100%); }
        .ba__toggle button { position: relative; z-index: 1; padding: 8px 16px; border-radius: 999px; font-size: 12px; font-weight: 600; color: #64748b; white-space: nowrap; transition: color .3s ease; }
        .ba__toggle button.is-active { color: #fff; }
        .ba__sample { color: #64748b; font-size: 10px; font-weight: 600; letter-spacing: .12em; text-transform: uppercase; }
        .ba__stage { position: relative; min-height: 470px; }

        /* Without: same evidence rows, each stored somewhere else and flagged */
        .ba__record--broken { background-color: #f7f5f2; background-image: radial-gradient(rgba(120,100,70,.10) 1px, transparent 1px); background-size: 18px 18px; }
        .ba__record--broken .ba-record__eyebrow { color: #b45309; }
        .ba__record--broken .ba-chain { border-style: dashed; border-color: #d6d3d1; }
        .ba__record--broken .ba-chain::before { background: repeating-linear-gradient(#cbd5e1 0 5px, transparent 5px 11px); }
        .ba__record--broken .ba-chain__code { background: #e7e5e4; color: #57534e; }
        .ba__record--broken .ba-chain__text span { color: #44403c; font-weight: 500; }
        .ba-chain__row.is-warn .ba-chain__note { color: #b45309; }
        .ba-chain__row.is-warn .ba-chain__check { background: #fde68a; color: #92400e; font-size: 12px; font-weight: 700; }
        .ba-chain__row.is-error { background: #fef2f2; }
        .ba-chain__row.is-error .ba-chain__note { color: #b91c1c; font-weight: 600; }
        .ba-chain__row.is-error .ba-chain__check { background: #b91c1c; color: #fff; font-size: 14px; font-weight: 700; line-height: 1; }
        .ba-pill--warn { background: #fde68a; color: #78350f; }
        /* Shared summary strip */
        .ba-summary { position: absolute; left: 16px; right: 16px; bottom: 16px; display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); overflow: hidden; border-radius: 14px; }
        .ba-summary > div { padding: 10px 12px; }
        .ba-summary > div + div { border-left: 1px solid rgba(0,0,0,.08); }
        .ba-summary strong { display: block; font-size: 17px; font-weight: 700; line-height: 1.1; }
        .ba-summary span { display: block; margin-top: 3px; font-size: 8px; letter-spacing: .1em; text-transform: uppercase; }
        .ba-summary--bad { border: 1px solid #fecaca; background: rgba(255,241,240,.96); }
        .ba-summary--bad strong { color: #b91c1c; }
        .ba-summary--bad span { color: #9f5050; }
        .ba-summary--good { background: #01047B; }
        .ba-summary--good > div + div { border-left-color: rgba(255,255,255,.1); }
        .ba-summary--good strong { color: #DEF434; }
        .ba-summary--good span { color: rgba(255,255,255,.55); }

        /* With: one connected record */
        .ba__record { position: absolute; inset: 0; padding: 18px 18px 0; background-color: #f6f9fc; background-image: linear-gradient(rgba(15,127,196,.065) 1px, transparent 1px), linear-gradient(90deg, rgba(15,127,196,.065) 1px, transparent 1px); background-size: 24px 24px; }
        .ba-record__head { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; }
        .ba-record__eyebrow { font-size: 9px; font-weight: 600; letter-spacing: .16em; text-transform: uppercase; color: #0F7FC4; }
        .ba-record__title { margin-top: 4px; font-size: 20px; font-weight: 700; letter-spacing: -.02em; color: #01047B; }
        .ba-record__meta { margin-top: 2px; font-size: 12px; color: #64748b; }
        .ba-pill { flex-shrink: 0; border-radius: 999px; background: #6ee7b7; padding: 6px 11px; font-size: 10px; font-weight: 600; color: #064e3b; }
        .ba-chain { position: relative; margin-top: 14px; overflow: hidden; border: 1px solid #e2e8f0; border-radius: 14px; background: #fff; }
        .ba-chain::before { content: ''; position: absolute; left: 33px; top: 18px; bottom: 18px; width: 1px; background: linear-gradient(#0F7FC4, #DEF434); }
        .ba-chain__row { position: relative; display: grid; grid-template-columns: 44px minmax(0, 1fr) auto 22px; align-items: center; gap: 12px; padding: 7px 14px 7px 12px; animation: ba-in .45s ease both; animation-delay: calc(var(--i) * 90ms + 150ms); }
        .ba-chain__row + .ba-chain__row { border-top: 1px solid #f1f5f9; }
        @keyframes ba-in { from { opacity: 0; transform: translateX(10px); } to { opacity: 1; transform: none; } }
        .ba-chain__code { position: relative; z-index: 1; display: grid; place-items: center; height: 26px; border-radius: 7px; background: #01047B; color: #DEF434; font-size: 8px; font-weight: 600; }
        .ba-chain__text strong { display: block; font-size: 10px; font-weight: 500; color: #94a3b8; }
        .ba-chain__text span { display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: 13px; font-weight: 600; color: #01047B; }
        .ba-chain__note { font-size: 11px; color: #64748b; text-align: right; }
        .ba-chain__check { display: grid; place-items: center; width: 20px; height: 20px; border-radius: 50%; background: #DEF434; color: #01047B; }
        .ba-chain__check svg { width: 11px; height: 11px; }

        .ba__footer { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 12px 20px; background: #07111b; color: #fff; font-size: 12px; font-weight: 600; }
        .ba__footer-tag { font-size: 10px; color: #fca5a5; transition: color .3s ease; }
        .ba__footer-tag.is-good { color: #DEF434; }
        .ba__caption { margin-top: 12px; text-align: center; font-size: 9px; letter-spacing: .14em; text-transform: uppercase; color: #94a3b8; }

        @media (max-width: 640px) {
            .ba__stage { min-height: 520px; }
            .ba-summary { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .ba-summary > div:nth-child(3) { border-left: 0; }
            .ba-chain__note { display: none; }
        }

        /* Hero live audit feed */
        .af { position: relative; }
        .af__glow { position: absolute; inset: -20px; z-index: -1; border-radius: 3rem; background: rgba(1,4,123,.05); filter: blur(24px); }
        .af__frame { overflow: hidden; border: 1px solid #cbd5e1; border-radius: 24px; background: #fff; box-shadow: 0 35px 90px -35px rgba(7,17,27,.35); }
        .af__bar { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 14px 18px; border-bottom: 1px solid #e2e8f0; background: rgba(248,250,252,.9); }
        .af__live { display: inline-flex; align-items: center; gap: 9px; color: #01047B; font-size: 10px; font-weight: 600; letter-spacing: .16em; text-transform: uppercase; }
        .af__pulse { position: relative; width: 8px; height: 8px; border-radius: 50%; background: #10b981; }
        .af__pulse::after { content: ''; position: absolute; inset: -4px; border-radius: 50%; border: 2px solid #10b981; animation: af-pulse 1.8s ease-out infinite; }
        @keyframes af-pulse { from { transform: scale(.6); opacity: .9; } to { transform: scale(1.8); opacity: 0; } }
        .af__bar-note { color: #94a3b8; font-size: 10px; letter-spacing: .12em; text-transform: uppercase; }
        .af__overview { padding: 14px 18px 12px; border-bottom: 1px solid #e2e8f0; background-color: #f6f9fc; background-image: linear-gradient(rgba(15,127,196,.065) 1px, transparent 1px), linear-gradient(90deg, rgba(15,127,196,.065) 1px, transparent 1px); background-size: 24px 24px; }
        .af__stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 8px; }
        .af__stats > div { border: 1px solid #e2e8f0; border-radius: 12px; background: #fff; padding: 9px 11px; }
        .af__stats > div.is-alert { border-color: #fcd34d; background: #fffbeb; }
        .af__stats > div.is-alert strong { color: #b45309; }
        .af__stats strong { display: block; font-size: 20px; font-weight: 700; letter-spacing: -.03em; color: #01047B; font-variant-numeric: tabular-nums; }
        .af__stats span { display: block; margin-top: 2px; color: #64748b; font-size: 8px; letter-spacing: .12em; text-transform: uppercase; }

        /* Overview carousel: two panels per view, slides one panel at a time */
        .af-car { margin-top: 10px; }
        .af-car__bar { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 7px; }
        .af-car__title { color: #64748b; font-size: 9px; font-weight: 600; letter-spacing: .14em; text-transform: uppercase; }
        .af-car__nav { display: flex; align-items: center; gap: 6px; }
        .af-car__dots { display: flex; gap: 4px; margin-right: 4px; }
        .af-car__dots button { width: 6px; height: 6px; border-radius: 999px; background: #cbd5e1; transition: width .3s ease, background-color .3s ease; }
        .af-car__dots button.is-active { width: 16px; background: #01047B; }
        .af-car__arrow { display: grid; place-items: center; width: 22px; height: 22px; border: 1px solid #e2e8f0; border-radius: 50%; background: #fff; color: #01047B; font-size: 14px; line-height: 1; transition: border-color .2s ease; }
        .af-car__arrow:hover { border-color: #01047B; }
        /* Clip sideways only, so the chart tooltip can rise above its panel. */
        .af-car__viewport { overflow: hidden; overflow-x: clip; overflow-y: visible; }
        .af-car__track { --per: 2; --gap: 10px; display: flex; gap: var(--gap); transform: translateX(calc(var(--i, 0) * -1 * ((100% - var(--gap) * (var(--per) - 1)) / var(--per) + var(--gap)))); transition: transform .6s cubic-bezier(.2,.75,.2,1); }
        .af-car__track > * { flex: 0 0 calc((100% - var(--gap) * (var(--per) - 1)) / var(--per)); height: 168px; }

        /* Shared card for the extra panels */
        .af-card { display: flex; flex-direction: column; min-width: 0; border: 1px solid #e2e8f0; border-radius: 12px; background: #fff; padding: 10px 12px 9px; }
        .af-card__tag { color: #94a3b8; font-size: 8px; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; }

        /* Reagent & inventory: donut */
        .af-inv { display: flex; flex: 1; align-items: center; gap: 12px; margin-top: 6px; }
        .af-inv__donut { width: 96px; height: 96px; flex-shrink: 0; }
        .af-inv__seg { transition: stroke-width .2s ease; cursor: pointer; }
        .af-inv__seg:hover { stroke-width: 14; }
        .af-inv__num { fill: #01047B; font-family: 'Sora', sans-serif; font-size: 14px; font-weight: 700; }
        .af-inv__cap { fill: #94a3b8; font-family: 'JetBrains Mono', monospace; font-size: 6px; letter-spacing: .1em; text-transform: uppercase; }
        .af-inv__side { flex: 1; min-width: 0; }
        .af-inv__legend li { display: flex; align-items: center; gap: 6px; color: #64748b; font-size: 9px; line-height: 1.9; }
        .af-inv__legend i { width: 8px; height: 8px; border-radius: 2px; box-shadow: inset 0 0 0 1px rgba(1,4,123,.12); }
        .af-inv__legend b { margin-left: auto; color: #01047B; font-weight: 600; }
        .af-inv__alerts { margin-top: 6px; border-top: 1px solid #f1f5f9; padding-top: 6px; }
        .af-inv__alerts li { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; color: #475569; font-size: 10px; line-height: 1.9; }
        .af-inv__alerts span { display: inline-block; width: 26px; margin-right: 6px; border-radius: 4px; text-align: center; font-size: 8px; font-weight: 700; text-transform: uppercase; }
        .af-inv__alerts .is-low { background: #e0f2fe; color: #0369a1; }
        .af-inv__alerts .is-exp { background: #f2fbb0; color: #4d5a07; }

        /* Deviation & CAPA: line chart */
        .af-dev { display: flex; flex: 1; flex-direction: column; margin-top: 6px; }
        /* Natural aspect ratio (no stretching): the viewBox matches the panel width. */
        .af-dev__chart { display: block; width: 100%; height: auto; overflow: visible; }
        .af-dev__pt { cursor: pointer; transition: r .2s ease; }
        .af-dev__pt:hover { r: 4.5; }
        .af-dev__axis { display: flex; justify-content: space-between; padding: 0 1%; color: #94a3b8; font-size: 8px; }
        .af-dev__kpis { display: flex; flex-wrap: wrap; align-items: center; gap: 4px 8px; margin-top: auto; padding-top: 6px; }
        .af-dev__kpis > span.data-font { display: inline-flex; align-items: center; gap: 4px; color: #64748b; font-size: 8px; text-transform: uppercase; letter-spacing: .06em; }
        .af-dev__key { width: 12px; height: 2px; border-radius: 2px; }
        .af-dev__key.is-open { background: repeating-linear-gradient(90deg, #0F7FC4 0 4px, transparent 4px 6px); }
        .af-dev__key.is-closed { background: #01047B; }
        .af-dev__pill { border-radius: 999px; background: #fef3c7; padding: 2px 8px; color: #92400e; font-size: 9px; font-weight: 600; }
        .af-dev__pill.is-good { margin-left: auto; background: #f2fbb0; color: #3f4a06; }

        /* Change control: stage pipeline */
        .af-cc { display: flex; flex: 1; align-items: flex-end; justify-content: space-between; gap: 2px; margin-top: 8px; }
        .af-cc__col { display: flex; flex: 1; flex-direction: column; align-items: center; min-width: 0; }
        .af-cc__stack { display: flex; flex-direction: column-reverse; align-items: center; gap: 3px; min-height: 52px; }
        .af-cc__stack span { width: 26px; height: 7px; border-radius: 3px; background: #bae6fd; }
        .af-cc__col.is-focus .af-cc__stack span { background: #0F7FC4; }
        .af-cc__col.is-focus .af-cc__stack span:last-child { background: #DEF434; box-shadow: inset 0 0 0 1px rgba(1,4,123,.25); }
        .af-cc__col.is-live .af-cc__stack span { background: #01047B; }
        .af-cc__col strong { margin-top: 5px; color: #01047B; font-size: 14px; font-weight: 700; line-height: 1; }
        .af-cc__col > span.data-font { margin-top: 3px; color: #94a3b8; font-size: 8px; letter-spacing: .06em; text-transform: uppercase; }
        .af-cc__col.is-focus > span.data-font { color: #0F7FC4; font-weight: 600; }
        .af-cc__arrow { align-self: center; margin-bottom: 16px; color: #cbd5e1; font-size: 14px; }
        .af-cc__note { margin-top: 7px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; border-radius: 6px; background: #f8fafc; padding: 4px 7px; color: #475569; font-size: 10px; }
        .af-cc__note span { margin-right: 4px; color: #0F7FC4; font-weight: 600; }

        /* Analyst competency: authorization matrix */
        .af-comp { width: 100%; margin-top: 6px; border-collapse: collapse; font-size: 10px; }
        .af-comp th, .af-comp td { padding: 3px 4px; border-bottom: 1px solid #f1f5f9; text-align: center; }
        .af-comp thead th { color: #94a3b8; font-size: 8px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; }
        .af-comp thead th:first-child, .af-comp tbody th { text-align: left; }
        .af-comp tbody th { color: #334155; font-weight: 500; white-space: nowrap; }
        .af-comp tbody tr:last-child > * { border-bottom: 0; }
        .af-comp tbody tr:hover { background: #f8fafc; }
        .af-comp__mark { display: inline-grid; place-items: center; width: 18px; height: 18px; border-radius: 50%; font-size: 10px; font-weight: 700; cursor: default; }
        .af-comp__mark.is-ok { background: #DEF434; color: #01047B; }
        .af-comp__mark.is-exp { background: #fde68a; color: #92400e; }
        .af-comp__mark.is-no { background: #fee2e2; color: #b91c1c; }
        .af-comp__mark.is-na { background: #f1f5f9; color: #94a3b8; }
        .af-chart { display: flex; flex-direction: column; min-width: 0; border: 1px solid #e2e8f0; border-radius: 12px; background: #fff; padding: 10px 12px 8px; }
        .af-cal { display: flex; flex-direction: column; min-width: 0; border: 1px solid #e2e8f0; border-radius: 12px; background: #fff; padding: 10px 12px 8px; }
        .af-cal__head { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
        .af-cal__ok { display: inline-flex; align-items: center; gap: 5px; color: #059669; font-size: 9px; font-weight: 600; letter-spacing: .06em; text-transform: uppercase; }
        .af-cal__ok::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: #10b981; }
        .af-cal__list { display: flex; flex: 1; flex-direction: column; justify-content: space-between; gap: 6px; margin-top: 10px; }
        .af-cal__row { display: grid; grid-template-columns: 52px minmax(0, 1fr) 34px; align-items: center; gap: 8px; border-radius: 6px; cursor: default; transition: background-color .2s ease; }
        .af-cal__row:hover { background: #f8fafc; }
        .af-cal__code { color: #01047B; font-size: 10px; font-weight: 600; }
        .af-cal__track { height: 6px; overflow: hidden; border-radius: 999px; background: #eef2f6; }
        .af-cal__track > span { display: block; height: 100%; border-radius: 999px; background: #0F7FC4; transition: width .6s ease; }
        .af-cal__left { color: #475569; font-size: 10px; font-weight: 600; text-align: right; font-variant-numeric: tabular-nums; }
        .af-cal__row.is-urgent .af-cal__track > span { background: #dc2626; }
        .af-cal__row.is-urgent .af-cal__left { color: #dc2626; }
        .af-cal__row.is-soon .af-cal__track > span { background: #f59e0b; }
        .af-cal__row.is-soon .af-cal__left { color: #b45309; }
        .af-cal__foot { margin-top: 8px; color: #94a3b8; font-size: 8px; letter-spacing: .08em; text-transform: uppercase; }
        .af-chart__head { display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 6px 10px; }
        .af-chart__title { color: #01047B; font-size: 12px; font-weight: 600; }
        .af-chart__legend { display: flex; flex-wrap: wrap; align-items: center; gap: 5px; margin-top: 3px; color: #94a3b8; font-size: 8px; letter-spacing: .06em; text-transform: uppercase; }
        .af-chart__range { display: inline-flex; flex-shrink: 0; padding: 3px; border-radius: 999px; background: #eef2f6; }
        .af-chart__range button { padding: 4px 10px; border-radius: 999px; color: #64748b; font-size: 10px; font-weight: 600; transition: background-color .2s ease, color .2s ease; }
        .af-chart__range button.is-active { background: #01047B; color: #fff; }
        .af-chart__plot { position: relative; margin-top: 8px; height: 76px; }
        .af-chart__bars { display: grid; align-items: end; gap: 3px; height: 100%; }
        .af-bar { display: flex; align-items: flex-end; height: 100%; cursor: pointer; }
        /* Stacked bar: completed (acid), in progress (ocean), need review (midnight) */
        .af-bar__stack { display: flex; flex-direction: column; width: 100%; min-height: 3px; overflow: hidden; border-radius: 4px 4px 2px 2px; transition: height .5s cubic-bezier(.2,.75,.2,1), opacity .2s ease, transform .2s ease; }
        .af-seg { display: block; flex-basis: 0; min-height: 0; transition: flex-grow .5s cubic-bezier(.2,.75,.2,1); }
        .af-seg.is-done { background: #DEF434; }
        .af-seg.is-progress { background: #0F7FC4; }
        .af-seg.is-review { background: #01047B; }
        .af-seg + .af-seg { box-shadow: 0 -1px 0 rgba(255,255,255,.6); }
        .af-chart__bars:hover .af-bar:not(.is-hover) .af-bar__stack { opacity: .45; }
        .af-bar.is-hover .af-bar__stack { transform: scaleY(1.04); transform-origin: bottom; }
        .af-bar.is-today .af-bar__stack { outline: 1.5px solid rgba(1,4,123,.35); outline-offset: 2px; }
        .af-dot { display: inline-block; width: 8px; height: 8px; margin-right: 5px; border-radius: 2px; vertical-align: -1px; }
        .af-dot.is-done { background: #DEF434; box-shadow: inset 0 0 0 1px rgba(1,4,123,.2); }
        .af-dot.is-progress { background: #0F7FC4; }
        .af-dot.is-review { background: #01047B; }
        .af-chart__legend .af-dot { margin-left: 4px; }
        .af-chart__legend .af-dot:first-child { margin-left: 0; }
        .af-tip { position: absolute; bottom: calc(100% + 6px); z-index: 5; transform: translateX(-50%); pointer-events: none; white-space: nowrap; border-radius: 8px; background: #07111b; padding: 6px 9px; color: #fff; box-shadow: 0 10px 24px -10px rgba(7,17,27,.6); }
        .af-tip strong { display: block; font-size: 11px; }
        .af-tip__total { display: block; margin: 1px 0 5px; color: rgba(255,255,255,.6); font-size: 10px; }
        .af-tip__row { display: flex; align-items: center; gap: 2px; min-width: 132px; color: rgba(255,255,255,.75); font-size: 10px; line-height: 1.6; }
        .af-tip__row b { margin-left: auto; padding-left: 10px; color: #fff; font-weight: 600; font-variant-numeric: tabular-nums; }
        .af-chart__axis { display: flex; justify-content: space-between; margin-top: 5px; color: #94a3b8; font-size: 8px; letter-spacing: .08em; text-transform: uppercase; }
        .af__list { position: relative; height: 310px; overflow: hidden; -webkit-mask-image: linear-gradient(#000 78%, transparent); mask-image: linear-gradient(#000 78%, transparent); }
        .af-row { display: grid; grid-template-columns: 62px 32px minmax(0, 1fr) auto; align-items: center; gap: 12px; height: 62px; padding: 0 18px; border-bottom: 1px solid #f1f5f9; animation: af-in .6s cubic-bezier(.2,.75,.2,1) both; }
        @keyframes af-in { 0% { opacity: 0; transform: translateY(-14px); background: rgba(222,244,52,.35); } 60% { opacity: 1; transform: none; background: rgba(222,244,52,.18); } 100% { opacity: 1; transform: none; } }
        .af-row__time { color: #94a3b8; font-size: 11px; font-variant-numeric: tabular-nums; }
        .af-row__avatar { display: grid; place-items: center; width: 32px; height: 32px; border-radius: 50%; background: #e0f2fe; color: #0F7FC4; font-size: 10px; font-weight: 600; }
        .af-row__avatar.is-device { border-radius: 9px; background: #01047B; color: #DEF434; }
        .af-row__body { min-width: 0; }
        .af-row__body strong { display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; color: #01047B; font-size: 13px; font-weight: 600; }
        .af-row__body > span { display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; margin-top: 2px; color: #64748b; font-size: 11px; }
        .af-row__actor { color: #334155; font-weight: 500; }
        .af-row__meta { display: flex; flex-direction: column; align-items: flex-end; gap: 4px; }
        .af-row__tag { border-radius: 999px; padding: 3px 8px; background: #f1f5f9; color: #475569; font-size: 9px; font-weight: 600; letter-spacing: .06em; text-transform: uppercase; }
        .af-row__hash { color: #cbd5e1; font-size: 9px; }
        .af-row.is-identity .af-row__tag { background: #DEF434; color: #01047B; }
        .af-row.is-evidence .af-row__tag { background: #e0f2fe; color: #0369a1; }
        .af-row.is-decision .af-row__tag { background: #01047B; color: #DEF434; }
        .af-row.is-correction .af-row__tag { background: #ede9fe; color: #6d28d9; }
        .af-row.is-release .af-row__tag { background: #a7f3d0; color: #065f46; }
        .af-row.is-exception { background: #fffbeb; box-shadow: inset 3px 0 0 #f59e0b; }
        .af-row.is-exception .af-row__tag { background: #fde68a; color: #92400e; }
        .af-row.is-exception .af-row__body strong { color: #92400e; }
        .af__footer { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 12px 20px; background: #07111b; color: #fff; font-size: 12px; font-weight: 600; }
        .af__footer-tag { color: #DEF434; font-size: 10px; }
        .af__caption { margin-top: 12px; text-align: center; color: #94a3b8; font-size: 9px; letter-spacing: .14em; text-transform: uppercase; }
        @media (max-width: 640px) {
            .af-row { grid-template-columns: 32px minmax(0, 1fr) auto; padding: 0 14px; }
            .af-row__time { display: none; }
            .af-row__hash { display: none; }
            .af__stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .af__stats strong { font-size: 18px; }
            .af-chart__legend { display: none; }
            .af-car__track { --per: 1; }
        }

        /* Sticky section rail: acid pill on the right with icon links and ocean separators */
        .rail { position: fixed; right: 18px; top: 50%; z-index: 45; display: none; flex-direction: column; align-items: center; padding: 8px; border-radius: 999px; background: #DEF434; box-shadow: 0 18px 40px -18px rgba(1,4,123,.45), inset 0 0 0 1px rgba(1,4,123,.08); opacity: 0; pointer-events: none; transform: translate(14px, -50%); transition: opacity .35s ease, transform .35s cubic-bezier(.2,.75,.2,1); }
        .rail.is-visible { opacity: 1; pointer-events: auto; transform: translate(0, -50%); }
        @media (min-width: 1024px) { .rail { display: flex; } }
        .rail__item { position: relative; display: grid; place-items: center; width: 44px; height: 44px; border-radius: 50%; color: #01047B; transition: background-color .2s ease, color .2s ease; }
        .rail__item + .rail__item { margin-top: 13px; }
        .rail__item + .rail__item::before { content: ''; position: absolute; top: -8px; left: 50%; width: 20px; height: 2px; border-radius: 999px; background: #0F7FC4; transform: translateX(-50%); }
        .rail__item svg { width: 21px; height: 21px; }
        .rail__item:hover { background: rgba(1,4,123,.1); }
        .rail__item.is-active { background: #01047B; color: #DEF434; }
        .rail__label { position: absolute; right: calc(100% + 14px); top: 50%; white-space: nowrap; border-radius: 999px; background: #01047B; padding: 6px 12px; color: #fff; font-family: 'Sora', 'Space Grotesk', system-ui, sans-serif; font-size: 12px; font-weight: 600; opacity: 0; pointer-events: none; transform: translate(6px, -50%); transition: opacity .2s ease, transform .2s ease; }
        .rail__item:hover .rail__label,
        .rail__item:focus-visible .rail__label { opacity: 1; transform: translate(0, -50%); }
        .rail__item:focus-visible { outline: 2px solid #01047B; outline-offset: 2px; }

        /* Signal landscape (WebGL wire terrain with an instrument HUD) */
        .lab-terrain { position: relative; background: #020631; color: #fff; }
        .lab-terrain__stage { position: relative; height: 680px; overflow: hidden; touch-action: pan-y; background: radial-gradient(ellipse 22% 26% at 50% 46%, rgba(222,244,52,.16), transparent 70%), radial-gradient(ellipse 60% 55% at 50% 45%, rgba(15,127,196,.22), transparent 75%), #020631; }
        .lab-terrain__canvas { position: absolute; inset: 0; display: block; width: 100%; height: 100%; }
        .lab-terrain__fallback { position: absolute; inset: 0; display: none; background: radial-gradient(circle at 50% 46%, rgba(222,244,52,.35), transparent 18%), linear-gradient(rgba(15,127,196,.25) 1px, transparent 1px) 0 0 / 100% 28px, linear-gradient(90deg, rgba(15,127,196,.25) 1px, transparent 1px) 0 0 / 28px 100%, #020631; }
        .lab-terrain__stage.is-fallback .lab-terrain__fallback { display: block; }
        /* Soft vignette so the copy stays readable over the grid */
        .lab-terrain__stage::after { content: ''; position: absolute; inset: 0; pointer-events: none; background: linear-gradient(90deg, rgba(2,6,49,.92) 0%, rgba(2,6,49,.55) 34%, transparent 62%), linear-gradient(to top, rgba(2,6,49,.85), transparent 30%); }

        .lab-terrain__sign { position: absolute; left: 0; top: 0; z-index: 2; transform-origin: 50% 100%; display: flex; flex-direction: column; align-items: center; gap: 8px; padding: 10px 18px 9px; border: 1px solid rgba(222,244,52,.45); border-radius: 14px; background: rgba(2,6,49,.72); box-shadow: 0 0 40px rgba(222,244,52,.18), inset 0 0 20px rgba(15,127,196,.25); pointer-events: none; opacity: 0; transition: opacity .6s ease; will-change: transform; }
        .lab-terrain__sign.is-on { opacity: 1; }
        /* Small status tag above an instrument as the camera passes it */
        .lab-pop { position: absolute; left: 0; top: 0; z-index: 2; display: inline-flex; align-items: center; gap: 6px; margin-top: -8px; padding: 4px 9px 4px 7px; border: 1px solid rgba(222,244,52,.35); border-radius: 999px; background: rgba(2,6,49,.82); box-shadow: 0 6px 18px -8px rgba(0,0,0,.6); color: #fff; font-size: 9px; line-height: 1; white-space: nowrap; pointer-events: none; opacity: 0; will-change: transform, opacity; }
        .lab-pop::after { content: ''; position: absolute; left: 50%; bottom: -4px; width: 7px; height: 7px; border-right: 1px solid rgba(222,244,52,.35); border-bottom: 1px solid rgba(222,244,52,.35); background: rgba(2,6,49,.82); transform: translateX(-50%) rotate(45deg); }
        .lab-pop i { width: 6px; height: 6px; border-radius: 50%; background: #34d399; box-shadow: 0 0 8px rgba(52,211,153,.8); }
        .lab-pop b { font-weight: 600; letter-spacing: .02em; }
        .lab-pop em { color: #6ee7b7; font-style: normal; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; }
        .lab-pop.is-connected i { background: #DEF434; box-shadow: 0 0 8px rgba(222,244,52,.8); }
        .lab-pop.is-connected em { color: #DEF434; }
        @media (max-width: 767px) { .lab-pop { display: none; } }
        .lab-terrain__sign > span:last-child { color: rgba(255,255,255,.6); font-size: 8px; font-weight: 600; letter-spacing: .18em; text-transform: uppercase; white-space: nowrap; }        .lab-terrain__hud { position: absolute; inset: 0; z-index: 2; pointer-events: none; }
        .lab-terrain__corner { position: absolute; display: inline-flex; align-items: center; gap: 7px; color: rgba(255,255,255,.45); font-size: 9px; font-weight: 600; letter-spacing: .16em; text-transform: uppercase; }
        .lab-terrain__corner.is-tl { left: 5%; top: 32px; }
        .lab-terrain__corner.is-tr { right: 5%; top: 32px; color: #DEF434; }
        .lab-terrain__corner.is-tr i { width: 7px; height: 7px; border-radius: 50%; background: #DEF434; box-shadow: 0 0 12px rgba(222,244,52,.8); animation: af-pulse-dot 1.6s ease-in-out infinite; }
        @keyframes af-pulse-dot { 50% { opacity: .35; } }
        .lab-terrain__corner.is-bl { left: 22px; top: 50%; transform: rotate(-90deg) translateX(-50%); transform-origin: left top; }
        .lab-terrain__corner.is-br { right: 5%; bottom: 26px; }

        .lab-terrain__content { position: relative; z-index: 3; display: flex; flex-direction: column; justify-content: space-between; height: 100%; max-width: 1280px; margin: 0 auto; padding: 96px 40px 64px; pointer-events: none; }
        .lab-terrain__copy { max-width: 600px; }
        .lab-terrain__kicker { color: rgba(222,244,52,.75); font-size: 11px; font-weight: 600; letter-spacing: .2em; text-transform: uppercase; }
        .lab-terrain__title span { color: #DEF434; }
        .lab-terrain__actions { max-width: 520px; pointer-events: auto; }
        .lab-terrain__actions .lab-terrain__text { margin-top: 0; }
        .lab-terrain__buttons { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 26px; }
        .lab-cta { display: inline-flex; align-items: center; gap: 14px; border-radius: 999px; font-family: 'Sora', 'Space Grotesk', system-ui, sans-serif; font-size: 15px; font-weight: 600; transition: background-color .2s ease, border-color .2s ease, color .2s ease; }
        .lab-cta--primary { padding: 10px 10px 10px 22px; background: #DEF434; color: #01047B; }
        .lab-cta--primary:hover { background: #fff; }
        .lab-cta__icon { display: grid; place-items: center; width: 36px; height: 36px; border-radius: 50%; background: #01047B; color: #DEF434; transition: transform .2s ease; }
        .lab-cta--primary:hover .lab-cta__icon { transform: translateX(2px); }
        .lab-cta--ghost { padding: 15px 24px; border: 1px solid rgba(255,255,255,.3); color: #fff; }
        .lab-cta--ghost:hover { border-color: #DEF434; color: #DEF434; }
        .lab-terrain__note { margin-top: 18px; color: rgba(255,255,255,.35); font-size: 9px; letter-spacing: .1em; text-transform: uppercase; }
        .lab-terrain__eyebrow { display: inline-block; border-radius: 999px; background: #DEF434; padding: 6px 16px; color: #01047B; font-size: 10px; font-weight: 600; letter-spacing: .22em; text-transform: uppercase; }
        .lab-terrain__title { margin-top: 20px; font-family: 'Sora', 'Space Grotesk', system-ui, sans-serif; font-size: clamp(2.6rem, 4.8vw, 5rem); font-weight: 700; line-height: .95; letter-spacing: -.05em; }
        .lab-terrain__text { margin-top: 20px; max-width: 440px; color: rgba(255,255,255,.62); font-size: 17px; line-height: 1.7; }
        .lab-terrain__stats { display: grid; grid-template-columns: repeat(3, minmax(0, 200px)); gap: 0; border-top: 1px solid rgba(255,255,255,.14); }
        .lab-terrain__stats > div { padding: 18px 20px 0 0; }
        .lab-terrain__stats > div + div { padding-left: 20px; border-left: 1px solid rgba(255,255,255,.1); }
        .lab-terrain__stats dd { order: -1; font-family: 'Sora', 'Space Grotesk', system-ui, sans-serif; font-size: 34px; font-weight: 700; letter-spacing: -.04em; color: #DEF434; }
        .lab-terrain__stats > div { display: flex; flex-direction: column; }
        .lab-terrain__stats dt { margin-top: 4px; color: rgba(255,255,255,.5); font-size: 9px; letter-spacing: .1em; text-transform: uppercase; line-height: 1.5; }
        @media (max-width: 767px) {
            .lab-terrain__stage { height: 600px; }
            .lab-terrain__content { padding: 80px 20px 40px; }
            .lab-terrain__stage::after { background: linear-gradient(rgba(2,6,49,.82), rgba(2,6,49,.4) 55%, rgba(2,6,49,.85)); }
            .lab-terrain__stats { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .lab-terrain__stats dd { font-size: 24px; }
            .lab-terrain__corner.is-br { display: none; }
        }

        /* Footer: acid background, midnight text */
        .site-footer { position: relative; background: #DEF434; color: #01047B; }
        .site-footer::before { content: ''; position: absolute; inset: 0; pointer-events: none; background-image: radial-gradient(rgba(1,4,123,.12) 1px, transparent 1px); background-size: 22px 22px; -webkit-mask-image: linear-gradient(to bottom, #000, transparent 85%); mask-image: linear-gradient(to bottom, #000, transparent 85%); }
        .site-footer__inner { position: relative; max-width: 1440px; margin: 0 auto; padding: 56px 40px 28px; }
        .site-footer__grid { display: grid; gap: 40px; padding-bottom: 44px; border-bottom: 1px solid rgba(1,4,123,.18); }
        @media (min-width: 768px) { .site-footer__grid { grid-template-columns: 1.2fr .8fr .8fr; } }
        .site-footer__tagline { margin-top: 22px; max-width: 360px; color: rgba(1,4,123,.7); font-size: 14px; line-height: 1.7; }
        .site-footer__heading { color: #0F7FC4; font-size: 10px; font-weight: 600; letter-spacing: .18em; text-transform: uppercase; }
        .site-footer__links { display: flex; flex-direction: column; gap: 12px; margin-top: 18px; color: rgba(1,4,123,.78); font-size: 14px; }
        .site-footer__links a { width: fit-content; border-bottom: 1px solid transparent; transition: color .2s ease, border-color .2s ease; }
        .site-footer__links a:hover { color: #01047B; border-color: #01047B; }
        .site-footer__bottom { display: flex; flex-direction: column; gap: 10px; padding-top: 22px; color: rgba(1,4,123,.6); font-size: 12px; }
        .site-footer__bottom .data-font { font-size: 10px; letter-spacing: .08em; text-transform: uppercase; }
        @media (min-width: 640px) { .site-footer__bottom { flex-direction: row; align-items: center; justify-content: space-between; } }
        @media (max-width: 767px) { .site-footer__inner { padding: 48px 20px 24px; } }
        /* The rail is acid too; give it a midnight outline while it overlaps the footer. */
        .rail.is-on-footer { box-shadow: 0 18px 40px -18px rgba(1,4,123,.45), inset 0 0 0 1.5px #01047B; }

        /* Floating navigation pill: midnight with a thin acid border */
        .site-nav {
            border-radius: 34px;
            background: rgba(1,4,123,.9);
            border: 1px solid rgba(222,244,52,.28);
            box-shadow: 0 18px 50px -26px rgba(1,4,123,.55), inset 0 1px 0 rgba(255,255,255,.08);
            -webkit-backdrop-filter: blur(18px);
            backdrop-filter: blur(18px);
            transition: background-color .3s ease, border-color .3s ease, box-shadow .3s ease;
        }
        .site-nav.is-scrolled {
            background: rgba(1,4,123,.97);
            border-color: rgba(222,244,52,.45);
            box-shadow: 0 22px 60px -24px rgba(1,4,123,.7), inset 0 1px 0 rgba(255,255,255,.08);
        }
        .site-nav__link { color: #fff; font-family: 'Sora', 'Space Grotesk', system-ui, sans-serif; letter-spacing: -.01em; transition: background-color .2s ease, color .2s ease; }
        .site-nav__link:hover { color: #DEF434; background: rgba(255,255,255,.1); }
        .site-nav__cta { background: #DEF434; color: #01047B; font-family: 'Sora', 'Space Grotesk', system-ui, sans-serif; letter-spacing: -.01em; transition: background-color .2s ease; }
        .site-nav__cta:hover { background: #fff; }
        .site-nav__cta-icon { background: #01047B; color: #DEF434; }
        .site-nav__toggle { color: #fff; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.18); }
        .site-nav__toggle:hover { background: rgba(255,255,255,.14); }
        .site-nav__menu { border-top: 1px solid rgba(255,255,255,.1); }

        /* Industries coverflow */
        .coverflow-stage { touch-action: pan-y; }
        .coverflow-card { will-change: transform, opacity; backface-visibility: hidden; }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto !important; }
            *, *::before, *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
            .reveal { opacity: 1; transform: none; }
        }
    </style>
</head>
<body class="display-font overflow-x-hidden antialiased"
      x-data="{
          navOpen: false,
          scrolled: false,
          init() {
              const observer = new IntersectionObserver((entries) => {
                  entries.forEach((entry) => { if (entry.isIntersecting) entry.target.classList.add('is-visible') })
              }, { threshold: .12 });
              document.querySelectorAll('.reveal').forEach((el) => observer.observe(el));
          }
      }"
      @scroll.window="scrolled = window.scrollY > 24">

    @php
        $samplePhases = [
            [
                'nav' => 'Sample intake', 'eyebrow' => '01 / IDENTITY', 'title' => 'A controlled identity from the first scan',
                'copy' => 'The sample receives a unique identity, priority, specification, storage condition, and chain-of-custody record before testing begins.',
                'status' => 'Registered', 'statusClass' => 'bg-cata-acid text-cata-midnight', 'owner' => 'Intake desk', 'time' => '08:41',
                'metric' => '06', 'metricLabel' => 'sublots generated',
                'checks' => ['Barcode & label generated', 'Specification FG-NI-04 v3 linked', 'SLA clock started: 24 hours'],
                // Test tube with a barcode tag
                'art' => '<path d="M22 30h12v14a6 6 0 01-12 0z" fill="#DEF434"/>
                    <path d="M20 8h16M22 8v36a6 6 0 0012 0V8" stroke="#01047B" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="26.5" cy="38" r="1.4" fill="#fff"/><circle cx="29.5" cy="43" r="1" fill="#fff"/>
                    <path d="M34 14l6 12" stroke="#0F7FC4" stroke-width="1.6" stroke-linecap="round" stroke-dasharray="2 3"/>
                    <rect x="38" y="26" width="20" height="16" rx="3" fill="#fff" stroke="#01047B" stroke-width="2.2"/>
                    <path d="M42 30v8M44.5 30v8M48 30v8M51 30v8M54 30v8" stroke="#0F7FC4" stroke-width="1.6" stroke-linecap="round"/>',
            ],
            [
                'nav' => 'Plan & assign', 'eyebrow' => '02 / ORCHESTRATION', 'title' => 'Work goes only to qualified people and ready equipment',
                'copy' => 'CataLIMS checks competency, instrument status, method version, and reagent availability before an assignment can move to the bench.',
                'status' => 'Assigned', 'statusClass' => 'bg-cata-ocean text-white', 'owner' => 'D. Lestari', 'time' => '09:06',
                'metric' => '04', 'metricLabel' => 'eligibility checks passed',
                'checks' => ['Analyst qualified for XRF method', 'XRF-01 calibration valid', 'Reference standard lot available'],
                // Erlenmeyer flask with a "qualified" check badge
                'art' => '<path d="M21 36h22l5 10a4 4 0 01-3.6 6H19.6a4 4 0 01-3.6-6z" fill="#DEF434"/>
                    <path d="M25 8h14M28 8v14L16 46a4 4 0 003.6 6h24.8a4 4 0 003.6-6L36 22V8" stroke="#01047B" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M28 14h4M28 18h3" stroke="#01047B" stroke-width="1.5" stroke-linecap="round"/>
                    <circle cx="27" cy="44" r="1.4" fill="#fff"/><circle cx="34" cy="41" r="1" fill="#fff"/>
                    <circle cx="49" cy="17" r="9" fill="#0F7FC4"/>
                    <path d="M45 17.2l2.8 2.8 5.2-5.6" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>',
            ],
            [
                'nav' => 'Bench & instruments', 'eyebrow' => '03 / EXECUTION', 'title' => 'Bench activity becomes structured evidence',
                'copy' => 'Weights, instrument files, calculations, reagent lots, and observations remain attached to the test record instead of living in separate folders.',
                'status' => 'In testing', 'statusClass' => 'bg-amber-300 text-amber-950', 'owner' => 'XRF-01', 'time' => '10:22',
                'metric' => '12k', 'metricLabel' => 'signal points linked',
                'checks' => ['Raw spectrum received', 'Moisture correction applied', 'No manual transcription detected'],
                // Instrument screen with a spectrum and a linked data file
                'art' => '<rect x="6" y="10" width="40" height="30" rx="4" fill="#fff" stroke="#01047B" stroke-width="2.2"/>
                    <path d="M11 33l6-9 5 5 6-13 5 11 4-4 5 6" stroke="#0F7FC4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M20 40v6M32 40v6M14 48h24" stroke="#01047B" stroke-width="2.2" stroke-linecap="round"/>
                    <rect x="42" y="28" width="16" height="22" rx="3" fill="#DEF434" stroke="#01047B" stroke-width="2.2"/>
                    <path d="M46 34h8M46 39h8M46 44h5" stroke="#01047B" stroke-width="1.6" stroke-linecap="round"/>',
            ],
            [
                'nav' => 'QA by exception', 'eyebrow' => '04 / DECISION', 'title' => 'Reviewers see exceptions, not another inbox',
                'copy' => 'Limits, trends, edits, missing evidence, and equipment validity are evaluated automatically. QA can focus on the records that need judgment.',
                'status' => 'QA review', 'statusClass' => 'bg-cata-midnight text-cata-acid', 'owner' => 'S. Rahma', 'time' => '11:18',
                'metric' => '01', 'metricLabel' => 'exception needs review',
                'checks' => ['Nickel result within contract limit', 'Phosphorus result placed on hold', 'Audit record complete'],
                // Result sheet with one flagged row under a magnifier
                'art' => '<rect x="10" y="8" width="34" height="44" rx="4" fill="#fff" stroke="#01047B" stroke-width="2.2"/>
                    <path d="M17 18h20M17 25h20M17 44h12" stroke="#01047B" stroke-opacity=".25" stroke-width="2.2" stroke-linecap="round"/>
                    <rect x="15" y="31" width="24" height="7" rx="2" fill="#DEF434"/>
                    <path d="M47.5 43.5L55 51" stroke="#01047B" stroke-width="4" stroke-linecap="round"/>
                    <circle cx="40" cy="36" r="10" fill="#fff" fill-opacity=".7" stroke="#0F7FC4" stroke-width="2.4"/>
                    <path d="M40 31.5v5" stroke="#0F7FC4" stroke-width="2.2" stroke-linecap="round"/>
                    <circle cx="40" cy="40.2" r="1.3" fill="#0F7FC4"/>',
            ],
            [
                'nav' => 'CoA & release', 'eyebrow' => '05 / OUTPUT', 'title' => 'One sign-off releases the result and its evidence',
                'copy' => 'The approved result, electronic signature, specification version, and original evidence remain connected to the final Certificate of Analysis.',
                'status' => 'Released', 'statusClass' => 'bg-emerald-300 text-emerald-950', 'owner' => 'QA approver', 'time' => '11:37',
                'metric' => '01', 'metricLabel' => 'signed CoA issued',
                'checks' => ['Electronic signature verified', 'CoA sealed with record hash', 'Customer portal updated'],
                // Certificate with signature and approval seal
                'art' => '<rect x="10" y="8" width="36" height="46" rx="4" fill="#fff" stroke="#01047B" stroke-width="2.2"/>
                    <path d="M17 17h16" stroke="#01047B" stroke-width="2.6" stroke-linecap="round"/>
                    <path d="M17 25h22M17 31h18" stroke="#01047B" stroke-opacity=".25" stroke-width="2.2" stroke-linecap="round"/>
                    <path d="M17 44c2.5-5 4.5-5 5.5 0s3 4 4.5 0 3-3 4.5 0" stroke="#0F7FC4" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M41 48l-3 10 4-2.5 3 3.5 1.5-8.5zM51 48l3 10-4-2.5-3 3.5-1.5-8.5z" fill="#0F7FC4"/>
                    <circle cx="46" cy="42" r="9" fill="#DEF434" stroke="#01047B" stroke-width="2.2"/>
                    <path d="M42.5 42l2.5 2.5 4.5-5" stroke="#01047B" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>',
            ],
        ];

        $daqInputs = [
            ['Raw XRF / ICP files', 'Instrument-native exports', 'RAW'],
            ['Balance readings', 'Weights and dilution factors', 'WGT'],
            ['Calibration & QC logs', 'Equipment and CRM status', 'QCL'],
            ['Contract & specifications', 'Methods, limits, precision', 'SPEC'],
        ];

        $features = [
            [
                'Automatic spec checks', 'Specification intelligence',
                'Every calculated result is evaluated against the correct product, customer, market, and method limits at the moment of entry.',
                ['Multi-tier warning and action limits', 'Automatic OOS/OOT routing', 'Precision and reporting-rule enforcement'],
            ],
            [
                'Instrument control', 'Equipment assurance',
                'Calibration, maintenance, qualification, and usage records determine whether an instrument is eligible for the test.',
                ['Automatic lock after calibration expiry', 'Impacted-sample traceability', 'Usage and downtime history'],
            ],
            [
                'Reagent & inventory', 'Material traceability',
                'Standards, reagents, media, columns, and consumables are controlled by lot, expiry, opening date, and storage status.',
                ['Expiry and minimum-stock alerts', 'Lot usage linked to each test', 'Blocked materials removed from selection'],
            ],
            [
                'Deviation & CAPA', 'Closed-loop quality',
                'Exceptions can open investigations and CAPAs without breaking the connection to the sample, result, instrument, or analyst involved.',
                ['5-Why and evidence records', 'Action owners and due dates', 'Effectiveness checks before closure'],
            ],
            [
                'Change control', 'Controlled evolution',
                'A method or specification change identifies impacted products, tests, documents, and training before it reaches production.',
                ['Impact and risk assessment', 'Approval matrix and go-live date', 'Training gate for affected users'],
            ],
            [
                'Analyst competency', 'Qualified execution',
                'Assignments respect current method, instrument, product, and training authorization rather than relying on memory.',
                ['Role-based competency matrix', 'Authorization validity and renewal', 'Automatic restriction when expired'],
            ],
        ];
    @endphp

    {{-- Navigation --}}
    <header class="fixed inset-x-0 top-0 z-50 px-3 sm:px-5 pt-3" aria-label="Primary navigation">
        <div class="site-nav mx-auto max-w-[1440px]" :class="scrolled && 'is-scrolled'">
            <div class="relative flex h-[68px] items-center justify-between px-4 sm:px-6">
                <a href="#top" aria-label="CataLIMS home"><x-catalims-wordmark dark /></a>

                <nav class="hidden items-center gap-1 lg:flex">
                    @foreach (['sample-flow' => 'Sample flow', 'data-engine' => 'Data engine', 'capabilities' => 'Capabilities', 'industries' => 'Industries'] as $id => $label)
                        <a href="#{{ $id }}" class="site-nav__link rounded-full px-4 py-2 text-sm font-medium">{{ $label }}</a>
                    @endforeach
                </nav>

                <div class="hidden items-center gap-2 lg:flex">
                    <a href="#" class="site-nav__link rounded-full px-5 py-2.5 text-sm font-semibold">Sign in</a>
                    <a href="#contact" class="site-nav__cta group inline-flex items-center gap-3 rounded-full py-2.5 pl-5 pr-2.5 text-sm font-semibold">
                        Book a demo
                        <span class="site-nav__cta-icon flex h-7 w-7 items-center justify-center rounded-full transition-transform group-hover:translate-x-0.5">↗</span>
                    </a>
                </div>

                <button type="button" @click="navOpen = !navOpen" :aria-expanded="navOpen" aria-label="Toggle navigation" class="site-nav__toggle absolute right-4 top-3 flex h-11 w-11 shrink-0 items-center justify-center rounded-full sm:right-6 lg:hidden">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
            </div>
            <div x-show="navOpen" x-cloak x-transition class="site-nav__menu px-4 pb-4 lg:hidden">
                <nav class="flex flex-col py-3 text-sm font-semibold">
                    @foreach (['sample-flow' => 'Sample flow', 'data-engine' => 'Data engine', 'capabilities' => 'Capabilities', 'industries' => 'Industries'] as $id => $label)
                        <a href="#{{ $id }}" @click="navOpen = false" class="site-nav__link rounded-xl px-3 py-3">{{ $label }}</a>
                    @endforeach
                    <a href="#" class="site-nav__link rounded-xl px-3 py-3">Sign in</a>
                    <a href="#contact" @click="navOpen = false" class="site-nav__cta mt-2 rounded-full px-5 py-3 text-center">Book a demo</a>
                </nav>
            </div>
        </div>
    </header>

    {{-- Sticky section rail (desktop): icon links with scroll-spy, visible from the hero onward --}}
    @php
        $railItems = [
            ['sample-flow', 'Sample flow', '<path d="M9 3h6M10 3v11.5a2 2 0 004 0V3"/><path d="M10 10h4"/><path d="M16.5 8.5l3.5 3.5M19 6l1.5 1.5"/>'],
            ['data-engine', 'Data engine', '<path d="M3 12h3l2-5 4 10 2-5h7"/><circle cx="21" cy="12" r="0.6" fill="currentColor"/>'],
            ['capabilities', 'Capabilities', '<rect x="4" y="4" width="7" height="7" rx="1.5"/><rect x="13" y="4" width="7" height="7" rx="1.5"/><rect x="4" y="13" width="7" height="7" rx="1.5"/><path d="M16.5 13v7M13 16.5h7"/>'],
            ['industries', 'Industries', '<path d="M3 20h18"/><path d="M5 20V10l5 3V10l5 3V6h4v14"/><path d="M8 16h1M12 16h1M16 9h1M16 13h1"/>'],
            ['contact', 'Contact us', '<path d="M5 4h3.5l1.5 4-2.2 1.4a11 11 0 005.8 5.8L15 13l4 1.5V18a2 2 0 01-2 2A15 15 0 013 6a2 2 0 012-2z"/>'],
        ];
    @endphp
    <nav class="rail" aria-label="Page sections"
         x-data="{
             show: false,
             active: null,
             onFooter: false,
             init() {
                 // Outline the rail while it sits over the acid footer.
                 const footer = document.querySelector('.site-footer');
                 if (footer) new IntersectionObserver(([e]) => { this.onFooter = e.isIntersecting; }, { rootMargin: '-50% 0px -50% 0px' }).observe(footer);
                 // Slide in right after load so the rail is present from the hero section.
                 requestAnimationFrame(() => { this.show = true; });
                 // Anchor divs are empty, so watch the section that follows them.
                 const targets = {{ Js::from(array_column($railItems, 0)) }}.map((id) => {
                     const el = document.getElementById(id);
                     return el && el.offsetHeight === 0 ? [id, el.nextElementSibling] : [id, el];
                 }).filter(([, el]) => el);
                 const observer = new IntersectionObserver((entries) => {
                     entries.forEach((entry) => {
                         const hit = targets.find(([, el]) => el === entry.target);
                         if (entry.isIntersecting && hit) this.active = hit[0];
                     });
                 }, { rootMargin: '-45% 0px -50% 0px' });
                 targets.forEach(([, el]) => observer.observe(el));
             },
         }"
         :class="{ 'is-visible': show, 'is-on-footer': onFooter }">
        @foreach ($railItems as [$id, $label, $icon])
            <a href="#{{ $id }}" class="rail__item" :class="active === '{{ $id }}' && 'is-active'" :aria-current="active === '{{ $id }}' ? 'true' : null" aria-label="{{ $label }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icon !!}</svg>
                <span class="rail__label">{{ $label }}</span>
            </a>
        @endforeach
    </nav>

    <main>
        {{-- Hero --}}
        <section id="top" class="brand-font relative overflow-hidden bg-white pt-28 sm:pt-32">
            <div class="pointer-events-none absolute inset-0">
                <div class="absolute -right-52 top-16 h-[42rem] w-[42rem] rounded-full bg-cata-ocean/[.09] blur-[130px]"></div>
                <div class="absolute -left-40 bottom-0 h-[30rem] w-[30rem] rounded-full bg-cata-acid/30 blur-[120px]"></div>
                <div class="absolute inset-x-0 top-0 h-72 graph-paper opacity-50" style="mask-image:linear-gradient(to bottom,#000,transparent)"></div>
            </div>

            <div class="hero-grid relative mx-auto grid max-w-[1280px] gap-10 px-5 pb-16 sm:px-8 lg:grid-cols-[.88fr_1.12fr] lg:items-center lg:px-10 lg:pb-20">
                <div class="max-w-xl reveal">
                    <!-- <div class="flex items-center gap-3 text-[10px] font-semibold uppercase tracking-[.22em] text-cata-midnight">
                        <span class="h-2 w-2 rounded-full bg-cata-acid ring-4 ring-cata-acid/30"></span>
                        Laboratory operations, connected
                    </div> -->
                    <h1 class="hero-title mt-6 font-semibold text-cata-midnight">
                        Every sample.<br>
                        <span class="text-cata-ocean">One unbroken</span><br>
                        record.
                    </h1>
                    <p class="mt-6 max-w-lg text-base leading-7 text-slate-600 sm:text-lg">
                        CataLIMS connects intake, instruments, calculations, quality decisions, and release, so evidence moves with the sample instead of between spreadsheets.
                    </p>
                    <div class="mt-7 flex flex-wrap items-center gap-3">
                        <a href="#sample-flow" class="group inline-flex items-center gap-3 rounded-full bg-cata-midnight py-2.5 pl-5 pr-2.5 text-sm font-semibold text-white transition hover:bg-cata-ocean">
                            Explore the workflow
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-cata-acid text-cata-midnight transition-transform group-hover:translate-y-0.5">↓</span>
                        </a>
                        <a href="#data-engine" class="rounded-full border border-slate-300 bg-white px-5 py-3.5 text-sm font-semibold text-cata-midnight transition hover:border-cata-midnight">See how data moves</a>
                    </div>
                    <!-- <div class="mt-9 flex items-start gap-4 border-l-2 border-cata-acid pl-5">
                        <span class="data-font text-xs font-semibold text-cata-ocean">ALCOA+</span>
                        <p class="min-w-0 max-w-md text-sm leading-6 text-slate-500">Attributable records, controlled corrections, electronic signatures, and a readable audit history are designed into the workflow.</p>
                    </div> -->
                </div>

                {{-- Hero visual: live audit feed by default; add ?hero=compare to see the before/after version. --}}
                @if (request('hero') === 'compare')
                {{-- Before / after: the same sample without and with CataLIMS --}}
                <div class="ba reveal" style="transition-delay:120ms"
                     x-data="{
                         mode: 'without',
                         auto: true,
                         init() {
                             if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) { this.mode = 'with'; return; }
                             this.timer = setInterval(() => { if (this.auto) this.mode = this.mode === 'without' ? 'with' : 'without'; }, 5500);
                         },
                         destroy() { clearInterval(this.timer); },
                         pick(m) { this.mode = m; this.auto = false; },
                     }">
                    <div class="ba__glow" aria-hidden="true"></div>
                    <div class="ba__frame">
                        {{-- Toggle --}}
                        <div class="ba__bar">
                            <div class="ba__toggle" role="tablist" aria-label="Compare the same sample">
                                <span class="ba__toggle-thumb" :class="mode === 'with' && 'is-right'" aria-hidden="true"></span>
                                <button type="button" role="tab" :aria-selected="mode === 'without'" :class="mode === 'without' && 'is-active'" @click="pick('without')">Without CataLIMS</button>
                                <button type="button" role="tab" :aria-selected="mode === 'with'" :class="mode === 'with' && 'is-active'" @click="pick('with')">With CataLIMS</button>
                            </div>
                            <span class="ba__sample data-font">Same sample · NI-MOR-2026-0842</span>
                        </div>

                        <div class="ba__stage">
                            {{-- WITHOUT: the same evidence, split across tools with broken links --}}
                            <div class="ba__record ba__record--broken" x-show="mode === 'without'"
                                 x-transition:enter="transition duration-500 ease-out" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                 x-transition:leave="transition duration-200 ease-in" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
                                <div class="ba-record__head">
                                    <div>
                                        <p class="data-font ba-record__eyebrow">Evidence in 6 places</p>
                                        <p class="ba-record__title">NI-MOR-2026-0842</p>
                                        <p class="ba-record__meta">Nickel Laterite · Morowali · Spec version unclear</p>
                                    </div>
                                    <span class="ba-pill ba-pill--warn data-font">Pending · day 2</span>
                                </div>

                                <ol class="ba-chain">
                                    @foreach ([
                                        ['RAW', 'Source file', '\\\\shared\\xrf\\0842.raw', 'Not linked to the result', 'warn'],
                                        ['WGT', 'Sample weight', 'Paper logbook, page 47', 'Copied by hand', 'warn'],
                                        ['CALC', 'Ni, dry basis', 'Ni_results_FINAL_v3 (2).xlsx', 'Typed 1.68 instead of 1.86', 'error'],
                                        ['SPEC', 'Specification', 'Email attachment', 'v2 or v3?', 'warn'],
                                        ['SIGN', 'QA approval', 'Signed printout', 'Not tied to the data', 'warn'],
                                        ['CoA', 'Certificate', 'Word template', 'Retyped from Excel', 'error'],
                                    ] as [$code, $label, $value, $note, $level])
                                        <li class="ba-chain__row is-{{ $level }}" style="--i: {{ $loop->index }}">
                                            <span class="ba-chain__code data-font">{{ $code }}</span>
                                            <span class="ba-chain__text"><strong>{{ $label }}</strong><span>{{ $value }}</span></span>
                                            <span class="ba-chain__note">{{ $note }}</span>
                                            <span class="ba-chain__check" aria-hidden="true">{{ $level === 'error' ? '×' : '!' }}</span>
                                        </li>
                                    @endforeach
                                </ol>

                                <div class="ba-summary ba-summary--bad">
                                    @foreach ([['4', 'copy-paste hand-offs'], ['3', 'versions of the truth'], ['2 days', 'to release'], ['None', 'audit trail']] as [$value, $label])
                                        <div><strong>{{ $value }}</strong><span class="data-font">{{ $label }}</span></div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- WITH: one connected record --}}
                            <div class="ba__record" x-show="mode === 'with'" x-cloak
                                 x-transition:enter="transition duration-500 ease-out" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                 x-transition:leave="transition duration-200 ease-in" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
                                <div class="ba-record__head">
                                    <div>
                                        <p class="data-font ba-record__eyebrow">Sample record</p>
                                        <p class="ba-record__title">NI-MOR-2026-0842</p>
                                        <p class="ba-record__meta">Nickel Laterite · Morowali · Spec FG-NI-04 v3</p>
                                    </div>
                                    <span class="ba-pill data-font">Released 11:37</span>
                                </div>

                                <ol class="ba-chain">
                                    @foreach ([
                                        ['RAW', 'Source file', 'XRF01_0842.raw', 'Checksum verified'],
                                        ['WGT', 'Sample weight', 'BAL-04 · 2.0003 g', 'Read from serial port'],
                                        ['CALC', 'Ni, dry basis', '1.86 %', 'Formula v4 · moisture corrected'],
                                        ['SPEC', 'Specification', 'FG-NI-04 v3', 'Within contract limit'],
                                        ['SIGN', 'QA approval', 'S. Rahma', 'Electronic signature'],
                                        ['CoA', 'Certificate', 'CoA-2026-0842.pdf', 'Sealed with record hash'],
                                    ] as [$code, $label, $value, $note])
                                        <li class="ba-chain__row" style="--i: {{ $loop->index }}">
                                            <span class="ba-chain__code data-font">{{ $code }}</span>
                                            <span class="ba-chain__text"><strong>{{ $label }}</strong><span>{{ $value }}</span></span>
                                            <span class="ba-chain__note">{{ $note }}</span>
                                            <span class="ba-chain__check" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M5 13l4 4L19 7"/></svg></span>
                                        </li>
                                    @endforeach
                                </ol>

                                <div class="ba-summary ba-summary--good">
                                    @foreach ([['0', 'copy-paste hand-offs'], ['1', 'record'], ['2h 56m', 'to release'], ['Complete', 'audit trail']] as [$value, $label])
                                        <div><strong>{{ $value }}</strong><span class="data-font">{{ $label }}</span></div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="ba__footer">
                            <span x-text="mode === 'with' ? 'Evidence moves with the sample' : 'Evidence moves between spreadsheets'">Evidence moves between spreadsheets</span>
                            <span class="data-font ba__footer-tag" :class="mode === 'with' && 'is-good'" x-text="mode === 'with' ? 'AUDIT TRAIL ACTIVE' : 'NO AUDIT TRAIL'">NO AUDIT TRAIL</span>
                        </div>
                    </div>
                    <p class="ba__caption data-font">Illustrative data · click to compare</p>
                </div>
                @else
                {{-- Live audit feed: the record being written, event by event --}}
                @php
                    // type => tag label; device => square avatar instead of a person.
                    $feedEvents = [
                        ['actor' => 'Intake desk', 'ini' => 'IN', 'device' => false, 'type' => 'identity', 'action' => 'Sample registered', 'detail' => 'NI-MOR-2026-0842 · barcode printed'],
                        ['actor' => 'CataLIMS', 'ini' => 'CL', 'device' => true, 'type' => 'system', 'action' => 'Specification linked', 'detail' => 'FG-NI-04 v3 · effective version'],
                        ['actor' => 'D. Lestari', 'ini' => 'DL', 'device' => false, 'type' => 'identity', 'action' => 'Assignment authorized', 'detail' => 'XRF method · competency valid'],
                        ['actor' => 'BAL-04', 'ini' => 'BA', 'device' => true, 'type' => 'evidence', 'action' => 'Weight captured', 'detail' => '2.0003 g · stable reading via RS-232'],
                        ['actor' => 'XRF-01', 'ini' => 'XR', 'device' => true, 'type' => 'evidence', 'action' => 'Source file received', 'detail' => 'XRF01_0842.raw · checksum OK'],
                        ['actor' => 'CataLIMS', 'ini' => 'CL', 'device' => true, 'type' => 'system', 'action' => 'Result calculated', 'detail' => 'Ni 1.86 % dry basis · formula v4'],
                        ['actor' => 'CataLIMS', 'ini' => 'CL', 'device' => true, 'type' => 'exception', 'action' => 'Action limit exceeded', 'detail' => 'P 0.031 % > 0.030 % · placed on hold'],
                        ['actor' => 'S. Rahma', 'ini' => 'SR', 'device' => false, 'type' => 'decision', 'action' => 'Exception reviewed', 'detail' => 'Investigation INV-0193 linked'],
                        ['actor' => 'D. Lestari', 'ini' => 'DL', 'device' => false, 'type' => 'correction', 'action' => 'Value corrected with reason', 'detail' => 'Dilution factor · previous value kept'],
                        ['actor' => 'STB-03', 'ini' => 'ST', 'device' => true, 'type' => 'evidence', 'action' => 'Chamber reading logged', 'detail' => '30.1 °C · 74.6 % RH · in range'],
                        ['actor' => 'S. Rahma', 'ini' => 'SR', 'device' => false, 'type' => 'release', 'action' => 'CoA electronically signed', 'detail' => 'CoA-2026-0842 · record hash sealed'],
                        ['actor' => 'CataLIMS', 'ini' => 'CL', 'device' => true, 'type' => 'release', 'action' => 'Customer portal updated', 'detail' => 'CoA-2026-0842 available to customer'],
                        ['actor' => 'Intake desk', 'ini' => 'IN', 'device' => false, 'type' => 'identity', 'action' => 'Sample registered', 'detail' => 'NI-MOR-2026-0843 · priority high'],
                    ];
                @endphp
                <div class="af reveal" style="transition-delay:120ms"
                     x-data="auditFeed(@js($feedEvents))"
                     @mouseenter="paused = true" @mouseleave="paused = false">
                    <div class="af__glow" aria-hidden="true"></div>
                    <div class="af__frame">
                        <div class="af__bar">
                            <span class="af__live data-font"><span class="af__pulse" aria-hidden="true"></span>Audit trail · live</span>
                            <span class="af__bar-note data-font" x-text="paused ? 'Paused' : 'Streaming'">Streaming</span>
                        </div>

                        <div class="af__overview">
                            {{-- Sample counters (update as events arrive) --}}
                            <div class="af__stats">
                                <div><strong x-text="fmt(total)">0</strong><span class="data-font">Samples · June</span></div>
                                <div><strong x-text="fmt(completed)">0</strong><span class="data-font"><i class="af-dot is-done"></i>Completed</span></div>
                                <div><strong x-text="fmt(inProgress)">0</strong><span class="data-font"><i class="af-dot is-progress"></i>In progress</span></div>
                                <div class="is-alert"><strong x-text="fmt(needReview)">0</strong><span class="data-font"><i class="af-dot is-review"></i>Need review</span></div>
                            </div>

                            {{-- Overview carousel: two panels visible, moves one panel at a time --}}
                            <div class="af-car" @mouseenter="carPaused = true" @mouseleave="carPaused = false">
                                <div class="af-car__bar">
                                    <p class="af-car__title data-font">Lab overview</p>
                                    <div class="af-car__nav">
                                        <div class="af-car__dots">
                                            <template x-for="n in carMax() + 1" :key="n">
                                                <button type="button" :class="car === n - 1 && 'is-active'" @click="carGo(n - 1)" :aria-label="`Show panels ${n} and ${n + 1}`"></button>
                                            </template>
                                        </div>
                                        <button type="button" class="af-car__arrow" @click="carGo(car - 1)" aria-label="Previous panel">‹</button>
                                        <button type="button" class="af-car__arrow" @click="carGo(car + 1)" aria-label="Next panel">›</button>
                                    </div>
                                </div>
                                <div class="af-car__viewport">
                                    <div class="af-car__track" x-ref="carTrack" :style="`--i: ${car}`">
                            {{-- Interactive chart: samples received per day --}}
                            <div class="af-chart">
                                <div class="af-chart__head">
                                    <div>
                                        <p class="af-chart__title">Samples received</p>
                                        <p class="af-chart__legend data-font"><i class="af-dot is-done"></i>Completed <i class="af-dot is-progress"></i>In progress <i class="af-dot is-review"></i>Review</p>
                                    </div>
                                    <div class="af-chart__range" role="tablist" aria-label="Chart range">
                                        <button type="button" role="tab" :aria-selected="range === 'week'" :class="range === 'week' && 'is-active'" @click="setRange('week')">7 days</button>
                                        <button type="button" role="tab" :aria-selected="range === 'month'" :class="range === 'month' && 'is-active'" @click="setRange('month')">This month</button>
                                    </div>
                                </div>
                                <div class="af-chart__plot" @mouseleave="hover = null">
                                    <div class="af-chart__bars" :style="`grid-template-columns: repeat(${view.length}, minmax(0, 1fr))`">
                                        <template x-for="(d, i) in view" :key="d.day">
                                            <div class="af-bar" :class="{ 'is-today': d.today, 'is-hover': hover === i }" @mouseenter="hover = i">
                                                {{-- Stacked from the bottom: completed, in progress, need review --}}
                                                <span class="af-bar__stack" :style="`height: ${sum(d) / max * 100}%`">
                                                    <span class="af-seg is-review" :style="`flex-grow: ${d.review}`"></span>
                                                    <span class="af-seg is-progress" :style="`flex-grow: ${d.progress}`"></span>
                                                    <span class="af-seg is-done" :style="`flex-grow: ${d.completed}`"></span>
                                                </span>
                                            </div>
                                        </template>
                                    </div>
                                    <div class="af-tip" x-show="hover !== null" x-cloak :style="hover !== null && `left: clamp(70px, ${(hover + .5) / view.length * 100}%, calc(100% - 70px))`">
                                        <strong x-text="hover !== null ? dayLabel(view[hover]) : ''"></strong>
                                        <span class="af-tip__total" x-text="hover !== null ? `${sum(view[hover])} samples received` : ''"></span>
                                        <span class="af-tip__row"><i class="af-dot is-done"></i>Completed <b x-text="hover !== null ? view[hover].completed : ''"></b></span>
                                        <span class="af-tip__row"><i class="af-dot is-progress"></i>In progress <b x-text="hover !== null ? view[hover].progress : ''"></b></span>
                                        <span class="af-tip__row"><i class="af-dot is-review"></i>Need review <b x-text="hover !== null ? view[hover].review : ''"></b></span>
                                    </div>
                                </div>
                                <div class="af-chart__axis data-font">
                                    <span x-text="view.length ? dayLabel(view[0]) : ''"></span>
                                    <span>Today</span>
                                </div>
                            </div>

                            {{-- Calibration schedule: days left until each instrument is due --}}
                            @php
                                // [code, name, days left, interval in days, note]
                                $calibrations = [
                                    ['ICP-01', 'ICP-OES', 11, 180, 'Vendor visit booked'],
                                    ['HPLC-02', 'HPLC', 24, 180, 'Column check scheduled'],
                                    ['XRF-01', 'XRF analyzer', 46, 90, 'CRM drift in range'],
                                    ['TIT-01', 'KF titrator', 63, 90, 'Titer checked today'],
                                    ['BAL-04', 'Balance 0.1 mg', 212, 365, 'Daily check passed'],
                                ];
                            @endphp
                            <div class="af-cal">
                                <div class="af-cal__head">
                                    <p class="af-chart__title">Calibration due</p>
                                    <span class="af-cal__ok data-font">12 / 12 valid</span>
                                </div>
                                <ul class="af-cal__list">
                                    @foreach ($calibrations as [$code, $name, $left, $interval, $note])
                                        @php $level = $left <= 14 ? 'urgent' : ($left <= 30 ? 'soon' : 'ok'); @endphp
                                        <li class="af-cal__row is-{{ $level }}" title="{{ $name }} · {{ $note }}">
                                            <span class="af-cal__code data-font">{{ $code }}</span>
                                            <span class="af-cal__track"><span style="width: {{ max(8, round($left / $interval * 100)) }}%"></span></span>
                                            <span class="af-cal__left data-font">{{ $left }} d</span>
                                        </li>
                                    @endforeach
                                </ul>
                                <p class="af-cal__foot data-font">Locked automatically at expiry</p>
                            </div>

                            {{-- Reagent & inventory: donut of lot status plus the items that need action --}}
                            @php
                                $stock = [['In stock', 142, '#01047B'], ['Low stock', 18, '#0F7FC4'], ['Expiring ≤ 30 d', 26, '#DEF434']];
                                $stockTotal = array_sum(array_column($stock, 1));
                                $circ = 2 * M_PI * 30;
                                $offset = 0;
                            @endphp
                            <div class="af-card">
                                <div class="af-cal__head">
                                    <p class="af-chart__title">Reagent & inventory</p>
                                    <span class="af-card__tag data-font">{{ $stockTotal }} lots</span>
                                </div>
                                <div class="af-inv">
                                    <svg class="af-inv__donut" viewBox="0 0 80 80" role="img" aria-label="Lot status: {{ collect($stock)->map(fn ($s) => $s[0] . ' ' . $s[1])->join(', ') }}">
                                        <circle cx="40" cy="40" r="30" fill="none" stroke="#eef2f6" stroke-width="11"/>
                                        @foreach ($stock as [$label, $value, $color])
                                            @php $len = $value / $stockTotal * $circ; @endphp
                                            <circle class="af-inv__seg" cx="40" cy="40" r="30" fill="none" stroke="{{ $color }}" stroke-width="11"
                                                    stroke-dasharray="{{ round($len - 1.5, 2) }} {{ round($circ, 2) }}" stroke-dashoffset="{{ round(-$offset, 2) }}" transform="rotate(-90 40 40)">
                                                <title>{{ $label }}: {{ $value }}</title>
                                            </circle>
                                            @php $offset += $len; @endphp
                                        @endforeach
                                        <text x="40" y="39" text-anchor="middle" class="af-inv__num">{{ round($stock[0][1] / $stockTotal * 100) }}%</text>
                                        <text x="40" y="50" text-anchor="middle" class="af-inv__cap">ready</text>
                                    </svg>
                                    <div class="af-inv__side">
                                        <ul class="af-inv__legend data-font">
                                            @foreach ($stock as [$label, $value, $color])
                                                <li><i style="background: {{ $color }}"></i>{{ $label }}<b>{{ $value }}</b></li>
                                            @endforeach
                                        </ul>
                                        <ul class="af-inv__alerts">
                                            <li><span class="is-low">Low</span>Methanol HPLC · 2 left</li>
                                            <li><span class="is-exp">Exp</span>CRM OREAS 182 · 14 d</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            {{-- Deviation & CAPA: opened vs closed per week as a line chart --}}
                            @php
                                $weeks = ['W19', 'W20', 'W21', 'W22', 'W23', 'W24'];
                                $opened = [6, 4, 7, 3, 5, 2];
                                $closed = [4, 5, 5, 6, 4, 5];
                                $pt = fn ($i, $v) => round(10 + $i * 62, 1) . ',' . round(58 - $v * 7, 1);
                                $line = fn ($vals) => collect($vals)->map(fn ($v, $i) => $pt($i, $v))->join(' ');
                            @endphp
                            <div class="af-card">
                                <div class="af-cal__head">
                                    <p class="af-chart__title">Deviation & CAPA</p>
                                    <span class="af-card__tag data-font">Last 6 weeks</span>
                                </div>
                                <div class="af-dev">
                                    <svg class="af-dev__chart" viewBox="0 0 330 66" role="img" aria-label="Deviations opened and closed per week">
                                        <path d="M10 58H320M10 37H320M10 16H320" stroke="#eef2f6" stroke-width="1"/>
                                        <polygon points="10,58 {{ $line($closed) }} 320,58" fill="#DEF434" fill-opacity=".35"/>
                                        <polyline points="{{ $line($closed) }}" fill="none" stroke="#01047B" stroke-width="2" stroke-linejoin="round" stroke-linecap="round"/>
                                        <polyline points="{{ $line($opened) }}" fill="none" stroke="#0F7FC4" stroke-width="2" stroke-dasharray="4 3" stroke-linejoin="round" stroke-linecap="round"/>
                                        @foreach ($weeks as $i => $week)
                                            @php [$cx, $cy] = explode(',', $pt($i, $closed[$i])); [$ox, $oy] = explode(',', $pt($i, $opened[$i])); @endphp
                                            <circle class="af-dev__pt" cx="{{ $ox }}" cy="{{ $oy }}" r="3" fill="#fff" stroke="#0F7FC4" stroke-width="1.6"><title>{{ $week }} · {{ $opened[$i] }} opened</title></circle>
                                            <circle class="af-dev__pt" cx="{{ $cx }}" cy="{{ $cy }}" r="3" fill="#01047B"><title>{{ $week }} · {{ $closed[$i] }} closed</title></circle>
                                        @endforeach
                                    </svg>
                                    <div class="af-dev__axis data-font">@foreach ($weeks as $week)<span>{{ $week }}</span>@endforeach</div>
                                    <div class="af-dev__kpis">
                                        <span class="data-font"><i class="af-dev__key is-open"></i>Opened</span>
                                        <span class="data-font"><i class="af-dev__key is-closed"></i>Closed</span>
                                        <span class="af-dev__pill">7 open · 1 overdue</span>
                                        <span class="af-dev__pill is-good">CAPA effective 94%</span>
                                    </div>
                                </div>
                            </div>

                            {{-- Change control: stage pipeline with one highlighted change --}}
                            @php
                                $ccStages = [['Draft', 3], ['Impact', 2], ['Approval', 4], ['Training', 2], ['Live', 6]];
                            @endphp
                            <div class="af-card">
                                <div class="af-cal__head">
                                    <p class="af-chart__title">Change control</p>
                                    <span class="af-card__tag data-font">17 this quarter</span>
                                </div>
                                <div class="af-cc">
                                    @foreach ($ccStages as $i => [$stage, $count])
                                        <div class="af-cc__col {{ $stage === 'Approval' ? 'is-focus' : '' }} {{ $stage === 'Live' ? 'is-live' : '' }}">
                                            <div class="af-cc__stack">
                                                @for ($k = 0; $k < $count; $k++)<span></span>@endfor
                                            </div>
                                            <strong>{{ $count }}</strong>
                                            <span class="data-font">{{ $stage }}</span>
                                        </div>
                                        @if (! $loop->last)<span class="af-cc__arrow" aria-hidden="true">›</span>@endif
                                    @endforeach
                                </div>
                                <p class="af-cc__note"><span class="data-font">CC-0142</span> Method XRF v5 · waiting for QA approval · 5 products impacted</p>
                            </div>

                            {{-- Analyst competency: authorization matrix --}}
                            @php
                                $methods = ['XRF', 'ICP', 'HPLC', 'KF'];
                                // ok = authorized, exp = renewal due, no = expired / blocked, na = not trained
                                $analysts = [
                                    ['D. Lestari', ['ok', 'ok', 'ok', 'exp']],
                                    ['S. Rahma', ['ok', 'ok', 'na', 'ok']],
                                    ['A. Putra', ['ok', 'exp', 'ok', 'ok']],
                                    ['R. Hakim', ['no', 'ok', 'ok', 'ok']],
                                ];
                                $marks = ['ok' => '✓', 'exp' => '!', 'no' => '×', 'na' => '–'];
                                $markLabels = ['ok' => 'Authorized', 'exp' => 'Renewal due', 'no' => 'Expired, assignment blocked', 'na' => 'Not trained'];
                            @endphp
                            <div class="af-card">
                                <div class="af-cal__head">
                                    <p class="af-chart__title">Analyst competency</p>
                                    <span class="af-card__tag data-font">Method authorization</span>
                                </div>
                                <table class="af-comp">
                                    <thead><tr><th scope="col">Analyst</th>@foreach ($methods as $m)<th scope="col" class="data-font">{{ $m }}</th>@endforeach</tr></thead>
                                    <tbody>
                                        @foreach ($analysts as [$name, $row])
                                            <tr>
                                                <th scope="row">{{ $name }}</th>
                                                @foreach ($row as $j => $state)
                                                    <td><span class="af-comp__mark is-{{ $state }}" title="{{ $methods[$j] }} · {{ $markLabels[$state] }}">{{ $marks[$state] }}</span></td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="af__list" role="log" aria-live="off" aria-label="Recent audit events">
                            <template x-for="row in rows" :key="row.id">
                                <div class="af-row" :class="'is-' + row.type">
                                    <span class="af-row__time data-font" x-text="row.time"></span>
                                    <span class="af-row__avatar data-font" :class="row.device && 'is-device'" x-text="row.ini"></span>
                                    <span class="af-row__body">
                                        <strong x-text="row.action"></strong>
                                        <span><span class="af-row__actor" x-text="row.actor"></span> · <span x-text="row.detail"></span></span>
                                    </span>
                                    <span class="af-row__meta">
                                        <span class="af-row__tag data-font" x-text="tags[row.type]"></span>
                                        <span class="af-row__hash data-font" x-text="'#' + row.hash"></span>
                                    </span>
                                </div>
                            </template>
                        </div>

                        <div class="af__footer">
                            <span>Every action attributable · nothing overwritten</span>
                            <span class="data-font af__footer-tag">ALCOA+ · HASH-CHAINED</span>
                        </div>
                    </div>
                    <p class="af__caption data-font">Illustrative data</p>
                </div>

                <script>
                    // Live audit feed for the hero: adds one event every few seconds, newest on top.
                    document.addEventListener('alpine:init', () => {
                        Alpine.data('auditFeed', (pool) => ({
                            pool,
                            tags: { identity: 'Identity', system: 'System', evidence: 'Evidence', exception: 'Exception', decision: 'Decision', correction: 'Correction', release: 'Release' },
                            rows: [],
                            idx: 0,
                            nextId: 0,
                            seconds: 8 * 3600 + 41 * 60 + 3,
                            paused: false,
                            timer: null,
                            visible: 5,
                            range: 'month',
                            hover: null,
                            days: [],
                            // Overview carousel: index of the first visible panel.
                            car: 0,
                            carPaused: false,
                            carPanels: 0,
                            carPer: 2,
                            carTimer: null,

                            // Sample counters derived from the chart data, so both always agree.
                            get view() { return this.range === 'week' ? this.days.slice(-7) : this.days; },
                            get max() { return Math.max(...this.view.map((d) => this.sum(d))) * 1.1; },
                            get total() { return this.days.reduce((acc, d) => acc + this.sum(d), 0); },
                            get completed() { return this.days.reduce((acc, d) => acc + d.completed, 0); },
                            get inProgress() { return this.days.reduce((acc, d) => acc + d.progress, 0); },
                            get needReview() { return this.days.reduce((acc, d) => acc + d.review, 0); },
                            sum(d) { return d.completed + d.progress + d.review; },

                            init() {
                                this.days = this.seedDays();
                                for (let k = 0; k < this.visible; k++) this.push();
                                this.$nextTick(() => this.carMeasure());
                                window.addEventListener('resize', () => this.carMeasure());
                                if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                                this.timer = setInterval(() => { if (!this.paused && !document.hidden) this.push(); }, 2600);
                                this.carTimer = setInterval(() => { if (!this.carPaused && !document.hidden) this.carGo(this.car + 1); }, 6000);
                            },
                            destroy() { clearInterval(this.timer); clearInterval(this.carTimer); },

                            // Panels per view comes from CSS (--per: 2 on desktop, 1 on small screens).
                            carMeasure() {
                                const track = this.$refs.carTrack;
                                if (!track) return;
                                this.carPanels = track.children.length;
                                this.carPer = parseInt(getComputedStyle(track).getPropertyValue('--per'), 10) || 2;
                                if (this.car > this.carMax()) this.car = this.carMax();
                            },
                            carMax() { return Math.max(0, this.carPanels - this.carPer); },
                            carGo(i) {
                                const max = this.carMax();
                                this.car = i > max ? 0 : (i < 0 ? max : i);
                                this.hover = null;
                            },

                            push() {
                                const event = this.pool[this.idx % this.pool.length];
                                this.idx++;
                                this.seconds += 9 + ((this.idx * 37) % 41);
                                // Feed events move the counters and today's bar.
                                const today = this.days[this.days.length - 1];
                                if (event.action === 'Sample registered') today.progress++;
                                if (event.type === 'exception' && today.progress > 0) { today.progress--; today.review++; }
                                if (event.type === 'decision' && today.review > 0) { today.review--; today.progress++; }
                                if (event.action === 'CoA electronically signed' && today.progress > 0) { today.progress--; today.completed++; }
                                this.rows.unshift({ ...event, id: this.nextId++, time: this.clock(this.seconds), hash: this.hash(this.nextId) });
                                if (this.rows.length > this.visible) this.rows.pop();
                            },

                            // Illustrative June 2026, day 1 to 18 (today). Weekends receive fewer samples.
                            // Every day has all three categories; the open share (in progress, need review) grows toward today.
                            seedDays() {
                                const todayDate = 18, out = [];
                                const progressShare = [.48, .3, .2, .12, .07, .04, .02];
                                const reviewShare = [.1, .13, .11, .08, .06, .04, .03];
                                for (let day = 1; day <= todayDate; day++) {
                                    const weekday = new Date(2026, 5, day).getDay();
                                    const weekend = weekday === 0 || weekday === 6;
                                    const age = todayDate - day;
                                    let received = 44 + ((day * 17) % 13) + ((day * 7) % 5);
                                    if (weekend) received = Math.round(received * .45);
                                    if (age === 0) received = 21;
                                    // A small share of older samples was held for review before release.
                                    const progress = Math.max(2, Math.round(received * (progressShare[age] ?? .1 + (day % 3) * .03)));
                                    const review = Math.max(1, Math.round(received * (reviewShare[age] ?? .06 + (day % 4) * .02)));
                                    out.push({ day, completed: received - progress - review, progress, review, today: age === 0 });
                                }
                                return out;
                            },
                            setRange(r) { this.range = r; this.hover = null; },
                            dayLabel(d) { return d.today ? `${d.day} Jun · today` : `${d.day} Jun`; },
                            fmt(n) { return n.toLocaleString('en-US'); },
                            clock(s) {
                                const t = s % 86400, pad = (n) => String(n).padStart(2, '0');
                                return `${pad(Math.floor(t / 3600))}:${pad(Math.floor(t / 60) % 60)}:${pad(t % 60)}`;
                            },
                            // Short illustrative hash so each row looks chained to a unique record.
                            hash(n) { return ((n * 2654435761) >>> 0).toString(16).padStart(8, '0').slice(0, 7); },
                        }));
                    });
                </script>
                @endif
            </div>

            <div class="relative border-y border-slate-200 bg-slate-50/80 py-4">
                <div class="mx-auto flex max-w-[1440px] items-center gap-7 overflow-hidden px-5 sm:px-8 lg:px-10">
                    <span class="data-font shrink-0 text-[10px] font-semibold uppercase tracking-[.18em] text-cata-midnight">One system of record</span>
                    <span class="h-4 w-px shrink-0 bg-slate-300"></span>
                    <div class="overflow-hidden">
                        <div class="ticker-track flex w-max items-center">
                            @foreach (array_merge(['Sample identity', 'Specifications', 'Instrument files', 'Calculations', 'QA decisions', 'Electronic signatures', 'Certificate of Analysis'], ['Sample identity', 'Specifications', 'Instrument files', 'Calculations', 'QA decisions', 'Electronic signatures', 'Certificate of Analysis']) as $item)
                                <span class="mr-9 flex items-center gap-3 whitespace-nowrap text-sm font-medium text-slate-500"><span class="h-1.5 w-1.5 rounded-full bg-cata-ocean"></span>{{ $item }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Sample lifecycle --}}
        <div id="sample-flow" class="cinematic-anchor"></div>
        <section class="relative overflow-hidden bg-white py-24 sm:py-28" aria-labelledby="sample-flow-title">
            <div class="pointer-events-none absolute inset-x-0 top-0 h-80 graph-paper opacity-60" style="mask-image:linear-gradient(to bottom,#000,transparent)"></div>

            <div class="relative mx-auto max-w-[1280px] px-5 sm:px-8 lg:px-10">
                <div class="grid gap-8 lg:grid-cols-2 lg:items-end lg:gap-10">
                    <div class="reveal">
                        <span class="data-font inline-block rounded-full bg-cata-acid px-4 py-1.5 text-[10px] font-semibold uppercase tracking-[.22em] text-cata-midnight">01 / Sample lifecycle</span>
                        <h2 id="sample-flow-title" class="mt-5 text-4xl font-semibold leading-[.98] tracking-[-.04em] text-cata-midnight sm:text-5xl">Five steps from sample receipt to release.</h2>
                    </div>
                    <p class="max-w-xl text-lg leading-8 text-slate-600 reveal">Each handoff adds evidence to one controlled record. CataLIMS follows the workflow your laboratory already runs, so the chain of custody stays readable from intake to CoA.</p>
                </div>

                {{-- Trace summary for the sample followed through the steps --}}
                <div class="mt-12 grid overflow-hidden rounded-2xl border border-slate-200 bg-white/90 shadow-[0_12px_35px_-28px_rgba(1,4,123,.3)] sm:grid-cols-3 reveal">
                    @foreach ([
                        ['Trace', 'NI-MOR-2026-0842', 'Nickel Laterite · Morowali'],
                        ['Turnaround', '08:41 → 11:37', '2h 56m against a 24h SLA'],
                        ['Custody', '5 handoffs · 1 record', 'No re-keying between steps'],
                    ] as [$label, $value, $note])
                        <div class="border-b border-slate-200 px-5 py-4 last:border-b-0 sm:border-b-0 sm:border-r sm:last:border-r-0">
                            <p class="data-font text-[9px] font-semibold uppercase tracking-[.16em] text-slate-400">{{ $label }}</p>
                            <p class="mt-1.5 text-base font-semibold text-cata-midnight">{{ $value }}</p>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $note }}</p>
                        </div>
                    @endforeach
                </div>

                <ol class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-5 reveal">
                    @foreach ($samplePhases as $i => $phase)
                        <li class="group relative flex flex-col rounded-2xl border border-slate-200 bg-white p-5 transition-colors hover:border-cata-midnight hover:bg-cata-acid">
                            @if ($i < count($samplePhases) - 1)
                                <span class="absolute -right-[13px] top-[38px] z-10 hidden h-6 w-6 items-center justify-center rounded-full border border-slate-200 bg-white text-[11px] text-cata-midnight/50 lg:flex" aria-hidden="true">&rarr;</span>
                            @endif

                            <div class="flex items-center justify-between gap-3">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-cata-acid font-semibold text-cata-midnight transition-colors group-hover:bg-cata-midnight group-hover:text-cata-acid">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="data-font rounded-full px-2.5 py-1 text-[9px] font-semibold ring-1 ring-cata-midnight/10 {{ $phase['statusClass'] }}">{{ $phase['status'] }}</span>
                            </div>

                            {{-- Illustration --}}
                            <div class="relative mt-5 flex h-28 items-center justify-center overflow-hidden rounded-xl border border-slate-100 graph-paper transition-colors group-hover:border-cata-midnight/10 group-hover:bg-white">
                                <svg aria-hidden="true" class="absolute right-3 top-3 h-5 w-5 text-cata-midnight/10" viewBox="0 0 40 40" fill="none">
                                    <path d="M20 2l15.6 9v18L20 38 4.4 29V11L20 2z" stroke="currentColor" stroke-width="2"/>
                                </svg>
                                <svg aria-hidden="true" class="relative h-[72px] w-[72px] transition-transform duration-300 group-hover:scale-105" viewBox="0 0 64 64" fill="none">
                                    {!! $phase['art'] !!}
                                </svg>
                            </div>

                            <p class="data-font mt-5 text-[9px] font-semibold uppercase tracking-[.15em] text-cata-ocean group-hover:text-cata-midnight/70">{{ $phase['nav'] }}</p>
                            <h3 class="mt-2 text-[17px] font-semibold leading-snug text-cata-midnight">{{ $phase['title'] }}</h3>
                            <p class="mt-2 text-[13px] leading-6 text-slate-500 group-hover:text-cata-midnight/80">{{ $phase['copy'] }}</p>

                            <ul class="mt-4 space-y-2">
                                @foreach ($phase['checks'] as $check)
                                    <li class="flex items-start gap-2 text-xs font-medium leading-5 text-slate-700 group-hover:text-cata-midnight">
                                        <span class="mt-0.5 flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-cata-acid text-cata-midnight transition-colors group-hover:bg-cata-midnight group-hover:text-cata-acid"><svg class="h-2.5 w-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg></span>
                                        {{ $check }}
                                    </li>
                                @endforeach
                            </ul>

                            <div class="mt-auto pt-5"><div class="flex items-end justify-between gap-3 border-t border-slate-200 pt-4 group-hover:border-cata-midnight/15">
                                <div>
                                    <p class="text-xs font-semibold text-cata-midnight">{{ $phase['owner'] }}</p>
                                    <time class="data-font mt-0.5 block text-[10px] text-slate-400 group-hover:text-cata-midnight/60">{{ $phase['time'] }}</time>
                                </div>
                                <div class="text-right">
                                    <p class="text-xl font-semibold leading-none text-cata-midnight">{{ $phase['metric'] }}</p>
                                    <p class="data-font mt-1 max-w-[96px] text-[8px] uppercase leading-tight tracking-wider text-slate-400 group-hover:text-cata-midnight/60">{{ $phase['metricLabel'] }}</p>
                                </div>
                            </div></div>
                        </li>
                    @endforeach
                </ol>

                <p class="data-font mt-5 text-right text-[9px] uppercase tracking-[.14em] text-slate-400">Illustrative product data</p>
            </div>
        </section>

        {{-- Sample lifecycle narrative (mobile and reduced-motion fallback) --}}
        <section class="sample-mobile-fallback hidden">
            <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-10">
                <div class="grid gap-14 lg:grid-cols-[.72fr_1.28fr] lg:gap-24">
                    <div class="lg:sticky lg:top-32 lg:h-fit reveal">
                        <p class="data-font text-xs font-semibold uppercase tracking-[.2em] text-cata-ocean">01 / Sample lifecycle</p>
                        <h2 class="mt-5 text-4xl font-semibold leading-[.98] tracking-[-.04em] text-cata-midnight sm:text-6xl">The sample never disappears into a spreadsheet.</h2>
                        <p class="mt-7 max-w-lg text-lg leading-8 text-slate-600">Each handoff adds evidence to one controlled record. The chain of custody remains readable from receipt to archive.</p>
                        <div class="mt-9 hidden items-center gap-4 lg:flex">
                            <span class="data-font text-xs text-slate-400">SCROLL TO TRACE</span>
                            <span class="h-px w-20 bg-slate-300"></span>
                            <span class="text-cata-ocean">↓</span>
                        </div>
                    </div>

                    <ol class="border-t border-slate-200">
                        @foreach ($samplePhases as $i => $phase)
                            <li class="group grid gap-6 border-b border-slate-200 py-10 sm:grid-cols-[100px_1fr] sm:py-14 reveal">
                                <div>
                                    <span class="data-font text-sm font-semibold text-cata-ocean">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                    <div class="mt-4 h-1 w-10 bg-cata-acid transition-all duration-300 group-hover:w-16"></div>
                                </div>
                                <div>
                                    <div class="flex flex-wrap items-start justify-between gap-4">
                                        <h3 class="max-w-xl text-2xl font-semibold leading-tight text-cata-midnight sm:text-3xl">{{ $phase['title'] }}</h3>
                                        <span class="data-font rounded-full border border-slate-200 px-3 py-1 text-[9px] font-semibold uppercase tracking-wider text-slate-500">{{ $phase['nav'] }}</span>
                                    </div>
                                    <p class="mt-4 max-w-2xl leading-7 text-slate-600">{{ $phase['copy'] }}</p>
                                    <div class="mt-7 grid gap-2 sm:grid-cols-3">
                                        @foreach ($phase['checks'] as $check)
                                            <div class="rounded-lg bg-slate-50 px-3 py-3 text-xs font-medium leading-5 text-slate-600 transition group-hover:bg-cata-acid/20">{{ $check }}</div>
                                        @endforeach
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </section>

        {{-- Data acquisition logic --}}
        @php
            // One worked example per acquisition method. 'hl' marks the line of the raw log that carries the value.
            $daqMethods = [
                [
                    'tab' => 'File watcher', 'proto' => 'Watched folder · CDF / CSV / PDF',
                    'device' => 'HPLC-02 · Chromatography data system',
                    'summary' => 'CataLIMS watches the CDS export folder. When a run finishes, the result file is picked up, checksummed, and parsed. Nobody copies numbers by hand.',
                    'param' => 'Vitamin C', 'result' => '58.1 mg/100g', 'spec' => '50 – 70',
                    'raw' => 'chromatogram', 'badge' => '12,000 points',
                    'caption' => 'Detector signal sampled at 20 Hz over a 10 min run',
                    'steps' => [
                        ['Peak area at 4.82 min', '183,836'],
                        ['Calibration: (area − 240) ÷ 15,800', '11.62 µg/mL'],
                        ['× 100 mL ÷ 2.000 g sample', '581 µg/g'],
                        ['Converted to mg/100g', '58.1 mg/100g'],
                    ],
                    'link' => 'HPLC02_20250612_0841.cdf', 'linkNote' => 'Raw file stays linked for audit.',
                ],
                [
                    'tab' => 'Serial port', 'proto' => 'RS-232 / USB-serial · MT-SICS',
                    'device' => 'BAL-04 · Analytical balance, 0.1 mg',
                    'summary' => 'The balance streams readings over RS-232. CataLIMS waits for a stable reading, checks the daily verification, and writes the weight straight into the test.',
                    'param' => 'Sample weight m₁', 'result' => '2.0003 g', 'spec' => '2.0000 ± 0.0050 g',
                    'raw' => 'log', 'badge' => '9600 baud · 8N1',
                    'lines' => ['> SI', 'S D      1.9874 g', 'S D      1.9998 g', 'S D      2.0004 g', 'S S      2.0003 g'], 'hl' => 4,
                    'caption' => '"S D" = still settling · "S S" = stable reading',
                    'steps' => [
                        ['Stability flag', 'S S · stable'],
                        ['Daily check BAL-04 · 200 g reference', 'Pass'],
                        ['Deviation from target weight', '+0.0003 g'],
                        ['Bound to weight field m₁', '2.0003 g'],
                    ],
                    'link' => 'COM3 · BAL-04 · 08:39:12', 'linkNote' => 'Raw serial string stored with the reading.',
                ],
                [
                    'tab' => 'Network (TCP/IP)', 'proto' => 'LAN socket · ASTM E1394',
                    'device' => 'TIT-01 · Karl Fischer titrator',
                    'summary' => 'Networked instruments push results through a TCP socket. CataLIMS reads the sample ID from the message, validates the method, and sends an acknowledgement.',
                    'param' => 'Moisture (KF)', 'result' => '3.42 %', 'spec' => '≤ 4.0 %',
                    'raw' => 'log', 'badge' => 'Port 5020 · ASTM',
                    'lines' => ['H|\^&|||TIT-01|||||LIMS||P|1', 'P|1||SPL-2025-0142', 'O|1|SPL-2025-0142||KF-VOL-03', 'R|1|^^^H2O|3.42|%||N||F', 'L|1|N'], 'hl' => 3,
                    'caption' => 'The titrator sends the record as soon as the titration ends',
                    'steps' => [
                        ['Sample ID in message', 'SPL-2025-0142'],
                        ['Method KF-VOL-03 matches the test', 'Valid'],
                        ['Titer 4.982 mg/mL · determined today', 'Pass'],
                        ['Moisture result', '3.42 %'],
                    ],
                    'link' => 'TIT-01 · msg #48211 · ACK sent', 'linkNote' => 'Original message kept with checksum.',
                ],
                [
                    'tab' => 'API & database', 'proto' => 'REST API / read-only SQL',
                    'device' => 'ICP-01 · ICP-OES vendor software',
                    'summary' => 'When vendor software keeps results in its own database, CataLIMS pulls approved results through an API or a read-only query instead of a file.',
                    'param' => 'Iron (Fe)', 'result' => '6.4 mg/100g', 'spec' => '5.0 – 8.0',
                    'raw' => 'log', 'badge' => 'HTTPS · read-only',
                    'lines' => ['GET /api/results?sample=SPL-2025-0142', '{ "line": "Fe 259.940",', '  "conc": 0.642, "unit": "mg/L",', '  "rsd": 1.8,', '  "status": "approved" }'], 'hl' => 2,
                    'caption' => 'Only results approved in the vendor software are pulled',
                    'steps' => [
                        ['Concentration in digest', '0.642 mg/L'],
                        ['RSD 1.8 % within 5 % limit', 'Pass'],
                        ['× 50 mL ÷ 0.5012 g sample', '64.0 µg/g'],
                        ['Converted to mg/100g', '6.4 mg/100g'],
                    ],
                    'link' => 'ICP-01 · result id 99812', 'linkNote' => 'API response stored with the result.',
                ],
                [
                    'tab' => 'Sensors (OPC UA)', 'proto' => 'OPC UA / Modbus TCP',
                    'device' => 'STB-03 · Stability chamber 30 °C / 75 % RH',
                    'summary' => 'Chambers, incubators, and fridges report continuously. CataLIMS logs the conditions and flags any excursion against the samples stored inside.',
                    'param' => 'Chamber condition · 24 h', 'result' => '30.1 °C · 74.6 %', 'spec' => '30 ± 2 °C · 75 ± 5 % RH',
                    'raw' => 'sensor', 'badge' => '1 reading / min',
                    'caption' => '1,440 readings in 24 h · 0 excursions',
                    'steps' => [
                        ['Readings received in 24 h', '1,440'],
                        ['Temperature min – max', '29.4 – 30.8 °C'],
                        ['Humidity min – max', '72.9 – 76.1 %'],
                        ['Mean condition', '30.1 °C · 74.6 %'],
                    ],
                    'link' => 'ns=2;s=STB03.Temp / .RH', 'linkNote' => 'Linked to 42 stability samples in STB-03.',
                ],
            ];
        @endphp
        <div id="data-engine" class="cinematic-anchor"></div>
        <section class="relative overflow-hidden bg-[#07111b] py-24 text-white sm:py-28" aria-labelledby="data-engine-title">
            <div class="pointer-events-none absolute inset-0 dark-grid opacity-70"></div>
            <div class="pointer-events-none absolute -right-40 top-10 h-[36rem] w-[36rem] rounded-full bg-cata-ocean/15 blur-[130px]"></div>

            <div class="relative mx-auto max-w-[1280px] px-5 sm:px-8 lg:px-10">
                <div class="grid gap-8 lg:grid-cols-2 lg:items-end lg:gap-10">
                    <div class="reveal">
                        <span class="data-font inline-block rounded-full bg-cata-acid px-4 py-1.5 text-[10px] font-semibold uppercase tracking-[.22em] text-cata-midnight">02 / Data acquisition logic</span>
                        <h2 id="data-engine-title" class="mt-5 text-4xl font-semibold leading-[.98] tracking-[-.04em] sm:text-5xl">From instrument data to release-ready results.</h2>
                    </div>
                    <p class="max-w-xl text-lg leading-8 text-white/60 reveal">Instruments keep their complex raw data. CataLIMS connects to each device the way it already talks, receives the final value, and keeps the original signal linked for audit.</p>
                </div>

                <div x-data="{ m: 0 }" class="mt-12 reveal">
                    {{-- Acquisition method tabs --}}
                    <div class="flex gap-2 overflow-x-auto pb-3" role="tablist" aria-label="Data acquisition methods">
                        @foreach ($daqMethods as $i => $method)
                            <button type="button" role="tab" @click="m = {{ $i }}" :aria-selected="m === {{ $i }}"
                                    :class="m === {{ $i }} ? 'border-cata-acid bg-cata-acid text-cata-midnight' : 'border-white/15 bg-white/[.04] text-white/70 hover:border-white/35'"
                                    class="shrink-0 rounded-xl border px-4 py-2.5 text-left transition">
                                <span class="block text-sm font-semibold">{{ $method['tab'] }}</span>
                                <span class="data-font mt-0.5 block text-[9px] opacity-60">{{ $method['proto'] }}</span>
                            </button>
                        @endforeach
                    </div>

                    <div class="mt-3 overflow-hidden rounded-2xl bg-white text-slate-700 shadow-[0_45px_120px_-40px_rgba(15,127,196,.5)]">
                        @foreach ($daqMethods as $i => $method)
                            <div x-show="m === {{ $i }}" x-cloak
                                 x-transition:enter="transition duration-300 ease-out"
                                 x-transition:enter-start="opacity-0 translate-y-2"
                                 x-transition:enter-end="opacity-100 translate-y-0">
                                {{-- Result row --}}
                                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 px-6 py-4">
                                    <div>
                                        <p class="text-sm font-semibold text-cata-midnight">{{ $method['device'] }}</p>
                                        <p class="text-xs text-slate-400">{{ $method['proto'] }} · Sample SPL-2025-0142</p>
                                    </div>
                                    <div class="flex items-center gap-4 text-sm">
                                        <span class="font-medium text-cata-midnight">{{ $method['param'] }}</span>
                                        <span class="rounded-md px-2 py-1 font-semibold text-cata-midnight ring-2 ring-cata-midnight">{{ $method['result'] }}</span>
                                        <span class="hidden text-slate-500 sm:inline">Spec {{ $method['spec'] }}</span>
                                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-cata-acid text-cata-midnight">
                                            <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                                        </span>
                                    </div>
                                </div>

                                <p class="max-w-3xl px-6 pt-6 text-sm leading-6 text-slate-600 md:px-8">{{ $method['summary'] }}</p>

                                {{-- Raw data → verification & calculation → LIMS result --}}
                                <div class="grid items-stretch gap-4 p-6 md:p-8 lg:grid-cols-[1.35fr_auto_1fr_auto_.8fr]">
                                    {{-- 1. Raw data --}}
                                    <div class="flex flex-col rounded-xl bg-cata-midnight p-5 text-white">
                                        <div class="flex items-center justify-between gap-3">
                                            <p class="text-[11px] uppercase tracking-widest text-white/50">1 · Raw instrument data</p>
                                            <span class="data-font rounded-md bg-white/10 px-2 py-0.5 text-[11px] text-cata-acid">{{ $method['badge'] }}</span>
                                        </div>
                                        <p class="mt-1 text-sm font-semibold">{{ $method['tab'] }}</p>
                                        <div class="mt-3 flex-1 rounded-lg border border-white/10 bg-white/5 p-2">
                                            @if ($method['raw'] === 'chromatogram')
                                                <svg viewBox="0 0 240 120" class="h-auto w-full" fill="none" stroke-linecap="round" stroke-linejoin="round" role="img" aria-label="HPLC chromatogram for Vitamin C">
                                                    <g stroke="#FFFFFF" stroke-opacity=".08"><path d="M10 20h220M10 45h220M10 70h220M10 95h220"/></g>
                                                    <path d="M128 100Q142 20 156 100Z" fill="#DEF434" fill-opacity=".85"/>
                                                    <path d="M12 100H50Q58 93 66 100H100Q108 86 116 100H128Q142 20 156 100H190Q198 91 206 100H228" stroke="#FFFFFF" stroke-opacity=".85" stroke-width="1.6"/>
                                                    <path d="M142 20V112" stroke="#DEF434" stroke-opacity=".5" stroke-dasharray="3 4"/>
                                                    <text x="150" y="30" fill="#DEF434" font-size="9" font-family="monospace">RT 4.82 min</text>
                                                    <text x="150" y="42" fill="#DEF434" font-size="9" font-family="monospace">area 183,836</text>
                                                    <text x="120" y="117" fill="#FFFFFF" fill-opacity=".4" font-size="8" font-family="monospace" text-anchor="middle">retention time →</text>
                                                </svg>
                                            @elseif ($method['raw'] === 'sensor')
                                                <svg viewBox="0 0 240 120" class="h-auto w-full" fill="none" stroke-linecap="round" stroke-linejoin="round" role="img" aria-label="Stability chamber temperature over 24 hours">
                                                    <rect x="10" y="30" width="220" height="60" fill="#DEF434" fill-opacity=".07"/>
                                                    <path d="M10 30h220M10 90h220" stroke="#DEF434" stroke-opacity=".45" stroke-dasharray="3 4"/>
                                                    <text x="228" y="26" fill="#DEF434" fill-opacity=".7" font-size="8" font-family="monospace" text-anchor="end">32 °C</text>
                                                    <text x="228" y="101" fill="#DEF434" fill-opacity=".7" font-size="8" font-family="monospace" text-anchor="end">28 °C</text>
                                                    <path d="M10 60L25 58L40 62L55 59L70 61L85 57L100 60L115 63L130 59L145 55L160 60L175 62L190 58L205 60L220 59L230 61" stroke="#FFFFFF" stroke-opacity=".85" stroke-width="1.6"/>
                                                    <path d="M10 48L30 50L50 47L70 49L90 52L110 48L130 46L150 49L170 51L190 48L210 47L230 49" stroke="#89D8FF" stroke-opacity=".7" stroke-width="1.2" stroke-dasharray="2 3"/>
                                                    <text x="12" y="20" fill="#FFFFFF" fill-opacity=".55" font-size="8" font-family="monospace">— temp   ··· RH</text>
                                                    <text x="120" y="117" fill="#FFFFFF" fill-opacity=".4" font-size="8" font-family="monospace" text-anchor="middle">last 24 h →</text>
                                                </svg>
                                            @else
                                                <div class="data-font overflow-x-auto p-2 text-[11px] leading-6" role="img" aria-label="Raw message received from {{ $method['device'] }}">
                                                    @foreach ($method['lines'] as $li => $line)
                                                        <div class="whitespace-pre rounded px-1.5 {{ $li === $method['hl'] ? 'bg-cata-acid/15 text-cata-acid' : 'text-white/55' }}">{{ $line }}</div>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                        <p class="mt-3 text-xs text-white/60">{{ $method['caption'] }}</p>
                                    </div>

                                    <div class="flex items-center justify-center text-cata-ocean">
                                        <svg class="h-6 w-6 rotate-90 lg:rotate-0" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                    </div>

                                    {{-- 2. Verification & calculation --}}
                                    <div class="flex flex-col rounded-xl border border-slate-200 p-5">
                                        <p class="text-[11px] uppercase tracking-widest text-slate-400">2 · Verify & calculate</p>
                                        <p class="mt-1 text-sm font-semibold text-cata-midnight">Done automatically</p>
                                        <ol class="mt-3 space-y-2.5 text-xs">
                                            @foreach ($method['steps'] as [$label, $value])
                                                <li class="flex items-start justify-between gap-3 {{ $loop->last ? 'border-t border-slate-100 pt-2.5' : '' }}">
                                                    <span class="text-slate-500">{{ $label }}</span>
                                                    <span class="data-font shrink-0 font-semibold {{ $loop->last ? 'rounded bg-cata-acid px-1.5 py-0.5 text-cata-midnight' : 'text-cata-midnight' }}">{{ $value }}</span>
                                                </li>
                                            @endforeach
                                        </ol>
                                    </div>

                                    <div class="flex items-center justify-center text-cata-ocean">
                                        <svg class="h-6 w-6 rotate-90 lg:rotate-0" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                    </div>

                                    {{-- 3. Value sent to CataLIMS --}}
                                    <div class="flex flex-col rounded-xl bg-cata-acid p-5 text-cata-midnight">
                                        <p class="text-[11px] uppercase tracking-widest text-cata-midnight/60">3 · Sent to CataLIMS</p>
                                        <p class="mt-1 text-sm font-semibold">{{ $method['param'] }}</p>
                                        <p class="mt-3 text-2xl font-semibold leading-tight md:text-3xl">{{ $method['result'] }}</p>
                                        <p class="mt-1 text-xs text-cata-midnight/70">Spec {{ $method['spec'] }}</p>
                                        <div class="mt-auto pt-4">
                                            <div class="flex items-center gap-2 rounded-lg bg-white/60 px-2.5 py-2 text-[11px]">
                                                <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M10 14a4 4 0 005.7 0l3-3a4 4 0 00-5.7-5.7l-1 1M14 10a4 4 0 00-5.7 0l-3 3a4 4 0 005.7 5.7l1-1"/></svg>
                                                <span class="data-font truncate">{{ $method['link'] }}</span>
                                            </div>
                                            <p class="mt-1.5 text-[11px] text-cata-midnight/70">{{ $method['linkNote'] }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Controls applied to every connector --}}
                    <div class="mt-6 grid overflow-hidden rounded-2xl border border-white/10 bg-white/[.03] sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ([
                            ['ID', 'Sample identity', 'Bound by barcode, worklist, or the ID inside the message.'],
                            ['CAL', 'Equipment eligibility', 'Data is refused if the instrument is out of calibration.'],
                            ['RAW', 'Original evidence', 'File, serial string, message, or response kept with a checksum.'],
                            ['AUDIT', 'Readable lineage', 'Who, when, which connector, and which rule version.'],
                        ] as [$code, $title, $copy])
                            <div class="border-b border-white/10 px-5 py-5 last:border-b-0 sm:[&:nth-child(odd)]:border-r lg:border-b-0 lg:border-r lg:last:border-r-0">
                                <span class="data-font text-[9px] font-semibold text-cata-acid">{{ $code }}</span>
                                <p class="mt-2 text-sm font-semibold">{{ $title }}</p>
                                <p class="mt-1 text-xs leading-5 text-white/50">{{ $copy }}</p>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 flex flex-col gap-2 text-[9px] uppercase tracking-[.14em] text-white/35 sm:flex-row sm:items-center sm:justify-between">
                        <p class="data-font">Illustrative product data · connectors depend on instrument and deployment</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- DAQ / Data acquisition logic (mobile and reduced-motion fallback) --}}
        <section class="daq-mobile-fallback hidden">
            <div class="pointer-events-none absolute inset-0 dark-grid opacity-75"></div>
            <div class="pointer-events-none absolute left-1/2 top-1/2 h-[40rem] w-[40rem] -translate-x-1/2 -translate-y-1/2 rounded-full bg-cata-ocean/10 blur-[130px]"></div>
            <div class="relative mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-10">
                <div class="grid gap-10 lg:grid-cols-[1fr_.8fr] lg:items-end">
                    <div class="reveal">
                        <p class="data-font text-xs font-semibold uppercase tracking-[.2em] text-cata-acid">02 / Data acquisition logic</p>
                        <h2 class="mt-5 max-w-4xl text-4xl font-semibold leading-[.96] tracking-[-.045em] sm:text-6xl lg:text-7xl">Raw signals enter.<br><span class="text-cata-acid">Defensible results leave.</span></h2>
                    </div>
                    <p class="max-w-xl text-lg leading-8 text-white/60 reveal">The DAQ layer reads instrument-native outputs and bench records, applies controlled formulas and reporting rules, then preserves the source-to-result relationship for review.</p>
                </div>

                <div x-data="{ input: 0, processing: false, select(i) { this.input = i; this.processing = true; setTimeout(() => this.processing = false, 700) } }" class="mt-14 reveal">
                    <div class="overflow-hidden rounded-[1.5rem] border border-white/20 bg-[#0a151f]/90 shadow-[0_45px_120px_-40px_rgba(15,127,196,.5)]">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 px-5 py-4">
                            <span class="data-font text-[10px] font-semibold uppercase tracking-[.17em] text-white/50">CataLIMS / Data acquisition engine</span>
                            <span class="data-font rounded-md border border-cata-acid/30 bg-cata-acid/10 px-2.5 py-1 text-[9px] font-semibold text-cata-acid">INTERACTIVE SCHEMATIC</span>
                        </div>

                        <div class="grid min-h-[520px] lg:grid-cols-[1fr_1.05fr_1fr]">
                            {{-- Inputs --}}
                            <div class="border-b border-white/10 p-5 sm:p-7 lg:border-b-0 lg:border-r">
                                <div class="flex items-center justify-between">
                                    <p class="data-font text-[10px] font-semibold uppercase tracking-[.17em] text-white/45">01 / Lab inputs</p>
                                    <span class="data-font text-[9px] text-white/30">SELECT ONE</span>
                                </div>
                                <div class="mt-5 space-y-3">
                                    @foreach ($daqInputs as $i => [$title, $subtitle, $code])
                                        <button type="button" @click="select({{ $i }})" :class="input === {{ $i }} ? 'border-cata-ocean bg-cata-ocean/15 shadow-[inset_3px_0_0_#DEF434]' : 'border-white/10 bg-white/[.035] hover:border-white/25'" class="group flex w-full items-center gap-4 rounded-xl border p-4 text-left transition">
                                            <span :class="input === {{ $i }} ? 'bg-white text-cata-midnight' : 'bg-white/10 text-white/50'" class="data-font flex h-11 w-11 shrink-0 items-center justify-center rounded-lg text-[10px] font-semibold transition">{{ $code }}</span>
                                            <span>
                                                <span class="block text-sm font-semibold text-white">{{ $title }}</span>
                                                <span class="mt-1 block text-xs text-white/45">{{ $subtitle }}</span>
                                            </span>
                                            <span x-show="input === {{ $i }}" class="ml-auto h-2 w-2 rounded-full bg-cata-acid shadow-[0_0_14px_#DEF434]"></span>
                                        </button>
                                    @endforeach
                                </div>
                                <p class="data-font mt-5 text-[9px] leading-5 text-white/35">Click an input to inspect how the engine resolves its context.</p>
                            </div>

                            {{-- Core --}}
                            <div class="relative flex min-h-[390px] items-center justify-center overflow-hidden border-b border-white/10 p-6 lg:border-b-0 lg:border-r">
                                <svg class="pointer-events-none absolute inset-0 h-full w-full" viewBox="0 0 500 520" preserveAspectRatio="none" aria-hidden="true">
                                    <defs><linearGradient id="flowGradient" x1="0" x2="1"><stop stop-color="#0F7FC4" stop-opacity=".15"/><stop offset=".5" stop-color="#89d8ff"/><stop offset="1" stop-color="#DEF434" stop-opacity=".25"/></linearGradient></defs>
                                    <path d="M0 110 C170 110 155 260 250 260" fill="none" stroke="url(#flowGradient)" stroke-width="1.5" class="flow-line"/>
                                    <path d="M0 220 C150 220 170 260 250 260" fill="none" stroke="url(#flowGradient)" stroke-width="1.5" class="flow-line delay-1"/>
                                    <path d="M0 330 C150 330 170 260 250 260" fill="none" stroke="url(#flowGradient)" stroke-width="1.5" class="flow-line delay-2"/>
                                    <path d="M0 430 C170 430 155 260 250 260" fill="none" stroke="url(#flowGradient)" stroke-width="1.5" class="flow-line"/>
                                    <path d="M250 260 C340 260 355 145 500 145" fill="none" stroke="url(#flowGradient)" stroke-width="1.5" class="flow-line delay-1"/>
                                    <path d="M250 260 C355 260 365 260 500 260" fill="none" stroke="url(#flowGradient)" stroke-width="1.5" class="flow-line delay-2"/>
                                    <path d="M250 260 C340 260 355 375 500 375" fill="none" stroke="url(#flowGradient)" stroke-width="1.5" class="flow-line"/>
                                </svg>
                                <div class="relative z-10 flex flex-col items-center text-center">
                                    <div class="core-ring absolute top-2 h-52 w-52 rounded-full border border-cata-ocean/30 bg-cata-ocean/5 blur-sm"></div>
                                    <div class="relative flex h-48 w-48 flex-col items-center justify-center rounded-full border border-cata-ocean/60 bg-[radial-gradient(circle_at_40%_35%,#234f68,#0b2230_48%,#07111b_75%)] shadow-[0_0_60px_rgba(15,127,196,.35),inset_0_0_28px_rgba(137,216,255,.14)]">
                                        <span class="data-font text-[10px] font-semibold uppercase tracking-[.18em] text-cata-acid">CataLIMS core</span>
                                        <span class="mt-3 text-xl font-semibold" x-text="processing ? 'Resolving…' : 'Context resolved'">Context resolved</span>
                                        <span class="data-font mt-2 text-[9px] text-white/40">CONTROLLED LOGIC</span>
                                    </div>
                                    <div class="mt-8 min-h-16 rounded-lg border border-white/10 bg-black/25 px-4 py-3">
                                        @foreach ([
                                            ['Parsing spectrum + sample ID', 'Apply calibration → correction → limits'],
                                            ['Reading stable weight + unit', 'Apply tare → dilution → precision'],
                                            ['Checking validity + drift', 'Authorize equipment → preserve QC context'],
                                            ['Resolving version + market', 'Select method → limits → reporting rule'],
                                        ] as $i => [$read, $apply])
                                            <div x-show="input === {{ $i }}" x-cloak>
                                                <p class="data-font text-[9px] text-cata-ocean">{{ $read }}</p>
                                                <p class="data-font mt-1 text-[9px] text-white/55">{{ $apply }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            {{-- Outputs --}}
                            <div class="p-5 sm:p-7">
                                <div class="flex items-center justify-between">
                                    <p class="data-font text-[10px] font-semibold uppercase tracking-[.17em] text-white/45">03 / Verified outputs</p>
                                    <span class="flex items-center gap-2 text-[10px] font-semibold text-emerald-300"><span class="h-2 w-2 rounded-full bg-emerald-300"></span> Connected</span>
                                </div>
                                <div class="mt-5 space-y-3">
                                    <div class="rounded-xl border border-white/15 bg-white/[.035] p-4">
                                        <div class="flex items-center justify-between gap-3">
                                            <p class="data-font text-[9px] font-semibold uppercase tracking-wider text-white/40">1 / Calculated result</p>
                                            <span class="data-font rounded bg-white/10 px-2 py-1 text-[8px] text-white/60">0.4s</span>
                                        </div>
                                        <p class="mt-3 text-lg font-semibold">Ni = 1.86% <span class="text-white/40">dry basis</span></p>
                                        <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-white/10"><div class="h-full w-[86%] rounded-full bg-gradient-to-r from-cata-ocean to-cata-acid"></div></div>
                                    </div>
                                    <div class="rounded-xl border border-white/15 bg-white/[.035] p-4">
                                        <div class="flex items-center justify-between gap-3">
                                            <p class="data-font text-[9px] font-semibold uppercase tracking-wider text-white/40">2 / QA & audit record</p>
                                            <span class="data-font rounded bg-emerald-400/15 px-2 py-1 text-[8px] text-emerald-300">ALCOA+ ✓</span>
                                        </div>
                                        <p class="mt-3 text-base font-semibold">Source file linked · formula versioned</p>
                                        <p class="mt-2 text-xs leading-5 text-white/45">User, time, source, rule set, and every controlled change stay readable.</p>
                                    </div>
                                    <div class="rounded-xl border border-cata-acid/30 bg-cata-acid/[.06] p-4">
                                        <div class="flex items-center justify-between gap-3">
                                            <p class="data-font text-[9px] font-semibold uppercase tracking-wider text-cata-acid">3 / Release decision</p>
                                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-cata-acid text-cata-midnight">✓</span>
                                        </div>
                                        <p class="mt-3 text-lg font-semibold">In specification · ready for QA</p>
                                        <p class="mt-2 text-xs text-white/45">No manual re-keying between instrument and result.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="grid border-t border-white/10 sm:grid-cols-3">
                            @foreach ([['SOURCE', 'Original file remains linked'], ['LOGIC', 'Versioned formulas and rules'], ['EVIDENCE', 'Readable end-to-end lineage']] as [$code, $copy])
                                <div class="flex items-center gap-3 border-b border-white/10 px-5 py-4 last:border-b-0 sm:border-b-0 sm:border-r sm:last:border-r-0">
                                    <span class="data-font text-[9px] font-semibold text-cata-acid">{{ $code }}</span>
                                    <span class="text-xs text-white/50">{{ $copy }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <p class="data-font mt-4 text-center text-[9px] uppercase tracking-[.14em] text-white/30">Illustrative architecture · connectors depend on instrument and deployment environment</p>
                </div>
            </div>
        </section>

        {{-- Essential capabilities / interactive feature menu --}}
        <section id="capabilities" class="relative overflow-hidden bg-[#eef3f7] py-24 sm:py-32">
            <div class="pointer-events-none absolute inset-0 graph-paper opacity-50"></div>
            <div class="relative mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-10">
                <div class="grid gap-10 lg:grid-cols-[.9fr_1.1fr] lg:items-end">
                    <div class="reveal">
                        <p class="data-font text-xs font-semibold uppercase tracking-[.2em] text-cata-ocean">03 / Essential capabilities</p>
                        <h2 class="mt-5 text-4xl font-semibold leading-[.98] tracking-[-.04em] text-cata-midnight sm:text-6xl">Six controls.<br>One system.</h2>
                    </div>
                    <p class="max-w-xl text-lg leading-8 text-slate-600 reveal">These are not isolated modules. Each one changes what the others allow, flag, reserve, or approve.</p>
                </div>

                <div x-data="{ feature: 0 }" class="mt-14 reveal">
                    <div class="flex gap-2 overflow-x-auto pb-3" role="tablist" aria-label="CataLIMS capabilities">
                        @foreach ($features as $i => $feature)
                            <button type="button" role="tab" @click="feature = {{ $i }}" :aria-selected="feature === {{ $i }}" :class="feature === {{ $i }} ? 'bg-[#07111b] text-white border-[#07111b]' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-400'" class="shrink-0 rounded-xl border px-4 py-3 text-sm font-semibold transition">
                                <span class="data-font mr-2 text-[9px] opacity-50">0{{ $i + 1 }}</span>{{ $feature[0] }}
                            </button>
                        @endforeach
                    </div>

                    <div class="mt-3 overflow-hidden rounded-[1.5rem] border border-slate-200 bg-white shadow-[0_30px_80px_-38px_rgba(1,4,123,.32)]">
                        <div class="grid min-h-[570px] lg:grid-cols-[.72fr_1.28fr]">
                            <div class="relative border-b border-slate-200 p-7 sm:p-10 lg:border-b-0 lg:border-r">
                                @foreach ($features as $i => [$title, $category, $copy, $bullets])
                                    <div x-show="feature === {{ $i }}" x-cloak
                                         x-transition:enter="transition duration-300 ease-out"
                                         x-transition:enter-start="opacity-0 -translate-x-3"
                                         x-transition:enter-end="opacity-100 translate-x-0">
                                        <div class="flex items-center gap-3">
                                            <span class="data-font rounded-md border border-cata-ocean/20 bg-cata-ocean/[.07] px-2.5 py-1 text-[9px] font-semibold uppercase tracking-wider text-cata-ocean">Module 0{{ $i + 1 }} of 06</span>
                                            <span class="data-font text-[9px] text-slate-400">{{ $category }}</span>
                                        </div>
                                        <h3 class="mt-8 text-3xl font-semibold leading-tight tracking-tight text-cata-midnight">{{ $title }}</h3>
                                        <p class="mt-5 text-base leading-7 text-slate-600">{{ $copy }}</p>
                                        <ul class="mt-8 space-y-4 border-t border-slate-200 pt-7">
                                            @foreach ($bullets as $bullet)
                                                <li class="flex items-start gap-3 text-sm font-medium leading-6 text-slate-700">
                                                    <span class="data-font mt-0.5 text-[10px] font-semibold text-cata-ocean">0{{ $loop->iteration }}</span>
                                                    {{ $bullet }}
                                                </li>
                                            @endforeach
                                        </ul>
                                        <div class="mt-10 flex items-center justify-between border-t border-slate-200 pt-5">
                                            <span class="data-font text-[9px] uppercase tracking-wider text-slate-400">Control layer</span>
                                            <button type="button" @click="feature = (feature + 1) % {{ count($features) }}" class="text-sm font-semibold text-cata-midnight hover:text-cata-ocean">Next module →</button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="graph-paper p-5 sm:p-8 lg:p-10">
                                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[0_20px_60px_-30px_rgba(1,4,123,.25)]">
                                    <div class="flex items-center gap-3 border-b border-slate-200 bg-[#07111b] px-4 py-3 text-white">
                                        <div class="flex gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-white/20"></span><span class="h-2.5 w-2.5 rounded-full bg-white/20"></span><span class="h-2.5 w-2.5 rounded-full bg-cata-acid"></span></div>
                                        <div class="data-font flex-1 truncate rounded-md border border-white/10 bg-white/5 px-3 py-1.5 text-[9px] text-white/45">secure.catalims.app / <span class="text-white/80">controlled-module</span></div>
                                        <span class="hidden items-center gap-1.5 text-[9px] font-semibold text-emerald-300 sm:flex"><span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span> LIVE</span>
                                    </div>
                                    <div class="min-h-[480px] p-5 sm:p-7">
                                        @foreach ($features as $i => $feature)
                                            <div x-show="feature === {{ $i }}" x-cloak
                                                 x-transition:enter="transition duration-300 ease-out"
                                                 x-transition:enter-start="opacity-0 translate-x-4"
                                                 x-transition:enter-end="opacity-100 translate-x-0">
                                                @include('partials.landing.capability-mock', ['i' => $i])
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="flex items-center justify-between border-t border-slate-100 px-5 py-3">
                                        <span class="data-font text-[9px] uppercase tracking-wider text-slate-400">Illustrative product data</span>
                                        <div class="flex gap-1.5">
                                            @foreach ($features as $i => $feature)
                                                <button type="button" @click="feature = {{ $i }}" :class="feature === {{ $i }} ? 'w-6 bg-cata-midnight' : 'w-2 bg-slate-200'" class="h-2 rounded-full transition-all" aria-label="Open capability {{ $i + 1 }}"></button>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Industries --}}
        @php
            $industries = [
                [
                    'title' => 'Food & Nutrition', 'icon' => 'food',
                    'tagline' => 'From raw milk to finished formula, every lot released on evidence.',
                    'narrative' => 'Food and nutrition labs test incoming ingredients, in-process batches, and finished products against label claims, safety limits, and customer specifications. CataLIMS links each result to the lot, the recipe version, and the market it ships to, so a nutrient label or a microbiology release never depends on a spreadsheet.',
                    'samples' => ['Raw materials', 'In-process batches', 'Finished goods', 'Environmental swabs', 'Water & utilities'],
                    'tests' => ['Proximate: protein, fat, moisture, ash', 'Vitamins & minerals by HPLC / ICP', 'Microbiology: TPC, Enterobacteriaceae, Salmonella', 'Contaminants: heavy metals, mycotoxins, pesticides'],
                    'controls' => ['Label-claim checks per market and product version', 'Incubation timers and positive-release holds for microbiology', 'Lot genealogy from ingredient to finished batch'],
                    'frames' => ['ISO/IEC 17025', 'HACCP', 'FSSC 22000', 'Codex'],
                    'kpi' => ['Positive release', 'Held until every plate is read'],
                ],
                [
                    'title' => 'Pharmaceutical', 'icon' => 'pharma',
                    'tagline' => 'GMP data integrity from raw material receipt to stability pull.',
                    'narrative' => 'Pharmaceutical QC must prove that every raw material, intermediate, and finished batch meets its registered specification, and that the data behind that decision can be trusted. CataLIMS enforces method versions, analyst qualification, and electronic signatures, and runs stability programs on schedule so no pull point is missed.',
                    'samples' => ['APIs & excipients', 'Packaging components', 'In-process', 'Finished product', 'Stability samples'],
                    'tests' => ['Identification by IR / HPLC', 'Assay, related substances, residual solvents', 'Dissolution & uniformity of dosage units', 'Microbial limits, sterility, endotoxin'],
                    'controls' => ['Electronic records and signatures with a full audit trail', 'Stability protocols with automatic pull schedules', 'OOS investigation workflow linked to CAPA'],
                    'frames' => ['21 CFR Part 11', 'EU GMP Annex 11', 'ICH Q1A', 'PIC/S'],
                    'kpi' => ['Stability pulls', 'Scheduled by condition and time point'],
                ],
                [
                    'title' => 'Cosmetics', 'icon' => 'cosmetics',
                    'tagline' => 'Safe formulas, stable products, and claims you can defend.',
                    'narrative' => 'Cosmetics labs verify that each batch is free from harmful contamination, stays stable through its shelf life, and matches the formula that was notified. CataLIMS keeps formula versions, preservative challenge results, and batch release in one record, ready for audits and product notification.',
                    'samples' => ['Raw materials & fragrances', 'Bulk', 'Filled product', 'Packaging', 'Stability samples'],
                    'tests' => ['Microbial limits & specified pathogens', 'Preservative efficacy (challenge test)', 'Heavy metals: Pb, As, Hg, Cd', 'pH, viscosity, appearance, stability'],
                    'controls' => ['Formula version linked to each batch', 'Challenge-test timelines tracked by day', 'Batch release with a signed CoA'],
                    'frames' => ['ISO 22716', 'ISO 11930', 'ASEAN Cosmetic Directive'],
                    'kpi' => ['Challenge test', 'Day 0 · 7 · 14 · 28 tracked'],
                ],
                [
                    'title' => 'Water & Environment', 'icon' => 'water',
                    'tagline' => 'Routine monitoring with limits that follow each sampling point.',
                    'narrative' => 'Water and environmental labs run routine schedules across many sampling points, each with its own limits and reporting rules. CataLIMS generates the schedule, links each result to its location and permit limit, and alerts the team as soon as a trend moves toward an action limit.',
                    'samples' => ['Purified & process water', 'Wastewater effluent', 'Ground & surface water', 'Air & surface monitoring'],
                    'tests' => ['pH, conductivity, TOC', 'BOD, COD, TSS', 'Metals by ICP / AAS', 'Microbiology: coliforms, E. coli'],
                    'controls' => ['Sampling points with location-specific limits', 'Scheduled routes with barcode collection', 'Trend charts with alert and action limits'],
                    'frames' => ['APHA Standard Methods', 'ISO/IEC 17025', 'Discharge permit limits'],
                    'kpi' => ['Sampling points', 'Each with its own limits'],
                ],
                [
                    'title' => 'Chemicals & Materials', 'icon' => 'chemicals',
                    'tagline' => 'Specifications per grade, customer, and contract.',
                    'narrative' => 'Chemical and materials labs release product against grade specifications that often differ by customer. CataLIMS resolves the right limits for each order, calculates results with controlled formulas, and issues customer-specific certificates without retyping data.',
                    'samples' => ['Raw materials', 'Reaction batches', 'Finished grades', 'Polymers & resins', 'Packaging materials'],
                    'tests' => ['Purity & assay by GC / titration', 'Moisture, density, viscosity', 'Melt flow index & mechanical properties', 'Migration & packaging compatibility'],
                    'controls' => ['Customer-specific specifications and CoA templates', 'Retained-sample tracking by lot', 'Certificates issued directly from verified results'],
                    'frames' => ['ASTM methods', 'ISO methods', 'ISO 9001', 'Customer contracts'],
                    'kpi' => ['Customer CoAs', 'One template per customer spec'],
                ],
                [
                    'title' => 'Mining', 'icon' => 'mining',
                    'tagline' => 'High-volume assays with sample-preparation traceability.',
                    'narrative' => 'Mining labs process large batches of drill core, grade-control, and shipment samples through drying, crushing, splitting, and assay. CataLIMS tracks every preparation step, inserts QC standards and blanks into each batch, and reports on a dry basis against the contract, so shipment results hold up in a dispute.',
                    'samples' => ['Drill core & grade control', 'Run-of-mine & stockpile', 'Shipment & umpire samples', 'Coal', 'Mine-site water'],
                    'tests' => ['Ni, Fe, Co, MgO, SiO₂ by XRF / ICP', 'Moisture & dry-basis correction', 'Coal proximate, calorific value, sulfur', 'Particle size & preparation checks'],
                    'controls' => ['Batch QC with CRMs, blanks, and duplicates', 'Prep chain: drying, crushing, splitting, pulverizing', 'Contract-based reporting and umpire splits'],
                    'frames' => ['ASTM', 'ISO', 'Contract specifications'],
                    'kpi' => ['QC insertion', 'CRM · blank · duplicate per batch'],
                ],
            ];
        @endphp
        <section id="industries" class="relative overflow-hidden bg-white py-24 sm:py-28">
            <div class="pointer-events-none absolute inset-x-0 top-0 h-80 graph-paper opacity-50" style="mask-image:linear-gradient(to bottom,#000,transparent)"></div>

            <div class="relative mx-auto max-w-[1280px] px-5 sm:px-8 lg:px-10">
                <div class="grid gap-8 lg:grid-cols-2 lg:items-end lg:gap-10">
                    <div class="reveal">
                        <span class="data-font inline-block rounded-full bg-cata-acid px-4 py-1.5 text-[10px] font-semibold uppercase tracking-[.22em] text-cata-midnight">04 / Industries we serve</span>
                        <h2 class="mt-5 text-4xl font-semibold leading-[.98] tracking-[-.04em] text-cata-midnight sm:text-5xl">One platform for every type of laboratory.</h2>
                    </div>
                    <p class="max-w-xl text-lg leading-8 text-slate-600 reveal">Parameters, specifications, and approval flows adapt to the regulations in your industry. The audit trail, signatures, and evidence chain stay the same.</p>
                </div>

                <div x-data="coverflow({{ count($industries) }}, 5000)" class="mt-14 reveal"
                     @pointerenter="$event.pointerType === 'mouse' && (paused = true)" @pointerleave="paused = false"
                     @pointermove.window="move($event)" @pointerup.window="up()" @pointercancel.window="up()">

                    {{-- Coverflow stage --}}
                    <div class="coverflow-stage relative h-[440px] select-none outline-none sm:h-[460px]"
                         role="region" aria-roledescription="carousel" aria-label="Industries" tabindex="0"
                         :class="dragging ? 'cursor-grabbing' : 'cursor-grab'"
                         @pointerdown="down($event)"
                         @keydown.arrow-left.prevent="prev()" @keydown.arrow-right.prevent="next()">
                        @foreach ($industries as $i => $industry)
                            <article data-cover-card
                                     class="coverflow-card group absolute left-1/2 top-4 flex h-[400px] w-[min(82vw,360px)] flex-col overflow-hidden rounded-[1.5rem] border bg-white sm:h-[420px]"
                                     :class="active === {{ $i }} ? 'border-cata-midnight/20 shadow-[0_40px_80px_-35px_rgba(1,4,123,.45)]' : 'border-slate-200 shadow-[0_20px_50px_-35px_rgba(1,4,123,.35)]'"
                                     :style="cardStyle({{ $i }})"
                                     :aria-hidden="active !== {{ $i }}"
                                     @click="!moved && active !== {{ $i }} && go({{ $i }})"
                                     aria-roledescription="slide" aria-label="{{ $i + 1 }} of {{ count($industries) }}: {{ $industry['title'] }}">
                                <div class="relative overflow-hidden px-6 pb-6 pt-6 transition-colors duration-500"
                                     :class="active === {{ $i }} ? 'bg-cata-acid' : 'bg-cata-acid/20'">
                                    <div class="pointer-events-none absolute inset-0 graph-paper opacity-40 mix-blend-multiply"></div>
                                    <div class="relative flex items-start justify-between">
                                        <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-white shadow-[0_10px_30px_rgba(1,4,123,0.1)] ring-1 ring-cata-midnight/10">
                                            @include('partials.landing.industry-icon', ['icon' => $industry['icon']])
                                        </span>
                                        <span class="data-font text-xs font-semibold text-cata-midnight/60">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }} / {{ str_pad(count($industries), 2, '0', STR_PAD_LEFT) }}</span>
                                    </div>
                                    <h3 class="relative mt-6 text-2xl font-semibold tracking-tight text-cata-midnight">{{ $industry['title'] }}</h3>
                                    <p class="relative mt-2 text-sm leading-6 text-cata-midnight/75">{{ $industry['tagline'] }}</p>
                                </div>
                                <div class="flex flex-1 flex-col px-6 py-5">
                                    <p class="data-font text-[9px] font-semibold uppercase tracking-[.16em] text-slate-400">Key tests</p>
                                    <ul class="mt-3 space-y-2">
                                        @foreach (array_slice($industry['tests'], 0, 3) as $test)
                                            <li class="flex items-start gap-2 text-[13px] leading-5 text-slate-600">
                                                <span class="mt-[7px] h-1.5 w-1.5 shrink-0 rounded-full bg-cata-ocean"></span>{{ $test }}
                                            </li>
                                        @endforeach
                                    </ul>
                                    <div class="mt-auto flex items-end justify-between gap-3 border-t border-slate-100 pt-4">
                                        <div>
                                            <p class="text-sm font-semibold text-cata-midnight">{{ $industry['kpi'][0] }}</p>
                                            <p class="data-font mt-0.5 text-[9px] uppercase tracking-wider text-slate-400">{{ $industry['kpi'][1] }}</p>
                                        </div>
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-cata-midnight text-sm text-cata-acid transition-transform group-hover:translate-x-0.5" aria-hidden="true">↗</span>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    {{-- Controls --}}
                    <div class="mt-2 flex items-center justify-center gap-5">
                        <button type="button" @click="prev()" class="flex h-11 w-11 items-center justify-center rounded-full border border-slate-200 bg-white text-cata-midnight transition hover:border-cata-midnight" aria-label="Previous industry">←</button>
                        <div class="flex items-center gap-1.5">
                            @foreach ($industries as $i => $industry)
                                <button type="button" @click="go({{ $i }})" :class="active === {{ $i }} ? 'w-7 bg-cata-midnight' : 'w-2 bg-slate-300 hover:bg-slate-400'" class="h-2 rounded-full transition-all" aria-label="Show {{ $industry['title'] }}"></button>
                            @endforeach
                        </div>
                        <button type="button" @click="next()" class="flex h-11 w-11 items-center justify-center rounded-full border border-slate-200 bg-white text-cata-midnight transition hover:border-cata-midnight" aria-label="Next industry">→</button>
                    </div>

                    {{-- Detail panel for the active industry --}}
                    <div class="relative mt-10 overflow-hidden rounded-[1.5rem] border border-slate-200 bg-white shadow-[0_30px_80px_-38px_rgba(1,4,123,.32)]" aria-live="polite">
                        @foreach ($industries as $i => $industry)
                            <div x-show="active === {{ $i }}" x-cloak
                                 x-transition:enter="transition duration-500 ease-out"
                                 x-transition:enter-start="opacity-0 translate-y-2"
                                 x-transition:enter-end="opacity-100 translate-y-0"
                                 class="grid lg:grid-cols-[1.15fr_.9fr_.95fr]">
                                <div class="border-b border-slate-200 p-7 sm:p-8 lg:border-b-0 lg:border-r">
                                    <p class="data-font text-[10px] font-semibold uppercase tracking-[.16em] text-cata-ocean">Industry {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }} · {{ $industry['title'] }}</p>
                                    <h3 class="mt-3 text-2xl font-semibold leading-tight tracking-tight text-cata-midnight">{{ $industry['tagline'] }}</h3>
                                    <p class="mt-4 text-sm leading-7 text-slate-600">{{ $industry['narrative'] }}</p>
                                    <p class="data-font mt-6 text-[9px] font-semibold uppercase tracking-[.16em] text-slate-400">Typical samples</p>
                                    <div class="mt-3 flex flex-wrap gap-1.5">
                                        @foreach ($industry['samples'] as $sample)
                                            <span class="rounded-full bg-cata-acid/25 px-2.5 py-1 text-[11px] font-medium text-cata-midnight ring-1 ring-cata-midnight/10">{{ $sample }}</span>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="graph-paper border-b border-slate-200 p-7 sm:p-8 lg:border-b-0 lg:border-r">
                                    <p class="data-font text-[9px] font-semibold uppercase tracking-[.16em] text-slate-400">Key tests</p>
                                    <ol class="mt-4 space-y-3">
                                        @foreach ($industry['tests'] as $test)
                                            <li class="flex items-start gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm leading-6 text-slate-700">
                                                <span class="data-font mt-0.5 text-[10px] font-semibold text-cata-ocean">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>{{ $test }}
                                            </li>
                                        @endforeach
                                    </ol>
                                </div>
                                <div class="flex flex-col p-7 sm:p-8">
                                    <p class="data-font text-[9px] font-semibold uppercase tracking-[.16em] text-slate-400">How CataLIMS controls it</p>
                                    <ul class="mt-4 space-y-3">
                                        @foreach ($industry['controls'] as $control)
                                            <li class="flex items-start gap-3 text-sm font-medium leading-6 text-slate-700">
                                                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-cata-acid text-cata-midnight"><svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg></span>
                                                {{ $control }}
                                            </li>
                                        @endforeach
                                    </ul>
                                    <div class="mt-auto pt-6">
                                        <div class="rounded-xl bg-cata-midnight p-4 text-white">
                                            <p class="data-font text-[9px] font-semibold uppercase tracking-[.16em] text-cata-acid">Standards & frameworks</p>
                                            <div class="mt-3 flex flex-wrap gap-1.5">
                                                @foreach ($industry['frames'] as $frame)
                                                    <span class="data-font rounded-md border border-white/15 bg-white/5 px-2 py-1 text-[10px] text-white/80">{{ $frame }}</span>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        {{-- Autoplay progress --}}
                        <div class="h-1 bg-slate-100">
                            <div class="h-full origin-left bg-gradient-to-r from-cata-ocean to-cata-acid" :style="progressStyle()"></div>
                        </div>
                    </div>
                </div>

                {{-- Controls that stay the same in every industry --}}
                <div class="mt-16 grid border-y border-slate-200 sm:grid-cols-2 lg:grid-cols-4 reveal">
                    @foreach ([
                        ['Attributable', 'Every action has a user and timestamp.'],
                        ['Version-aware', 'Methods, limits, and formulas resolve by effective version.'],
                        ['Controlled', 'Corrections require reason, authorization, and history.'],
                        ['Inspection-ready', 'Evidence can be traced from output back to source.'],
                    ] as $i => [$title, $copy])
                        <div class="border-b border-slate-200 px-5 py-7 last:border-b-0 sm:border-r sm:[&:nth-child(2)]:border-r-0 lg:border-b-0 lg:[&:nth-child(2)]:border-r lg:last:border-r-0">
                            <span class="data-font text-[10px] font-semibold text-cata-ocean">ALCOA+ · 0{{ $i + 1 }}</span>
                            <h3 class="mt-3 text-base font-semibold text-cata-midnight">{{ $title }}</h3>
                            <p class="mt-1.5 text-sm leading-6 text-slate-500">{{ $copy }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <script>
            // Coverflow carousel: autoplay, click a side card, drag with mouse or touch, arrow keys.
            document.addEventListener('alpine:init', () => {
                Alpine.data('coverflow', (count, interval = 5000) => ({
                    count,
                    interval,
                    active: 0,
                    paused: false,
                    dragging: false,
                    moved: false,
                    startX: 0,
                    dragX: 0,
                    width: 360,
                    elapsed: 0,
                    tick: null,
                    reduced: window.matchMedia('(prefers-reduced-motion: reduce)').matches,

                    init() {
                        this.measure();
                        window.addEventListener('resize', () => this.measure());
                        document.addEventListener('visibilitychange', () => { this.paused = document.hidden; });
                        if (this.reduced) return;
                        // A 100 ms tick drives both the slide change and the progress bar.
                        this.tick = setInterval(() => {
                            if (this.paused || this.dragging) return;
                            this.elapsed += 100;
                            if (this.elapsed >= this.interval) { this.active = (this.active + 1) % this.count; this.elapsed = 0; }
                        }, 100);
                    },
                    destroy() { clearInterval(this.tick); },
                    measure() {
                        const card = this.$el.querySelector('[data-cover-card]');
                        if (card) this.width = card.offsetWidth;
                    },

                    // Shortest signed distance from the active card, plus the live drag offset.
                    offset(i) {
                        let d = i - this.active;
                        const half = this.count / 2;
                        if (d > half) d -= this.count;
                        if (d < -half) d += this.count;
                        return d + (this.dragging ? this.dragX / (this.width * .62) : 0);
                    },
                    cardStyle(i) {
                        const o = this.offset(i), a = Math.abs(o), s = Math.sign(o);
                        const x = s * (Math.min(a, 1) * 62 + Math.max(a - 1, 0) * 30);
                        const hidden = a > 2.4;
                        return {
                            transform: `translateX(calc(-50% + ${x}%)) perspective(1400px) translateZ(${-a * 140}px) rotateY(${-s * Math.min(a, 1) * 38}deg)`,
                            opacity: hidden ? 0 : 1 - Math.max(0, a - 1) * .45,
                            filter: a > .5 ? `saturate(${1 - Math.min(a, 1) * .5})` : 'none',
                            zIndex: 100 - Math.round(a * 10),
                            pointerEvents: hidden ? 'none' : 'auto',
                            transition: this.dragging ? 'none' : 'transform .7s cubic-bezier(.2,.75,.2,1), opacity .7s ease, filter .7s ease',
                        };
                    },
                    progressStyle() {
                        return { transform: `scaleX(${this.reduced ? 0 : this.elapsed / this.interval})`, transition: this.elapsed ? 'transform .1s linear' : 'none' };
                    },

                    go(i) { this.active = ((i % this.count) + this.count) % this.count; this.elapsed = 0; },
                    next() { this.go(this.active + 1); },
                    prev() { this.go(this.active - 1); },

                    down(e) {
                        if (e.pointerType === 'mouse' && e.button !== 0) return;
                        this.dragging = true;
                        this.moved = false;
                        this.startX = e.clientX;
                        this.dragX = 0;
                    },
                    move(e) {
                        if (!this.dragging) return;
                        this.dragX = e.clientX - this.startX;
                        if (Math.abs(this.dragX) > 6) this.moved = true;
                    },
                    up() {
                        if (!this.dragging) return;
                        let steps = -Math.round(this.dragX / (this.width * .62));
                        if (!steps && Math.abs(this.dragX) > 50) steps = this.dragX < 0 ? 1 : -1;
                        this.dragging = false;
                        this.dragX = 0;
                        if (steps) this.go(this.active + steps);
                    },
                }));
            });
        </script>

        {{-- Lab walk-through: WebGL wireframe of a lab aisle that ends at a CataLIMS workstation
             (camera rig and line style adapted from Originkit "Wire Terrain") --}}
        {{-- Closing CTA over the lab walk-through (replaces the former acid CTA section) --}}
        <section id="contact" class="lab-terrain" aria-labelledby="contact-title">
            <div class="lab-terrain__stage" data-lab-scene
                 data-background="#020631" data-line="#0F7FC4" data-accent="#DEF434"
                 data-speed="55" data-camera="100" data-hover="150">
                <canvas class="lab-terrain__canvas" aria-hidden="true"></canvas>
                <div class="lab-terrain__fallback" aria-hidden="true"></div>

                {{-- CataLIMS sign above the workstation; positioned every frame from the 3D scene --}}
                <div class="lab-terrain__sign" data-lab-sign aria-hidden="true">
                    <x-catalims-wordmark dark />
                    <span class="data-font">Every instrument · one system</span>
                </div>

                {{-- Lab HUD --}}
                <div class="lab-terrain__hud" aria-hidden="true">
                    <span class="lab-terrain__corner is-tl data-font">Lab 2 · QC chemistry</span>
                    <span class="lab-terrain__corner is-tr data-font"><i></i>14 instruments connected</span>
                    <span class="lab-terrain__corner is-br data-font">Balance · pH · HPLC · UV-Vis · Colony counter → CataLIMS</span>
                </div>

                <div class="lab-terrain__content">
                    <div class="lab-terrain__copy reveal">
                        <p class="data-font lab-terrain__kicker">Start with one real workflow</p>
                        <h2 id="contact-title" class="lab-terrain__title">Bring a sample.<br><span>We will trace the rest.</span></h2>
                    </div>

                    <div class="lab-terrain__actions reveal">
                        <p class="lab-terrain__text">Use one of your product specifications and testing routes. We will map intake, data acquisition, review, and release in a focused walkthrough.</p>
                        <div class="lab-terrain__buttons">
                            <a href="mailto:hello@catalyx.test?subject=CataLIMS%20demo" class="lab-cta lab-cta--primary group">
                                Request a walkthrough
                                <span class="lab-cta__icon">↗</span>
                            </a>
                            <a href="#" class="lab-cta lab-cta--ghost">Open CataLIMS</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <script>
            // Lab aisle walk-through (WebGL1). Wireframe benches, reagent shelves, lab instruments and burettes,
            // with hidden-line removal and distance fog. The aisle ends at a CataLIMS workstation that stays a
            // fixed distance ahead, and acid data lines on the floor flow toward it. The camera rig, line style
            // and pointer steering follow the Originkit "Wire Terrain" component.
            (() => {
                const DEPTH = 60;        // length of one repeating stretch of aisle (world units)
                const BACK = 8;          // kept behind the camera before recycling; > BAY so no bay pops in at the edge
                const BAY = 6;           // one bench + shelving bay
                const END_Z = 14;        // distance from the camera to the workstation desk
                const WALL_Z = 17;       // end wall; the recycled aisle beyond it is hidden by the wall fill
                const FOG_NEAR = 5, AISLE_FOG = 18, END_FOG = 60;
                const FLIGHT_RATE = 1.6; // world units / s at speed 50
                const EYE_HEIGHT = 1.6;
                const FOV = 60 * Math.PI / 180;
                const BASE_PITCH = 3 * Math.PI / 180;
                const STEER_YAW = 16 * Math.PI / 180, STEER_LIFT = 0.25;
                const DPR_CAP = 2, DEG = Math.PI / 180;

                const parseColor = (input, fallback) => {
                    const cv = document.createElement('canvas');
                    cv.width = cv.height = 1;
                    const ctx = cv.getContext('2d', { willReadFrequently: true });
                    if (!ctx || !input) return fallback;
                    ctx.fillStyle = input.trim();
                    ctx.fillRect(0, 0, 1, 1);
                    const d = ctx.getImageData(0, 0, 1, 1).data;
                    return [d[0] / 255, d[1] / 255, d[2] / 255, d[3] / 255];
                };

                const f1 = (n) => n.toFixed(1);
                // aP = (x, y, dz, anchorZ). Aisle objects recycle as a whole via their anchor, so nothing tears
                // at the wrap. With uFixed = 1 the geometry stays at dz in front of the camera (the workstation).
                const VERT = `
                    precision highp float;
                    attribute vec4 aP;
                    uniform float uCamZ;
                    uniform float uFixed; // 0 aisle (recycled), 1 workstation (fixed ahead), 2 data flow
                    uniform float uFlow;
                    uniform vec2 uCam;
                    uniform vec3 uR0;
                    uniform vec3 uR1;
                    uniform vec3 uR2;
                    uniform vec4 uProj;
                    uniform vec2 uNudge;
                    varying float vZ;
                    void main() {
                        float zr = mod(aP.w - uCamZ + ${f1(BACK)}, ${f1(DEPTH)}) - ${f1(BACK)} + aP.z;
                        if (uFixed > 1.5) zr = mod(aP.w + uFlow, ${f1(END_Z - 2)}) + 1.0 + aP.z;
                        else if (uFixed > 0.5) zr = aP.z;
                        vec3 q = vec3(aP.x - uCam.x, aP.y - uCam.y, zr);
                        vec3 v = vec3(dot(uR0, q), dot(uR1, q), dot(uR2, q));
                        vZ = zr;
                        gl_Position = vec4(v.x * uProj.x, v.y * uProj.y, uProj.z * v.z + uProj.w, v.z);
                        gl_Position.xy += uNudge * v.z;
                    }`;
                const FRAG = `
                    precision highp float;
                    uniform vec4 uColor;
                    uniform float uSolid;
                    uniform float uFogFar;
                    varying float vZ;
                    void main() {
                        float fog = 1.0 - smoothstep(${f1(FOG_NEAR)}, uFogFar, vZ);
                        float fillFog = 1.0 - smoothstep(uFogFar - 3.0, uFogFar, vZ);
                        gl_FragColor = vec4(uColor.rgb, uColor.a * mix(fog, fillFog, uSolid));
                    }`;

                function program(gl) {
                    const sh = (type, src) => {
                        const s = gl.createShader(type);
                        gl.shaderSource(s, src);
                        gl.compileShader(s);
                        if (!gl.getShaderParameter(s, gl.COMPILE_STATUS)) { console.error('LabScene shader: ' + gl.getShaderInfoLog(s)); return null; }
                        return s;
                    };
                    const v = sh(gl.VERTEX_SHADER, VERT), f = sh(gl.FRAGMENT_SHADER, FRAG);
                    if (!v || !f) return null;
                    const p = gl.createProgram();
                    gl.attachShader(p, v);
                    gl.attachShader(p, f);
                    gl.bindAttribLocation(p, 0, 'aP');
                    gl.linkProgram(p);
                    if (!gl.getProgramParameter(p, gl.LINK_STATUS)) { console.error('LabScene link: ' + gl.getProgramInfoLog(p)); return null; }
                    return p;
                }

                /* ---------------------------------------------------------------- geometry helpers */
                // A Geo collects line segments in three tones plus hidden-line fill triangles.
                const makeGeo = () => ({ dim: [], main: [], accent: [], fill: [] });
                const seg = (g, tone, a, x1, y1, z1, x2, y2, z2) => g[tone].push(x1, y1, z1, a, x2, y2, z2, a);
                const tri = (g, a, p, q, r) => g.fill.push(p[0], p[1], p[2], a, q[0], q[1], q[2], a, r[0], r[1], r[2], a);
                const quad = (g, a, p, q, r, s) => { tri(g, a, p, q, r); tri(g, a, p, r, s); };
                const box = (g, a, x0, y0, z0, x1, y1, z1, { tone = 'main', solid = true } = {}) => {
                    const P = [[x0, y0, z0], [x1, y0, z0], [x1, y0, z1], [x0, y0, z1], [x0, y1, z0], [x1, y1, z0], [x1, y1, z1], [x0, y1, z1]];
                    [[0, 1], [1, 2], [2, 3], [3, 0], [4, 5], [5, 6], [6, 7], [7, 4], [0, 4], [1, 5], [2, 6], [3, 7]].forEach(([i, j]) => seg(g, tone, a, ...P[i], ...P[j]));
                    if (solid) [[0, 1, 2, 3], [4, 5, 6, 7], [0, 1, 5, 4], [3, 2, 6, 7], [0, 3, 7, 4], [1, 2, 6, 5]].forEach(([i, j, k, l]) => quad(g, a, P[i], P[j], P[k], P[l]));
                };
                // Box by centre: cx, cz centre; w along x, d along z, h up from y.
                const cbox = (g, a, cx, y, cz, w, h, d, o) => box(g, a, cx - w / 2, y, cz - d / 2, cx + w / 2, y + h, cz + d / 2, o);
                // Rectangle on a plane of constant x (a front panel facing the aisle).
                const xrect = (g, tone, a, x, y0, z0, y1, z1) => {
                    seg(g, tone, a, x, y0, z0, x, y0, z1); seg(g, tone, a, x, y1, z0, x, y1, z1);
                    seg(g, tone, a, x, y0, z0, x, y1, z0); seg(g, tone, a, x, y0, z1, x, y1, z1);
                };
                // Rectangle on a plane of constant z (a screen facing the camera).
                const zrect = (g, tone, a, z, x0, y0, x1, y1) => {
                    seg(g, tone, a, x0, y0, z, x1, y0, z); seg(g, tone, a, x0, y1, z, x1, y1, z);
                    seg(g, tone, a, x0, y0, z, x0, y1, z); seg(g, tone, a, x1, y0, z, x1, y1, z);
                };
                // Surface of revolution around a vertical axis: profile = [[radius, y], ...] from bottom to top.
                const lathe = (g, a, cx, cy, cz, profile, { sides = 10, meridianStep = 5, band, solid = true } = {}) => {
                    const ring = (r, y) => Array.from({ length: sides }, (_, i) => { const t = i / sides * Math.PI * 2; return [cx + Math.cos(t) * r, cy + y, cz + Math.sin(t) * r]; });
                    const rings = profile.map(([r, y]) => ring(r, y));
                    rings.forEach((pts, k) => { if (profile[k][0] >= .002) pts.forEach((p, i) => seg(g, 'main', a, ...p, ...pts[(i + 1) % sides])); });
                    for (let i = 0; i < sides; i += meridianStep) for (let k = 0; k < rings.length - 1; k++) seg(g, 'main', a, ...rings[k][i], ...rings[k + 1][i]);
                    if (solid) for (let k = 0; k < rings.length - 1; k++) for (let i = 0; i < sides; i++) quad(g, a, rings[k][i], rings[k][(i + 1) % sides], rings[k + 1][(i + 1) % sides], rings[k + 1][i]);
                    if (band) { const pts = ring(band[0], band[1]); pts.forEach((p, i) => seg(g, 'accent', a, ...p, ...pts[(i + 1) % sides])); }
                };

                /* ---------------------------------------------------------------- glassware */
                const glassware = {
                    bottle: (g, a, x, y, z, r) => { const h = .2 + r() * .08; lathe(g, a, x, y, z, [[0, 0], [.07, 0], [.07, h], [.035, h + .045], [.025, h + .06], [.03, h + .065], [.03, h + .1], [0, h + .1]], { band: [.072, h * (.35 + r() * .3)] }); },
                    flask: (g, a, x, y, z) => lathe(g, a, x, y, z, [[0, 0], [.1, 0], [.1, .015], [.03, .17], [.022, .2], [.022, .26]], { band: [.084, .06], sides: 12 }),
                    beaker: (g, a, x, y, z, r) => lathe(g, a, x, y, z, [[0, 0], [.065, 0], [.065, .14], [.072, .15]], { band: [.066, .05 + r() * .05] }),
                    volumetric: (g, a, x, y, z) => lathe(g, a, x, y, z, [[0, 0], [.05, .005], [.085, .05], [.07, .11], [.018, .15], [.016, .34], [.02, .35]], { band: [.019, .27] }),
                    jar: (g, a, x, y, z) => lathe(g, a, x, y, z, [[0, 0], [.055, 0], [.055, .13], [.06, .135], [.06, .17], [0, .17]], { band: [.056, .07] }),
                };

                /* ---------------------------------------------------------------- instruments */
                // Each instrument sits on a surface at height y, centred on (x, z); `side` is -1 (left) or 1 (right),
                // and its front faces the aisle at x - side * (width / 2).
                const instruments = {
                    // Analytical balance: base, weighing pan, glass draft shield, display.
                    balance(g, a, x, y, z, side) {
                        cbox(g, a, x, y, z, .3, .06, .26);
                        cbox(g, a, x + side * .02, y + .06, z, .24, .22, .22, { solid: false });
                        lathe(g, a, x + side * .02, y + .06, z, [[.06, 0], [.06, .008]], { sides: 10 });
                        xrect(g, 'accent', a, x - side * .151, y + .012, z - .07, y + .045, z + .07);
                    },
                    // pH meter: body with display, electrode arm and electrode dipping into a beaker.
                    ph(g, a, x, y, z, side, r) {
                        cbox(g, a, x, y, z - .08, .16, .07, .14);
                        xrect(g, 'accent', a, x - side * .081, y + .015, z - .13, y + .055, z - .03);
                        const rx = x + side * .05, rz = z + .07;
                        lathe(g, a, rx, y, rz, [[.006, 0], [.006, .36]], { sides: 6, solid: false });
                        seg(g, 'main', a, rx, y + .33, rz, x - side * .05, y + .33, rz + .04);
                        lathe(g, a, x - side * .05, y + .1, rz + .04, [[.006, 0], [.009, .02], [.009, .23]], { sides: 6, band: [.011, .03] });
                        glassware.beaker(g, a, x - side * .05, y, rz + .04, r);
                    },
                    // Colony counter: base, illuminated dish with colonies, magnifier on an arm.
                    colony(g, a, x, y, z, side, r) {
                        cbox(g, a, x, y, z, .3, .07, .3);
                        lathe(g, a, x, y + .07, z, [[.1, 0], [.1, .012]], { sides: 16, band: [.1, .013] });
                        for (let i = 0; i < 9; i++) {
                            const t = r() * Math.PI * 2, d = r() * .075;
                            const cx = x + Math.cos(t) * d, cz = z + Math.sin(t) * d;
                            seg(g, 'accent', a, cx - .006, y + .085, cz, cx + .006, y + .085, cz);
                        }
                        const ax = x + side * .13;
                        seg(g, 'main', a, ax, y + .07, z + .1, ax, y + .32, z + .1);
                        seg(g, 'main', a, ax, y + .32, z + .1, x, y + .26, z);
                        lathe(g, a, x, y + .25, z, [[.09, 0], [.09, .015]], { sides: 16, solid: false });
                    },
                    // HPLC: four stacked modules with front panels and status LEDs, solvent bottles on top.
                    hplc(g, a, x, y, z, side) {
                        const fx = x - side * .201;
                        [.16, .2, .22, .2].reduce((yy, h, i) => {
                            cbox(g, a, x, yy, z, .4, h, .44);
                            xrect(g, 'main', a, fx, yy + .03, z - .17, yy + h - .03, z + .05);
                            seg(g, 'accent', a, fx, yy + h - .05, z + .12, fx, yy + h - .05, z + .18);
                            if (i === 2) xrect(g, 'accent', a, fx, yy + .06, z - .14, yy + .12, z - .02);
                            return yy + h;
                        }, y);
                        const top = y + .78;
                        cbox(g, a, x, top, z, .36, .03, .4);
                        [-.12, 0, .12].forEach((dz) => lathe(g, a, x, top + .03, z + dz, [[0, 0], [.045, 0], [.045, .14], [.02, .17], [.02, .19]], { sides: 8, band: [.046, .06] }));
                    },
                    // UV-Vis spectrophotometer: body, raised sample lid, display.
                    spectro(g, a, x, y, z, side) {
                        cbox(g, a, x, y, z, .42, .16, .5);
                        cbox(g, a, x + side * .04, y + .16, z + .08, .22, .06, .2);
                        xrect(g, 'accent', a, x - side * .211, y + .05, z - .2, y + .12, z - .04);
                        seg(g, 'main', a, x - side * .211, y + .03, z + .05, x - side * .211, y + .03, z + .2);
                    },
                    // Benchtop centrifuge: drum, lid, control strip.
                    centrifuge(g, a, x, y, z, side) {
                        lathe(g, a, x, y, z, [[0, 0], [.18, 0], [.18, .22], [.16, .25], [0, .25]], { sides: 14, band: [.181, .2] });
                        cbox(g, a, x - side * .16, y, z, .08, .08, .2);
                        xrect(g, 'accent', a, x - side * .201, y + .03, z - .06, y + .06, z + .06);
                    },
                };
                const benchKinds = ['hplc', 'balance', 'spectro', 'colony', 'centrifuge', 'ph'];
                // Tag labels and the height of each instrument's top (where its status tag is anchored).
                const tagInfo = { hplc: ['HPLC', .97], balance: ['Balance', .3], ph: ['pH meter', .4], colony: ['Colony counter', .34], spectro: ['UV-Vis', .24], centrifuge: ['Centrifuge', .27] };
                const shelfKinds = ['balance', 'ph', 'colony'];

                // Burette on a retort stand, with a titration flask under the tip.
                const burette = (g, a, x, y, z, side) => {
                    box(g, a, x - .12, y, z - .1, x + .12, y + .02, z + .1);
                    const rx = x + side * .08;
                    lathe(g, a, rx, y + .02, z, [[.008, 0], [.008, 1.0]], { sides: 6, solid: false });
                    box(g, a, rx - side * .01, y + .78, z - .012, x - side * .005, y + .8, z + .012);
                    lathe(g, a, x, y + .32, z, [[.004, 0], [.006, .03], [.012, .06], [.012, .7], [.016, .72]], { sides: 8, band: [.014, .55] });
                    box(g, a, x - .025, y + .375, z - .004, x + .025, y + .385, z + .004, { tone: 'accent', solid: false });
                    glassware.flask(g, a, x, y + .02, z);
                };

                /* ---------------------------------------------------------------- scene */
                function buildScene() {
                    const aisle = makeGeo(), end = makeGeo(), flow = makeGeo();
                    const tags = [];
                    const place = (kind, a, x, y, z, side) => {
                        instruments[kind](aisle, a, x, y, z, side, r);
                        const n = tags.filter((tg) => tg.kind === kind).length + 1;
                        tags.push({ kind, a, x, y: y + tagInfo[kind][1] + .08, z, label: `${tagInfo[kind][0]} ${String(n).padStart(2, '0')}`, status: tags.length % 3 === 1 ? 'Connected' : 'Online' });
                    };
                    let seed = 20260618;
                    const r = () => { seed = (seed * 1664525 + 1013904223) >>> 0; return seed / 4294967296; };
                    const glassKinds = ['bottle', 'bottle', 'jar', 'flask', 'beaker', 'volumetric'];
                    const SIDE_X = 2.25;

                    for (let bay = 0; bay < DEPTH / BAY; bay++) {
                        const a = bay * BAY;
                        // Floor tiles, ceiling light, and acid data dashes that flow toward the workstation.
                        for (let x = -SIDE_X; x <= SIDE_X + .001; x += .75) seg(aisle, 'dim', a, x, 0, 0, x, 0, BAY);
                        for (let z = 0; z < BAY; z += .75) seg(aisle, 'dim', a, -SIDE_X, 0, z, SIDE_X, 0, z);
                        box(aisle, a, -.35, 3.05, 1.6, .35, 3.1, 4.4, { tone: 'dim', solid: false });

                        [-1, 1].forEach((side, sIdx) => {
                            const xi = side * SIDE_X, xo = side * 3.3, xw = side * 3.45;
                            const lo = Math.min(xi, xo), hi = Math.max(xi, xo);
                            // Bench: cabinet body, worktop, cabinet doors.
                            box(aisle, a, lo, 0, .15, hi, .86, BAY - .15);
                            box(aisle, a, lo - (side < 0 ? 0 : .03), .86, .1, hi + (side < 0 ? .03 : 0), .92, BAY - .1);
                            for (let z = .15; z < BAY - .2; z += 1.425) seg(aisle, 'main', a, xi, .1, z, xi, .78, z);

                            // Wall shelving: uprights and three shelves, sparsely stocked.
                            const shelfIn = xw - side * .55;
                            for (const z of [.1, BAY / 2, BAY - .1]) seg(aisle, 'main', a, shelfIn, .92, z, shelfIn, 2.95, z);
                            [1.5, 2.05, 2.6].forEach((sy) => {
                                box(aisle, a, Math.min(shelfIn, xw), sy - .025, .1, Math.max(shelfIn, xw), sy, BAY - .1);
                                for (let z = .45; z < BAY - .4;) {
                                    const roll = r();
                                    if (roll < .16 && sy < 2.5) {
                                        // A small instrument on the shelf.
                                        place(shelfKinds[Math.floor(r() * shelfKinds.length)], a, shelfIn + side * .26, sy, z + .15, side);
                                        z += .75;
                                    } else {
                                        if (roll > .38) glassware[glassKinds[Math.floor(r() * glassKinds.length)]](aisle, a, shelfIn + side * (.18 + r() * .1), sy, z, r);
                                        z += .55 + r() * .4;
                                    }
                                }
                            });

                            // Bench top: two instruments per bay, plus a burette stand every other bay.
                            const k1 = benchKinds[(bay * 2 + sIdx) % benchKinds.length];
                            const k2 = benchKinds[(bay * 2 + sIdx + 3) % benchKinds.length];
                            place(k1, a, xi + side * .45, .92, 1.15, side);
                            place(k2, a, xi + side * .45, .92, 4.85, side);
                            if ((bay + sIdx) % 2 === 0) burette(aisle, a, xi + side * .45, .92, BAY * .5, side);
                            else glassware.flask(aisle, a, xi + side * .5, .92, BAY * .5);
                        });
                    }

                    // End of the aisle (fixed distance ahead): wall, desk, three monitors with dashboards, server racks.
                    const e = 0;
                    zrect(end, 'dim', e, WALL_Z, -3.45, 0, 3.45, 3.1);
                    quad(end, e, [-6, -1, WALL_Z], [6, -1, WALL_Z], [6, 4, WALL_Z], [-6, 4, WALL_Z]);
                    for (const x of [-1.15, 1.15]) seg(end, 'dim', e, x, 0, WALL_Z, x, 3.1, WALL_Z);
                    // Desk and keyboard.
                    box(end, e, -1.6, 0, END_Z - .45, 1.6, .74, END_Z + .45);
                    box(end, e, -1.7, .74, END_Z - .5, 1.7, .79, END_Z + .5);
                    box(end, e, -.4, .79, END_Z - .35, .4, .81, END_Z - .15, { tone: 'accent', solid: false });
                    // Monitor wall: centre screen, two side screens turned slightly toward the viewer.
                    const screens = [[-1.1, 1.1, END_Z + .3, .95, 2.35], [-2.05, -1.2, END_Z + .1, 1.05, 2.15], [1.2, 2.05, END_Z + .1, 1.05, 2.15]];
                    screens.forEach(([x0, x1, z, y0, y1]) => {
                        box(end, e, x0, y0, z, x1, y1, z + .06);
                        zrect(end, 'main', e, z - .005, x0 + .05, y0 + .05, x1 - .05, y1 - .05);
                        seg(end, 'main', e, (x0 + x1) / 2, .79, z + .05, (x0 + x1) / 2, y0, z + .05);
                    });
                    const sz = END_Z + .295;
                    // Centre screen: KPI tiles, a bar chart, and a line chart.
                    [[-1.0, -.4], [-.3, .3], [.4, 1.0]].forEach(([x0, x1]) => zrect(end, 'accent', e, sz, x0, 2.02, x1, 2.24));
                    for (let i = 0; i < 10; i++) { const x = -.98 + i * .1, h = .15 + ((i * 37) % 11) / 22; seg(end, 'accent', e, x, 1.08, sz, x, 1.08 + h, sz); }
                    const pts = [[.0, 1.3], [.15, 1.48], [.3, 1.4], [.45, 1.66], [.6, 1.58], [.78, 1.82], [1.0, 1.74]];
                    pts.slice(1).forEach(([x, y], i) => seg(end, 'accent', e, pts[i][0], pts[i][1], sz, x, y, sz));
                    seg(end, 'main', e, -1.0, 1.08, sz, 1.0, 1.08, sz);
                    // Side screens: lists of rows (instrument status, sample queue).
                    [[-1.95, -1.3], [1.3, 1.95]].forEach(([x0, x1]) => {
                        for (let i = 0; i < 8; i++) {
                            const y = 2.0 - i * .12;
                            seg(end, i === 0 ? 'accent' : 'main', e, x0, y, END_Z + .095, x1 - (i % 3) * .12, y, END_Z + .095);
                            seg(end, 'accent', e, x1 - .03, y, END_Z + .095, x1, y, END_Z + .095);
                        }
                    });
                    // Server racks either side of the desk, with LED rows.
                    // Racks stand against the end wall, inside the aisle (benches occupy |x| > 2.25).
                    const rackZ = WALL_Z - .9;
                    for (const sx of [-1.98, 1.98]) {
                        cbox(end, e, sx, 0, rackZ + .4, .5, 2.4, .8);
                        for (let i = 0; i < 10; i++) {
                            const y = .2 + i * .22;
                            seg(end, 'main', e, sx - .22, y, rackZ - .005, sx + .22, y, rackZ - .005);
                            seg(end, 'accent', e, sx + .1, y + .08, rackZ - .006, sx + .18, y + .08, rackZ - .006);
                        }
                    }
                    const pack = (g) => ({ dim: new Float32Array(g.dim), main: new Float32Array(g.main), accent: new Float32Array(g.accent), fill: new Float32Array(g.fill) });
                    // Data dashes on the floor, anchored every 0.5 units; the shader moves them toward the desk.
                    for (let k = 0; k < (END_Z - 2) / .5; k++) for (const dx of [-.12, .12]) seg(flow, 'accent', k * .5, dx, .005, 0, dx, .005, .22);
                    return { aisle: pack(aisle), end: pack(end), flow: pack(flow), tags };
                }

                /* ---------------------------------------------------------------- mount */
                function mount(root) {
                    const canvas = root.querySelector('canvas');
                    const sign = root.querySelector('[data-lab-sign]');
                    const copy = root.querySelector('.lab-terrain__copy');
                    let copyRight = 0; // tags stay to the right of the heading and paragraph
                    // A small pool of status tags, reused as instruments pass by.
                    const pops = Array.from({ length: 2 }, () => {
                        const el = document.createElement('div');
                        el.className = 'lab-pop data-font';
                        el.setAttribute('aria-hidden', 'true');
                        el.innerHTML = '<i></i><b></b><em></em>';
                        root.appendChild(el);
                        return el;
                    });
                    const num = (key, fallback) => { const v = parseFloat(root.dataset[key]); return Number.isFinite(v) ? v : fallback; };
                    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    const opts = {
                        speed: reduced ? 0 : Math.max(0, num('speed', 55)),
                        eye: Math.max(0.3, num('camera', 100) / 100) * EYE_HEIGHT,
                        hover: reduced ? 0 : Math.max(0, num('hover', 150)) / 100,
                    };
                    const bg = parseColor(root.dataset.background || '#020631', [.01, .02, .19, 1]);
                    const line = parseColor(root.dataset.line || '#0F7FC4', [.06, .5, .77, 1]);
                    const acc = parseColor(root.dataset.accent || '#DEF434', [.87, .96, .2, 1]);

                    // Transparent canvas: the CSS glow behind it shows through empty space.
                    const gl = canvas.getContext('webgl', { antialias: true, alpha: true, premultipliedAlpha: true, depth: true });
                    const prog = gl && program(gl);
                    if (!gl || !prog) { root.classList.add('is-fallback'); return; }
                    const u = {};
                    ['uCamZ', 'uFixed', 'uFlow', 'uCam', 'uR0', 'uR1', 'uR2', 'uProj', 'uNudge', 'uColor', 'uSolid', 'uFogFar'].forEach((n) => { u[n] = gl.getUniformLocation(prog, n); });

                    const scene = buildScene();
                    const upload = (data) => { const b = gl.createBuffer(); gl.bindBuffer(gl.ARRAY_BUFFER, b); gl.bufferData(gl.ARRAY_BUFFER, data, gl.STATIC_DRAW); return { b, n: data.length / 4 }; };
                    const groups = [
                        { fixed: 0, fog: AISLE_FOG, bufs: Object.fromEntries(Object.entries(scene.aisle).map(([k, v]) => [k, upload(v)])) },
                        { fixed: 1, fog: END_FOG, bufs: Object.fromEntries(Object.entries(scene.end).map(([k, v]) => [k, upload(v)])) },
                        { fixed: 2, fog: END_Z, bufs: Object.fromEntries(Object.entries(scene.flow).map(([k, v]) => [k, upload(v)])) },
                    ];

                    gl.useProgram(prog);
                    gl.enableVertexAttribArray(0);
                    gl.depthFunc(gl.LEQUAL);
                    gl.blendFuncSeparate(gl.SRC_ALPHA, gl.ONE_MINUS_SRC_ALPHA, gl.ONE, gl.ONE_MINUS_SRC_ALPHA);

                    let W = 0, H = 0, dpr = 1, running = false, raf = 0, last = -1, camZ = 0, tIdle = 0, flowZ = 0;
                    const pointer = { nx: 0, ny: 0, active: false, presence: 0 };
                    const cam = { yaw: 0, roll: 0, lift: 0, init: false };

                    const drawBuf = (buf, mode, color, solid) => {
                        if (!buf.n) return;
                        gl.uniform1f(u.uSolid, solid);
                        gl.uniform4f(u.uColor, color[0], color[1], color[2], color[3]);
                        gl.bindBuffer(gl.ARRAY_BUFFER, buf.b);
                        gl.vertexAttribPointer(0, 4, gl.FLOAT, false, 0, 0);
                        gl.drawArrays(mode, 0, buf.n);
                    };
                    const useGroup = (grp) => { gl.uniform1f(u.uFixed, grp.fixed); gl.uniform1f(u.uFogFar, grp.fog); };

                    const draw = (now) => {
                        const dt = last < 0 ? 0 : Math.min(0.05, Math.max(0, (now - last) / 1000));
                        last = now;
                        const rate = opts.speed / 50;
                        camZ = (camZ + dt * rate * FLIGHT_RATE) % DEPTH;
                        tIdle += dt * rate;
                        flowZ = (flowZ + dt * (reduced ? 0 : 2.4)) % (END_Z - 2);
                        pointer.presence += ((pointer.active ? 1 : 0) - pointer.presence) * (1 - Math.exp(-dt * 3));
                        const k = pointer.presence * Math.min(1, opts.hover);
                        const idleYaw = (Math.sin(tIdle * 0.21) * 4 + Math.sin(tIdle * 0.13 + 2) * 2) * DEG;
                        const idleRoll = Math.sin(tIdle * 0.17 + 1) * 0.8 * DEG;
                        const idleLift = Math.sin(tIdle * 0.9) * 0.015; // gentle walking bob
                        const yawT = idleYaw * (1 - k) + pointer.nx * STEER_YAW * opts.hover * k;
                        const liftT = idleLift * (1 - k) + -pointer.ny * STEER_LIFT * opts.hover * k;
                        const rollT = idleRoll * (1 - k) - yawT * 0.25 * k;
                        if (!cam.init) { cam.yaw = yawT; cam.roll = rollT; cam.lift = liftT; cam.init = true; }
                        const ce = 1 - Math.exp(-dt * 2.5);
                        cam.yaw += (yawT - cam.yaw) * ce;
                        cam.roll += (rollT - cam.roll) * ce;
                        cam.lift += (liftT - cam.lift) * ce;
                        const camY = Math.max(0.6, opts.eye * (1 + cam.lift));
                        const pitch = BASE_PITCH + pointer.ny * 4 * DEG * k; // pointer near the top looks up

                        // R = Rz(roll) · Rx(pitch) · Ry(yaw), as rows
                        const cy = Math.cos(cam.yaw), sy = Math.sin(cam.yaw);
                        const cp = Math.cos(pitch), sp = Math.sin(pitch);
                        const cr = Math.cos(cam.roll), sr = Math.sin(cam.roll);
                        const a0 = [cy, 0, -sy], a1 = [sp * sy, cp, sp * cy], a2 = [cp * sy, -sp, cp * cy];
                        const r0 = [cr * a0[0] - sr * a1[0], cr * a0[1] - sr * a1[1], cr * a0[2] - sr * a1[2]];
                        const r1 = [sr * a0[0] + cr * a1[0], sr * a0[1] + cr * a1[1], sr * a0[2] + cr * a1[2]];
                        const r2 = a2;
                        const fy = 1 / Math.tan(FOV / 2), fx = fy / (W / Math.max(1, H));
                        const near = 0.05, far = 100;
                        const A = (far + near) / (far - near), B = (-2 * far * near) / (far - near);
                        const bw = canvas.width, bh = canvas.height;

                        gl.viewport(0, 0, bw, bh);
                        gl.clearColor(0, 0, 0, 0);
                        gl.depthMask(true);
                        gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
                        gl.uniform1f(u.uCamZ, camZ);
                        gl.uniform1f(u.uFlow, flowZ);
                        gl.uniform2f(u.uCam, 0, camY);
                        gl.uniform3f(u.uR0, r0[0], r0[1], r0[2]);
                        gl.uniform3f(u.uR1, r1[0], r1[1], r1[2]);
                        gl.uniform3f(u.uR2, r2[0], r2[1], r2[2]);
                        gl.uniform4f(u.uProj, fx, fy, A, B);
                        gl.uniform2f(u.uNudge, 0, 0);
                        gl.enable(gl.DEPTH_TEST);
                        gl.enable(gl.BLEND);

                        // Hidden-line fill in the background colour, pushed back so its own edges still pass.
                        gl.enable(gl.POLYGON_OFFSET_FILL);
                        gl.polygonOffset(1, 1);
                        groups.forEach((grp) => { useGroup(grp); drawBuf(grp.bufs.fill, gl.TRIANGLES, [bg[0], bg[1], bg[2], 1], 1); });
                        gl.disable(gl.POLYGON_OFFSET_FILL);

                        // Lines: floor/ceiling dim, furniture and glass in ocean, liquids, displays and data in acid.
                        gl.depthMask(false);
                        const passes = dpr > 1.25 ? [[0, 0], [2 / bw, 2 / bh]] : [[0, 0]];
                        passes.forEach(([nx, ny]) => {
                            gl.uniform2f(u.uNudge, nx, ny);
                            groups.forEach((grp) => {
                                useGroup(grp);
                                drawBuf(grp.bufs.dim, gl.LINES, [line[0], line[1], line[2], .35], 0);
                                drawBuf(grp.bufs.main, gl.LINES, [line[0], line[1], line[2], 1], 0);
                                drawBuf(grp.bufs.accent, gl.LINES, [acc[0], acc[1], acc[2], 1], 0);
                            });
                        });
                        gl.depthMask(true);

                        // Camera-relative point -> stage pixels (null when behind the camera).
                        const project = (x, y, z) => {
                            const q = [x, y - camY, z];
                            const vz = r2[0] * q[0] + r2[1] * q[1] + r2[2] * q[2];
                            if (vz < 0.3) return null;
                            const vx = r0[0] * q[0] + r0[1] * q[1] + r0[2] * q[2];
                            const vy = r1[0] * q[0] + r1[1] * q[1] + r1[2] * q[2];
                            return [(vx * fx / vz * 0.5 + 0.5) * W, (1 - (vy * fy / vz * 0.5 + 0.5)) * H];
                        };

                        // Place the HTML CataLIMS sign above the centre monitor.
                        if (sign) {
                            const s = project(0, 2.55, END_Z + .3);
                            if (s) sign.style.transform = `translate(${s[0].toFixed(1)}px, ${s[1].toFixed(1)}px) translate(-50%, -100%) scale(.78)`;
                            sign.classList.toggle('is-on', !!s);
                        }

                        // Status tags for the instruments the camera is passing (nearest few, clear of the copy).
                        if (pops.length) {
                            const shown = [];
                            for (const tg of scene.tags) {
                                const zr = ((tg.a - camZ + BACK) % DEPTH + DEPTH) % DEPTH - BACK + tg.z;
                                if (zr < 2.6 || zr > 8) continue;
                                const s = project(tg.x, tg.y, zr);
                                if (!s || s[0] < copyRight + 12 || s[0] > W - 90 || s[1] < 70 || s[1] > H - 40) continue;
                                // Fade in from far away, fade out just before the tag leaves the view.
                                const fade = Math.min(1, (8 - zr) / 2, (zr - 2.6) / 1);
                                shown.push({ tg, s, fade, zr });
                            }
                            shown.sort((p, q) => p.zr - q.zr);
                            pops.forEach((el, i) => {
                                const item = shown[i];
                                if (!item) { el.style.opacity = '0'; return; }
                                if (el.dataset.key !== item.tg.label) {
                                    el.dataset.key = item.tg.label;
                                    el.querySelector('b').textContent = item.tg.label;
                                    el.querySelector('em').textContent = item.tg.status;
                                    el.classList.toggle('is-connected', item.tg.status === 'Connected');
                                }
                                el.style.opacity = item.fade.toFixed(2);
                                el.style.transform = `translate(${item.s[0].toFixed(1)}px, ${item.s[1].toFixed(1)}px) translate(-50%, -100%)`;
                            });
                        }
                    };

                    const loop = (now) => { draw(now); raf = running ? requestAnimationFrame(loop) : 0; };
                    const requestDraw = () => requestAnimationFrame(draw);
                    const start = () => { if (running || reduced) return; running = true; last = -1; raf = requestAnimationFrame(loop); };
                    const stop = () => { running = false; cancelAnimationFrame(raf); };
                    const resize = () => {
                        dpr = Math.min(DPR_CAP, window.devicePixelRatio || 1);
                        W = root.offsetWidth || 1200;
                        H = root.offsetHeight || 680;
                        const bw = Math.max(1, Math.round(W * dpr)), bh = Math.max(1, Math.round(H * dpr));
                        if (canvas.width !== bw || canvas.height !== bh) { canvas.width = bw; canvas.height = bh; }
                        // On narrow screens the copy spans the width, so tags may use the whole stage.
                        copyRight = copy && W >= 768 ? copy.getBoundingClientRect().right - root.getBoundingClientRect().left : 0;
                        if (!running) requestDraw();
                    };

                    new ResizeObserver(resize).observe(root);
                    resize();
                    // Animate only while the section is on screen.
                    new IntersectionObserver(([entry]) => { entry.isIntersecting ? start() : stop(); }, { threshold: 0.05 }).observe(root);

                    root.addEventListener('pointermove', (ev) => {
                        const rect = root.getBoundingClientRect();
                        pointer.nx = Math.max(-1, Math.min(1, ((ev.clientX - rect.left) / rect.width) * 2 - 1));
                        pointer.ny = Math.max(-1, Math.min(1, ((ev.clientY - rect.top) / rect.height) * 2 - 1));
                        pointer.active = true;
                    });
                    root.addEventListener('pointerleave', () => { pointer.active = false; });
                }

                // Building the scene takes a moment, so wait until the section is close to the viewport.
                const boot = () => document.querySelectorAll('[data-lab-scene]').forEach((el) => {
                    const io = new IntersectionObserver(([entry]) => {
                        if (!entry.isIntersecting) return;
                        io.disconnect();
                        mount(el);
                    }, { rootMargin: '600px 0px' });
                    io.observe(el);
                });
                document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', boot) : boot();
            })();
        </script>

    </main>

    {{-- Footer in acid so it separates clearly from the dark closing CTA above it --}}
    <footer class="site-footer brand-font">
        <div class="site-footer__inner">
            <div class="site-footer__grid">
                <div>
                    <x-catalims-wordmark on-acid />
                    <p class="site-footer__tagline">A connected operating record for quality-control and R&amp;D laboratories.</p>
                </div>
                <div>
                    <p class="site-footer__heading data-font">Explore</p>
                    <nav class="site-footer__links" aria-label="Footer: explore">
                        <a href="#sample-flow">Sample flow</a>
                        <a href="#data-engine">Data engine</a>
                        <a href="#capabilities">Capabilities</a>
                        <a href="#industries">Industries</a>
                    </nav>
                </div>
                <div>
                    <p class="site-footer__heading data-font">Access</p>
                    <nav class="site-footer__links" aria-label="Footer: access">
                        <a href="#">Sign in</a>
                        <a href="#contact">Request demo</a>
                        <span>Jakarta, Indonesia</span>
                    </nav>
                </div>
            </div>
            <div class="site-footer__bottom">
                <p>&copy; {{ date('Y') }} CataLIMS by Catalyx.</p>
            </div>
        </div>
    </footer>
</body>
</html>
