<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HGF Admin | Control Panel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=Jost:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
         :root {
            --ink: #0a0b0d;
            /* Premium deep charcoal black */
            --deep: #050506;
            /* Solid luxury pure black base */
            --surface: rgba(20, 21, 24, 0.96);
            /* Neutral dark card overlay */
            --raised: rgba(242, 179, 7, 0.04);
            --border: rgba(242, 179, 7, 0.15);
            --border-lt: rgba(242, 179, 7, 0.35);
            --gold: #F2B307;
            /* Sol de Minas Warm Gold */
            --gold-lt: #ffd24d;
            --gold-dk: #b88500;
            --t1: #F5F6F8;
            /* Nuvem off-white primary text */
            --t2: #e2e8f0;
            /* Soft gray text */
            --t3: #94a3b8;
            /* Muted slate gray */
            --green: #3ecf8e;
            --red: #f06a6a;
            --amber: #F2B307;
        }
        
        body.light-theme {
            --ink: #e4e7ed;
            --deep: #F5F6F8;
            /* Nuvem light gray base */
            --surface: rgba(255, 255, 255, 0.92);
            --border: rgba(242, 179, 7, 0.15);
            --border-lt: rgba(242, 179, 7, 0.35);
            --t1: #0a0b0d;
            /* Azul Brant deep navy text */
            --t2: #2f4368;
            --t3: #64748b;
            --raised: rgba(242, 179, 7, 0.04);
        }
        
        *,
        *::before,
        *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html {
            font-size: 16px;
            scroll-behavior: smooth;
        }
        
        body {
            background: var(--deep);
            color: var(--t1);
            font-family: 'Jost', sans-serif;
            font-weight: 300;
            min-height: 100vh;
            display: flex;
            overflow-x: hidden;
            transition: background 0.3s, color 0.3s;
        }
        /* ── HIGH-VISIBILITY ANIMATED WATERMARK FOOD BACKGROUND ── */
        
        #food-bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
            opacity: 0.07;
            /* Visually distinct watermark layer behind admin components */
        }
        
        .fb-item {
            position: absolute;
            font-size: 8rem;
            /* Massive high-clarity watermark elements */
            filter: drop-shadow(0 0 25px rgba(242, 179, 7, 0.15));
            /* Glowing Sol de Minas tint */
            opacity: 0;
            animation: floatFood linear infinite;
            user-select: none;
            will-change: transform, opacity;
        }
        
        @keyframes floatFood {
            0% {
                transform: translateY(110vh) rotate(-15deg) scale(0.7);
                opacity: 0;
            }
            10% {
                opacity: 0.95;
            }
            90% {
                opacity: 0.95;
            }
            100% {
                transform: translateY(-20vh) rotate(340deg) scale(1.2);
                opacity: 0;
            }
        }
        
        ::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }
        
        ::-webkit-scrollbar-track {
            background: var(--deep);
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--border-lt);
            border-radius: 99px;
        }
        
        input,
        select,
        textarea {
            font-family: 'Jost', sans-serif;
            background: var(--raised);
            border: 1px solid var(--border);
            color: var(--t1);
            border-radius: 8px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            font-size: 0.875rem;
        }
        
        input:focus,
        select:focus,
        textarea:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(242, 179, 7, 0.09);
        }
        
        input::placeholder,
        textarea::placeholder {
            color: var(--t3);
        }
        
        select option {
            background: var(--deep);
        }
        
        input[type=radio] {
            accent-color: var(--gold);
        }
        
        input[type=date]::-webkit-calendar-picker-indicator {
            filter: invert(0.6);
            cursor: pointer;
        }
        /* Buttons Configuration */
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 0.6rem 1.3rem;
            border-radius: 8px;
            font-family: 'Jost', sans-serif;
            font-size: 0.75rem;
            font-weight: 500;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
            text-decoration: none;
        }
        
        .btn-gold {
            background: var(--gold);
            color: var(--deep);
        }
        
        .btn-gold:hover {
            background: var(--gold-lt);
            box-shadow: 0 0 10px rgba(242, 179, 7, 0.25);
        }
        
        .btn-ghost {
            background: transparent;
            color: var(--t2);
            border: 1px solid var(--border) !important;
        }
        
        .btn-ghost:hover {
            border-color: var(--gold) !important;
            color: var(--gold);
        }
        
        .btn-red {
            background: rgba(240, 106, 106, 0.12);
            color: var(--red);
            border: 1px solid transparent !important;
        }
        
        .btn-red:hover {
            background: rgba(240, 106, 106, 0.22);
        }
        
        .btn-green {
            background: rgba(62, 207, 142, 0.12);
            color: var(--green);
            border: 1px solid transparent !important;
        }
        
        .btn-green:hover {
            background: rgba(62, 207, 142, 0.22);
        }
        
        .btn-icon {
            padding: 0.45rem;
            width: 30px;
            height: 30px;
            justify-content: center;
            border-radius: 7px;
        }
        
        .hidden {
            display: none !important;
        }
        
        .overlay {
            position: fixed;
            inset: 0;
            z-index: 200;
            background: rgba(0, 0, 0, 0.9);
            backdrop-filter: blur(14px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        /* TOAST */
        
        #toast {
            position: fixed;
            bottom: 1.5rem;
            left: 50%;
            transform: translateX(-50%) translateY(20px);
            background: var(--surface);
            border: 1px solid var(--border);
            border-left: 3px solid var(--gold);
            border-radius: 10px;
            padding: 0.75rem 1.25rem;
            font-size: 0.82rem;
            color: var(--t1);
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 600;
            opacity: 0;
            transition: opacity 0.3s, transform 0.3s;
            pointer-events: none;
            min-width: 260px;
        }
        
        #toast.show {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }
        
        #toast i {
            color: var(--gold);
        }
        /* AUTH */
        
        .auth-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 2.5rem;
            width: 100%;
            max-width: 390px;
            box-shadow: 0 32px 80px rgba(0, 0, 0, 0.7);
            position: relative;
            overflow: hidden;
        }
        
        .auth-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
        }
        
        .auth-logo {
            width: 78px;
            height: 78px;
            border-radius: 50%;
            border: 1.5px solid var(--gold);
            object-fit: cover;
            display: block;
            margin: 0 auto 1.1rem;
        }
        
        .auth-card h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8rem;
            font-weight: 500;
            text-align: center;
            margin-bottom: 0.2rem;
        }
        
        .auth-sub {
            text-align: center;
            font-size: 0.63rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--t3);
            margin-bottom: 1.75rem;
        }
        
        .admin-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(242, 179, 7, 0.1);
            border: 1px solid rgba(242, 179, 7, 0.3);
            border-radius: 99px;
            padding: 0.3rem 0.9rem;
            font-size: 0.63rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--gold);
            margin: 0 auto 1.5rem;
            justify-content: center;
            width: fit-content;
            display: flex;
        }
        
        .ff {
            display: flex;
            flex-direction: column;
            gap: 5px;
            margin-bottom: 0.9rem;
        }
        
        .ff label {
            font-size: 0.62rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--t3);
        }
        
        .ff input,
        .ff select,
        .ff textarea {
            padding: 0.72rem 1rem;
            width: 100%;
        }
        
        .ff textarea {
            resize: vertical;
            min-height: 75px;
        }
        /* SIDEBAR DRAWER LAYOUT */
        
        .sidebar {
            width: 250px;
            min-width: 250px;
            background: var(--surface);
            border-right: 1px solid var(--border);
            padding: 1.4rem 0.85rem;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 100;
            overflow-y: auto;
            transition: transform 0.32s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .sidebar-hd {
            text-align: center;
            padding-bottom: 1.1rem;
            border-bottom: 1px solid var(--border);
            margin-bottom: 1.1rem;
        }
        
        .sidebar-hd img {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            border: 1.5px solid var(--gold);
            object-fit: cover;
            margin-bottom: 0.55rem;
            display: block;
            margin: 0 auto 0.55rem;
        }
        
        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        
        .nav-lbl {
            font-size: 0.56rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--t3);
            padding: 0.2rem 0.7rem;
            margin-bottom: 0.3rem;
            margin-top: 0.9rem;
        }
        
        .nav-btn {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0.62rem 0.82rem;
            border-radius: 9px;
            border: none;
            background: transparent;
            color: var(--t2);
            font-family: 'Jost', sans-serif;
            font-size: 0.78rem;
            font-weight: 400;
            cursor: pointer;
            transition: all 0.18s;
            text-align: left;
            margin-bottom: 2px;
            position: relative;
        }
        
        .nav-btn i {
            width: 15px;
            text-align: center;
            font-size: 0.76rem;
        }
        
        .nav-btn:hover {
            background: var(--raised);
            color: var(--t1);
        }
        
        .nav-btn.active {
            background: rgba(242, 179, 7, 0.1);
            color: var(--gold);
            font-weight: 500;
        }
        
        .badge {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 99px;
            font-size: 0.6rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }
        
        .badge.bp {
            background: rgba(242, 179, 7, 0.15);
            color: var(--gold);
        }
        /* HAMBURGER */
        
        #hamburger {
            display: none;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 9px;
            border: 1px solid var(--border);
            background: var(--raised);
            cursor: pointer;
            flex-direction: column;
            gap: 4px;
            padding: 9px;
            transition: border-color 0.2s;
            flex-shrink: 0;
        }
        
        #hamburger:hover {
            border-color: var(--gold);
        }
        
        #hamburger span {
            display: block;
            width: 18px;
            height: 2px;
            background: var(--t1);
            border-radius: 2px;
            transition: all 0.28s cubic-bezier(0.4, 0, 0.2, 1);
            transform-origin: center;
        }
        
        #hamburger.open span:nth-child(1) {
            transform: translateY(6px) rotate(45deg);
        }
        
        #hamburger.open span:nth-child(2) {
            opacity: 0;
            transform: scaleX(0);
        }
        
        #hamburger.open span:nth-child(3) {
            transform: translateY(-6px) rotate(-45deg);
        }
        
        #drawer-bd {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.75);
            backdrop-filter: blur(5px);
            z-index: 49;
        }
        
        #drawer-bd.open {
            display: block;
        }
        /* MAIN FRAME */
        
        .main {
            margin-left: 250px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            position: relative;
            z-index: 5;
        }
        
        .topbar {
            padding: 1rem 1.6rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            background: rgba(5, 5, 6, 0.9);
            position: sticky;
            top: 0;
            z-index: 50;
        }
        
        .tb-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .page-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.7rem;
            font-weight: 400;
            line-height: 1.1;
        }
        
        .page-title span {
            color: var(--gold);
            font-weight: 600;
        }
        
        .page-sub {
            font-size: 0.66rem;
            color: var(--t3);
            letter-spacing: 0.06em;
            margin-top: 2px;
        }
        
        .tb-right {
            text-align: right;
        }
        
        .clock {
            font-family: 'Cormorant Garamond', serif;
            font-size: 0.95rem;
            font-weight: 300;
        }
        
        .sdot {
            display: inline-block;
            width: 6px;
            height: 6px;
            background: var(--green);
            border-radius: 50%;
            margin-right: 4px;
            box-shadow: 0 0 6px var(--green);
        }
        
        .stxt {
            font-size: 0.58rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--t3);
            margin-top: 3px;
        }
        /* WORKSPACE VIEWPORTS */
        
        .pg {
            padding: 1.6rem;
            flex: 1;
        }
        
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
        }
        
        .card-hd {
            padding: 0.95rem 1.3rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .card-ttl {
            font-size: 0.66rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--t2);
            display: flex;
            align-items: center;
            gap: 7px;
        }
        
        .card-ttl i {
            color: var(--gold);
            font-size: 0.72rem;
        }
        /* STATS GRID */
        
        .sgrid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 1.4rem;
        }
        
        .sc {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 1.1rem 1.2rem;
            position: relative;
            overflow: hidden;
        }
        
        .sc::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--gold-dk), var(--gold));
            opacity: 0.5;
        }
        
        .slbl {
            font-size: 0.6rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--t3);
            margin-bottom: 0.35rem;
        }
        
        .sval {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.9rem;
            font-weight: 600;
            line-height: 1;
            color: var(--t1);
        }
        
        .sval.gold {
            color: var(--gold);
        }
        
        .sval.green {
            color: var(--green);
        }
        
        .sval.red {
            color: var(--red);
        }
        
        .sico {
            position: absolute;
            top: 0.9rem;
            right: 1rem;
            font-size: 1rem;
            color: var(--border-lt);
        }
        /* TABLES */
        
        .twrap {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            margin-bottom: 1rem;
            border-radius: 8px;
            border: 1px solid var(--border);
        }
        
        table {
            width: 100%;
            min-width: 600px;
            border-collapse: collapse;
        }
        
        thead th {
            padding: 0.75rem 0.95rem;
            font-size: 0.6rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--t3);
            background: var(--raised);
            font-weight: 500;
            white-space: nowrap;
        }
        
        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background 0.15s;
        }
        
        tbody tr:last-child {
            border-bottom: none;
        }
        
        tbody tr:hover {
            background: rgba(255, 255, 255, 0.025);
        }
        
        tbody td {
            padding: 0.75rem 0.95rem;
            font-size: 0.8rem;
            color: var(--t2);
        }
        
        tbody td strong {
            color: var(--t1);
            font-weight: 500;
        }
        
        tfoot td {
            padding: 0.85rem 0.95rem;
            background: var(--raised);
            font-size: 0.72rem;
            font-weight: 500;
        }
        
        .badge-st {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 99px;
            font-size: 0.6rem;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }
        
        .badge-st.pending {
            background: rgba(242, 179, 7, 0.12);
            color: var(--gold);
        }
        
        .badge-st.approved {
            background: rgba(62, 207, 142, 0.12);
            color: var(--green);
        }
        
        .badge-st.rejected {
            background: rgba(240, 106, 106, 0.12);
            color: var(--red);
        }
        
        .refid {
            color: var(--t3);
            font-size: 0.68rem;
            font-family: monospace;
        }
        
        .ag {
            color: var(--green);
        }
        
        .ar {
            color: var(--red);
        }
        
        .ago {
            color: var(--gold);
        }
        /* CHARTS */
        
        .chart-bar-row {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .chart-bar-label {
            width: 140px;
            font-size: 0.82rem;
            color: var(--t2);
            white-space: nowrap;
            text-overflow: ellipsis;
            overflow: hidden;
        }
        
        .chart-bar-wrapper {
            flex-grow: 1;
            height: 16px;
            background: rgba(0, 0, 0, 0.3);
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid var(--border);
        }
        
        .chart-bar-fill {
            height: 100%;
            background: var(--gold);
            box-shadow: 0 0 10px rgba(242, 179, 7, 0.3);
            transition: width 0.6s ease;
        }
        /* MODALS */
        
        .mcard {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            width: 100%;
            max-width: 500px;
            max-height: 92vh;
            overflow-y: auto;
            box-shadow: 0 40px 100px rgba(0, 0, 0, 0.8);
        }
        
        .mhead {
            padding: 1.1rem 1.4rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            background: var(--surface);
            z-index: 2;
        }
        
        .mhead h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.35rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 9px;
        }
        
        .mhead h3 i {
            color: var(--gold);
            font-size: 0.9rem;
        }
        
        .mbody {
            padding: 1.4rem;
        }
        
        .close-btn {
            background: none;
            border: none;
            color: var(--t2);
            cursor: pointer;
            font-size: 1rem;
            transition: color 0.2s;
        }
        
        .close-btn:hover {
            color: var(--t1);
        }
        
        .mact {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.7rem;
            margin-top: 1.1rem;
        }
        
        .g2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
        }
        /* PNL */
        
        .ptabs {
            display: flex;
            gap: 4px;
            background: var(--raised);
            border-radius: 8px;
            padding: 3px;
        }
        
        .ptab {
            padding: 0.36rem 0.82rem;
            border-radius: 6px;
            border: none;
            background: transparent;
            color: var(--t3);
            font-family: 'Jost', sans-serif;
            font-size: 0.68rem;
            font-weight: 500;
            letter-spacing: 0.08em;
            cursor: pointer;
            transition: all 0.18s;
        }
        
        .ptab.active {
            background: var(--surface);
            color: var(--gold);
            border: 1px solid var(--border);
        }
        
        .pnl-metrics {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 0;
            background: rgba(0, 0, 0, 0.3);
            border-radius: 12px;
            border: 1px solid var(--border);
            overflow: hidden;
            margin-top: 0.85rem;
        }
        
        .pnlm {
            padding: 1.2rem;
            text-align: center;
        }
        
        .pnlm+.pnlm {
            border-left: 1px solid var(--border);
        }
        
        .pnlml {
            font-size: 0.58rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--t3);
            margin-bottom: 0.4rem;
        }
        
        .pnlmv {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.75rem;
            font-weight: 600;
            line-height: 1;
        }
        
        .psel {
            background: rgba(0, 0, 0, 0.2);
            border-radius: 10px;
            padding: 0.85rem 1.1rem;
            margin: 0.7rem 0;
        }
        
        .psel-row {
            display: flex;
            align-items: center;
            gap: 1.2rem;
            flex-wrap: wrap;
        }
        
        .psel-row label {
            font-size: 0.63rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--t3);
            white-space: nowrap;
        }
        
        .psel select,
        .psel input[type=date] {
            padding: 0.48rem 0.8rem;
            max-width: 230px;
        }
        
        .ctabs {
            display: flex;
            gap: 0;
            margin-bottom: 0.7rem;
            border-bottom: 1px solid var(--border);
        }
        
        .ctab {
            background: none;
            border: none;
            cursor: pointer;
            font-family: 'Jost', sans-serif;
            font-size: 0.65rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 0.42rem 0.88rem 0.48rem;
            color: var(--t3);
            transition: color 0.2s;
            border-bottom: 2px solid transparent;
            margin-bottom: -1px;
        }
        
        .ctab.active {
            color: var(--gold);
            border-bottom-color: var(--gold);
        }
        
        .dgrid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.7rem;
        }
        /* QUICK ENTRY */
        
        .qentry {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
            position: sticky;
            top: 80px;
        }
        
        .qeh {
            padding: 0.9rem 1.3rem;
            background: linear-gradient(135deg, rgba(242, 179, 7, 0.08), transparent);
            border-bottom: 1px solid var(--border);
        }
        
        .qeh h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.1rem;
            font-weight: 500;
        }
        
        .qeh h3 span {
            color: var(--gold);
        }
        
        .qeb {
            padding: 1.1rem;
        }
        
        .qform {
            display: flex;
            flex-direction: column;
            gap: 0.85rem;
        }
        
        .calc-bar {
            background: rgba(0, 0, 0, 0.25);
            border-radius: 8px;
            padding: 0.65rem 0.9rem;
            border: 1px solid var(--border);
        }
        
        .calc-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.45rem;
        }
        
        .ctotal {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.35rem;
            font-weight: 600;
            color: var(--gold);
        }
        
        .rg {
            display: flex;
            gap: 1rem;
        }
        
        .rl {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.78rem;
            cursor: pointer;
            color: var(--t2);
        }
        
        .two-col {
            display: grid;
            grid-template-columns: 305px 1fr;
            gap: 1.4rem;
        }
        /* PRODUCT GRID ADMIN */
        
        .apgrid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(195px, 1fr));
            gap: 1rem;
        }
        
        .apc {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            transition: border-color 0.2s;
        }
        
        .apc:hover {
            border-color: var(--border-lt);
        }
        
        .apc-img {
            width: 100%;
            height: 115px;
            background: var(--deep);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.8rem;
            position: relative;
            overflow: hidden;
        }
        
        .apc-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .apc-info {
            padding: 0.8rem;
        }
        
        .apc-name {
            font-size: 0.82rem;
            font-weight: 500;
            color: var(--t1);
            margin-bottom: 0.2rem;
        }
        
        .apc-cat {
            font-size: 0.62rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--t3);
            margin-bottom: 0.35rem;
        }
        
        .apc-price {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--gold);
            margin-bottom: 0.55rem;
        }
        
        .apc-price span {
            font-size: 0.62rem;
            font-family: 'Jost', sans-serif;
            color: var(--t3);
        }
        
        .apc-actions {
            display: flex;
            gap: 0.4rem;
        }
        /* MEDIA AND VISUAL MANAGERS */
        
        .media-toggle {
            display: flex;
            gap: 0;
            background: var(--raised);
            border-radius: 8px;
            padding: 3px;
            margin-bottom: 0.75rem;
        }
        
        .mt-btn {
            flex: 1;
            padding: 0.4rem;
            border-radius: 6px;
            border: none;
            background: transparent;
            color: var(--t3);
            font-family: 'Jost', sans-serif;
            font-size: 0.68rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.18s;
        }
        
        .mt-btn.active {
            background: var(--deep);
            color: var(--gold);
            border: 1px solid var(--border);
        }
        
        .img-upload-zone {
            border: 2px dashed var(--border);
            border-radius: 10px;
            padding: 1.25rem;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.2s;
            position: relative;
        }
        
        .img-upload-zone:hover {
            border-color: var(--gold);
        }
        
        .img-upload-zone input {
            display: none;
        }
        
        .img-preview {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
            display: block;
            margin-top: 0.5rem;
        }
        
        .emoji-grid {
            display: grid;
            grid-template-columns: repeat(8, 1fr);
            gap: 4px;
            max-height: 180px;
            overflow-y: auto;
            padding: 4px;
            background: rgba(0, 0, 0, 0.15);
            border-radius: 10px;
            border: 1px solid var(--border);
        }
        
        .eg-btn {
            padding: 0.4rem;
            border-radius: 6px;
            background: transparent;
            border: none;
            cursor: pointer;
            font-size: 1.3rem;
            transition: background 0.15s;
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .eg-btn:hover {
            background: var(--raised);
        }
        
        .eg-btn.selected {
            background: rgba(242, 179, 7, 0.15);
            border: 1px solid var(--gold);
        }
        
        .selected-emoji {
            font-size: 2.5rem;
            display: block;
            text-align: center;
            margin-bottom: 0.4rem;
        }
        
        .emoji-display {
            font-size: 0.8rem;
            color: var(--t2);
            text-align: center;
            margin-bottom: 0.5rem;
        }
        
        .empty-st {
            padding: 2.5rem;
            text-align: center;
            color: var(--t3);
            font-size: 0.8rem;
        }
        
        .empty-st i {
            font-size: 1.8rem;
            display: block;
            margin-bottom: 0.65rem;
            opacity: 0.3;
        }
        
        .oir {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.45rem 0;
            border-bottom: 1px solid var(--border);
            font-size: 0.78rem;
            color: var(--t2);
        }
        
        .oir:last-child {
            border-bottom: none;
        }
        
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .fade-up {
            animation: fadeUp 0.32s ease-out both;
        }
        
        @media (max-width: 900px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .main {
                margin-left: 0;
            }
            .sgrid {
                grid-template-columns: 1fr 1fr;
            }
            .two-col {
                grid-template-columns: 1fr;
            }
            .pnl-metrics {
                grid-template-columns: 1fr;
            }
            .pnlm+.pnlm {
                border-left: none;
                border-top: 1px solid var(--border);
            }
            #hamburger {
                display: flex;
            }
            .topbar-clockhide {
                display: none;
            }
        }
        
        @media (max-width: 560px) {
            .sgrid {
                grid-template-columns: 1fr;
            }
            .pg {
                padding: 1rem;
            }
            .topbar {
                padding: 0.85rem 1rem;
            }
            .apgrid {
                grid-template-columns: repeat(auto-fill, minmax(155px, 1fr));
            }
        }
    </style>
</head>

<body>
    <div id="toast"><i class="fas fa-check-circle"></i><span id="toast-msg"></span></div>
    <div id="food-bg"></div>

    <!-- AUTH OVERLAY -->
    <div class="overlay" id="auth-overlay">
        <div class="auth-card fade-up">
            <img src="haggai_logo2.jpg" alt="HGF" class="auth-logo" onerror="this.style.display='none'">
            <h2>Admin Access</h2>
            <p class="auth-sub">Haggai Global Foods — Control Panel</p>
            <div class="admin-badge"><i class="fas fa-shield-alt"></i> Restricted Area</div>
            <div class="ff"><label>Username</label><input type="text" id="a-user" placeholder="admin" onkeypress="if(event.key==='Enter')doAdminLogin()"></div>
            <div class="ff"><label>Password</label><input type="password" id="a-pass" placeholder="••••••••" onkeypress="if(event.key==='Enter')doAdminLogin()"></div>
            <button class="btn btn-gold" style="width:100%;justify-content:center;padding:.8rem" onclick="doAdminLogin()"><i class="fas fa-sign-in-alt"></i> Sign In to Admin</button>
            <p style="text-align:center;font-size:.66rem;color:var(--t3);margin-top:1rem"><a href="shop.php" style="color:var(--gold);text-decoration:none">← Back to Shop</a></p>
        </div>
    </div>

    <!-- PRODUCT MODAL -->
    <div class="overlay hidden" id="pm-overlay">
        <div class="mcard fade-up">
            <div class="mhead">
                <h3><i class="fas fa-box"></i><span id="pm-ttl">Add Product</span></h3><button class="close-btn" onclick="closePM()"><i class="fas fa-times"></i></button></div>
            <div class="mbody">
                <input type="hidden" id="pm-id">
                <div class="ff"><label>Product Name *</label><input type="text" id="pm-name" placeholder="e.g. Parboiled Rice"></div>
                <div class="ff"><label>Description</label><textarea id="pm-desc" placeholder="Short product description…"></textarea></div>
                <div class="g2">
                    <div class="ff"><label>Price (₦) *</label><input type="number" id="pm-price" placeholder="0" min="0"></div>
                    <div class="ff"><label>Unit / Measurement</label><input type="text" id="pm-unit" placeholder="e.g. 50kg bag"></div>
                </div>
                <div class="g2">
                    <div class="ff"><label>Category *</label>
                        <select id="pm-cat"><option value="grains">Grains & Legumes</option><option value="tubers">Tubers</option><option value="oil">Oils & Seasoning</option><option value="other">Others</option></select>
                    </div>
                    <div class="ff"><label>Stock Status</label>
                        <div style="display:flex;gap:1rem;margin-top:.4rem">
                            <label style="display:flex;align-items:center;gap:6px;font-size:.8rem;cursor:pointer;color:var(--t2)"><input type="radio" name="pm-stock" value="true" id="pm-in" checked> In Stock</label>
                            <label style="display:flex;align-items:center;gap:6px;font-size:.8rem;cursor:pointer;color:var(--t2)"><input type="radio" name="pm-stock" value="false" id="pm-out"> Out of Stock</label>
                        </div>
                    </div>
                </div>

                <!-- IMAGE OR EMOJI TOGGLE -->
                <div class="ff" style="margin-bottom:.5rem"><label>Product Visual</label></div>
                <div class="media-toggle">
                    <button class="mt-btn active" id="mt-emoji" onclick="setMediaMode('emoji')"><i class="fas fa-smile"></i> Choose Emoji</button>
                    <button class="mt-btn" id="mt-image" onclick="setMediaMode('image')"><i class="fas fa-image"></i> Upload Image</button>
                </div>

                <!-- EMOJI PICKER -->
                <div id="mm-emoji">
                    <div class="selected-emoji" id="sel-emoji-display">🌾</div>
                    <div class="emoji-display">Tap an emoji below to select it</div>
                    <div class="emoji-grid" id="emoji-grid"></div>
                </div>

                <!-- IMAGE UPLOAD -->
                <div id="mm-image" class="hidden">
                    <div class="img-upload-zone" onclick="document.getElementById('pm-img-file').click()">
                        <input type="file" id="pm-img-file" accept="image/*" onchange="handleProductImage(this)">
                        <i class="fas fa-cloud-upload-alt" style="font-size:1.6rem;color:var(--t3);display:block;margin-bottom:.4rem"></i>
                        <p style="font-size:.75rem;color:var(--t3)" id="pm-img-label">Click to upload product image (optional)</p>
                    </div>
                    <img id="pm-img-preview" class="img-preview hidden" alt="Preview">
                    <button class="btn btn-ghost" style="font-size:.68rem;margin-top:.5rem" onclick="clearProductImage()"><i class="fas fa-times"></i> Remove Image</button>
                </div>

                <div class="mact">
                    <button class="btn btn-ghost" style="justify-content:center" onclick="closePM()">Cancel</button>
                    <button class="btn btn-gold" style="justify-content:center" onclick="saveProduct()">Save Product</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ORDER DETAIL / DOCUMENT INSPECTION BENCH WORKSPACE OVERLAY -->
    <div class="overlay hidden" id="od-overlay">
        <div class="mcard fade-up">
            <div class="mhead">
                <h3><i class="fas fa-receipt"></i> Document Workbench</h3><button class="close-btn" onclick="closeOD()"><i class="fas fa-times"></i></button></div>
            <div class="mbody">
                <div id="od-body"></div>
                <div style="margin-top:1.2rem; font-weight:700; font-size:0.75rem; color:var(--t3); letter-spacing:0.05em; text-transform:uppercase;">CLIENT UPLOADED RECEIPT ATTACHMENT:</div>
                <div style="width:100%; max-height:260px; overflow-y:auto; background:#000; border-radius:8px; border:1px solid var(--border); display:flex; align-items:center; justify-content:center; margin-top:0.5rem;">
                    <img id="od-receipt-img" src="" alt="No Receipt Captured" style="max-width:100%; height:auto; object-fit:contain;">
                </div>
            </div>
        </div>
    </div>

    <!-- TX EDIT MODAL -->
    <div class="overlay hidden" id="tx-overlay">
        <div class="mcard fade-up" style="max-width:440px">
            <div class="mhead">
                <h3><i class="fas fa-pen"></i> Edit Transaction</h3><button class="close-btn" onclick="closeTX()"><i class="fas fa-times"></i></button></div>
            <div class="mbody">
                <input type="hidden" id="txm-i">
                <div class="ff"><label>Product Description</label><input type="text" id="txm-name"></div>
                <div class="g2">
                    <div class="ff"><label>Quantity</label><input type="number" id="txm-qty" min=".01" step="any"></div>
                    <div class="ff"><label>Measurement</label><select id="txm-ms"><option>Bags</option><option>Pieces</option><option>Cups</option><option>Paints</option><option>Rubber</option><option>Packet</option><option>Tubers</option></select></div>
                </div>
                <div class="ff"><label>Unit Price (₦)</label><input type="number" id="txm-price" min="0"></div>
                <div style="display:flex;gap:1rem;margin:.4rem 0">
                    <label style="display:flex;align-items:center;gap:6px;font-size:.8rem;cursor:pointer;color:var(--t2)"><input type="radio" name="txm-t" value="Sale" id="txm-sale"> Sale</label>
                    <label style="display:flex;align-items:center;gap:6px;font-size:.8rem;cursor:pointer;color:var(--t2)"><input type="radio" name="txm-t" value="Expense" id="txm-exp"> Expense</label>
                </div>
                <div class="mact">
                    <button class="btn btn-ghost" style="justify-content:center" onclick="closeTX()">Cancel</button>
                    <button class="btn btn-gold" style="justify-content:center" onclick="saveTX()">Save Changes</button>
                </div>
            </div>
        </div>
    </div>

    <!-- DRAWER BACKDROP -->
    <div id="drawer-bd" onclick="closeDrawer()"></div>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <div class="sb-logo" style="text-align:center; padding-bottom:1.1rem; border-bottom:1px solid var(--border); margin-bottom:1.1rem">
            <img src="haggai_logo2.jpg" alt="HGF" style="width:58px; height:58px; border-radius:50%; border:1.5px solid var(--gold); object-fit:cover; margin:0 auto .55rem; display:block" onerror="this.style.display='none'">
            <div style="font-family:'Cormorant Garamond',serif; font-size:.95rem; font-weight:600; color:var(--gold)">Haggai Global</div>
            <div style="font-size:.56rem; letter-spacing:.16em; text-transform:uppercase; color:var(--t3)"><i class="fas fa-shield-alt" style="color:var(--gold); font-size:.58rem"></i> Admin Panel</div>
        </div>
        <nav class="sidebar-menu">
            <div class="nav-lbl">Overview</div>
            <button class="nav-btn active" id="nb-overview" onclick="switchView('overview');closeDrawer()"><i class="fas fa-chart-pie"></i> Dashboard</button>
            <div class="nav-lbl">Store</div>
            <button class="nav-btn" id="nb-products" onclick="switchView('products');closeDrawer()"><i class="fas fa-box-open"></i> Products</button>
            <button class="nav-btn" id="nb-orders" onclick="switchView('orders');closeDrawer()"><i class="fas fa-receipt"></i> Orders <span class="badge bp" id="nb-od" style="display:none;margin-left:auto">0</span></button>
            <button class="nav-btn" id="nb-payments" onclick="switchView('payments');closeDrawer()"><i class="fas fa-money-bill-wave"></i> Verify Payments</button>
            <button class="nav-btn" id="nb-shoppers" onclick="switchView('shoppers');closeDrawer()"><i class="fas fa-users"></i> Registered Shoppers</button>
            <div class="nav-lbl">Finance</div>
            <button class="nav-btn" id="nb-accounting" onclick="switchView('accounting');closeDrawer()"><i class="fas fa-calculator"></i> Accounting</button>
            <button class="nav-btn" id="nb-ledger" onclick="switchView('ledger');closeDrawer()"><i class="fas fa-book-open"></i> Ledger</button>
            <button class="nav-btn" id="nb-settings" onclick="switchView('settings');closeDrawer()"><i class="fas fa-cog"></i> Settings</button>
        </nav>
        <div class="sb-bottom" style="margin-top:auto; padding-top:1.1rem; border-top:1px solid var(--border)">
            <div class="sb-info" style="font-size:.68rem; color:var(--t3); line-height:1.6; margin-bottom:.6rem"><i class="fas fa-phone" style="color:var(--gold); margin-right:4px"></i>07049032998</div>
            <div class="sb-info" style="font-size:.68rem; color:var(--t3); line-height:1.6; margin-bottom:.6rem"><i class="fas fa-map-marker-alt" style="color:var(--gold); margin-right:4px"></i>Bloominghill Atali, PH</div>
            <a href="shop.php" class="btn btn-ghost" style="width:100%; justify-content:center; margin-bottom:.5rem; font-size:.7rem"><i class="fas fa-store"></i> View Shop</a>
            <button class="btn btn-ghost" style="width:100%; justify-content:center" onclick="doLogout()"><i class="fas fa-sign-out-alt"></i> Sign Out</button>
        </div>
    </aside>

    <!-- MAIN -->
    <div class="main">
        <div class="topbar">
            <div class="tb-left">
                <button id="hamburger" onclick="toggleDrawer()"><span></span><span></span><span></span></button>
                <div>
                    <div class="page-title" id="pg-title">Admin <span>Dashboard</span></div>
                    <div class="page-sub" id="pg-sub">Business overview & control centre</div>
                </div>
            </div>
            <div class="tb-right" style="display:flex; align-items:center; gap:12px;">
                <button class="btn btn-ghost" onclick="toggleAdminTheme()" style="padding: 0.45rem; border-radius: 9px;" title="Switch Color Palette">
        <i id="admin-theme-icon" class="fas fa-moon"></i>
      </button>
                <div class="topbar-clockhide">
                    <div class="clock" id="clock"></div>
                    <div class="stxt"><span class="sdot"></span>Admin Live</div>
                </div>
            </div>
        </div>

        <!-- OVERVIEW -->
        <div class="pg" id="v-overview">
            <div class="sgrid fade-up" id="ov-stats"></div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.2rem; margin-bottom:1.5rem" class="fade-up">
                <!-- DYNAMIC REVENUE TREND MATRICES -->
                <div class="card">
                    <div class="card-hd"><span class="card-ttl"><i class="fas fa-chart-line"></i> Revenue Trend Matrix</span></div>
                    <div style="padding:1.25rem" id="revenue-graph-body"></div>
                </div>
                <!-- ORDER DISTRIBUTION STATS -->
                <div class="card">
                    <div class="card-hd"><span class="card-ttl"><i class="fas fa-chart-pie"></i> Orders Pipeline Distribution</span></div>
                    <div style="padding:1.25rem" id="status-graph-body"></div>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.2rem" class="fade-up">
                <div class="card">
                    <div class="card-hd"><span class="card-ttl"><i class="fas fa-trophy"></i> Top Products</span></div>
                    <div class="twrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th style="text-align:right">Revenue</th>
                                </tr>
                            </thead>
                            <tbody id="tp-body"></tbody>
                        </table>
                    </div>
                </div>
                <div class="card">
                    <div class="card-hd"><span class="card-ttl"><i class="fas fa-clock"></i> Pending Orders</span><button class="btn btn-ghost" style="padding:.32rem .7rem;font-size:.66rem" onclick="switchView('orders')">View All</button></div>
                    <div class="twrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Customer</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="po-body"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- PRODUCTS -->
        <div class="pg hidden" id="v-products">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.2rem;flex-wrap:wrap;gap:.75rem">
                <span style="font-size:.8rem;color:var(--t1);display:flex;align-items:center;gap:8px"><i class="fas fa-box-open" style="color:var(--gold)"></i> Product Catalog</span>
                <button class="btn btn-gold" onclick="openPM()"><i class="fas fa-plus"></i> Add Product</button>
            </div>
            <div class="apgrid fade-up" id="ap-grid"></div>
        </div>

        <!-- ORDERS -->
        <div class="pg hidden" id="v-orders">
            <div class="card fade-up">
                <div class="card-hd"><span class="card-ttl"><i class="fas fa-receipt"></i> All Customer Orders</span><button class="btn btn-red" onclick="clearAllOrders()"><i class="fas fa-trash"></i> Clear All</button></div>
                <div class="twrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Date</th>
                                <th>Customer</th>
                                <th>Phone</th>
                                <th>Address</th>
                                <th style="text-align:right">Total</th>
                                <th style="text-align:center">Status</th>
                                <th style="text-align:center">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="orders-body"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- PAYMENTS -->
        <div class="pg hidden" id="v-payments">
            <div class="card fade-up">
                <div class="card-hd"><span class="card-ttl"><i class="fas fa-money-bill-wave"></i> Verify System Settlement Records</span><span style="font-size:.7rem;color:var(--t3)" id="pay-summary"></span></div>
                <div class="twrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Date</th>
                                <th>Customer</th>
                                <th style="text-align:right">Amount</th>
                                <th style="text-align:center">Status</th>
                                <th style="text-align:center">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="pay-body"></tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" style="text-align:right;color:var(--t3);font-size:.65rem;letter-spacing:.1em;text-transform:uppercase">Total Approved</td>
                                <td style="text-align:right"><span class="ago" style="font-family:'Cormorant Garamond',serif;font-size:1.35rem;font-weight:700" id="pay-total">₦0</span></td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- SHOPPERS -->
        <div class="pg hidden" id="v-shoppers">
            <div style="display:grid; grid-template-columns: 2fr 1fr; gap:1.5rem;" class="fade-up">
                <div class="card">
                    <div class="card-hd"><span class="card-ttl"><i class="fas fa-users"></i> Registered Shoppers Directory</span></div>
                    <div class="twrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email Address</th>
                                    <th>Phone Node</th>
                                    <th>Registered</th>
                                    <th style="text-align:right">Wallet Bal.</th>
                                </tr>
                            </thead>
                            <tbody id="shoppers-body-list"></tbody>
                        </table>
                    </div>
                </div>
                <!-- WALLET MANIPULATION PORTAL -->
                <div class="card">
                    <div class="card-hd"><span class="card-ttl"><i class="fas fa-wallet"></i> In-App Wallet Override Adjuster</span></div>
                    <div style="padding:1.25rem">
                        <div class="ff">
                            <label>Select Target Shopper</label>
                            <select id="wallet-mod-user" style="padding:0.6rem; width:100%"></select>
                        </div>
                        <div class="ff">
                            <label>Wallet Balance Calibration Amount (₦)</label>
                            <input type="number" id="wallet-mod-amt" placeholder="e.g. 50000" min="0">
                        </div>
                        <button class="btn btn-gold" style="width:100%; justify-content:center; margin-top:0.5rem;" onclick="applyWalletBalanceCalibration()"><i class="fas fa-check-circle"></i> Commit Wallet Credits</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ACCOUNTING -->
        <div class="pg hidden" id="v-accounting">
            <div class="card fade-up" style="margin-bottom:1.4rem">
                <div class="card-hd"><span class="card-ttl"><i class="fas fa-chart-line"></i> Profit & Loss Analysis</span>
                    <div class="ptabs"><button class="ptab active" id="tab-daily" onclick="setPeriod('daily')">Daily</button><button class="ptab" id="tab-monthly" onclick="setPeriod('monthly')">Monthly</button><button class="ptab" id="tab-yearly" onclick="setPeriod('yearly')">Yearly</button>
                        <button
                            class="ptab" id="tab-custom" onclick="setPeriod('custom')">Custom</button>
                    </div>
                </div>
                <div style="padding:1.2rem">
                    <div class="psel">
                        <div id="sel-daily" class="psel-row"><label>Day:</label><select id="day-val" onchange="calcPnL()"></select></div>
                        <div id="sel-monthly" class="psel-row hidden"><label>Month:</label><select id="month-val" onchange="calcPnL()"><option value="0">January</option><option value="1">February</option><option value="2">March</option><option value="3">April</option><option value="4">May</option><option value="5">June</option><option value="6">July</option><option value="7">August</option><option value="8">September</option><option value="9">October</option><option value="10">November</option><option value="11">December</option></select></div>
                        <div id="sel-yearly" class="psel-row hidden"><label>Year:</label><select id="year-val" onchange="calcPnL()"></select></div>
                        <div id="sel-custom" class="hidden">
                            <div class="ctabs"><button class="ctab active" id="ctab-single" onclick="setCustomMode('single')">Single Date</button><button class="ctab" id="ctab-range" onclick="setCustomMode('range')">Date Range</button></div>
                            <div id="cm-single">
                                <div class="ff" style="max-width:230px;margin-bottom:0"><label>Date</label><input type="date" id="c-single" onchange="calcPnL()" style="padding:.48rem .8rem"></div>
                            </div>
                            <div id="cm-range" class="dgrid hidden">
                                <div class="ff" style="margin-bottom:0"><label>Start</label><input type="date" id="c-start" onchange="calcPnL()" style="padding:.48rem .8rem"></div>
                                <div class="ff" style="margin-bottom:0"><label>End</label><input type="date" id="c-end" onchange="calcPnL()" style="padding:.48rem .8rem"></div>
                            </div>
                        </div>
                    </div>
                    <div class="pnl-metrics">
                        <div class="pnlm">
                            <div class="pnlml">Total Sales</div>
                            <div class="pnlmv ag" id="pnl-sales">₦ 0</div>
                        </div>
                        <div class="pnlm">
                            <div class="pnlml">Total Expenses</div>
                            <div class="pnlmv ar" id="pnl-exp">₦ 0</div>
                        </div>
                        <div class="pnlm">
                            <div class="pnlml">Net Profit / Loss</div>
                            <div class="pnlmv ago" id="pnl-net">₦ 0</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="sgrid fade-up" style="margin-bottom:1.4rem">
                <div class="sc"><i class="fas fa-wallet sico"></i>
                    <div class="slbl">Today's Revenue</div>
                    <div class="sval green" id="stat-rev">₦ 0</div>
                </div>
                <div class="sc"><i class="fas fa-receipt sico"></i>
                    <div class="slbl">Daily Transactions</div>
                    <div class="sval" id="stat-cnt">0</div>
                </div>
                <div class="sc"><i class="fas fa-shopping-bag sico"></i>
                    <div class="slbl">Items Sold</div>
                    <div class="sval gold" id="stat-qty">0</div>
                </div>
                <div class="sc"><i class="fas fa-balance-scale sico"></i>
                    <div class="slbl">Today's Net</div>
                    <div class="sval" id="stat-net">₦ 0</div>
                </div>
            </div>
            <div class="two-col fade-up">
                <div class="qentry">
                    <div class="qeh">
                        <h3><span>Quick</span> Entry</h3>
                        <p style="font-size:.66rem;color:var(--t3);margin-top:2px">Record a transaction instantly</p>
                    </div>
                    <div class="qeb">
                        <div class="qform">
                            <div class="ff" style="margin-bottom:0"><label>Product Description</label><input type="text" id="e-name" placeholder="e.g. Bag of Rice"></div>
                            <div class="g2">
                                <div class="ff" style="margin-bottom:0"><label>Quantity</label><input type="number" id="e-qty" value="1" min=".01" step="any" oninput="updateCalc()"></div>
                                <div class="ff" style="margin-bottom:0"><label>Measurement</label><select id="e-ms"><option>Bags</option><option>Pieces</option><option>Cups</option><option>Paints</option><option>Rubber</option><option>Packet</option><option>Tubers</option></select></div>
                            </div>
                            <div class="ff" style="margin-bottom:0"><label>Unit Price (₦)</label><input type="number" id="e-price" placeholder="0.00" min="0" step="any" oninput="updateCalc()"></div>
                            <div class="calc-bar">
                                <div class="calc-row"><span style="font-size:.7rem;color:var(--t3)">Total</span><span class="ctotal" id="ctotal">₦ 0.00</span></div>
                                <div class="rg"><label class="rl"><input type="radio" name="tx-type" value="Sale" checked> Sale</label><label class="rl"><input type="radio" name="tx-type" value="Expense"> Expense</label></div>
                            </div>
                            <button class="btn btn-gold" style="width:100%;justify-content:center;padding:.75rem" onclick="submitTX()"><i class="fas fa-plus"></i> Submit Record</button>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-hd"><span class="card-ttl"><i class="fas fa-clock"></i> Recent Activity</span><button class="btn btn-ghost" style="padding:.32rem .7rem;font-size:.66rem" onclick="switchView('ledger')">View All</button></div>
                    <div class="twrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Time</th>
                                    <th>Item</th>
                                    <th style="text-align:right">Total</th>
                                </tr>
                            </thead>
                            <tbody id="recent-body"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- LEDGER -->
        <div class="pg hidden" id="v-ledger">
            <div class="card fade-up">
                <div class="card-hd"><span class="card-ttl"><i class="fas fa-table"></i> Full Transaction Ledger</span></div>
                <div class="twrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Ref ID</th>
                                <th>Time</th>
                                <th>Date</th>
                                <th>Description</th>
                                <th>Measure</th>
                                <th>Unit Price</th>
                                <th style="text-align:center">Qty</th>
                                <th style="text-align:right">Total</th>
                                <th style="text-align:center">Type</th>
                                <th style="text-align:center">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="ledger-body"></tbody>
                        <tfoot>
                            <tr>
                                <td colspan="7" style="text-align:right;color:var(--t3);font-size:.65rem;letter-spacing:.1em;text-transform:uppercase">Grand Total (Net)</td>
                                <td style="text-align:right"><span class="ago" style="font-family:'Cormorant Garamond',serif;font-size:1.35rem;font-weight:700" id="ledger-net">₦ 0.00</span></td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- SETTINGS -->
        <div class="pg hidden" id="v-settings">
            <div class="card fade-up" style="max-width: 600px;">
                <div class="card-hd"><span class="card-ttl"><i class="fas fa-cog"></i> Platform System Control Overrides</span></div>
                <div style="padding: 1.5rem">
                    <div class="ff">
                        <label>OPay Settlement Bank Name Mapping</label>
                        <input type="text" id="setting-bank-name" value="OPay">
                    </div>
                    <div class="ff">
                        <label>Platform Settlement Bank Account Route No.</label>
                        <input type="text" id="setting-bank-acct" value="8140788942">
                    </div>
                    <button class="btn btn-gold" style="width:100%; justify-content:center; margin-top:0.5rem" onclick="savePlatformSettings()"><i class="fas fa-save"></i> Save System Parameters</button>
                </div>
            </div>
        </div>

        <footer style="padding:.85rem 1.6rem;border-top:1px solid var(--border);text-align:center;font-size:.6rem;letter-spacing:.14em;text-transform:uppercase;color:var(--t3);background:rgba(5, 5, 6, 0.95)">© 2026 Haggai Global Foods — Admin Control Panel</footer>
    </div>

    <script>
        const ADMIN_CREDS = {
            user: 'admin',
            pass: 'hgf2025'
        };

        // ─── DATA GETTERS/SETTERS: served from the database ───
        let TXS_CACHE = [];
        let ORDERS_CACHE = [];

        async function loadTXs() {
            try {
                const r = await fetch('api/transactions.php');
                TXS_CACHE = await r.json();
            } catch (e) {
                console.error('Failed to load transactions from server:', e);
            }
        }

        async function loadOrders() {
            try {
                const r = await fetch('api/orders.php');
                ORDERS_CACHE = await r.json();
            } catch (e) {
                console.error('Failed to load orders from server:', e);
            }
        }

        const getTXs = () => TXS_CACHE;
        const getOrders = () => ORDERS_CACHE;

        function initAdminTheme() {
            const currentTheme = localStorage.getItem('hgf_admin_theme') || 'dark';
            if (currentTheme === 'light') {
                document.body.classList.add('light-theme');
                document.getElementById('admin-theme-icon').className = 'fas fa-sun';
            } else {
                document.body.classList.remove('light-theme');
                document.getElementById('admin-theme-icon').className = 'fas fa-moon';
            }
        }

        function toggleAdminTheme() {
            if (document.body.classList.contains('light-theme')) {
                localStorage.setItem('hgf_admin_theme', 'dark');
            } else {
                localStorage.setItem('hgf_admin_theme', 'light');
            }
            initAdminTheme();
        }

        // LAMINATION BACKGROUND WATERMARKS FOR ADMIN
        function initAdminFoodBg() {
            const foods = ['🌾', '🍚', '🫘', '🫛', '🥣', '🌽', '🥔', '🍠', '🫒', '🛢️', '🦐', '🌰', '🥜', '🍌', '🧅', '🧄', '🥦', '🍋', '🫙', '🥕'];
            const bg = document.getElementById('food-bg');
            const count = 16; /* Dense watermark background */
            for (let i = 0; i < count; i++) {
                const el = document.createElement('span');
                el.className = 'fb-item';
                el.textContent = foods[Math.floor(Math.random() * foods.length)];
                const left = Math.random() * 95;
                const dur = 18 + Math.random() * 24;
                const delay = -(Math.random() * dur);
                const size = 7.5 + Math.random() * 3.5; /* Large elegant watermarks */
                el.style.cssText = `left:${left}%;font-size:${size}rem;animation-duration:${dur}s;animation-delay:${delay}s`;
                bg.appendChild(el);
            }
        }

        // ─── PRODUCTS: served from the database via api/products.php ───
        let PRODUCTS_CACHE = [];

        async function loadProducts() {
            try {
                const r = await fetch('api/products.php');
                PRODUCTS_CACHE = await r.json();
            } catch (e) {
                console.error('Failed to load products from server:', e);
            }
        }

        function getProducts() {
            return PRODUCTS_CACHE;
        }

        async function saveProductToServer(product) {
            await fetch('api/products.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'save', product })
            });
            await loadProducts();
        }

        async function deleteProductFromServer(id) {
            await fetch('api/products.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'delete', id })
            });
            await loadProducts();
        }

        // ─── AUTH ───
        function checkAdminSession() {
            const session = localStorage.getItem('hgf_admin_active');
            if (session === 'true') {
                document.getElementById('auth-overlay').classList.add('hidden');
                initAll();
            }
        }

        function doAdminLogin() {
            if (document.getElementById('a-user').value.trim() === ADMIN_CREDS.user && document.getElementById('a-pass').value === ADMIN_CREDS.pass) {
                localStorage.setItem('hgf_admin_active', 'true');
                document.getElementById('auth-overlay').classList.add('hidden');
                initAll();
                toast('Welcome back, Admin.', 'shield-alt');
            } else toast('Incorrect credentials.', 'exclamation-circle');
        }

        function doLogout() {
            if (!confirm('Sign out?')) return;
            localStorage.removeItem('hgf_admin_active');
            document.getElementById('auth-overlay').classList.remove('hidden');
        }

        // ─── CLOCK ───
        setInterval(() => {
            const el = document.getElementById('clock');
            if (el) el.textContent = new Date().toLocaleString('en-GB', {
                weekday: 'short',
                day: 'numeric',
                month: 'short',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }, 1000);

        // ─── MOBILE DRAWER ───
        function toggleDrawer() {
            const s = document.getElementById('sidebar'),
                b = document.getElementById('drawer-bd'),
                h = document.getElementById('hamburger');
            const op = s.classList.contains('open');
            s.classList.toggle('open', !op);
            b.classList.toggle('open', !op);
            h.classList.toggle('open', !op);
        }

        function closeDrawer() {
            document.getElementById('sidebar').classList.remove('open');
            document.getElementById('drawer-bd').classList.remove('open');
            document.getElementById('hamburger').classList.remove('open');
        }

        // ─── NAVIGATION ───
        let currentAdminView = 'overview';
        const VIEWS = ['overview', 'products', 'orders', 'payments', 'accounting', 'ledger', 'shoppers', 'settings'];
        const META = {
            overview: ['Admin <span>Dashboard</span>', 'Business overview & control centre'],
            products: ['Product <span>Catalog</span>', 'Add, edit, and manage store products'],
            orders: ['Customer <span>Orders</span>', 'View and manage incoming orders'],
            payments: ['Payment <span>Records</span>', 'Approve and manage payment submissions'],
            shoppers: ['Registered <span>Shoppers</span>', 'Shopper CRM credentials management'],
            accounting: ['Accounting <span>Terminal</span>', 'Real-time daily transaction recording'],
            ledger: ['Financial <span>Ledger</span>', 'Complete transaction history log'],
            settings: ['Platform <span>Settings</span>', 'Modify general settlement routes']
        };

        function switchView(v) {
            currentAdminView = v;
            VIEWS.forEach(x => {
                document.getElementById('v-' + x).classList.add('hidden');
                var _ndx = document.getElementById('nb-' + x); if (_ndx) _ndx.classList.remove('active');
            });
            document.getElementById('v-' + v).classList.remove('hidden');
            var _ndv = document.getElementById('nb-' + v); if (_ndv) _ndv.classList.add('active');
            document.getElementById('pg-title').innerHTML = META[v][0];
            document.getElementById('pg-sub').textContent = META[v][1];
            if (v === 'overview') renderOverview();
            if (v === 'products') renderAdminProducts();
            if (v === 'orders') renderOrders();
            if (v === 'payments') renderPayments();
            if (v === 'shoppers') renderShoppers();
            if (v === 'accounting' || v === 'ledger') renderAccounting();
            if (v === 'settings') loadPlatformSettings();
        }

        // ─── OVERVIEW ───
        function renderOverview() {
            const orders = getOrders();
            const txs = getTXs();
            const today = new Date().toLocaleDateString();
            const pend = orders.filter(o => o.status === 'pending').length;
            const appRev = orders.filter(o => o.status === 'approved').reduce((s, o) => s + o.total, 0);
            const todSales = txs.filter(t => t.date === today && t.type === 'Sale').reduce((s, t) => s + t.qty * t.unitPrice, 0);
            document.getElementById('ov-stats').innerHTML = `
    <div class="sc"><i class="fas fa-shopping-bag sico"></i><div class="slbl">Total Orders</div><div class="sval gold">${orders.length}</div></div>
    <div class="sc"><i class="fas fa-clock sico"></i><div class="slbl">Pending Orders</div><div class="sval red">${pend}</div></div>
    <div class="sc"><i class="fas fa-check-circle sico"></i><div class="slbl">Approved Revenue</div><div class="sval green">₦${appRev.toLocaleString()}</div></div>
    <div class="sc"><i class="fas fa-calculator sico"></i><div class="slbl">Today's Sales</div><div class="sval gold">₦${todSales.toLocaleString()}</div></div>`;

            const pb = document.getElementById('po-body');
            const plist = orders.filter(o => o.status === 'pending').slice(-5).reverse();
            pb.innerHTML = plist.length ? plist.map(o => `<tr><td><strong>${o.customer.name}</strong></td><td class="ago">₦${o.total.toLocaleString()}</td><td><span class="badge bp">Pending</span></td></tr>`).join('') : '<tr><td colspan="3"><div class="empty-st" style="padding:1.25rem"><i class="fas fa-inbox"></i>No pending orders</div></td></tr>';

            const pr = {};
            orders.filter(o => o.status === 'approved').forEach(o => o.items.forEach(i => {
                pr[i.name] = (pr[i.name] || 0) + i.price * i.qty;
            }));
            const sorted = Object.entries(pr).sort((a, b) => b[1] - a[1]).slice(0, 5);
            document.getElementById('tp-body').innerHTML = sorted.length ? sorted.map(([n, r], i) => `<tr><td>${['🥇','🥈','🥉','  ','  '][i]} <strong>${n}</strong></td><td style="text-align:right" class="ago">₦${r.toLocaleString()}</td></tr>`).join('') : '<tr><td colspan="2"><div class="empty-st" style="padding:1.25rem"><i class="fas fa-chart-bar"></i>No data yet</div></td></tr>';

            updateOrderBadge(pend);

            renderAnalyticalTrends(orders, pend);
        }

        function updateOrderBadge(pend) {
            const dot = document.getElementById('nb-od');
            if (!dot) return;
            if (pend > 0) {
                dot.style.display = 'inline';
                dot.textContent = pend;
            } else {
                dot.style.display = 'none';
            }
        }

        function renderAnalyticalTrends(orders, pendingCount) {
            // DYNAMIC TREND GRAPHS
            const graphContainer = document.getElementById('revenue-graph-body');
            if (orders.length === 0) {
                graphContainer.innerHTML = `<div style="color:var(--t3); font-size:0.8rem">Analytical stream is empty.</div>`;
            } else {
                const groupedData = {};
                orders.forEach(o => {
                    const dateKey = o.date.split(',')[0];
                    groupedData[dateKey] = (groupedData[dateKey] || 0) + o.total;
                });
                const maxVal = Math.max(...Object.values(groupedData), 1);
                graphContainer.innerHTML = Object.entries(groupedData).map(([date, val]) => {
                    const percentage = (val / maxVal) * 100;
                    return `
        <div class="chart-bar-row">
          <div class="chart-bar-label">${date}</div>
          <div class="chart-bar-wrapper"><div class="chart-bar-fill" style="width: ${percentage}%"></div></div>
          <div style="font-weight:600; width:110px; text-align:right; font-size:0.75rem; color:var(--gold)">₦${val.toLocaleString()}</div>
        </div>
      `;
                }).join('');
            }

            // PIPELINE DISTRIBUTION GRAPHICS
            const distContainer = document.getElementById('status-graph-body');
            const approvedCount = orders.filter(o => o.status === 'approved').length;
            const dispatchedCount = orders.filter(o => o.status === 'dispatched').length;
            const maxStatusCount = Math.max(pendingCount, approvedCount, dispatchedCount, 1);
            distContainer.innerHTML = `
    <div class="chart-bar-row">
      <div class="chart-bar-label">Pending Verification</div>
      <div class="chart-bar-wrapper"><div class="chart-bar-fill" style="width: ${(pendingCount/maxStatusCount)*100}%; background:var(--red)"></div></div>
      <div style="width:40px; text-align:right; font-weight:700;">${pendingCount}</div>
    </div>
    <div class="chart-bar-row">
      <div class="chart-bar-label">Approved Escrow</div>
      <div class="chart-bar-wrapper"><div class="chart-bar-fill" style="width: ${(approvedCount/maxStatusCount)*100}%; background:var(--green)"></div></div>
      <div style="width:40px; text-align:right; font-weight:700;">${approvedCount}</div>
    </div>
    <div class="chart-bar-row">
      <div class="chart-bar-label">Dispatched Fleet</div>
      <div class="chart-bar-wrapper"><div class="chart-bar-fill" style="width: ${(dispatchedCount/maxStatusCount)*100}%; background:var(--gold)"></div></div>
      <div style="width:40px; text-align:right; font-weight:700;">${dispatchedCount}</div>
    </div>
  `;
        }

        // ─── SHOPPERS CRM ───
        let SHOPPERS_CACHE = [];

        async function loadShoppers() {
            try {
                const r = await fetch('api/users.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'list' })
                });
                SHOPPERS_CACHE = await r.json();
            } catch (e) {
                console.error('Failed to load shoppers from server:', e);
            }
        }

        function renderShoppers() {
            const shoppers = SHOPPERS_CACHE;
            const listBody = document.getElementById('shoppers-body-list');
            const overrideSelect = document.getElementById('wallet-mod-user');

            if (shoppers.length === 0) {
                listBody.innerHTML = `<tr><td colspan="5" style="text-align:center; color:var(--t3);">No registered shopper directory found.</td></tr>`;
                overrideSelect.innerHTML = `<option value="">No Shoppers Registered</option>`;
                return;
            }

            listBody.innerHTML = shoppers.map(s => `
    <tr>
      <td><strong>${s.name}</strong></td>
      <td>${s.email}</td>
      <td>${s.phone||'N/A'}</td>
      <td style="color:var(--t3); font-size:0.75rem">${s.registered}</td>
      <td style="font-weight:700; text-align:right" class="ago">₦${(s.walletBalance || 0).toLocaleString()}</td>
    </tr>
  `).join('');

            overrideSelect.innerHTML = shoppers.map(s => `
    <option value="${s.email}">${s.name} (${s.email})</option>
  `).join('');
        }

        async function applyWalletBalanceCalibration() {
            const email = document.getElementById('wallet-mod-user').value;
            const amt = parseFloat(document.getElementById('wallet-mod-amt').value || 0);
            if (!email) return toast('Please select target shopper profile.', 'exclamation-circle');

            await fetch('api/users.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'update_wallet', email, walletBalance: amt })
            });
            await loadShoppers();
            document.getElementById('wallet-mod-amt').value = '';
            renderShoppers();
            toast('Wallet balance adjusted!', 'check-circle');
        }

        // ─── GENERAL SETTINGS ───
        let SETTINGS_CACHE = {};

        async function loadSettings() {
            try {
                const r = await fetch('api/settings.php');
                SETTINGS_CACHE = await r.json();
            } catch (e) {
                console.error('Failed to load settings from server:', e);
            }
        }

        function loadPlatformSettings() {
            document.getElementById('setting-bank-name').value = SETTINGS_CACHE.bank_name || 'OPay';
            document.getElementById('setting-bank-acct').value = SETTINGS_CACHE.bank_acct || '8140788942';
        }

        async function savePlatformSettings() {
            const bank = document.getElementById('setting-bank-name').value;
            const acct = document.getElementById('setting-bank-acct').value;
            await fetch('api/settings.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ bank_name: bank, bank_acct: acct })
            });
            await loadSettings();
            toast('Platform settings saved successfully.', 'check-circle');
        }

        // ─── PRODUCTS ───
        function renderAdminProducts() {
            const products = getProducts();
            const grid = document.getElementById('ap-grid');
            if (!products.length) {
                grid.innerHTML = '<div class="empty-st" style="grid-column:1/-1"><i class="fas fa-box-open"></i>No products yet.</div>';
                return;
            }
            grid.innerHTML = products.map((p, i) => {
                const img = p.image ? `<img src="${p.image}" alt="${p.name}">` : (p.emoji || '📦');
                return `<div class="apc"><div class="apc-img">${img}<div style="position:absolute;top:6px;right:6px"><span class="badge ${p.inStock?'ba':'br'}">${p.inStock?'In Stock':'Out'}</span></div></div>
    <div class="apc-info"><div class="apc-name">${p.name}</div><div class="apc-cat">${p.category}</div>
    <div class="apc-price">₦${p.price.toLocaleString()} <span>/ ${p.unit}</span></div>
    <div class="apc-actions">
      <button class="btn btn-gold btn-icon" onclick="openPM(${i})" title="Edit"><i class="fas fa-pen" style="font-size:.65rem"></i></button>
      <button class="btn btn-red btn-icon" onclick="delProduct(${i})" title="Delete"><i class="fas fa-trash" style="font-size:.65rem"></i></button>
      <button class="btn btn-ghost btn-icon" onclick="toggleStock(${i})" title="Toggle Stock" style="border:1px solid var(--border)!important"><i class="fas fa-toggle-${p.inStock?'on':'off'}" style="font-size:.65rem;color:${p.inStock?'var(--green)':'var(--t3)'}"></i></button>
    </div></div></div>`;
            }).join('');
        }

        // ─── PRODUCT MODAL ───
        let editIdx = null;
        let pmImageData = null;
        let pmSelectedEmoji = '🌾';
        let pmMode = 'emoji';

        const EMOJI_LIST = ['🌾', '🍚', '🫘', '🫛', '🥣', '🫙', '🌽', '🥔', '🍠', '🫒', '🛢', '🦐', '🌰', '🥜', '🍌', '🧅', '🧄', '🥦', '🍋', '🧆', '🥕', '🍅', '🧅', '🫑', '🥒', '🌶', '🍞', '🧀', '🥚', '🍖', '🐟', '🦞', '🍗', '🌮', '🍛', '🍜', '🍲', '🥘', '🧂', '🫙'];

        function buildEmojiGrid() {
            const grid = document.getElementById('emoji-grid');
            grid.innerHTML = EMOJI_LIST.map(e => `<button class="eg-btn${e===pmSelectedEmoji?' selected':''}" onclick="selectEmoji('${e}')" title="${e}">${e}</button>`).join('');
        }

        function selectEmoji(e) {
            pmSelectedEmoji = e;
            document.getElementById('sel-emoji-display').textContent = e;
            document.querySelectorAll('.eg-btn').forEach(b => b.classList.toggle('selected', b.textContent === e));
        }

        function setMediaMode(m) {
            pmMode = m;
            document.getElementById('mt-emoji').classList.toggle('active', m === 'emoji');
            document.getElementById('mt-image').classList.toggle('active', m === 'image');
            document.getElementById('mm-emoji').classList.toggle('hidden', m !== 'emoji');
            document.getElementById('mm-image').classList.toggle('hidden', m !== 'image');
        }

        function handleProductImage(input) {
            if (!input.files || !input.files[0]) return;
            const reader = new FileReader();
            reader.onload = e => {
                pmImageData = e.target.result;
                const prev = document.getElementById('pm-img-preview');
                prev.src = pmImageData;
                prev.classList.remove('hidden');
                document.getElementById('pm-img-label').textContent = '✓ ' + input.files[0].name;
            };
            reader.readAsDataURL(input.files[0]);
        }

        function clearProductImage() {
            pmImageData = null;
            document.getElementById('pm-img-preview').classList.add('hidden');
            document.getElementById('pm-img-label').textContent = 'Click to upload product image (optional)';
            document.getElementById('pm-img-file').value = '';
        }

        function openPM(idx) {
            editIdx = (idx !== undefined) ? idx : null;
            document.getElementById('pm-ttl').textContent = idx !== undefined ? 'Edit Product' : 'Add Product';
            pmImageData = null;
            pmSelectedEmoji = '🌾';
            pmMode = 'emoji';
            // reset fields
            ['pm-name', 'pm-desc', 'pm-price', 'pm-unit'].forEach(id => document.getElementById(id).value = '');
            document.getElementById('pm-cat').value = 'grains';
            document.getElementById('pm-in').checked = true;
            clearProductImage();
            setMediaMode('emoji');
            if (idx !== undefined) {
                const p = getProducts()[idx];
                document.getElementById('pm-name').value = p.name;
                document.getElementById('pm-desc').value = p.desc || '';
                document.getElementById('pm-price').value = p.price;
                document.getElementById('pm-unit').value = p.unit;
                document.getElementById('pm-cat').value = p.category;
                document.getElementById(p.inStock ? 'pm-in' : 'pm-out').checked = true;
                if (p.image) {
                    pmImageData = p.image;
                    setMediaMode('image');
                    const pv = document.getElementById('pm-img-preview');
                    pv.src = p.image;
                    pv.classList.remove('hidden');
                    document.getElementById('pm-img-label').textContent = 'Image loaded';
                } else {
                    pmSelectedEmoji = p.emoji || '🌾';
                    setMediaMode('emoji');
                }
            }
            buildEmojiGrid();
            document.getElementById('sel-emoji-display').textContent = pmSelectedEmoji;
            document.getElementById('pm-overlay').classList.remove('hidden');
        }

        function closePM() {
            document.getElementById('pm-overlay').classList.add('hidden');
        }

        async function saveProduct() {
            const name = document.getElementById('pm-name').value.trim();
            const price = parseFloat(document.getElementById('pm-price').value);
            if (!name || !price) {
                toast('Name and price are required.', 'exclamation-circle');
                return;
            }
            const products = getProducts();
            const p = {
                id: editIdx !== null ? products[editIdx].id : 'p' + Date.now(),
                name,
                desc: document.getElementById('pm-desc').value,
                price,
                unit: document.getElementById('pm-unit').value || 'unit',
                category: document.getElementById('pm-cat').value,
                emoji: pmMode === 'emoji' ? pmSelectedEmoji : ((products[editIdx] && products[editIdx].emoji) || '📦'),
                image: pmMode === 'image' ? pmImageData : null,
                inStock: document.querySelector('input[name="pm-stock"]:checked').value === 'true'
            };
            await saveProductToServer(p);
            closePM();
            renderAdminProducts();
            toast((editIdx !== null ? 'Product updated.' : 'Product added.'), 'check-circle');
        }

        async function delProduct(i) {
            if (!confirm('Delete this product?')) return;
            const p = getProducts();
            await deleteProductFromServer(p[i].id);
            renderAdminProducts();
            toast('Product deleted.', 'trash');
        }

        async function toggleStock(i) {
            const p = getProducts();
            const updated = { ...p[i], inStock: !p[i].inStock };
            await saveProductToServer(updated);
            renderAdminProducts();
            toast('Stock status updated.', 'toggle-on');
        }

        // ─── ORDERS ───
        function renderOrders() {
            const orders = getOrders();
            const body = document.getElementById('orders-body');
            if (!orders.length) {
                body.innerHTML = '<tr><td colspan="8"><div class="empty-st"><i class="fas fa-inbox"></i>No orders yet.</div></td></tr>';
                return;
            }
            body.innerHTML = [...orders].reverse().map((o, ri) => {
                const i = orders.length - 1 - ri;
                const sc = {
                    pending: 'bp',
                    approved: 'ba',
                    rejected: 'br',
                    dispatched: 'bp'
                }[o.status] || 'bp';
                return `<tr><td><span class="refid">${o.id}</span></td><td style="color:var(--t3);font-size:.72rem">${o.date}</td><td><strong>${o.customer.name}</strong></td><td>${o.customer.phone}</td><td style="font-size:.72rem;color:var(--t3);max-width:150px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">${o.customer.address}</td><td style="text-align:right" class="ago"><strong>₦${o.total.toLocaleString()}</strong></td><td style="text-align:center"><span class="badge ${sc}">${o.status}</span></td>
    <td style="text-align:center"><div style="display:flex;gap:4px;justify-content:center">
      <button class="btn btn-gold btn-icon" onclick="viewOrder(${i})" title="View / Inspect"><i class="fas fa-eye" style="font-size:.62rem"></i></button>
      <button class="btn btn-green btn-icon" onclick="setOrderStatus(${i},'approved')" title="Approve"><i class="fas fa-check" style="font-size:.62rem"></i></button>
      <button class="btn btn-ghost btn-icon" onclick="setOrderStatus(${i},'dispatched')" title="Dispatch"><i class="fas fa-truck" style="font-size:.62rem; color:var(--gold)"></i></button>
      <button class="btn btn-red btn-icon" onclick="setOrderStatus(${i},'rejected')" title="Reject"><i class="fas fa-times" style="font-size:.62rem"></i></button>
      <button class="btn btn-red btn-icon" onclick="delOrder(${i})" title="Delete"><i class="fas fa-trash" style="font-size:.62rem"></i></button>
    </div></td></tr>`;
            }).join('');
        }

        function viewOrder(i) {
            const o = getOrders()[i];
            const items = o.items.map(it => `<div class="oir"><span>${it.name} × ${it.qty} (${it.unit})</span><span class="ago">₦${(it.price*it.qty).toLocaleString()}</span></div>`).join('');
            document.getElementById('od-body').innerHTML = `<div style="display:flex;flex-direction:column;gap:1rem">
    <div style="background:var(--raised);border-radius:10px;padding:.95rem 1rem;border:1px solid var(--border)">
      <div style="font-size:.6rem;letter-spacing:.14em;text-transform:uppercase;color:var(--t3);margin-bottom:.65rem">Customer Details</div>
      <div style="font-size:.8rem;line-height:2;color:var(--t2)"><strong style="color:var(--t1)">${o.customer.name}</strong><br>📞 ${o.customer.phone}${o.customer.email?'<br>📧 '+o.customer.email:''}<br>📍 ${o.customer.address}${o.customer.note?'<br>📝 '+o.customer.note:''}</div>
    </div>
    <div>${items}<div style="display:flex;justify-content:space-between;padding:.65rem 0;border-top:1px solid var(--border);margin-top:.4rem"><strong>Order Total</strong><span style="font-family:'Cormorant Garamond',serif;font-size:1.35rem;font-weight:600;color:var(--gold)">₦${o.total.toLocaleString()}</span></div></div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:.7rem">
      <button class="btn btn-green" style="justify-content:center" onclick="setOrderStatus(${i},'approved');closeOD()"><i class="fas fa-check"></i> Approve</button>
      <button class="btn btn-red" style="justify-content:center" onclick="setOrderStatus(${i},'rejected');closeOD()"><i class="fas fa-times"></i> Reject</button>
    </div></div>`;

            // Load receipt image file attachment
            const rImg = document.getElementById('od-receipt-img');
            rImg.src = o.receiptImg || 'https://placehold.co/400x600/161a22/ffffff?text=No+Receipt+Image';

            document.getElementById('od-overlay').classList.remove('hidden');
        }

        function closeOD() {
            document.getElementById('od-overlay').classList.add('hidden');
        }

        async function setOrderStatus(i, s) {
            const orders = getOrders();
            const order = orders[i];
            const wasApproved = order.status === 'approved';

            await fetch('api/orders.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'update_status', id: order.id, status: s })
            });

            if (s === 'approved') {
                await postOrderToLedger(order);
            } else if (wasApproved) {
                await removeOrderFromLedger(order.id);
            }

            await loadOrders();
            renderOrders();
            renderOverview();
            renderPayments();
            renderAccounting();
            toast('Order ' + s + '!', s === 'approved' ? 'check-circle' : 'times-circle');
        }

        // ─── AUTO-SYNC APPROVED ORDERS INTO ACCOUNTING / LEDGER ───
        // Every approved customer order becomes a real Sale transaction, feeding
        // Total Sales, Total Expenses, and Net Profit/Loss automatically.
        async function postOrderToLedger(order) {
            const now = new Date();
            await fetch('api/transactions.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    action: 'create',
                    tx: {
                        name: 'Order ' + order.id + ' — ' + order.customer.name,
                        qty: 1,
                        measure: 'Order',
                        unitPrice: order.total,
                        type: 'Sale',
                        time: now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
                        date: now.toLocaleDateString(),
                        isoDate: now.toISOString().split('T')[0],
                        orderRef: order.id
                    }
                })
            });
            await loadTXs();
        }

        async function removeOrderFromLedger(orderId) {
            await fetch('api/transactions.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'delete_by_order', orderRef: orderId })
            });
            await loadTXs();
        }

        async function delOrder(i) {
            if (!confirm('Delete this order?')) return;
            const orders = getOrders();
            const order = orders[i];
            await removeOrderFromLedger(order.id);
            await fetch('api/orders.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'delete', id: order.id })
            });
            await loadOrders();
            renderOrders();
            renderOverview();
            renderAccounting();
            toast('Order deleted.', 'trash');
        }

        async function clearAllOrders() {
            if (!confirm('Clear ALL orders? This cannot be undone.')) return;
            const orders = getOrders();
            for (const order of orders) {
                await removeOrderFromLedger(order.id);
                await fetch('api/orders.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'delete', id: order.id })
                });
            }
            await loadOrders();
            renderOrders();
            renderOverview();
            renderAccounting();
            toast('Cleared.', 'trash');
        }

        // ─── PAYMENTS ───
        function renderPayments() {
            const orders = getOrders();
            const body = document.getElementById('pay-body');
            if (!orders.length) {
                body.innerHTML = '<tr><td colspan="6"><div class="empty-st"><i class="fas fa-money-bill-wave"></i>No payment records yet.</div></td></tr>';
                document.getElementById('pay-total').textContent = '₦0';
                return;
            }
            let totalApp = 0;
            body.innerHTML = [...orders].reverse().map((o, ri) => {
                        const i = orders.length - 1 - ri;
                        const sc = {
                            pending: 'bp',
                            approved: 'ba',
                            rejected: 'br',
                            dispatched: 'bp'
                        }[o.status] || 'bp';
                        if (o.status === 'approved' || o.status === 'dispatched') totalApp += o.total;
                        return `<tr><td><span class="refid">${o.id}</span></td><td style="color:var(--t3);font-size:.72rem">${o.date}</td><td><strong>${o.customer.name}</strong><br><span style="font-size:.7rem;color:var(--t3)">${o.customer.phone}</span></td><td style="text-align:right" class="${o.status==='approved'?'ag':'amber'}"><strong>₦${o.total.toLocaleString()}</strong></td>
    <td style="text-align:center"><span class="badge ${sc}">${o.status}</span></td>
    <td style="text-align:center"><div style="display:flex;gap:4px;justify-content:center">
      ${o.status==='pending'?`<button class="btn btn-green btn-icon" onclick="setOrderStatus(${i},'approved')" title="Approve"><i class="fas fa-check" style="font-size:.62rem"></i></button><button class="btn btn-red btn-icon" onclick="setOrderStatus(${i},'rejected')" title="Reject"><i class="fas fa-times" style="font-size:.62rem"></i></button>`:''}
      <button class="btn btn-red btn-icon" onclick="delOrder(${i})" title="Delete"><i class="fas fa-trash" style="font-size:.62rem"></i></button>
    </div></td></tr>`;
  }).join('');
  document.getElementById('pay-total').textContent='₦'+totalApp.toLocaleString();
  const pend=orders.filter(o=>o.status==='pending').length;
  document.getElementById('pay-summary').textContent=pend+' pending, '+orders.filter(o=>o.status==='approved').length+' approved';
}

// ─── ACCOUNTING ───
let pnlPeriod='daily',customMode='single';
function setPeriod(p){pnlPeriod=p;['daily','monthly','yearly','custom'].forEach(x=>{document.getElementById('tab-'+x).classList.toggle('active',x===p);const el=document.getElementById('sel-'+x);if(el)el.classList.toggle('hidden',x!==p);});calcPnL();}
function setCustomMode(m){customMode=m;['single','range'].forEach(x=>{document.getElementById('ctab-'+x).classList.toggle('active',x===m);document.getElementById('cm-'+x).classList.toggle('hidden',x!==m);});calcPnL();}
function calcPnL(){
  const now=new Date();const txs=getTXs();let f=[];
  if(pnlPeriod==='daily'){const d=parseInt(document.getElementById('day-val').value);f=txs.filter(t=>{const dt=new Date(t.date);return dt.getDate()===d&&dt.getMonth()===now.getMonth()&&dt.getFullYear()===now.getFullYear();});}
  else if(pnlPeriod==='monthly'){const m=parseInt(document.getElementById('month-val').value);f=txs.filter(t=>{const dt=new Date(t.date);return dt.getMonth()===m&&dt.getFullYear()===now.getFullYear();});}
  else if(pnlPeriod==='yearly'){const y=parseInt(document.getElementById('year-val').value);f=txs.filter(t=>new Date(t.date).getFullYear()===y);}
  else{if(customMode==='single'){const v=document.getElementById('c-single').value;if(!v)return;f=txs.filter(t=>t.isoDate===v);}else{const s=document.getElementById('c-start').value,e=document.getElementById('c-end').value;if(!s||!e)return;const sd=new Date(s);sd.setHours(0,0,0,0);const ed=new Date(e);ed.setHours(23,59,59,999);f=txs.filter(t=>{const dt=new Date(t.isoDate);return dt>=sd&&dt<=ed;});}}
  let sales=0,exp=0;f.forEach(t=>{const a=t.qty*t.unitPrice;if(t.type==='Sale')sales+=a;else exp+=a;});
  const net=sales-exp;
  document.getElementById('pnl-sales').textContent='₦ '+sales.toLocaleString();
  document.getElementById('pnl-exp').textContent='₦ '+exp.toLocaleString();
  document.getElementById('pnl-net').textContent='₦ '+net.toLocaleString();
  document.getElementById('pnl-net').className='pnlmv '+(net>=0?'ago':'ar');
}
function initSelectors(){
  const now=new Date();const todayISO=now.toISOString().split('T')[0];
  const dayEl=document.getElementById('day-val');
  if(dayEl&&!dayEl.options.length){for(let i=1;i<=31;i++){const o=document.createElement('option');o.value=i;o.textContent='Day '+i;if(i===now.getDate())o.selected=true;dayEl.appendChild(o);}}
  const yrEl=document.getElementById('year-val');
  if(yrEl&&!yrEl.options.length){for(let y=2020;y<=2040;y++){const o=document.createElement('option');o.value=y;o.textContent=y;if(y===now.getFullYear())o.selected=true;yrEl.appendChild(o);}}
  const mv=document.getElementById('month-val');if(mv)mv.value=now.getMonth();
  const cs=document.getElementById('c-single');if(cs)cs.value=todayISO;
  const cst=document.getElementById('c-start');if(cst)cst.value=todayISO;
  const ce=document.getElementById('c-end');if(ce)ce.value=todayISO;
}
function updateCalc(){const q=parseFloat(document.getElementById('e-qty').value)||0,p=parseFloat(document.getElementById('e-price').value)||0;document.getElementById('ctotal').textContent='₦ '+(q*p).toLocaleString('en-NG',{minimumFractionDigits:2,maximumFractionDigits:2});}
async function submitTX(){
  const name=document.getElementById('e-name').value.trim(),qty=parseFloat(document.getElementById('e-qty').value),price=parseFloat(document.getElementById('e-price').value);
  if(!name||!qty||!price){toast('Please fill all fields.','exclamation-circle');return;}
  const now=new Date();
  await fetch('api/transactions.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'create',tx:{name,qty,measure:document.getElementById('e-ms').value,unitPrice:price,type:document.querySelector('input[name="tx-type"]:checked').value,time:now.toLocaleTimeString([],{hour:'2-digit',minute:'2-digit'}),date:now.toLocaleDateString(),isoDate:now.toISOString().split('T')[0]}})});
  await loadTXs();
  document.getElementById('e-name').value='';document.getElementById('e-price').value='';document.getElementById('e-qty').value=1;updateCalc();renderAccounting();toast('Transaction recorded.','check-circle');
}
function renderAccounting(){
  const txs=getTXs();const todayStr=new Date().toLocaleDateString();let rev=0,exp=0,qty=0;
  txs.forEach(t=>{const a=t.qty*t.unitPrice;if(t.date===todayStr){if(t.type==='Sale'){rev+=a;qty+=t.qty;}else exp+=a;}});
  const net=rev-exp;
  const se=(id,v)=>{const el=document.getElementById(id);if(el)el.textContent=v;};
  se('stat-rev','₦ '+rev.toLocaleString());se('stat-cnt',txs.filter(t=>t.date===todayStr).length);se('stat-qty',qty);se('stat-net','₦ '+net.toLocaleString());
  const ne=document.getElementById('stat-net');if(ne)ne.className='sval '+(net>=0?'green':'ar');
  se('ledger-net','₦ '+net.toLocaleString());
  const rb=document.getElementById('recent-body');
  if(rb){const rec=txs.filter(t=>t.date===todayStr).slice(-6).reverse();rb.innerHTML=rec.length?rec.map(t=>{const total=t.qty*t.unitPrice;const isE=t.type==='Expense';return`<tr><td style="color:var(--t3);font-size:.72rem">${t.time}</td><td><strong>${t.name}</strong><span style="display:block;font-size:.68rem;color:var(--t3)">${t.qty} × ${t.measure||''}</span></td><td style="text-align:right" class="${isE?'ar':'ag'}"><strong>₦${total.toLocaleString()}</strong></td></tr>`;}).join(''):'<tr><td colspan="3"><div class="empty-st" style="padding:1.25rem"><i class="fas fa-inbox"></i>No transactions today.</div></td></tr>';}
  const lb=document.getElementById('ledger-body');
  if(lb){lb.innerHTML=txs.length?[...txs].reverse().map((t,ri)=>{const i=txs.length-1-ri;const total=t.qty*t.unitPrice;const isE=t.type==='Expense';return`<tr><td><span class="refid">#HG-${1000+i}</span></td><td>${t.time}</td><td style="color:var(--t3)">${t.date}</td><td><strong>${t.name}</strong></td><td style="color:var(--t3)">${t.measure||''}</td><td>₦${t.unitPrice.toLocaleString()}</td><td style="text-align:center">${t.qty}</td><td style="text-align:right" class="${isE?'ar':'ag'}"><strong>${isE?'−':''}₦${total.toLocaleString()}</strong></td><td style="text-align:center"><span class="badge ${isE?'bexp':'bsale'}">${t.type}</span></td><td style="text-align:center"><div style="display:flex;gap:4px;justify-content:center"><button class="btn btn-gold btn-icon" onclick="openTX(${t.id})" title="Edit"><i class="fas fa-pen" style="font-size:.62rem"></i></button><button class="btn btn-red btn-icon" onclick="delTX(${t.id})" title="Delete"><i class="fas fa-trash" style="font-size:.62rem"></i></button></div></td></tr>`;}).join(''):'<tr><td colspan="10"><div class="empty-st"><i class="fas fa-inbox"></i>No records found.</div></td></tr>';}
  calcPnL();
}
function openTX(id){const t=getTXs().find(x=>x.id===id);if(!t)return;document.getElementById('txm-i').value=id;document.getElementById('txm-name').value=t.name;document.getElementById('txm-qty').value=t.qty;document.getElementById('txm-ms').value=t.measure||'Bags';document.getElementById('txm-price').value=t.unitPrice;document.getElementById(t.type==='Sale'?'txm-sale':'txm-exp').checked=true;document.getElementById('tx-overlay').classList.remove('hidden');}
function closeTX(){document.getElementById('tx-overlay').classList.add('hidden');}
async function saveTX(){
  const id=parseInt(document.getElementById('txm-i').value,10);
  const tx={id,name:document.getElementById('txm-name').value,qty:parseFloat(document.getElementById('txm-qty').value),measure:document.getElementById('txm-ms').value,unitPrice:parseFloat(document.getElementById('txm-price').value),type:document.querySelector('input[name="txm-t"]:checked').value};
  await fetch('api/transactions.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'update',tx})});
  await loadTXs();
  closeTX();renderAccounting();toast('Record updated.','check-circle');
}
async function delTX(id){
  if(!confirm('Delete this record?'))return;
  await fetch('api/transactions.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'delete',id})});
  await loadTXs();
  renderAccounting();toast('Record deleted.','trash');
}

// ─── TOAST ───
function toast(msg,icon='check-circle'){const el=document.getElementById('toast');document.getElementById('toast-msg').textContent=msg;el.querySelector('i').className='fas fa-'+icon;el.classList.add('show');clearTimeout(el._t);el._t=setTimeout(()=>el.classList.remove('show'),3200);}

// ─── INIT ───
async function initAll(){
  initSelectors();
  await Promise.all([loadProducts(), loadOrders(), loadTXs(), loadShoppers(), loadSettings()]);
  renderOverview();
  initLiveSync();
}

// ─── REAL-TIME SYNC WITH shop.php ───
// shop.php and admin2.php now share the same MySQL database via the api/*.php
// endpoints. Since a real DB is shared across devices/browsers (not just tabs),
// polling is the sync mechanism — the old same-tab-only "storage" event doesn't
// apply here anymore.
let lastKnownPendingCount = null;

function initLiveSync() {
    // Baseline the pending count so we don't fire a false "new order" toast on load
    lastKnownPendingCount = getOrders().filter(o => o.status === 'pending').length;
}

async function refreshLiveData() {
    if (localStorage.getItem('hgf_admin_active') !== 'true') return;

    await loadOrders();
    const pend = getOrders().filter(o => o.status === 'pending').length;
    updateOrderBadge(pend);

    if (lastKnownPendingCount !== null && pend > lastKnownPendingCount) {
        const diff = pend - lastKnownPendingCount;
        toast(diff === 1 ? 'New order received!' : diff + ' new orders received!', 'bell');
    }
    lastKnownPendingCount = pend;

    // Re-render whatever section the admin is currently looking at
    if (currentAdminView === 'overview') renderOverview();
    else if (currentAdminView === 'products') { await loadProducts(); renderAdminProducts(); }
    else if (currentAdminView === 'orders') renderOrders();
    else if (currentAdminView === 'payments') renderPayments();
    else if (currentAdminView === 'shoppers') { await loadShoppers(); renderShoppers(); }
    else if (currentAdminView === 'accounting' || currentAdminView === 'ledger') { await loadTXs(); renderAccounting(); }
}

// Poll for changes made on shop.php — this is now the sole real-time mechanism
setInterval(refreshLiveData, 2000);

window.onload = function() {
  initAdminTheme();
  checkAdminSession();
  initAdminFoodBg();
};
    </script>
</body>

</html>