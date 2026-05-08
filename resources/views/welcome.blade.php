<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Conversor de Unidades | BitMed</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --cream:  #FEF9F0;
            --white:  #FFFFFF;
            --ink:    #1C1209;
            --ink-2:  #44372A;
            --muted:  #78716C;
            --border: #F0E3CB;
            --shadow: rgba(146, 64, 14, 0.10);
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', -apple-system, sans-serif;
            background: var(--cream);
            color: var(--ink);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Dot-grid background */
        body::before {
            content: '';
            position: fixed; inset: 0;
            background-image: radial-gradient(circle, rgba(146,64,14,.09) 1px, transparent 1px);
            background-size: 26px 26px;
            pointer-events: none;
            z-index: 0;
        }

        /* Warm ambient glows */
        body::after {
            content: '';
            position: fixed; inset: 0;
            background:
                radial-gradient(ellipse 900px 700px at -5% -5%,  rgba(251,191,36,.08) 0%, transparent 60%),
                radial-gradient(ellipse 700px 500px at 105% 105%, rgba(234,88,12,.07)  0%, transparent 60%);
            pointer-events: none;
            z-index: 0;
        }

        .wrap {
            position: relative;
            z-index: 1;
            max-width: 1320px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        /* ══════════════════════════
           HEADER
        ══════════════════════════ */
        .site-header {
            padding: 3.75rem 0 2.5rem;
            text-align: center;
        }

        .header-badge {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            background: linear-gradient(135deg, #FEF3C7, #FDE68A);
            border: 1px solid rgba(245,158,11,.45);
            border-radius: 100px;
            padding: .35rem 1.1rem;
            font-size: .68rem;
            font-weight: 600;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: #78350F;
            margin-bottom: 1.5rem;
            animation: fadeDown .55s ease both;
        }

        .badge-dot {
            width: 6px; height: 6px;
            background: #F59E0B;
            border-radius: 50%;
            animation: pulse 2.2s infinite;
        }

        @keyframes pulse {
            0%,100% { transform: scale(1); opacity: 1; }
            50%      { transform: scale(1.6); opacity: .5; }
        }

        h1.main-title {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: clamp(2.8rem, 6.5vw, 5.5rem);
            font-weight: 700;
            line-height: 1.05;
            letter-spacing: -.025em;
            margin-bottom: .875rem;
            background: linear-gradient(148deg, #1C1209 0%, #7C2D12 42%, #EA580C 85%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: fadeDown .55s .1s ease both;
        }

        .main-credit {
            font-size: .84rem;
            color: var(--muted);
            font-weight: 400;
            animation: fadeDown .55s .18s ease both;
        }

        .main-credit strong { font-weight: 600; color: #EA580C; }

        /* Stats */
        .stats-bar {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 2rem;
            margin-top: 2rem;
            animation: fadeDown .55s .26s ease both;
        }

        .stat-num {
            font-family: 'Playfair Display', serif;
            font-size: 1.65rem;
            font-weight: 700;
            color: #D97706;
            line-height: 1;
            text-align: center;
        }

        .stat-lbl {
            font-size: .68rem;
            color: var(--muted);
            font-weight: 500;
            letter-spacing: .05em;
            text-transform: uppercase;
            margin-top: .2rem;
            text-align: center;
        }

        .stat-sep {
            width: 1px;
            height: 34px;
            background: var(--border);
        }

        /* Ornament divider */
        .ornament {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            margin-top: 2rem;
            animation: fadeDown .55s .32s ease both;
        }

        .orn-line { height: 1px; width: 70px; }
        .orn-line-l { background: linear-gradient(90deg, transparent, #F59E0B); }
        .orn-line-r { background: linear-gradient(90deg, #EA580C, transparent); }

        .orn-diamond {
            width: 8px; height: 8px;
            background: linear-gradient(135deg, #F59E0B, #EA580C);
            transform: rotate(45deg);
        }

        /* ══════════════════════════
           CARDS GRID
        ══════════════════════════ */
        .cards-wrap { padding: 2.5rem 0 5rem; }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
            gap: 1.25rem;
        }

        /* ══════════════════════════
           CARD
        ══════════════════════════ */
        .conv-card {
            background: var(--white);
            border-radius: 20px;
            padding: 1.625rem 1.625rem 1.375rem;
            border: 1px solid rgba(240,227,203,.85);
            box-shadow: 0 2px 8px var(--shadow), 0 1px 2px rgba(0,0,0,.03);
            position: relative;
            overflow: hidden;
            transition: transform .22s ease, box-shadow .22s ease;
            animation: cardIn .5s ease both;
        }

        .conv-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 40px rgba(146,64,14,.14), 0 2px 4px rgba(0,0,0,.04);
        }

        /* Left accent stripe */
        .conv-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 4px; height: 100%;
            background: var(--ca);
            border-radius: 2px 0 0 2px;
        }

        /* Decorative circle */
        .conv-card::after {
            content: '';
            position: absolute;
            top: -40px; right: -40px;
            width: 120px; height: 120px;
            background: var(--ca);
            opacity: .04;
            border-radius: 50%;
            pointer-events: none;
        }

        .c-head {
            display: flex;
            align-items: center;
            gap: .875rem;
            margin-bottom: 1.375rem;
            padding-left: .375rem;
        }

        .c-icon {
            width: 46px; height: 46px;
            border-radius: 13px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.45rem;
            background: var(--ca-bg);
            flex-shrink: 0;
        }

        .c-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.08rem;
            font-weight: 600;
            color: var(--ink);
            line-height: 1.2;
        }

        .c-desc {
            font-size: .7rem;
            color: var(--muted);
            margin-top: .15rem;
        }

        .c-body { padding-left: .375rem; }

        .c-row {
            display: flex;
            gap: .625rem;
            align-items: stretch;
        }

        .f-num  { flex: 1.5; }
        .f-unit { flex: 1; }

        /* Number input */
        .c-input {
            width: 100%;
            padding: .75rem .875rem;
            border: 1.5px solid var(--border);
            border-radius: 11px;
            font-family: 'DM Sans', sans-serif;
            font-size: 1.05rem;
            font-weight: 500;
            color: var(--ink);
            background: #FAFAF8;
            outline: none;
            transition: border-color .18s, box-shadow .18s, background .18s;
            -moz-appearance: textfield;
        }

        .c-input::-webkit-inner-spin-button,
        .c-input::-webkit-outer-spin-button { -webkit-appearance: none; }

        .c-input:focus {
            border-color: var(--ca);
            box-shadow: 0 0 0 3px var(--ca-ring);
            background: #FFF;
        }

        /* Select */
        .c-sel {
            width: 100%;
            height: 100%;
            padding: .75rem 2rem .75rem .75rem;
            border: 1.5px solid var(--border);
            border-radius: 11px;
            font-family: 'DM Sans', sans-serif;
            font-size: .78rem;
            font-weight: 500;
            color: var(--ink-2);
            background-color: #FAFAF8;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='13' height='13' viewBox='0 0 24 24' fill='none' stroke='%2378716C' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right .625rem center;
            -webkit-appearance: none;
            appearance: none;
            cursor: pointer;
            outline: none;
            transition: border-color .18s;
        }

        .c-sel:focus { border-color: var(--ca); }

        /* Divider / swap row */
        .c-div {
            display: flex;
            align-items: center;
            gap: .75rem;
            margin: .625rem 0;
        }

        .div-ln { flex: 1; height: 1px; background: var(--border); }

        .swap-btn {
            width: 34px; height: 34px;
            border-radius: 50%;
            border: 1.5px solid var(--border);
            background: var(--white);
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            color: var(--muted);
            font-size: 1rem;
            transition: all .2s ease;
            flex-shrink: 0;
            line-height: 1;
        }

        .swap-btn:hover {
            background: var(--ca);
            border-color: var(--ca);
            color: #FFF;
            transform: rotate(180deg);
        }

        /* Result box */
        .result-box {
            flex: 1.5;
            background: var(--ca-bg);
            border: 1.5px solid var(--ca-bdr);
            border-radius: 11px;
            padding: .75rem .875rem;
            display: flex;
            align-items: baseline;
            gap: .45rem;
            flex-wrap: wrap;
            min-height: 48px;
        }

        .res-val {
            font-family: 'Playfair Display', serif;
            font-size: 1.65rem;
            font-weight: 700;
            color: var(--ca);
            line-height: 1;
            transition: opacity .12s;
        }

        .res-sym {
            font-size: .78rem;
            color: var(--muted);
            font-weight: 500;
            align-self: flex-end;
            padding-bottom: .1rem;
        }

        /* Quick-hint pills */
        .c-hints {
            display: flex;
            flex-wrap: wrap;
            gap: .375rem;
            margin-top: 1rem;
        }

        .hint {
            font-size: .65rem;
            padding: .25rem .7rem;
            background: var(--ca-bg);
            border: 1px solid var(--ca-bdr);
            border-radius: 100px;
            color: var(--muted);
            cursor: pointer;
            transition: all .15s ease;
            font-weight: 500;
            white-space: nowrap;
        }

        .hint:hover {
            background: var(--ca);
            color: #FFF;
            border-color: var(--ca);
        }

        /* ══════════════════════════
           FOOTER
        ══════════════════════════ */
        .site-footer {
            text-align: center;
            padding: 2rem 1.5rem 3rem;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: .78rem;
            position: relative;
            z-index: 1;
        }

        .site-footer strong { color: #EA580C; font-weight: 600; }
        .site-footer p + p  { margin-top: .35rem; }

        /* ══════════════════════════
           ANIMATIONS
        ══════════════════════════ */
        @keyframes fadeDown {
            from { opacity: 0; transform: translateY(-14px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes cardIn {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ══════════════════════════
           RESPONSIVE
        ══════════════════════════ */
        @media (max-width: 600px) {
            .cards-grid  { grid-template-columns: 1fr; }
            .stats-bar   { gap: 1.25rem; }
            .site-header { padding: 2.5rem 0 1.75rem; }
        }
    </style>
</head>
<body>

<div class="wrap">

    <!-- HEADER -->
    <header class="site-header">
        <div class="header-badge">
            <span class="badge-dot"></span>
            Herramienta de Conversión
        </div>

        <h1 class="main-title">Conversor de Unidades</h1>

        <p class="main-credit">
            Creado por <strong>BitMes Estudio</strong> para <strong>BitMed Plataforma</strong>
        </p>

        <div class="stats-bar">
            <div>
                <div class="stat-num">10</div>
                <div class="stat-lbl">Categorías</div>
            </div>
            <div class="stat-sep"></div>
            <div>
                <div class="stat-num">80+</div>
                <div class="stat-lbl">Unidades</div>
            </div>
            <div class="stat-sep"></div>
            <div>
                <div class="stat-num">∞</div>
                <div class="stat-lbl">Conversiones</div>
            </div>
        </div>

        <div class="ornament">
            <div class="orn-line orn-line-l"></div>
            <div class="orn-diamond"></div>
            <div class="orn-line orn-line-r"></div>
        </div>
    </header>

    <!-- CARDS -->
    <section class="cards-wrap">
        <div class="cards-grid" id="grid"></div>
    </section>

</div>

<!-- FOOTER -->
<footer class="site-footer">
    <p>Creado por <strong>BitMes Estudio</strong> para <strong>BitMed Plataforma</strong></p>
    <p>© {{ date('Y') }} · Todos los derechos reservados</p>
</footer>

<script>
/* ═══════════════════════════════════════
   UNIT DEFINITIONS
═══════════════════════════════════════ */
const CATS = [
    {
        id: 'length', name: 'Longitud', icon: '📐',
        desc: 'Distancia y medidas espaciales',
        ca: '#D97706', bg: '#FFFBEB', bdr: '#FDE68A', ring: 'rgba(217,119,6,.15)',
        def: { from: 'm', to: 'km' },
        units: {
            mm:  { l: 'Milímetro',   s: 'mm',  f: 0.001    },
            cm:  { l: 'Centímetro',  s: 'cm',  f: 0.01     },
            m:   { l: 'Metro',       s: 'm',   f: 1        },
            km:  { l: 'Kilómetro',   s: 'km',  f: 1000     },
            in:  { l: 'Pulgada',     s: 'in',  f: 0.0254   },
            ft:  { l: 'Pie',         s: 'ft',  f: 0.3048   },
            yd:  { l: 'Yarda',       s: 'yd',  f: 0.9144   },
            mi:  { l: 'Milla',       s: 'mi',  f: 1609.344 },
            nmi: { l: 'M. Náutica',  s: 'nmi', f: 1852     },
        },
        hints: [
            { l: '1 m → ft',   from: 'm',  to: 'ft', v: 1   },
            { l: '1 km → mi',  from: 'km', to: 'mi', v: 1   },
            { l: '100 cm → m', from: 'cm', to: 'm',  v: 100 },
        ]
    },
    {
        id: 'weight', name: 'Peso / Masa', icon: '⚖️',
        desc: 'Masa y peso de objetos',
        ca: '#EA580C', bg: '#FFF7ED', bdr: '#FED7AA', ring: 'rgba(234,88,12,.15)',
        def: { from: 'kg', to: 'lb' },
        units: {
            mg: { l: 'Miligramo',  s: 'mg', f: 0.000001  },
            g:  { l: 'Gramo',      s: 'g',  f: 0.001     },
            kg: { l: 'Kilogramo',  s: 'kg', f: 1         },
            t:  { l: 'Tonelada',   s: 't',  f: 1000      },
            oz: { l: 'Onza',       s: 'oz', f: 0.0283495 },
            lb: { l: 'Libra',      s: 'lb', f: 0.453592  },
            st: { l: 'Stone',      s: 'st', f: 6.35029   },
        },
        hints: [
            { l: '1 kg → lb',  from: 'kg', to: 'lb', v: 1  },
            { l: '70 kg → lb', from: 'kg', to: 'lb', v: 70 },
            { l: '1 lb → kg',  from: 'lb', to: 'kg', v: 1  },
        ]
    },
    {
        id: 'temperature', name: 'Temperatura', icon: '🌡️',
        desc: 'Escalas de temperatura',
        ca: '#DC2626', bg: '#FEF2F2', bdr: '#FECACA', ring: 'rgba(220,38,38,.15)',
        def: { from: 'C', to: 'F' },
        special: true,
        units: {
            C: { l: 'Celsius',    s: '°C' },
            F: { l: 'Fahrenheit', s: '°F' },
            K: { l: 'Kelvin',     s: 'K'  },
        },
        hints: [
            { l: '0 °C → °F',   from: 'C', to: 'F', v: 0   },
            { l: '37 °C → °F',  from: 'C', to: 'F', v: 37  },
            { l: '100 °C → °F', from: 'C', to: 'F', v: 100 },
        ]
    },
    {
        id: 'volume', name: 'Volumen', icon: '🧪',
        desc: 'Capacidad y volumen de líquidos',
        ca: '#B45309', bg: '#FEFCE8', bdr: '#FEF08A', ring: 'rgba(180,83,9,.15)',
        def: { from: 'L', to: 'gal' },
        units: {
            mL:   { l: 'Mililitro',    s: 'mL',    f: 0.001      },
            cL:   { l: 'Centilitro',   s: 'cL',    f: 0.01       },
            dL:   { l: 'Decilitro',    s: 'dL',    f: 0.1        },
            L:    { l: 'Litro',        s: 'L',     f: 1          },
            m3:   { l: 'Metro cúbico', s: 'm³',    f: 1000       },
            gal:  { l: 'Galón US',     s: 'gal',   f: 3.78541    },
            qt:   { l: 'Cuarto',       s: 'qt',    f: 0.946353   },
            pt:   { l: 'Pinta',        s: 'pt',    f: 0.473176   },
            cup:  { l: 'Taza',         s: 'cup',   f: 0.236588   },
            floz: { l: 'Fl. Onza',     s: 'fl oz', f: 0.0295735  },
        },
        hints: [
            { l: '1 L → gal',   from: 'L',   to: 'gal', v: 1   },
            { l: '1 gal → L',   from: 'gal', to: 'L',   v: 1   },
            { l: '500 mL → L',  from: 'mL',  to: 'L',   v: 500 },
        ]
    },
    {
        id: 'area', name: 'Área', icon: '⬛',
        desc: 'Superficies y extensiones',
        ca: '#A16207', bg: '#FEFCE8', bdr: '#FEF08A', ring: 'rgba(161,98,7,.15)',
        def: { from: 'm2', to: 'ft2' },
        units: {
            mm2: { l: 'Milímetro²',  s: 'mm²', f: 0.000001  },
            cm2: { l: 'Centímetro²', s: 'cm²', f: 0.0001    },
            m2:  { l: 'Metro²',      s: 'm²',  f: 1         },
            km2: { l: 'Kilómetro²',  s: 'km²', f: 1000000   },
            ha:  { l: 'Hectárea',    s: 'ha',  f: 10000     },
            ac:  { l: 'Acre',        s: 'ac',  f: 4046.86   },
            ft2: { l: 'Pie²',        s: 'ft²', f: 0.092903  },
            yd2: { l: 'Yarda²',      s: 'yd²', f: 0.836127  },
            mi2: { l: 'Milla²',      s: 'mi²', f: 2589988   },
        },
        hints: [
            { l: '1 m² → ft²', from: 'm2',  to: 'ft2', v: 1 },
            { l: '1 ha → ac',  from: 'ha',  to: 'ac',  v: 1 },
            { l: '1 km² → ha', from: 'km2', to: 'ha',  v: 1 },
        ]
    },
    {
        id: 'speed', name: 'Velocidad', icon: '🚀',
        desc: 'Rapidez y ritmo de movimiento',
        ca: '#C2410C', bg: '#FFF7ED', bdr: '#FED7AA', ring: 'rgba(194,65,12,.15)',
        def: { from: 'kmh', to: 'mph' },
        units: {
            ms:   { l: 'Metro/seg',  s: 'm/s',  f: 1        },
            kmh:  { l: 'Kilóm/hora', s: 'km/h', f: 0.277778 },
            mph:  { l: 'Milla/hora', s: 'mph',  f: 0.44704  },
            knot: { l: 'Nudo',       s: 'kn',   f: 0.514444 },
            fts:  { l: 'Pie/seg',    s: 'ft/s', f: 0.3048   },
            mach: { l: 'Mach',       s: 'Ma',   f: 340.29   },
        },
        hints: [
            { l: '100 km/h → mph', from: 'kmh',  to: 'mph', v: 100 },
            { l: '60 mph → km/h',  from: 'mph',  to: 'kmh', v: 60  },
            { l: '1 Mach → km/h',  from: 'mach', to: 'kmh', v: 1   },
        ]
    },
    {
        id: 'time', name: 'Tiempo', icon: '⏱️',
        desc: 'Duraciones e intervalos',
        ca: '#92400E', bg: '#FFFBEB', bdr: '#FDE68A', ring: 'rgba(146,64,14,.15)',
        def: { from: 'h', to: 'min' },
        units: {
            ms:  { l: 'Milisegundo', s: 'ms',  f: 0.001     },
            s:   { l: 'Segundo',     s: 's',   f: 1         },
            min: { l: 'Minuto',      s: 'min', f: 60        },
            h:   { l: 'Hora',        s: 'h',   f: 3600      },
            d:   { l: 'Día',         s: 'd',   f: 86400     },
            wk:  { l: 'Semana',      s: 'sem', f: 604800    },
            mo:  { l: 'Mes',         s: 'mes', f: 2629800   },
            yr:  { l: 'Año',         s: 'año', f: 31557600  },
        },
        hints: [
            { l: '1 h → min',    from: 'h',  to: 'min', v: 1  },
            { l: '24 h → días',  from: 'h',  to: 'd',   v: 24 },
            { l: '1 año → días', from: 'yr', to: 'd',   v: 1  },
        ]
    },
    {
        id: 'energy', name: 'Energía', icon: '⚡',
        desc: 'Calor, trabajo y potencia',
        ca: '#D97706', bg: '#FFFBEB', bdr: '#FDE68A', ring: 'rgba(217,119,6,.15)',
        def: { from: 'kcal', to: 'kJ' },
        units: {
            J:    { l: 'Julio',          s: 'J',    f: 1        },
            kJ:   { l: 'Kilojulio',      s: 'kJ',   f: 1000     },
            cal:  { l: 'Caloría',        s: 'cal',  f: 4.184    },
            kcal: { l: 'Kilocaloría',    s: 'kcal', f: 4184     },
            Wh:   { l: 'Vatio·hora',     s: 'Wh',   f: 3600     },
            kWh:  { l: 'Kilovatio·hora', s: 'kWh',  f: 3600000  },
            BTU:  { l: 'BTU',            s: 'BTU',  f: 1055.06  },
        },
        hints: [
            { l: '1 kcal → kJ',    from: 'kcal', to: 'kJ', v: 1    },
            { l: '2000 kcal → kJ', from: 'kcal', to: 'kJ', v: 2000 },
            { l: '1 kWh → kJ',     from: 'kWh',  to: 'kJ', v: 1    },
        ]
    },
    {
        id: 'pressure', name: 'Presión', icon: '🔩',
        desc: 'Presiones físicas y atmosféricas',
        ca: '#7C2D12', bg: '#FFF7ED', bdr: '#FED7AA', ring: 'rgba(124,45,18,.15)',
        def: { from: 'atm', to: 'psi' },
        units: {
            Pa:   { l: 'Pascal',     s: 'Pa',   f: 1       },
            kPa:  { l: 'Kilopascal', s: 'kPa',  f: 1000    },
            MPa:  { l: 'Megapascal', s: 'MPa',  f: 1000000 },
            bar:  { l: 'Bar',        s: 'bar',  f: 100000  },
            atm:  { l: 'Atmósfera',  s: 'atm',  f: 101325  },
            psi:  { l: 'PSI',        s: 'psi',  f: 6894.76 },
            mmHg: { l: 'mmHg',       s: 'mmHg', f: 133.322 },
            torr: { l: 'Torr',       s: 'torr', f: 133.322 },
        },
        hints: [
            { l: '1 atm → psi', from: 'atm', to: 'psi', v: 1 },
            { l: '1 bar → atm', from: 'bar', to: 'atm', v: 1 },
            { l: '1 atm → kPa', from: 'atm', to: 'kPa', v: 1 },
        ]
    },
    {
        id: 'data', name: 'Datos Digitales', icon: '💾',
        desc: 'Almacenamiento e información',
        ca: '#78350F', bg: '#FFFBEB', bdr: '#FDE68A', ring: 'rgba(120,53,15,.15)',
        def: { from: 'GB', to: 'MB' },
        units: {
            bit: { l: 'Bit',      s: 'bit', f: 0.125              },
            B:   { l: 'Byte',     s: 'B',   f: 1                  },
            KB:  { l: 'Kilobyte', s: 'KB',  f: 1024               },
            MB:  { l: 'Megabyte', s: 'MB',  f: 1048576            },
            GB:  { l: 'Gigabyte', s: 'GB',  f: 1073741824         },
            TB:  { l: 'Terabyte', s: 'TB',  f: 1099511627776      },
            PB:  { l: 'Petabyte', s: 'PB',  f: 1.125899906842e15  },
        },
        hints: [
            { l: '1 GB → MB',   from: 'GB', to: 'MB', v: 1   },
            { l: '1 TB → GB',   from: 'TB', to: 'GB', v: 1   },
            { l: '500 MB → GB', from: 'MB', to: 'GB', v: 500 },
        ]
    },
];

/* ═══════════════════════════════════════
   CONVERSION ENGINE
═══════════════════════════════════════ */
function convertTemp(v, from, to) {
    const c = from === 'C' ? v : from === 'F' ? (v - 32) * 5 / 9 : v - 273.15;
    return to === 'C' ? c : to === 'F' ? c * 9 / 5 + 32 : c + 273.15;
}

function calc(cat, v, from, to) {
    if (cat.special) return convertTemp(v, from, to);
    return (v * cat.units[from].f) / cat.units[to].f;
}

function fmt(n) {
    if (!isFinite(n) || isNaN(n)) return '—';
    const a = Math.abs(n);
    if (a === 0) return '0';
    if (a >= 1e10) return n.toExponential(4);
    if (a >= 1e6)  return n.toLocaleString('es-ES', { maximumFractionDigits: 2 });
    if (a >= 100)  return n.toLocaleString('es-ES', { maximumFractionDigits: 4 });
    if (a >= 1)    return n.toLocaleString('es-ES', { maximumFractionDigits: 6 });
    if (a >= 1e-4) return n.toLocaleString('es-ES', { maximumFractionDigits: 8 });
    return n.toExponential(4);
}

/* ═══════════════════════════════════════
   CARD BUILDER
═══════════════════════════════════════ */
function buildCard(cat, delay) {
    const card = document.createElement('div');
    card.className = 'conv-card';
    card.style.cssText =
        `--ca:${cat.ca};--ca-bg:${cat.bg};--ca-bdr:${cat.bdr};--ca-ring:${cat.ring};animation-delay:${delay}ms`;

    const opts = Object.entries(cat.units)
        .map(([k, u]) => `<option value="${k}">${u.l} (${u.s})</option>`)
        .join('');

    const hintsHTML = cat.hints
        .map(h => `<button class="hint" data-from="${h.from}" data-to="${h.to}" data-v="${h.v}">${h.l}</button>`)
        .join('');

    card.innerHTML = `
        <div class="c-head">
            <div class="c-icon">${cat.icon}</div>
            <div>
                <div class="c-name">${cat.name}</div>
                <div class="c-desc">${cat.desc}</div>
            </div>
        </div>
        <div class="c-body">
            <div class="c-row">
                <div class="f-num">
                    <input class="c-input js-in" type="number" value="1" step="any" placeholder="Valor">
                </div>
                <div class="f-unit">
                    <select class="c-sel js-from">${opts}</select>
                </div>
            </div>
            <div class="c-div">
                <div class="div-ln"></div>
                <button class="swap-btn js-swap" title="Intercambiar">⇅</button>
                <div class="div-ln"></div>
            </div>
            <div class="c-row">
                <div class="result-box">
                    <span class="res-val js-rval">—</span>
                    <span class="res-sym js-rsym"></span>
                </div>
                <div class="f-unit">
                    <select class="c-sel js-to">${opts}</select>
                </div>
            </div>
            <div class="c-hints">${hintsHTML}</div>
        </div>
    `;

    const inp   = card.querySelector('.js-in');
    const frSel = card.querySelector('.js-from');
    const toSel = card.querySelector('.js-to');
    const rVal  = card.querySelector('.js-rval');
    const rSym  = card.querySelector('.js-rsym');

    frSel.value = cat.def.from;
    toSel.value = cat.def.to;

    function run() {
        const v = parseFloat(inp.value);
        if (isNaN(v)) { rVal.textContent = '—'; rSym.textContent = ''; return; }
        rVal.textContent = fmt(calc(cat, v, frSel.value, toSel.value));
        rSym.textContent = cat.units[toSel.value].s;
    }

    inp.addEventListener('input', run);
    frSel.addEventListener('change', run);
    toSel.addEventListener('change', run);

    card.querySelector('.js-swap').addEventListener('click', () => {
        [frSel.value, toSel.value] = [toSel.value, frSel.value];
        run();
    });

    card.querySelectorAll('.hint').forEach(btn => {
        btn.addEventListener('click', () => {
            frSel.value = btn.dataset.from;
            toSel.value = btn.dataset.to;
            inp.value   = btn.dataset.v;
            run();
        });
    });

    run();
    return card;
}

/* ═══════════════════════════════════════
   INIT
═══════════════════════════════════════ */
const grid = document.getElementById('grid');
CATS.forEach((cat, i) => grid.appendChild(buildCard(cat, i * 55)));
</script>

</body>
</html>
