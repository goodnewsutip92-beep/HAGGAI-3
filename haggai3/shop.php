<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Haggai Global Foods | Shop</title>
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
            /* Sol de Minas warm gold soft tint */
            --border: rgba(242, 179, 7, 0.15);
            /* Elegant gold-accented thin border */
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
            --wa: #25D366;
        }
        
        body.light-theme {
            --ink: #e4e7ed;
            --deep: #F5F6F8;
            /* Nuvem light gray base */
            --surface: rgba(255, 255, 255, 0.94);
            --border: rgba(242, 179, 7, 0.2);
            --border-lt: rgba(242, 179, 7, 0.4);
            --t1: #0a0b0d;
            /* Azul Brant deep navy text */
            --t2: #2f4368;
            --t3: #64748b;
            --raised: rgba(242, 179, 7, 0.05);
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
            overflow-x: hidden;
            transition: background 0.3s, color 0.3s;
        }
        /* Clean printing styles for Tax Invoice Acquittal Receipts */
        
        @media print {
            body * {
                visibility: hidden !important;
            }
            #receipt-visual-overlay,
            #receipt-visual-overlay * {
                visibility: visible !important;
            }
            #receipt-visual-overlay {
                position: absolute !important;
                left: 0 !important;
                top: 0 !important;
                width: 100% !important;
                height: auto !important;
                background: #fff !important;
                color: #000 !important;
                display: block !important;
                z-index: 9999 !important;
            }
            .receipt-visual-btn-group,
            .close-btn,
            #toast,
            nav,
            .topnav,
            footer,
            .hero {
                display: none !important;
            }
            .receipt-visual {
                border: none !important;
                box-shadow: none !important;
                margin: 0 !important;
                padding: 20px !important;
                color: #111 !important;
            }
        }
        /* ── HIGH-VISIBILITY ANIMATED WATERMARK FOOD BACKGROUND ── */
        
        #food-bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
            opacity: 0.12;
            /* Visually distinct watermark layer */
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
        
        nav.topnav,
        #cart-drawer,
        #cart-backdrop,
        .overlay,
        .mwrap,
        footer.sf,
        .co-modal,
        .auth-modal-card {
            position: relative;
            z-index: 10;
        }
        
        .hero,
        .sec {
            position: relative;
            z-index: 5;
        }
        
         ::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }
        
         ::-webkit-scrollbar-track {
            background: var(--deep);
        }
        
         ::-webkit-scrollbar-thumb {
            background: var(--border);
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
            box-shadow: 0 0 0 3px rgba(242, 179, 7, 0.15);
        }
        
        input::placeholder,
        textarea::placeholder {
            color: var(--t3);
        }
        /* Buttons Configuration */
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 0.65rem 1.4rem;
            border-radius: 8px;
            font-family: 'Jost', sans-serif;
            font-size: 0.78rem;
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
            box-shadow: 0 0 10px rgba(242, 179, 7, 0.2);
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
        
        .btn-green {
            background: var(--wa);
            color: #fff;
        }
        
        .btn-green:hover {
            background: #1ebe5c;
        }
        
        .btn-fb {
            background: #1877F2;
            color: #fff;
        }
        
        .btn-fb:hover {
            background: #0f65d9;
        }
        
        .btn-goog {
            background: var(--raised);
            color: var(--t1);
            border: 1px solid var(--border);
        }
        
        .btn-goog:hover {
            border-color: var(--gold);
        }
        
        .overlay {
            position: fixed;
            inset: 0;
            z-index: 200;
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(14px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        
        .hidden {
            display: none !important;
        }
        
        .overlay.hidden {
            display: none !important;
        }
        /* TOAST */
        
        #toast {
            position: fixed;
            bottom: 1.5rem;
            left: 50%;
            transform: translateX(-50%) translateY(20px);
            background: var(--surface);
            border: 1px solid var(--border);
            border-left: 4px solid var(--gold);
            border-radius: 10px;
            padding: 0.75rem 1.25rem;
            font-size: 0.82rem;
            color: var(--t1);
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 700;
            opacity: 0;
            transition: opacity 0.3s, transform 0.3s;
            pointer-events: none;
            min-width: 280px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.5);
        }
        
        #toast.show {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }
        
        #toast i {
            color: var(--gold);
        }
        /* AUTHENTICATION SCHEME */
        
        .auth-modal-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            width: 100%;
            max-width: 400px;
            max-height: 88vh;
            overflow: hidden;
            box-shadow: 0 40px 100px rgba(0, 0, 0, 0.8);
            position: relative;
            display: flex;
            flex-direction: column;
        }
        
        .auth-modal-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
        }
        
        .auth-head {
            padding: 1.75rem 1.75rem 0;
            text-align: center;
            flex-shrink: 0;
        }
        
        .auth-logo-img {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            border: 1.5px solid var(--gold);
            object-fit: cover;
            margin: 0 auto 0.85rem;
            display: block;
        }
        
        .auth-head h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.55rem;
            font-weight: 500;
            margin-bottom: 0.3rem;
        }
        
        .auth-welcome {
            font-size: 0.8rem;
            color: var(--t2);
            line-height: 1.6;
            margin-bottom: 1.1rem;
        }
        
        .auth-tabs {
            display: flex;
            border-bottom: 1px solid var(--border);
        }
        
        .auth-tab {
            flex: 1;
            padding: 0.6rem;
            font-family: 'Jost', sans-serif;
            font-size: 0.68rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            font-weight: 500;
            background: none;
            border: none;
            color: var(--t3);
            cursor: pointer;
            transition: color 0.2s;
            border-bottom: 2px solid transparent;
            margin-bottom: -1px;
        }
        
        .auth-tab.active {
            color: var(--gold);
            border-bottom-color: var(--gold);
        }
        
        .auth-body {
            padding: 1.25rem 1.75rem 1.75rem;
            overflow-y: auto;
            flex: 1;
            min-height: 0;
        }
        
        .aform-field {
            display: flex;
            flex-direction: column;
            gap: 5px;
            margin-bottom: 0.85rem;
        }
        
        .aform-field label {
            font-size: 0.62rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--t3);
        }
        
        .aform-field input {
            padding: 0.7rem 0.95rem;
            width: 100%;
        }
        
        .divider-or {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin: 0.9rem 0;
            font-size: 0.65rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--t3);
        }
        
        .divider-or::before,
        .divider-or::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }
        
        .social-btn {
            width: 100%;
            justify-content: center;
            padding: 0.7rem;
            margin-bottom: 0.5rem;
        }
        
        .sg {
            width: 18px;
            height: 18px;
            margin-right: 6px;
        }
        /* GOOGLE PICKER DROPDOWN POPUP */
        
        .google-picker {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            width: 100%;
            max-width: 340px;
            padding: 1.5rem;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6);
            text-align: center;
        }
        
        .gp-title {
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--t2);
        }
        
        .gp-accounts {
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
        }
        
        .gp-acc-row {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0.6rem;
            background: var(--raised);
            border: 1px solid var(--border);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
            text-align: left;
        }
        
        .gp-acc-row:hover {
            border-color: var(--gold);
            background: rgba(242, 179, 7, 0.08);
        }
        
        .gp-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--gold);
            color: var(--deep);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.8rem;
        }
        
        .gp-name {
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--t1);
        }
        
        .gp-email {
            font-size: 0.68rem;
            color: var(--t3);
        }
        /* CART DRAWERS */
        
        #cart-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(4px);
            z-index: 98;
        }
        
        #cart-backdrop.open {
            display: block;
        }
        
        #cart-drawer {
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            width: 420px;
            max-width: 100vw;
            background: var(--surface);
            border-left: 1px solid var(--border);
            z-index: 99;
            display: flex;
            flex-direction: column;
            transform: translateX(100%);
            transition: transform 0.32s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        #cart-drawer.open {
            transform: translateX(0);
        }
        
        .cart-head {
            padding: 1.2rem 1.4rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .cart-head h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.3rem;
            font-weight: 500;
        }
        
        .cart-items {
            flex: 1;
            overflow-y: auto;
            padding: 1rem 1.4rem;
        }
        
        .cart-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 1rem 0;
            border-bottom: 1px solid var(--border);
        }
        
        .cart-item:last-child {
            border-bottom: none;
        }
        
        .ci-icon {
            width: 44px;
            height: 44px;
            border-radius: 8px;
            background: var(--raised);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
            overflow: hidden;
        }
        
        .ci-icon img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .ci-info {
            flex: 1;
        }
        
        .ci-name {
            font-size: 0.84rem;
            font-weight: 500;
            color: var(--t1);
            margin-bottom: 3px;
        }
        
        .ci-price {
            font-size: 0.75rem;
            color: var(--t3);
        }
        
        .ci-controls {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 0.5rem;
        }
        
        .qty-btn {
            width: 26px;
            height: 26px;
            border-radius: 6px;
            background: var(--raised);
            border: 1px solid var(--border);
            color: var(--t1);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            transition: all 0.15s;
        }
        
        .qty-btn:hover {
            border-color: var(--gold);
            color: var(--gold);
        }
        
        .qty-val {
            font-size: 0.82rem;
            font-weight: 500;
            min-width: 18px;
            text-align: center;
        }
        
        .ci-del {
            background: none;
            border: none;
            color: var(--t3);
            cursor: pointer;
            font-size: 0.82rem;
            margin-left: 4px;
            transition: color 0.2s;
        }
        
        .ci-del:hover {
            color: var(--red);
        }
        
        .ci-total {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--gold);
            white-space: nowrap;
        }
        
        .cart-footer {
            padding: 1.2rem 1.4rem;
            border-top: 1px solid var(--border);
        }
        
        .c-sum-row {
            display: flex;
            justify-content: space-between;
            font-size: 0.8rem;
            color: var(--t2);
            margin-bottom: 0.4rem;
        }
        
        .c-sum-row.total {
            font-size: 1rem;
            font-weight: 600;
            color: var(--t1);
            margin-top: 0.6rem;
            padding-top: 0.6rem;
            border-top: 1px solid var(--border);
        }
        
        .c-sum-row.total span:last-child {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.4rem;
            color: var(--gold);
        }
        /* NOTIFICATIONS DRAWER */
        
        #noti-drawer {
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            width: 420px;
            max-width: 100vw;
            background: var(--surface);
            border-left: 1px solid var(--border);
            z-index: 99;
            display: flex;
            flex-direction: column;
            transform: translateX(100%);
            transition: transform 0.32s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        #noti-drawer.open {
            transform: translateX(0);
        }
        
        .noti-items {
            flex: 1;
            overflow-y: auto;
            padding: 1rem 1.4rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .noti-card-item {
            background: var(--raised);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            transition: border-color 0.2s;
        }
        
        .noti-card-item:hover {
            border-color: var(--gold);
        }
        
        .noti-card-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--t1);
        }
        
        .noti-card-desc {
            font-size: 0.76rem;
            color: var(--t2);
            line-height: 1.5;
        }
        
        .noti-card-time {
            font-size: 0.65rem;
            color: var(--t3);
            align-self: flex-end;
        }
        
        .noti-actions-wrap {
            display: flex;
            gap: 8px;
            margin-top: 4px;
        }
        /* INVOICE SYSTEM OVERLAY */
        
        #receipt-visual-overlay {
            position: fixed;
            inset: 0;
            z-index: 500;
            background: rgba(0, 0, 0, 0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        
        .receipt-visual {
            background: #fff;
            color: #111;
            border-radius: 8px;
            max-width: 380px;
            width: 100%;
            padding: 1.5rem;
            font-family: monospace;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.5);
        }
        
        .receipt-visual h4 {
            text-align: center;
            font-size: 1.1rem;
            font-weight: 800;
            margin-bottom: 5px;
        }
        
        .receipt-row {
            display: flex;
            justify-content: space-between;
            font-size: 0.75rem;
            margin-bottom: 4px;
        }
        /* CHECKOUT SCHEME */
        
        .co-modal {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            width: 100%;
            max-width: 520px;
            max-height: 92vh;
            overflow-y: auto;
            box-shadow: 0 40px 100px rgba(0, 0, 0, 0.8);
        }
        
        .co-head {
            padding: 1.4rem 1.6rem;
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            background: var(--surface);
            z-index: 2;
        }
        
        .co-head h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .co-head h3 i {
            color: var(--gold);
            font-size: 1rem;
        }
        
        .co-body {
            padding: 1.4rem 1.6rem;
        }
        
        .sec-label {
            font-size: 0.62rem;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--t3);
            margin-bottom: 0.75rem;
            margin-top: 1.25rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .sec-label::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
        }
        
        .ff {
            display: flex;
            flex-direction: column;
            gap: 5px;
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
            padding: 0.7rem 0.9rem;
            width: 100%;
        }
        
        .ff textarea {
            resize: vertical;
            min-height: 70px;
        }
        
        .or-review {
            background: var(--raised);
            border-radius: 10px;
            padding: 1rem;
            border: 1px solid var(--border);
            margin: 0.5rem 0;
        }
        
        .or-item {
            display: flex;
            justify-content: space-between;
            font-size: 0.8rem;
            color: var(--t2);
            padding: 0.35rem 0;
        }
        
        .or-total {
            display: flex;
            justify-content: space-between;
            font-weight: 600;
            color: var(--t1);
            padding-top: 0.5rem;
            margin-top: 0.5rem;
            border-top: 1px solid var(--border);
        }
        
        .or-total span:last-child {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.25rem;
            color: var(--gold);
        }
        
        .pay-box {
            background: rgba(242, 179, 7, 0.06);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.25rem;
            margin: 1rem 0;
            text-align: center;
        }
        
        .pay-box .bank {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.6rem;
            font-weight: 600;
            color: var(--gold);
            margin: 0.25rem 0;
        }
        
        .pay-box .acct {
            font-size: 1.9rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            color: var(--t1);
        }
        
        .pay-box .holder {
            font-size: 0.78rem;
            color: var(--t2);
            margin-top: 0.25rem;
        }
        
        .copy-btn {
            background: var(--raised);
            border: 1px solid var(--border);
            color: var(--t2);
            border-radius: 7px;
            padding: 0.4rem 0.8rem;
            font-size: 0.7rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-top: 0.5rem;
            transition: all 0.2s;
            font-family: 'Jost', sans-serif;
        }
        
        .copy-btn:hover {
            border-color: var(--gold);
            color: var(--gold);
        }
        
        .pf-upload {
            border: 2px dashed var(--border);
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.2s;
        }
        
        .pf-upload:hover {
            border-color: var(--gold);
        }
        
        .pf-upload i {
            font-size: 1.5rem;
            color: var(--t3);
            display: block;
            margin-bottom: 0.5rem;
        }
        
        .pf-upload p {
            font-size: 0.78rem;
            color: var(--t3);
        }
        
        .pf-upload input {
            display: none;
        }
        
        .steps {
            display: flex;
            margin-bottom: 1.5rem;
        }
        
        .step {
            flex: 1;
            text-align: center;
            padding: 0.5rem;
            font-size: 0.65rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--t3);
            border-bottom: 2px solid var(--border);
            transition: all 0.2s;
        }
        
        .step.active {
            color: var(--gold);
            border-bottom-color: var(--gold);
        }
        
        .step.done {
            color: var(--green);
            border-bottom-color: var(--green);
        }
        
        .succ-screen {
            text-align: center;
            padding: 2rem 1rem;
        }
        
        .succ-icon {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: rgba(62, 207, 142, 0.12);
            border: 2px solid var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.8rem;
            color: var(--gold);
        }
        
        .succ-screen h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }
        
        .succ-screen p {
            font-size: 0.82rem;
            color: var(--t2);
            line-height: 1.7;
            max-width: 340px;
            margin: 0 auto 1.5rem;
        }
        /* NAVBAR */
        
        nav.topnav {
            position: sticky;
            top: 0;
            z-index: 50;
            background: rgba(5, 5, 6, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 0.8rem 1.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.6rem;
        }
        
        .nav-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }
        
        .nav-logo {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1.5px solid var(--gold);
            object-fit: cover;
        }
        
        .nav-brandname {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--gold);
        }
        
        .nav-tagline {
            font-size: 0.55rem;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--t3);
        }
        
        .nav-mid {
            flex: 1;
            max-width: 260px;
            margin: 0 0.5rem;
        }
        
        .nav-search {
            padding: 0.5rem 0.85rem;
            width: 100%;
        }
        
        .nav-right {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            flex-shrink: 0;
        }
        
        .icon-btn {
            background: var(--raised);
            border: 1px solid var(--border);
            color: var(--t2);
            border-radius: 9px;
            padding: 0.48rem 0.8rem;
            cursor: pointer;
            font-family: 'Jost', sans-serif;
            font-size: 0.75rem;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
            white-space: nowrap;
        }
        
        .icon-btn:hover {
            border-color: var(--gold);
            color: var(--gold);
        }
        
        .acct-btn {
            background: var(--raised);
            border: 1px solid var(--border);
            color: var(--t1);
            border-radius: 10px;
            padding: 0.48rem 0.8rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 7px;
            font-family: 'Jost', sans-serif;
            font-size: 0.78rem;
            transition: all 0.2s;
            white-space: nowrap;
        }
        
        .acct-btn:hover {
            border-color: var(--gold);
            color: var(--gold);
        }
        
        .av {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--gold-dk), var(--gold));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.68rem;
            font-weight: 700;
            color: var(--deep);
            flex-shrink: 0;
        }
        
        .acct-dropdown {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            width: 270px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: 0 16px 50px rgba(0, 0, 0, 0.65);
            z-index: 100;
            overflow: hidden;
            opacity: 0;
            transform: translateY(-8px);
            pointer-events: none;
            transition: opacity 0.2s, transform 0.2s;
        }
        
        .acct-dropdown.open {
            opacity: 1;
            transform: translateY(0);
            pointer-events: all;
        }
        
        .dd-head {
            padding: 0.95rem 1.1rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .dd-av-lg {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--gold-dk), var(--gold));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            font-weight: 700;
            color: var(--deep);
            flex-shrink: 0;
        }
        
        .dd-name {
            font-weight: 500;
            font-size: 0.86rem;
            color: var(--t1);
        }
        
        .dd-email {
            font-size: 0.7rem;
            color: var(--t3);
            margin-top: 1px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            max-width: 170px;
        }
        
        .dd-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0.7rem 1.1rem;
            font-size: 0.8rem;
            color: var(--t2);
            cursor: pointer;
            transition: background 0.15s;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            font-family: 'Jost', sans-serif;
        }
        
        .dd-item i {
            width: 15px;
            text-align: center;
            color: var(--t3);
            font-size: 0.78rem;
        }
        
        .dd-item:hover {
            background: var(--raised);
            color: var(--t1);
        }
        
        .dd-item.red {
            color: var(--red);
        }
        
        .dd-item.red i {
            color: var(--red);
        }
        
        .dd-divider {
            height: 1px;
            background: var(--border);
            margin: 0.2rem 0;
        }
        
        .cart-btn {
            position: relative;
            background: var(--raised);
            border: 1px solid var(--border);
            color: var(--t1);
            border-radius: 9px;
            padding: 0.48rem 0.8rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 7px;
            font-family: 'Jost', sans-serif;
            font-size: 0.75rem;
            transition: border-color 0.2s;
        }
        
        .cart-btn:hover {
            border-color: var(--gold);
            color: var(--gold);
        }
        
        .cart-count {
            position: absolute;
            top: -7px;
            right: -7px;
            background: var(--gold);
            color: var(--deep);
            border-radius: 99px;
            font-size: 0.6rem;
            font-weight: 700;
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 6px var(--gold);
        }
        /* HERO */
        
        .hero {
            padding: 5rem 2rem 4rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse 80% 60% at 50% 0%, rgba(242, 179, 7, 0.07), transparent 70%);
            pointer-events: none;
        }
        
        .hero-eye {
            font-size: 0.65rem;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 1rem;
        }
        
        .hero h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2.4rem, 6vw, 4.5rem);
            font-weight: 400;
            line-height: 1.1;
            margin-bottom: 1rem;
        }
        
        .hero h1 em {
            color: var(--gold);
            font-style: italic;
        }
        
        .hero-sub {
            font-size: 0.9rem;
            color: var(--t2);
            max-width: 480px;
            margin: 0 auto 2rem;
            line-height: 1.7;
        }
        
        .pills {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            justify-content: center;
        }
        
        .pill {
            padding: 0.35rem 0.9rem;
            border-radius: 99px;
            font-size: 0.7rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            font-weight: 500;
            background: var(--raised);
            border: 1px solid var(--border);
            color: var(--t2);
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .pill:hover,
        .pill.active {
            background: rgba(242, 179, 7, 0.12);
            border-color: var(--gold);
            color: var(--gold);
        }
        /* PRODUCTS CATALOG ROW */
        
        .sec {
            padding: 2rem 2rem 3rem;
        }
        
        .sec-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .sec-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.6rem;
            font-weight: 500;
        }
        
        .sec-title span {
            color: var(--gold);
        }
        /* GLOW AND ZOOM CARD EFFECTS */
        
        .pgrid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
            gap: 1.25rem;
        }
        
        .pcard {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
            transition: transform 0.4s cubic-bezier(0.165, 0.84, 0.44, 1), border-color 0.4s, box-shadow 0.4s;
            position: relative;
        }
        
        .pcard:hover {
            transform: translateY(-8px) scale(1.03);
            border-color: var(--gold);
            box-shadow: 0 15px 35px rgba(242, 179, 7, 0.25), inset 0 0 15px rgba(242, 179, 7, 0.08);
        }
        
        .pimg {
            width: 100%;
            height: 160px;
            background: var(--raised);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        .pimg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }
        
        .pcard:hover .pimg img {
            transform: scale(1.1);
        }
        
        .pemoji {
            font-size: 3.5rem;
            line-height: 1;
            transition: transform 0.4s ease;
        }
        
        .pcard:hover .pemoji {
            transform: scale(1.15) rotate(5deg);
        }
        
        .pbadge {
            position: absolute;
            top: 8px;
            left: 8px;
            background: var(--gold);
            color: var(--deep);
            border-radius: 99px;
            font-size: 0.6rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 2px 8px;
        }
        
        .pbadge.out {
            background: var(--t3);
            color: var(--t1);
        }
        
        .pinfo {
            padding: 1rem;
        }
        
        .pname {
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--t1);
            margin-bottom: 0.25rem;
        }
        
        .pdesc {
            font-size: 0.73rem;
            color: var(--t3);
            line-height: 1.5;
            margin-bottom: 0.75rem;
        }
        
        .pfoot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
        }
        
        .pprice {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.35rem;
            font-weight: 600;
            color: var(--gold);
        }
        
        .pprice span {
            font-size: 0.68rem;
            font-family: 'Jost', sans-serif;
            font-weight: 400;
            color: var(--t3);
        }
        
        .padd {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: rgba(242, 179, 7, 0.12);
            border: 1px solid rgba(242, 179, 7, 0.3);
            color: var(--gold);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            transition: all 0.2s;
            flex-shrink: 0;
        }
        
        .padd:hover {
            background: var(--gold);
            color: var(--deep);
        }
        
        .padd:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }
        
        .empty-st {
            padding: 4rem 2rem;
            text-align: center;
            color: var(--t3);
        }
        
        .empty-st i {
            font-size: 2.5rem;
            display: block;
            margin-bottom: 1rem;
            opacity: 0.3;
        }
        /* MARQUEE BAR */
        
        .mwrap {
            background: var(--gold);
            padding: 0.45rem 0;
            overflow: hidden;
        }
        
        .minner {
            display: flex;
            gap: 2rem;
            white-space: nowrap;
            animation: marquee 22s linear infinite;
        }
        
        .mitem {
            font-size: 0.68rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--deep);
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }
        
        @keyframes marquee {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-50%);
            }
        }
        /* FOOTER SYSTEM */
        
        footer.sf {
            background: var(--deep);
            border-top: 1px solid var(--border);
            padding: 2.5rem 2rem 1.5rem;
        }
        
        .fg {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .fb .bn {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.4rem;
            font-weight: 600;
            color: var(--gold);
            margin-bottom: 0.5rem;
        }
        
        .fb p {
            font-size: 0.78rem;
            color: var(--t3);
            line-height: 1.7;
        }
        
        .fc h4 {
            font-size: 0.65rem;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--t3);
            margin-bottom: 0.9rem;
        }
        
        .fc a {
            display: block;
            font-size: 0.8rem;
            color: var(--t2);
            text-decoration: none;
            margin-bottom: 0.5rem;
            transition: color 0.2s;
        }
        
        .fc a:hover {
            color: var(--gold);
        }
        
        .fcp {
            text-align: center;
            font-size: 0.65rem;
            letter-spacing: 0.1;
            text-transform: uppercase;
            color: var(--t3);
            border-top: 1px solid var(--border);
            padding-top: 1rem;
        }
        
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .fade-up {
            animation: fadeUp 0.35s ease-out both;
        }
        
        @media (max-width: 768px) {
            nav.topnav {
                padding: 0.7rem 0.9rem;
                gap: 0.4rem;
            }
            .nav-mid {
                display: none;
            }
            .mobile-search-btn {
                display: flex !important;
            }
            .nav-tagline {
                display: none;
            }
            .nav-brandname {
                font-size: 1.1rem;
            }
            .hero {
                padding: 3rem 1rem 2rem;
            }
            .sec {
                padding: 1.5rem 1rem 2rem;
            }
            .pgrid {
                grid-template-columns: repeat(auto-fill, minmax(155px, 1fr));
                gap: 1rem;
            }
            #cart-drawer,
            #noti-drawer {
                width: 100vw;
            }
            .form-grid {
                grid-template-columns: 1fr;
            }
            .fg {
                grid-template-columns: 1fr;
            }
        }
        
        .mobile-search-btn {
            display: none;
        }
        
        .mobile-search-wrap {
            padding: 0.65rem 0.9rem;
            background: rgba(5, 5, 6, 0.95);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 49;
        }
        
        @media (max-width: 400px) {
            nav.topnav {
                padding: 0.6rem 0.6rem;
                gap: 0.3rem;
            }
            .nav-logo {
                width: 32px;
                height: 32px;
            }
            .nav-brandname {
                font-size: 0.95rem;
            }
            .nav-right {
                gap: 0.3rem;
            }
            .icon-btn {
                padding: 0.42rem 0.55rem;
            }
            .cart-btn {
                padding: 0.42rem 0.6rem;
            }
        }
    </style>
</head>

<body>
    <div id="toast"><i class="fas fa-check-circle"></i><span id="toast-msg"></span></div>
    <div id="food-bg"></div>

    <!-- RECEIPT VISUAL PRESENTATION MODULE -->
    <div class="overlay hidden" id="receipt-visual-overlay">
        <div id="receipt-visual-body"></div>
    </div>

    <!-- CART BACKDROP / DRAWERS -->
    <div id="cart-backdrop" onclick="closeCart(); closeNotiDrawer();"></div>
    <div id="cart-drawer">
        <div class="cart-head">
            <h3><i class="fas fa-shopping-basket" style="color:var(--gold); font-size:0.9rem"></i> &nbsp;My Cart</h3>
            <button class="close-btn" onclick="closeCart()"><i class="fas fa-times"></i></button>
        </div>
        <div class="cart-items" id="cart-items-list"></div>
        <div class="cart-footer">
            <div class="c-sum-row"><span>Subtotal</span><span id="cart-sub">₦0</span></div>
            <div class="c-sum-row"><span>Delivery</span><span>Calculated at checkout</span></div>
            <div class="c-sum-row total"><span>Total</span><span id="cart-total">₦0</span></div>
            <button class="btn btn-gold" style="width:100%; justify-content:center; padding:0.85rem; margin-top:1rem" onclick="openCheckout()"><i class="fas fa-lock"></i> Proceed to Checkout</button>
        </div>
    </div>

    <!-- NOTIFICATIONS DRAWERS -->
    <div id="noti-drawer">
        <div class="cart-head">
            <h3><i class="fas fa-bell" style="color:var(--gold); font-size:0.9rem"></i> &nbsp;System Notifications</h3>
            <button class="close-btn" onclick="closeNotiDrawer()"><i class="fas fa-times"></i></button>
        </div>
        <div class="noti-items" id="noti-items-list"></div>
    </div>

    <!-- AUTHENTICATION DIALOG MATRIX -->
    <div class="overlay hidden" id="auth-overlay">
        <div class="auth-modal-card fade-up">
            <div class="auth-head">
                <img src="haggai_logo2.jpg" alt="HGF" class="auth-logo-img" onerror="this.style.display='none'">
                <h2>Haggai Global</h2>
                <p class="auth-welcome">Verify your details to secure structural pricing profiles.</p>
                <div class="auth-tabs">
                    <button class="auth-tab active" id="atab-login" onclick="authTab('login')">Sign In</button>
                    <button class="auth-tab" id="atab-signup" onclick="authTab('signup')">Register</button>
                </div>
            </div>
            <div class="auth-body">
                <!-- LOGIN TAB -->
                <div id="av-login">
                    <div class="aform-field"><label>Email or Phone Number</label><input type="text" id="li-id" placeholder="you@email.com or 08012345678"></div>
                    <div class="aform-field"><label>Password</label><input type="password" id="li-pass" placeholder="••••••••" onkeypress="if(event.key==='Enter')doLogin()"></div>
                    <button class="btn btn-gold" style="width:100%; justify-content:center; padding:0.78rem; margin-bottom:0.5rem" onclick="doLogin()">Sign In &nbsp;<i class="fas fa-arrow-right"></i></button>
                    <button class="btn btn-ghost" style="width:100%; justify-content:center; font-size:0.7rem" onclick="closeAuthModal()">Cancel</button>
                    <div class="divider-or">or continue with</div>
                    <button class="btn btn-goog social-btn" onclick="openGooglePicker()"><svg class="sg" viewBox="0 0 24 24" style="width:18px;height:18px;"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>Google</button>
                    <button class="btn btn-fb social-btn" onclick="socialLogin('Facebook')"><i class="fab fa-facebook-f" style="margin-right:6px"></i> Facebook</button>
                    <p style="text-align:center; font-size:0.72rem; color:var(--t2); margin-top:0.9rem">Don't have an account? <a href="javascript:void(0)" onclick="authTab('signup')" style="color:var(--gold); font-weight:600; text-decoration:none">Register here</a></p>
                </div>
                <!-- REGISTER TAB -->
                <div id="av-signup" class="hidden">
                    <div class="aform-field"><label>Full Name *</label><input type="text" id="su-name" placeholder="John Eze"></div>
                    <div class="aform-field"><label>Email Address *</label><input type="email" id="su-email" placeholder="you@email.com"></div>
                    <div class="aform-field"><label>Phone Number *</label><input type="tel" id="su-phone" placeholder="08012345678"></div>
                    <div class="aform-field"><label>Password *</label><input type="password" id="su-pass" placeholder="Create a password"></div>
                    <button class="btn btn-gold" style="width:100%; justify-content:center; padding:0.78rem; margin-bottom:0.5rem" onclick="doSignup()">Create Account &nbsp;<i class="fas fa-arrow-right"></i></button>
                    <button class="btn btn-ghost" style="width:100%; justify-content:center; font-size:0.7rem" onclick="closeAuthModal()">Cancel</button>
                    <p style="text-align:center; font-size:0.72rem; color:var(--t2); margin-top:0.9rem">Already have an account? <a href="javascript:void(0)" onclick="authTab('login')" style="color:var(--gold); font-weight:600; text-decoration:none">Login here</a></p>
                </div>
            </div>
        </div>
    </div>

    <!-- SIMULATED GOOGLE ACCOUNT PICKER POPUP -->
    <div class="overlay hidden" id="google-picker-overlay">
        <div class="google-picker fade-up">
            <div class="gp-title">Sign in with Google</div>
            <div class="gp-accounts">
                <div class="gp-acc-row" onclick="chooseGoogleAccount('Amadi Chinemerem', 'amadi.chine@gmail.com')">
                    <div class="gp-avatar">AC</div>
                    <div>
                        <div class="gp-name">Amadi Chinemerem</div>
                        <div class="gp-email">amadi.chine@gmail.com</div>
                    </div>
                </div>
                <div class="gp-acc-row" onclick="chooseGoogleAccount('Precious Edoreh', 'precious.hgf@gmail.com')">
                    <div class="gp-avatar">PE</div>
                    <div>
                        <div class="gp-name">Precious Edoreh</div>
                        <div class="gp-email">precious.hgf@gmail.com</div>
                    </div>
                </div>
            </div>
            <button class="btn btn-ghost" style="margin-top:1.2rem; width:100%; justify-content:center;" onclick="closeGooglePicker()">Cancel</button>
        </div>
    </div>

    <!-- HISTORY DIALOG SYSTEM -->
    <div class="overlay hidden" id="history-overlay">
        <div class="hist-modal fade-up">
            <div class="modal-top">
                <h3><i class="fas fa-receipt"></i> Order History</h3>
                <button class="close-btn" onclick="closeHistoryModal()"><i class="fas fa-times"></i></button>
            </div>
            <div class="hist-body" id="history-body"></div>
        </div>
    </div>

    <!-- HELP MODAL -->
    <div class="overlay hidden" id="help-overlay">
        <div class="help-modal fade-up">
            <div class="modal-top">
                <h3><i class="fas fa-headset"></i> Support Desk</h3>
                <button class="close-btn" onclick="closeHelpModal()"><i class="fas fa-times"></i></button>
            </div>
            <div class="help-body" style="padding:1.4rem">
                <p style="font-size:0.8rem; color:var(--t2); margin-bottom:1.25rem; line-height:1.6">Need help with an order or product? Reach us below — we respond quickly.</p>
                <a class="help-opt" href="https://wa.me/2347049032998" target="_blank" style="display:flex; align-items:center; gap:14px; padding:0.95rem 1rem; border-radius:12px; border:1px solid var(--border); text-decoration:none; margin-bottom:0.75rem">
                    <div class="ho-icon" style="background:rgba(37,211,102,0.12); color:var(--wa); width:42px; height:42px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:1.1rem; flex-shrink:0"><i class="fab fa-whatsapp" style="font-size:1.3rem"></i></div>
                    <div>
                        <div class="ho-title" style="font-size:0.84rem; font-weight:500; color:var(--t1); margin-bottom:2px">WhatsApp Us</div>
                        <div class="ho-sub" style="font-size:0.72rem; color:var(--t3)">+234 704 903 2998 — fastest response</div>
                    </div>
                    <i class="fas fa-chevron-right" style="color:var(--t3); font-size:0.72rem; margin-left:auto"></i>
                </a>
                <a class="help-opt" href="tel:07049032998" style="display:flex; align-items:center; gap:14px; padding:0.95rem 1rem; border-radius:12px; border:1px solid var(--border); text-decoration:none; margin-bottom:0.75rem">
                    <div class="ho-icon" style="background:rgba(242,179,7,0.1); color:var(--gold); width:42px; height:42px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:1.1rem; flex-shrink:0"><i class="fas fa-phone"></i></div>
                    <div>
                        <div class="ho-title" style="font-size:0.84rem; font-weight:500; color:var(--t1); margin-bottom:2px">Call Us</div>
                        <div class="ho-sub" style="font-size:0.72rem; color:var(--t3)">07049032998 — Mon–Sat, 8am–7pm</div>
                    </div>
                    <i class="fas fa-chevron-right" style="color:var(--t3); font-size:0.72rem; margin-left:auto"></i>
                </a>
                <button class="btn btn-ghost" style="width:100%; justify-content:center; margin-top:0.25rem" onclick="closeHelpModal()">Close</button>
            </div>
        </div>
    </div>

    <!-- SECURE BANK TRANSACTION SETTLEMENT GATEWAY -->
    <div class="overlay hidden" id="checkout-overlay">
        <div class="co-modal fade-up">
            <div class="co-head">
                <h3><i class="fas fa-lock" style="color: var(--gold)"></i> Secure Settlement</h3>
                <div class="steps" style="margin-top:.75rem;margin-bottom:0">
                    <div class="step active" id="step1">1. Details</div>
                    <div class="step" id="step2">2. Payment</div>
                    <div class="step" id="step3">3. Confirm</div>
                </div>
            </div>
            <div class="co-body">
                <div id="co-s1">
                    <div class="sec-label">Your Information</div>
                    <div class="form-grid">
                        <div class="ff"><label>Full Name *</label><input type="text" id="co-name" placeholder="e.g. John Eze"></div>
                        <div class="ff"><label>Phone *</label><input type="tel" id="co-phone" placeholder="08012345678"></div>
                    </div>
                    <div class="ff" style="margin-top:.75rem"><label>Email</label><input type="email" id="co-email" placeholder="optional – for receipt"></div>
                    <div class="sec-label">Delivery Address</div>
                    <div class="ff"><label>Street Address *</label><input type="text" id="co-street" placeholder="House no., street name"></div>
                    <div class="form-grid" style="margin-top:.75rem">
                        <div class="ff"><label>City / Area *</label><input type="text" id="co-city" placeholder="e.g. Rumuola"></div>
                        <div class="ff"><label>State</label><input type="text" id="co-state" value="Rivers State"></div>
                    </div>
                    <div class="ff" style="margin-top:.75rem"><label>Delivery Note</label><textarea id="co-note" placeholder="Special instructions…"></textarea></div>
                    <div style="margin-top:1.25rem">
                        <button class="btn btn-gold" style="width:100%;justify-content:center;padding:.8rem" onclick="goStep(2)">Continue to Payment <i class="fas fa-arrow-right"></i></button>
                        <button class="btn btn-ghost" style="width:100%;justify-content:center;margin-top:.5rem" onclick="closeCheckout()">Cancel</button>
                    </div>
                </div>
                <div id="co-s2" class="hidden">
                    <div class="sec-label">Order Summary</div>
                    <div class="or-review" id="co-review"></div>
                    <div class="sec-label">Payment Details</div>
                    <div class="pay-box">
                        <div style="font-size:.7rem;letter-spacing:.14em;text-transform:uppercase;color:var(--t3);margin-bottom:.4rem">Transfer to this account</div>
                        <div class="bank" id="set-bank-lbl">OPay</div>
                        <div class="acct" id="set-acct-lbl">8140788942</div>
                        <div class="holder">Account Name: <strong style="color:var(--t1)">HAGGAI GLOBAL FOODS</strong></div>
                        <button class="copy-btn" onclick="copyAcct()"><i class="fas fa-copy"></i> Copy Account Number</button>
                    </div>
                    <p style="font-size:.75rem;color:var(--t2);line-height:1.6;margin:.5rem 0 1rem">After transferring, upload your payment proof so we can verify quickly.</p>
                    <div class="sec-label">Upload Payment Proof</div>
                    <div class="pf-upload" onclick="document.getElementById('pf').click()">
                        <input type="file" id="pf" accept="image/*" onchange="handleProof(this)">
                        <i class="fas fa-cloud-upload-alt" style="color: var(--gold)"></i>
                        <p id="pf-label">Tap to upload screenshot / receipt</p>
                    </div>
                    <div style="display:flex;gap:.75rem;margin-top:1.25rem">
                        <button class="btn btn-ghost" style="flex:1;justify-content:center" onclick="goStep(1)"><i class="fas fa-arrow-left"></i> Back</button>
                        <button class="btn btn-gold" style="flex:2;justify-content:center" onclick="goStep(3)">Confirm Order <i class="fas fa-check"></i></button>
                    </div>
                </div>
                <div id="co-s3" class="hidden">
                    <div class="succ-screen fade-up">
                        <div class="succ-icon" style="background: rgba(168,255,0,0.1); border-color: var(--gold); color: var(--gold)"><i class="fas fa-check"></i></div>
                        <h3>Order Submitted!</h3>
                        <p>Thank you! Your order is pending payment verification. We'll contact you shortly once confirmed.</p>
                        <button class="btn btn-green" style="justify-content:center;width:100%;padding:.8rem;margin-bottom:.75rem" onclick="openWA()"><i class="fab fa-whatsapp" style="font-size:1rem"></i> Chat Us on WhatsApp</button>
                        <button class="btn btn-ghost" style="justify-content:center;width:100%" onclick="closeCheckout()">Continue Shopping</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TOP HEADER -->
    <nav class="topnav">
        <div class="nav-brand">
            <img src="haggai_logo2.jpg" alt="HGF" class="nav-logo" onerror="this.style.display='none'">
            <div>
                <div class="nav-brandname">Haggai Global</div>
                <div class="nav-tagline">Affordable Quality, Everyday</div>
            </div>
        </div>
        <div class="nav-mid"><input type="search" class="nav-search" placeholder="Search products…" oninput="filterProducts(this.value)"></div>
        <div class="nav-right">
            <button class="icon-btn" onclick="toggleTheme()" id="theme-btn" title="Toggle Theme Modes" style="padding: 0.5rem 0.65rem;">
      <i id="theme-icon" class="fas fa-moon"></i>
    </button>
            <!-- Mobile Search Toggle (hidden on desktop, replaces the search bar on small screens) -->
            <button class="icon-btn mobile-search-btn" onclick="toggleMobileSearch()" title="Search" style="padding: 0.5rem 0.65rem;">
      <i class="fas fa-search"></i>
    </button>
            <!-- Sign In -->
            <button class="icon-btn" id="signin-btn" onclick="openAuthModal('login')">
      <i class="fas fa-user"></i>
    </button>
            <!-- My Account -->
            <div class="acct-wrap hidden" id="acct-wrap">
                <button class="acct-btn" onclick="toggleDd()">
        <div class="av" id="av-nav">?</div>
        <span id="an-nav" style="display:none"></span> <!-- Hidden text, keeping code footprint intact -->
        <i class="fas fa-chevron-down" style="font-size:.58rem;transition:transform .2s" id="dd-chev"></i>
      </button>
                <div class="acct-dropdown" id="acct-dd">
                    <div class="dd-head">
                        <div class="dd-av-lg" id="av-dd">?</div>
                        <div>
                            <div class="dd-name" id="dn-dd">—</div>
                            <div class="dd-email" id="de-dd">—</div>
                        </div>
                    </div>
                    <button class="dd-item" onclick="openHistoryModal();closeDd()"><i class="fas fa-receipt"></i> My Order History</button>
                    <div class="dd-divider"></div>
                    <button class="dd-item red" onclick="doLogout()"><i class="fas fa-sign-out-alt"></i> Logout</button>
                </div>
            </div>
            <!-- Notifications Tracker -->
            <button class="icon-btn" onclick="toggleNotiDrawer()" style="position: relative; padding: 0.5rem 0.65rem;">
      <i class="fas fa-bell"></i>
      <span class="cart-count" id="noti-count-badge" style="background:var(--gold); display:none;">0</span>
    </button>
            <!-- Help -->
            <button class="icon-btn" onclick="openHelpModal()" style="padding: 0.5rem 0.65rem;">
      <i class="fas fa-headset"></i>
    </button>
            <!-- Cart -->
            <button class="cart-btn" onclick="openCart()">
      <i class="fas fa-shopping-basket"></i>
      <span class="cart-count" id="cart-count">0</span>
    </button>
        </div>
    </nav>

    <!-- MOBILE SEARCH BAR (toggled by the search icon on small screens) -->
    <div class="mobile-search-wrap hidden" id="mobile-search-wrap">
        <input type="search" class="nav-search" placeholder="Search products…" oninput="filterProducts(this.value)" style="width:100%">
    </div>

    <!-- MARQUEE BAR -->
    <div class="mwrap">
        <div class="minner">
            <span class="mitem"><i class="fas fa-star"></i> Fresh Quality Foodstuff</span>
            <span class="mitem"><i class="fas fa-truck"></i> Delivery Available in Port Harcourt</span>
            <span class="mitem"><i class="fas fa-leaf"></i> Rice · Beans · Yam · Garri · Groundnut</span>
            <span class="mitem"><i class="fas fa-phone"></i> Call: 07049032998</span>
            <span class="mitem"><i class="fas fa-star"></i> Fresh Quality Foodstuff</span>
            <span class="mitem"><i class="fas fa-truck"></i> Delivery Available in Port Harcourt</span>
            <span class="mitem"><i class="fas fa-leaf"></i> Rice · Beans · Yam · Garri · Groundnut</span>
            <span class="mitem"><i class="fas fa-phone"></i> Call: 07049032998</span>
        </div>
    </div>

    <!-- HERO INTRO -->
    <section class="hero fade-up">
        <div class="hero-eye">Haggai Global Foods — Port Harcourt</div>
        <h1>Fresh Foodstuff.<br><em>Everyday Value.</em></h1>
        <p class="hero-sub">Quality grains, tubers, and essentials delivered directly to your door. Order securely, eat fresh.</p>
        <div class="pills">
            <div class="pill active" onclick="filterCat('all')">All Products</div>
            <div class="pill" onclick="filterCat('grains')">Grains & Legumes</div>
            <div class="pill" onclick="filterCat('tubers')">Tubers</div>
            <div class="pill" onclick="filterCat('oil')">Oils & Seasoning</div>
            <div class="pill" onclick="filterCat('other')">Others</div>
        </div>
    </section>

    <!-- PRODUCT CATALOG -->
    <section class="sec">
        <div class="sec-head">
            <h2 class="sec-title">Our <span>Products</span></h2><span style="font-size:.72rem;color:var(--t2)" id="pcount"></span></div>
        <div class="pgrid" id="pgrid"></div>
    </section>

    <!-- BENEFITS SECTION -->
    <section class="sec" style="background:rgba(1, 33, 10, 0.4); border-top:1px solid var(--border); border-bottom:1px solid var(--border)">
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:2rem; max-width:900px; margin:0 auto; text-align:center">
            <div>
                <div style="font-size:2rem;margin-bottom:.75rem">🌾</div>
                <div style="font-family:'Cormorant Garamond',serif;font-size:1.1rem;font-weight:700;color:var(--gold);margin-bottom:.4rem">Fresh & Quality</div>
                <p style="font-size:.78rem;color:var(--t2);line-height:1.6">Every product sourced and verified for freshness before it reaches you.</p>
            </div>
            <div>
                <div style="font-size:2rem;margin-bottom:.75rem">🚚</div>
                <div style="font-family:'Cormorant Garamond',serif;font-size:1.1rem;font-weight:700;color:var(--gold);margin-bottom:.4rem">PH Delivery</div>
                <p style="font-size:.78rem;color:var(--t2);line-height:1.6">Same-day and next-day delivery across Port Harcourt and environs.</p>
            </div>
            <div>
                <div style="font-size:2rem;margin-bottom:.75rem">💳</div>
                <div style="font-family:'Cormorant Garamond',serif;font-size:1.1rem;font-weight:700;color:var(--gold);margin-bottom:.4rem">Easy Payment</div>
                <p style="font-size:.78rem;color:var(--t2);line-height:1.6">Pay by bank transfer to OPay and upload your proof — simple and safe.</p>
            </div>
            <div>
                <div style="font-size:2rem;margin-bottom:.75rem">📞</div>
                <div style="font-family:'Cormorant Garamond',serif;font-size:1.1rem;font-weight:700;color:var(--gold);margin-bottom:.4rem">Direct Support</div>
                <p style="font-size:.78rem;color:var(--t2);line-height:1.6">Reach us on WhatsApp or phone. Real humans, real answers.</p>
            </div>
        </div>
    </section>

    <!-- FOOTER SYSTEM -->
    <footer class="sf">
        <div class="fg">
            <div class="fb">
                <div class="bn">Haggai Global Foods</div>
                <p>Your trusted source for affordable, quality foodstuff in Port Harcourt. Order with confidence, eat with joy.</p>
                <p style="margin-top:.75rem;font-size:.72rem;color:var(--t3)"><i class="fas fa-map-marker-alt" style="color:var(--gold);margin-right:5px"></i>Bloominghill Atali, Port Harcourt</p>
            </div>
            <div class="fc">
                <h4>Quick Links</h4><a href="#">Home</a><a href="#" onclick="filterCat('grains')">Grains & Legumes</a><a href="#" onclick="filterCat('tubers')">Tubers</a><a href="#" onclick="filterCat('oil')">Oils & Seasoning</a></div>
            <div class="fc">
                <h4>Contact Us</h4><a href="tel:07049032998"><i class="fas fa-phone" style="margin-right:6px;color:var(--gold)"></i>07049032998</a><a href="#" onclick="openHelpModal(); return false;"><i class="fab fa-whatsapp" style="margin-right:6px;color:var(--wa)"></i>WhatsApp Us</a>
                <a href="mailto:haggaiedoreovwenkekpere@gmail.com"><i class="fas fa-envelope" style="margin-right:6px;color:var(--gold)"></i>Email Us</a>
            </div>
        </div>
        <div class="fcp">© 2026 Haggai Global Foods Limited · All Rights Reserved &nbsp;|&nbsp; <a href="admin2.php" style="color:var(--t3);text-decoration:none">Admin Portal</a></div>
    </footer>

    <script>
        const WA = '2347049032998';
        let currentUser = JSON.parse(localStorage.getItem('hgf_user') || 'null');

        function cartKey() {
            return currentUser ? 'hgf_cart_' + currentUser.id : 'hgf_cart_guest';
        }
        let cart = JSON.parse(localStorage.getItem(cartKey()) || '[]');
        let activeCat = 'all',
            searchQ = '';

        function initShopTheme() {
            const savedTheme = localStorage.getItem('hgf_theme') || 'dark';
            const themeIcon = document.getElementById('theme-icon');

            if (savedTheme === 'light') {
                document.body.classList.add('light-theme');
                if (themeIcon) themeIcon.className = 'fas fa-sun';
            } else {
                document.body.classList.remove('light-theme');
                if (themeIcon) themeIcon.className = 'fas fa-moon';
            }
        }

        function toggleMobileSearch() {
            document.getElementById('mobile-search-wrap').classList.toggle('hidden');
        }

        function toggleTheme() {
            if (document.body.classList.contains('light-theme')) {
                localStorage.setItem('hgf_theme', 'dark');
            } else {
                localStorage.setItem('hgf_theme', 'light');
            }
            initShopTheme();
        }

        // REAL TIME WEB AUDIO API CHIME
        function playChime() {
            try {
                const actx = new(window.AudioContext || window.webkitAudioContext)();
                const osc = actx.createOscillator();
                const gain = actx.createGain();

                osc.type = 'sine';
                osc.frequency.setValueAtTime(880, actx.currentTime); // High pitch click
                osc.frequency.exponentialRampToValueAtTime(1400, actx.currentTime + 0.12);

                gain.gain.setValueAtTime(0.2, actx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, actx.currentTime + 0.4);

                osc.connect(gain);
                gain.connect(actx.destination);

                osc.start();
                osc.stop(actx.currentTime + 0.4);
            } catch (e) {
                console.error("Audio Synthesis Interrupted", e);
            }
        }

        // ─── PRODUCTS: now served from the database via api/products.php ───
        let PRODUCTS_CACHE = [];

        async function loadProducts() {
            try {
                const r = await fetch('api/products.php');
                PRODUCTS_CACHE = await r.json();
            } catch (e) {
                console.error('Failed to load products from server:', e);
            }
            renderProducts();
        }

        function getProducts() {
            return PRODUCTS_CACHE;
        }

        function saveCart() {
            localStorage.setItem(cartKey(), JSON.stringify(cart));
        }

        function addToCart(id) {
            if (!currentUser) {
                toast('Please Sign In to add items to your cart!', 'exclamation-circle');
                sessionStorage.setItem('hgf_redirect_action', 'add_to_cart');
                sessionStorage.setItem('hgf_redirect_target_id', id);
                openAuthModal('login');
                return;
            }
            const p = getProducts().find(x => x.id === id);
            if (!p || !p.inStock) return;
            const ex = cart.find(c => c.id === id);
            if (ex) ex.qty++;
            else cart.push({...p,
                qty: 1
            });
            saveCart();
            updateCartUI();
            toast(p.name + ' added to cart.', 'check-circle');
            openCart();
        }

        function removeFromCart(id) {
            cart = cart.filter(c => c.id !== id);
            saveCart();
            updateCartUI();
            renderCartItems();
        }

        function changeQty(id, d) {
            const i = cart.find(c => c.id === id);
            if (!i) return;
            i.qty = Math.max(1, i.qty + d);
            saveCart();
            updateCartUI();
            renderCartItems();
        }

        function cartSub() {
            return cart.reduce((s, c) => s + c.price * c.qty, 0);
        }

        function updateCartUI() {
            document.getElementById('cart-count').textContent = cart.reduce((s, c) => s + c.qty, 0);
            const sub = cartSub();
            document.getElementById('cart-sub').textContent = '₦' + sub.toLocaleString();
            document.getElementById('cart-total').textContent = '₦' + sub.toLocaleString();
        }

        function renderCartItems() {
            const el = document.getElementById('cart-items-list');
            if (!cart.length) {
                el.innerHTML = '<div class="empty-st"><i class="fas fa-shopping-basket"></i>Your cart is empty.</div>';
                return;
            }
            el.innerHTML = cart.map(item => {
                const ic = item.image ? `<img src="${item.image}" alt="${item.name}">` : (item.emoji || '📦');
                return `<div class="cart-item"><div class="ci-icon">${ic}</div>
    <div class="ci-info"><div class="ci-name">${item.name}</div><div class="ci-price">₦${item.price.toLocaleString()} / ${item.unit}</div>
    <div class="ci-controls">
      <button class="qty-btn" onclick="changeQty('${item.id}',-1)"><i class="fas fa-minus" style="font-size:.65rem"></i></button>
      <span class="qty-val">${item.qty}</span>
      <button class="qty-btn" onclick="changeQty('${item.id}',1)"><i class="fas fa-plus" style="font-size:.65rem"></i></button>
      <button class="ci-del" onclick="removeFromCart('${item.id}')"><i class="fas fa-trash"></i></button>
    </div></div>
    <div class="ci-total">₦${(item.price*item.qty).toLocaleString()}</div></div>`;
            }).join('');
        }

        function openCart() {
            document.getElementById('cart-drawer').classList.add('open');
            document.getElementById('cart-backdrop').classList.add('open');
            renderCartItems();
        }

        function closeCart() {
            document.getElementById('cart-drawer').classList.remove('open');
            document.getElementById('cart-backdrop').classList.remove('open');
        }

        // AUTHENTICATION INTERACTIVE ACTIONS
        function openAuthModal(t) {
            authTab(t);
            document.getElementById('auth-overlay').classList.remove('hidden');
        }

        function closeAuthModal() {
            document.getElementById('auth-overlay').classList.add('hidden');
        }

        function authTab(t) {
            document.getElementById('atab-login').classList.toggle('active', t === 'login');
            document.getElementById('atab-signup').classList.toggle('active', t === 'signup');
            document.getElementById('av-login').classList.toggle('hidden', t !== 'login');
            document.getElementById('av-signup').classList.toggle('hidden', t !== 'signup');
        }

        async function doLogin() {
            const id = document.getElementById('li-id').value.trim();
            const pass = document.getElementById('li-pass').value;
            if (!id) {
                toast('Please enter your email or phone.', 'exclamation-circle');
                return;
            }
            try {
                const r = await fetch('api/users.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'login', id, password: pass })
                });
                const data = await r.json();
                if (!r.ok) {
                    toast(data.error || 'Login failed.', 'exclamation-circle');
                    return;
                }
                loginUser(data.user);
            } catch (e) {
                console.error(e);
                toast('Could not reach the server. Is MAMP running?', 'exclamation-circle');
            }
        }

        async function doSignup() {
            const name = document.getElementById('su-name').value.trim();
            const email = document.getElementById('su-email').value.trim();
            const phone = document.getElementById('su-phone').value.trim();
            const pass = document.getElementById('su-pass').value;
            if (!name || !email || !phone || !pass) {
                toast('All fields are required.', 'exclamation-circle');
                return;
            }
            try {
                const r = await fetch('api/users.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'register', name, email, phone, password: pass })
                });
                const data = await r.json();
                if (!r.ok) {
                    toast(data.error || 'Registration failed.', 'exclamation-circle');
                    return;
                }
                loginUser(data.user);
            } catch (e) {
                console.error(e);
                toast('Could not reach the server. Is MAMP running?', 'exclamation-circle');
            }
        }

        async function socialLogin(provider) {
            try {
                const r = await fetch('api/users.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        action: 'social_login',
                        provider,
                        name: provider + ' User',
                        email: provider.toLowerCase() + '@demo.com',
                        phone: '08011112222'
                    })
                });
                const data = await r.json();
                loginUser(data.user);
                toast('Signed in via ' + provider + ' (Demo Mode)', 'check-circle');
            } catch (e) {
                console.error(e);
                toast('Could not reach the server. Is MAMP running?', 'exclamation-circle');
            }
        }

        // SIMULATED GMAIL POPUP SELECTOR
        function openGooglePicker() {
            document.getElementById('google-picker-overlay').classList.remove('hidden');
        }

        function closeGooglePicker() {
            document.getElementById('google-picker-overlay').classList.add('hidden');
        }

        async function chooseGoogleAccount(name, email) {
            try {
                const r = await fetch('api/users.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        action: 'social_login',
                        provider: 'Google',
                        name,
                        email,
                        phone: '08124950341'
                    })
                });
                const data = await r.json();
                closeGooglePicker();
                closeAuthModal();
                loginUser(data.user);
                toast(`Welcome ${name}! Registered with Gmail.`, 'check-circle');
            } catch (e) {
                console.error(e);
                toast('Could not reach the server. Is MAMP running?', 'exclamation-circle');
            }
        }

        function loginUser(u) {
            currentUser = u;
            localStorage.setItem('hgf_user', JSON.stringify(u));
            cart = JSON.parse(localStorage.getItem(cartKey()) || '[]');
            closeAuthModal();
            updateAuthUI();
            updateCartUI();
            toast('Welcome, ' + u.name.split(' ')[0] + '! 👋', 'user');

            loadOrders();

            // Handle active sign-in redirections
            const redirectAction = sessionStorage.getItem('hgf_redirect_action');
            if (redirectAction === 'add_to_cart') {
                const targetId = sessionStorage.getItem('hgf_redirect_target_id');
                sessionStorage.removeItem('hgf_redirect_action');
                sessionStorage.removeItem('hgf_redirect_target_id');
                if (targetId) {
                    setTimeout(() => {
                        addToCart(targetId);
                    }, 300);
                }
            } else if (redirectAction === 'checkout') {
                sessionStorage.removeItem('hgf_redirect_action');
                setTimeout(() => {
                    openCheckout();
                }, 400);
            }
        }

        function doLogout() {
            saveCart();
            currentUser = null;
            localStorage.removeItem('hgf_user');
            cart = JSON.parse(localStorage.getItem(cartKey()) || '[]');
            updateAuthUI();
            closeDd();
            updateCartUI();
            toast('Signed out.', 'sign-out-alt');
            pollNotifications();
        }

        function updateAuthUI() {
            const in_ = !!currentUser;
            document.getElementById('signin-btn').classList.toggle('hidden', in_);
            document.getElementById('acct-wrap').classList.toggle('hidden', !in_);
            if (in_) {
                const ini = currentUser.name.split(' ').map(n => n[0]).join('').slice(0, 2).toUpperCase();
                document.getElementById('av-nav').textContent = ini;
                document.getElementById('av-dd').textContent = ini;
                document.getElementById('dn-dd').textContent = currentUser.name;
                document.getElementById('de-dd').textContent = currentUser.email || currentUser.phone;
            }
        }

        // ACCOUNT DROPDOWN
        function toggleDd() {
            const dd = document.getElementById('acct-dd');
            const open = dd.classList.toggle('open');
            document.getElementById('dd-chev').style.transform = open ? 'rotate(180deg)' : '';
            if (open) setTimeout(() => document.addEventListener('click', outsideDd, true), 10);
        }

        function closeDd() {
            document.getElementById('acct-dd').classList.remove('open');
            document.getElementById('dd-chev').style.transform = '';
        }

        function outsideDd(e) {
            if (!document.getElementById('acct-wrap').contains(e.target)) {
                closeDd();
                document.removeEventListener('click', outsideDd, true);
            }
        }

        // HISTORY ACTIONS
        function openHistoryModal() {
            const orders = ORDERS_CACHE;
            const uo = currentUser ? orders.filter(o => o.customer.phone === currentUser.phone || o.customer.email === currentUser.email) : orders;
            const sc = {
                pending: 'background:rgba(242,179,7,0.12);color:#F2B307',
                approved: 'background:rgba(62,207,142,.12);color:#3ecf8e',
                rejected: 'background:rgba(240,106,106,.12);color:#f06a6a'
            };
            document.getElementById('history-body').innerHTML = uo.length ? [...uo].reverse().map(o => `
    <div class="hist-item">
      <div class="hist-item-top"><div><div class="hist-ref">${o.id}</div><div class="hist-date">${o.date}</div></div>
      <span class="hist-badge" style="${sc[o.status]||sc.pending}">${o.status||'pending'}</span></div>
      <div style="font-size:.78rem;color:var(--t2);margin:.4rem 0">${o.items.map(i=>i.name+' ×'+i.qty).join(' · ')}</div>
      <div class="hist-total">₦${o.total.toLocaleString()}</div>
    </div>`).join('') : '<div class="empty-st" style="padding:2rem"><i class="fas fa-receipt"></i>No orders yet.</div>';
            document.getElementById('history-overlay').classList.remove('hidden');
        }

        function closeHistoryModal() {
            document.getElementById('history-overlay').classList.add('hidden');
        }

        // SUPPORT MODAL OPEN/CLOSE
        function openHelpModal() {
            document.getElementById('help-overlay').classList.remove('hidden');
        }

        function closeHelpModal() {
            document.getElementById('help-overlay').classList.add('hidden');
        }

        // SECURE SETTLEMENT ENGINE
        function openCheckout() {
            if (!cart.length) {
                toast('Your cart is empty.', 'exclamation-circle');
                return;
            }
            if (!currentUser) {
                toast('Please Sign In to proceed to secure checkout!', 'exclamation-circle');
                sessionStorage.setItem('hgf_redirect_action', 'checkout');
                openAuthModal('login');
                return;
            }
            document.getElementById('co-name').value = currentUser.name || '';
            document.getElementById('co-phone').value = currentUser.phone || '';
            document.getElementById('co-email').value = currentUser.email || '';

            // Load settings parameters
            const setBank = SETTINGS_CACHE.bank_name || 'OPay';
            const setAcct = SETTINGS_CACHE.bank_acct || '8140788942';
            document.getElementById('set-bank-lbl').textContent = setBank;
            document.getElementById('set-acct-lbl').textContent = setAcct;

            closeCart();
            goStep(1);
            document.getElementById('checkout-overlay').classList.remove('hidden');
        }

        function closeCheckout() {
            document.getElementById('checkout-overlay').classList.add('hidden');
        }

        function goStep(n) {
            if (n === 2) {
                if (!document.getElementById('co-name').value.trim() || !document.getElementById('co-phone').value.trim() || !document.getElementById('co-street').value.trim() || !document.getElementById('co-city').value.trim()) {
                    toast('Please fill all required fields.', 'exclamation-circle');
                    return;
                }
                const sum = cart.map(c => `<div class="or-item"><span>${c.name} × ${c.qty}</span><span>₦${(c.price*c.qty).toLocaleString()}</span></div>`).join('');
                document.getElementById('co-review').innerHTML = sum + `<div class="or-total"><span>Total</span><span>₦${cartSub().toLocaleString()}</span></div>`;
            }
            if (n === 3) {
                submitOrder();
                return;
            }
            [1, 2, 3].forEach(i => {
                document.getElementById('co-s' + i).classList.toggle('hidden', i !== n);
                const s = document.getElementById('step' + i);
                s.classList.remove('active', 'done');
                if (i < n) s.classList.add('done');
                else if (i === n) s.classList.add('active');
            });
        }

        // ORDER INITIATION
        async function submitOrder() {
            const orderId = 'ORD-' + Math.floor(100000 + Math.random() * 900000);
            const o = {
                id: orderId,
                customer: {
                    name: document.getElementById('co-name').value,
                    phone: document.getElementById('co-phone').value,
                    email: document.getElementById('co-email').value,
                    address: document.getElementById('co-street').value + ', ' + document.getElementById('co-city').value + ', ' + document.getElementById('co-state').value,
                    note: document.getElementById('co-note').value
                },
                items: [...cart],
                total: cartSub(),
                status: 'pending', // Pending Admin Verification
                date: new Date().toLocaleString(),
                isoDate: new Date().toISOString().split('T')[0],
                receiptImg: sessionStorage.getItem('hgf_current_proof') || 'https://placehold.co/400x600/161a22/ffffff?text=No+Receipt+Image'
            };

            try {
                await fetch('api/orders.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'create', order: o })
                });
                await loadOrders();
            } catch (e) {
                console.error('Failed to save order to server:', e);
                toast('Could not reach the server — order not saved. Check your connection.', 'exclamation-circle');
                return;
            }

            // Flush proof cache
            sessionStorage.removeItem('hgf_current_proof');

            cart = [];
            saveCart();
            updateCartUI();
            [1, 2, 3].forEach(i => {
                document.getElementById('co-s' + i).classList.add('hidden');
                document.getElementById('step' + i).classList.remove('active');
                document.getElementById('step' + i).classList.add('done');
            });
            document.getElementById('co-s3').classList.remove('hidden');

            // Dynamic play sound
            playChime();
            pollNotifications();
        }

        function handleProof(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    sessionStorage.setItem('hgf_current_proof', e.target.result);
                    document.getElementById('pf-label').textContent = '✓ File Processed Successfully';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function copyAcct() {
            const val = document.getElementById('set-acct-lbl').textContent;
            navigator.clipboard.writeText(val).then(() => toast('Account number copied!', 'copy'));
        }

        function openWA() {
            const name = document.getElementById('co-name').value;
            window.open(`https://wa.me/${WA}?text=${encodeURIComponent('Hello HGF! I placed an order. Name: '+name+'. Pending payment verification.')}`, '_blank');
        }

        // NOTIFICATIONS DRAWER TRIGGERS
        function toggleNotiDrawer() {
            const dr = document.getElementById('noti-drawer');
            dr.classList.toggle('open');
            if (dr.classList.contains('open')) {
                closeCart();
            }
        }

        function closeNotiDrawer() {
            document.getElementById('noti-drawer').classList.remove('open');
        }

        // ACTIVE POLLING ENGINE FOR STATUS ALERTS
        let oldOrdersLength = 0;
        let lastStatusMap = {};

        // ─── SETTINGS: bank name/account, served from the database ───
        let SETTINGS_CACHE = {};

        async function loadSettings() {
            try {
                const r = await fetch('api/settings.php');
                SETTINGS_CACHE = await r.json();
            } catch (e) {
                console.error('Failed to load settings from server:', e);
            }
        }

        // ─── ORDERS: now served from the database via api/orders.php ───
        let ORDERS_CACHE = [];

        async function loadOrders() {
            try {
                const r = await fetch('api/orders.php');
                ORDERS_CACHE = await r.json();
            } catch (e) {
                console.error('Failed to load orders from server:', e);
            }
            pollNotifications();
        }

        function pollNotifications() {
            if (!currentUser) {
                document.getElementById('noti-count-badge').style.display = 'none';
                document.getElementById('noti-items-list').innerHTML = '<div class="empty-st" style="padding:1.5rem"><i class="fas fa-bell"></i>Login to view alerts</div>';
                return;
            }
            const orders = ORDERS_CACHE;
            const myOrders = orders.filter(o => o.customer.email === currentUser.email || o.customer.phone === currentUser.phone);

            const countBadge = document.getElementById('noti-count-badge');
            const itemsContainer = document.getElementById('noti-items-list');

            // Play caching sounds on any state change
            let statusChanged = false;
            myOrders.forEach(o => {
                if (lastStatusMap[o.id] && lastStatusMap[o.id] !== o.status) {
                    statusChanged = true;
                }
                lastStatusMap[o.id] = o.status;
            });

            if (statusChanged) {
                playChime();
                toast('Notification System Alert Updated!', 'bell');
            }

            const unreadAlerts = myOrders.filter(o => o.status !== 'dispatched'); // Keep unread if not completely dispatched
            if (myOrders.length > 0) {
                countBadge.textContent = myOrders.length;
                countBadge.style.display = 'flex';
            } else {
                countBadge.style.display = 'none';
            }

            if (myOrders.length === 0) {
                itemsContainer.innerHTML = '<div class="empty-st" style="padding:1.5rem"><i class="fas fa-bell"></i>No alerts yet.</div>';
                return;
            }

            itemsContainer.innerHTML = [...myOrders].reverse().map(o => {
                let statusTheme = 'pending';
                let label = 'Your payment verification is pending confirmation from HGF admin desk.';
                let buttons = '';

                if (o.status === 'approved') {
                    statusTheme = 'verified';
                    label = 'Your payment has been verified and confirmed! Generate invoice receipt below.';
                    buttons = `
        <div class="noti-actions-wrap">
          <button class="btn btn-gold" style="font-size:0.65rem; padding: 4px 8px;" onclick="generateInvoiceReceipt('${o.id}')">Generate Receipt</button>
          <button class="btn btn-ghost" style="font-size:0.65rem; padding: 4px 8px;" onclick="closeNotiDrawer()">Continue Shopping</button>
        </div>
      `;
                } else if (o.status === 'dispatched') {
                    statusTheme = 'dispatched';
                    label = 'Your package has left Haggai Global Foods logistics hub. Delivery team is in transit!';
                    buttons = `
        <div class="noti-actions-wrap">
          <button class="btn btn-gold" style="font-size:0.65rem; padding: 4px 8px;" onclick="generateInvoiceReceipt('${o.id}')">View Receipt</button>
        </div>
      `;
                }

                return `
      <div class="noti-card-item">
        <div class="noti-card-title">
          <span>Order Reference: ${o.id}</span>
          <span class="hist-badge" style="background:rgba(242,179,7,0.1); color:var(--gold); font-size:0.55rem; padding: 2px 5px;">${o.status.toUpperCase()}</span>
        </div>
        <div class="noti-card-desc">${label}</div>
        ${buttons}
        <div class="noti-card-time">${o.date}</div>
      </div>
    `;
            }).join('');
        }

        // INVOICE RECEIPT GENERATION VISUAL
        function generateInvoiceReceipt(orderId) {
            const orders = ORDERS_CACHE;
            const o = orders.find(x => x.id === orderId);
            if (!o) return;

            const target = document.getElementById('receipt-visual-body');
            const itemRows = o.items.map(i => `
    <div class="receipt-row">
      <span>${i.name} (x${i.qty})</span>
      <span>₦${(i.price * i.qty).toLocaleString()}</span>
    </div>
  `).join('');

            target.innerHTML = `
    <div class="receipt-visual">
      <h4>HAGGAI GLOBAL FOODS</h4>
      <div style="text-align:center; font-size:0.7rem; margin-bottom:12px; color:#555">INVOICE & ACQUITTAL DOCUMENT</div>
      <div class="receipt-row"><span>Receipt Ref:</span><span>${o.id}</span></div>
      <div class="receipt-row"><span>Date Filed:</span><span>${o.date}</span></div>
      <div class="receipt-row"><span>Client Name:</span><span>${o.customer.name}</span></div>
      <div class="receipt-row"><span>Phone:</span><span>${o.customer.phone}</span></div>
      <div class="receipt-row"><span>Address:</span><span style="max-width:180px; text-align:right">${o.customer.address}</span></div>
      <hr style="border:none; border-top:1px dashed #333; margin:8px 0;">
      <div style="font-weight:700; font-size:0.75rem; margin-bottom:4px;">ITEMS PURCHASED:</div>
      ${itemRows}
      <hr style="border:none; border-top:1px dashed #333; margin:8px 0;">
      <div class="receipt-row" style="font-weight:700; font-size:0.95rem">
        <span>GRAND TOTAL:</span>
        <span>₦${o.total.toLocaleString()}</span>
      </div>
      <div style="text-align:center; margin-top:15px; font-size:0.75rem; font-weight:700; border:1px solid #111; padding:4px;">
        PAYMENT CONFIRMED / VERIFIED BY HGF
      </div>
    </div>
    
    <div style="display:flex; gap:10px; margin-top:15px;" class="receipt-visual-btn-group">
      <button class="btn btn-gold" style="flex:1; justify-content:center" onclick="window.print()"><i class="fas fa-print"></i> Print Receipt</button>
      <button class="btn btn-ghost" style="flex:1; justify-content:center" onclick="closeReceiptVisual()">Close</button>
    </div>
  `;
            document.getElementById('receipt-visual-overlay').classList.remove('hidden');
        }

        function closeReceiptVisual() {
            document.getElementById('receipt-visual-overlay').classList.add('hidden');
        }

        // LAMINATION BACKGROUND WATERMARKS
        function initFoodBg() {
            const foods = ['🌾', '🍚', '🫘', '🫛', '🥣', '🌽', '🥔', '🍠', '🫒', '🛢️', '🦐', '🌰', '🥜', '🍌', '🧅', '🧄', '🥦', '🍋', '🫙', '🥕'];
            const bg = document.getElementById('food-bg');
            const count = 16; /* Perfectly dense watermark background */
            for (let i = 0; i < count; i++) {
                const el = document.createElement('span');
                el.className = 'fb-item';
                el.textContent = foods[Math.floor(Math.random() * foods.length)];
                const left = Math.random() * 95;
                const dur = 18 + Math.random() * 24;
                const delay = -(Math.random() * dur);
                const size = 7.5 + Math.random() * 3.5; /* Big, artistic watermarks */
                el.style.cssText = `left:${left}%;font-size:${size}rem;animation-duration:${dur}s;animation-delay:${delay}s`;
                bg.appendChild(el);
            }
        }

        function toast(msg, icon = 'check-circle') {
            const el = document.getElementById('toast');
            document.getElementById('toast-msg').textContent = msg;
            el.querySelector('i').className = 'fas fa-' + icon;
            el.classList.add('show');
            clearTimeout(el._t);
            el._t = setTimeout(() => el.classList.remove('show'), 3000);
        }

        // FILTER MECHANISMS
        function filterCat(cat) {
            activeCat = cat;
            document.querySelectorAll('.pill').forEach(b => {
                b.classList.toggle('active', b.textContent.toLowerCase().includes(cat) || (cat === 'all' && b.textContent.toLowerCase().includes('all')));
            });
            renderProducts();
        }

        function filterProducts(q) {
            searchQ = q.toLowerCase();
            renderProducts();
        }

        function renderProducts() {
            const container = document.getElementById('pgrid');
            const products = getProducts();
            const filtered = products.filter(p => {
                const matchesCat = activeCat === 'all' || p.category === activeCat;
                const matchesSearch = p.name.toLowerCase().includes(searchQ) || p.desc.toLowerCase().includes(searchQ);
                return matchesCat && matchesSearch;
            });

            document.getElementById('pcount').textContent = filtered.length + ' products found';
            if (!filtered.length) {
                container.innerHTML = '<div class="empty-st" style="grid-column:1/-1"><i class="fas fa-box-open"></i>No products match criteria.</div>';
                return;
            }

            container.innerHTML = filtered.map(p => {
                const ic = p.image ? `<img src="${p.image}" alt="${p.name}">` : (p.emoji || '📦');
                return `
      <div class="pcard fade-up">
        <div class="pimg">
          ${ic}
          <div class="pbadge ${p.inStock?'':'out'}">${p.inStock?'In Stock':'Out'}</div>
        </div>
        <div class="pinfo">
          <div class="pname">${p.name}</div>
          <div class="pdesc">${p.desc||''}</div>
          <div class="pfoot">
            <div class="pprice">₦${p.price.toLocaleString()}<span>/${p.unit}</span></div>
            <button class="padd" onclick="addToCart('${p.id}')" ${p.inStock?'':'disabled'}><i class="fas fa-plus"></i></button>
          </div>
        </div>
      </div>
    `;
            }).join('');
        }

        initShopTheme();
        updateCartUI();
        updateAuthUI();
        initFoodBg();
        loadProducts();
        loadOrders();
        loadSettings();
        setInterval(loadProducts, 5000); // Pick up admin product changes live
        setInterval(loadOrders, 1400); // Poll for verification signals in background
    </script>
</body>

</html>