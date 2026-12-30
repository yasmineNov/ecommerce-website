<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('store.name', 'Toko XCORA By Pilar Cerah Sejahtera'))</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: #f4f7fb;
            color: #1f2937;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        body.drawer-open {
            overflow: hidden;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .header {
            background: linear-gradient(135deg, #0057b8 0%, #003e85 100%);
            color: #fff;
            padding: 14px 24px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.14);
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .header-inner {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.18);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .logo-text strong {
            display: block;
            font-size: 18px;
            letter-spacing: 0.3px;
            line-height: 1.15;
        }

        .logo-text span {
            display: block;
            font-size: 11px;
            opacity: 0.85;
            font-weight: 400;
        }

        .nav-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
        }

        .tab-btn {
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #fff;
            padding: 8px 14px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13.5px;
            font-weight: 500;
            font-family: inherit;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .tab-btn:hover {
            background: rgba(255, 255, 255, 0.28);
        }

        .tab-btn.active {
            background: #fff;
            color: #0057b8;
            border-color: #fff;
        }

        .badge-count {
            background: #ef4444;
            color: #fff;
            border-radius: 999px;
            padding: 1px 7px;
            font-size: 11px;
            font-weight: 700;
        }

        .main-content {
            flex: 1;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 24px;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .footer {
            background: #fff;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            text-align: center;
            padding: 20px 24px;
            font-size: 13px;
        }

        /* Hero */
        .hero {
            background: linear-gradient(135deg, #0057b8 0%, #003e85 100%);
            color: #fff;
            padding: 40px 28px;
            text-align: center;
            border-radius: 16px;
            margin-bottom: 28px;
            box-shadow: 0 10px 28px rgba(0, 87, 184, 0.2);
        }

        .hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 999px;
            padding: 5px 14px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .hero h1 {
            font-size: 32px;
            margin-bottom: 10px;
            line-height: 1.2;
        }

        .hero p {
            font-size: 16px;
            opacity: 0.92;
            max-width: 680px;
            margin: 0 auto 20px;
        }

        .hero-actions {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .hero-btn-light {
            background: #fff;
            color: #0057b8;
            border: none;
            padding: 10px 20px;
            border-radius: 9px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .hero-btn-outline {
            background: transparent;
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.6);
            padding: 10px 20px;
            border-radius: 9px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        /* Search & Filters */
        .filter-panel {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 28px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
        }

        .search-bar {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .search-bar input {
            flex: 1;
            min-width: 220px;
            padding: 11px 16px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
        }

        .search-bar input:focus {
            border-color: #0057b8;
            box-shadow: 0 0 0 3px rgba(0, 87, 184, 0.12);
        }

        .btn-primary {
            padding: 11px 20px;
            background: #0057b8;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            font-family: inherit;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: background 0.2s;
        }

        .btn-primary:hover {
            background: #004494;
        }

        .btn-primary:disabled {
            background: #9ca3af;
            cursor: not-allowed;
        }

        .btn-secondary {
            padding: 11px 16px;
            background: #f3f4f6;
            color: #374151;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            font-family: inherit;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: background 0.2s;
        }

        .btn-secondary:hover {
            background: #e5e7eb;
        }

        .btn-wa {
            padding: 12px 22px;
            background: #25d366;
            color: #fff;
            border: none;
            border-radius: 9px;
            cursor: pointer;
            font-weight: 700;
            font-size: 14px;
            font-family: inherit;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background 0.2s;
        }

        .btn-wa:hover {
            background: #1ea854;
        }

        .category-pills {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 14px;
        }

        .category-pill {
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 500;
            border: 1px solid #d1d5db;
            background: #fff;
            color: #374151;
            transition: all 0.2s;
        }

        .category-pill:hover {
            border-color: #0057b8;
            color: #0057b8;
        }

        .category-pill.active {
            background: #0057b8;
            border-color: #0057b8;
            color: #fff;
        }

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .section-heading h2 {
            font-size: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
            color: #111827;
        }

        .section-block {
            margin-bottom: 36px;
        }

        /* Product Grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(245px, 1fr));
            gap: 18px;
        }

        .product-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.08);
            transform: translateY(-3px);
        }

        .product-image {
            width: 100%;
            height: 175px;
            background: linear-gradient(135deg, #eef2f7 0%, #f9fafb 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 56px;
            position: relative;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .stock-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #ef4444;
            color: #fff;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
        }

        .stock-badge.in-stock {
            background: #0f766e;
        }

        .best-seller-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background: #f59e0b;
            color: #fff;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .product-info {
            padding: 16px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .product-name {
            font-weight: 600;
            font-size: 15px;
            color: #111827;
            margin-bottom: 4px;
        }

        .product-category {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 8px;
        }

        .product-desc {
            font-size: 12.5px;
            color: #4b5563;
            line-height: 1.45;
            margin-bottom: 12px;
            flex: 1;
        }

        .product-price {
            font-size: 18px;
            font-weight: 700;
            color: #0057b8;
            margin-bottom: 12px;
        }

        .product-qty-control {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .qty-input {
            display: inline-flex;
            align-items: center;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            background: #fff;
            overflow: hidden;
        }

        .qty-input button {
            width: 30px;
            height: 30px;
            border: none;
            background: #f9fafb;
            cursor: pointer;
            font-size: 15px;
            color: #0057b8;
            font-weight: 700;
        }

        .qty-input button:hover:not(:disabled) {
            background: #e0edff;
        }

        .qty-input button:disabled {
            color: #9ca3af;
            cursor: not-allowed;
        }

        .qty-input span {
            min-width: 28px;
            text-align: center;
            font-size: 14px;
            font-weight: 600;
        }

        .item-subtotal-label {
            font-size: 12px;
            color: #0057b8;
            font-weight: 600;
        }

        /* Articles */
        .article-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 18px;
        }

        .article-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            display: flex;
            flex-direction: column;
        }

        .article-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.08);
        }

        .article-image {
            height: 155px;
            background: linear-gradient(135deg, #e0edff 0%, #f3f4f6 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: #0057b8;
            overflow: hidden;
        }

        .article-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .article-body {
            padding: 16px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .article-date {
            font-size: 11.5px;
            color: #6b7280;
            margin-bottom: 6px;
        }

        .article-title {
            font-size: 16px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 8px;
        }

        .article-excerpt {
            font-size: 13.5px;
            color: #4b5563;
            line-height: 1.5;
            flex: 1;
            margin-bottom: 12px;
        }

        .article-read-more {
            font-size: 13px;
            font-weight: 600;
            color: #0057b8;
        }

        .empty-state {
            background: #fff;
            border: 1px dashed #d1d5db;
            border-radius: 12px;
            text-align: center;
            padding: 40px 24px;
            color: #6b7280;
        }

        .empty-state i {
            font-size: 36px;
            margin-bottom: 10px;
            opacity: 0.5;
        }

        /* Sticky Cart Bar */
        .cart-bar {
            position: sticky;
            bottom: 0;
            background: #fff;
            border-top: 1px solid #e5e7eb;
            box-shadow: 0 -4px 16px rgba(0, 0, 0, 0.08);
            padding: 12px 24px;
            z-index: 40;
        }

        .cart-bar-inner {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .cart-total-info .label {
            color: #6b7280;
            font-size: 12px;
        }

        .cart-total-info .amount {
            font-size: 20px;
            font-weight: 800;
            color: #0057b8;
        }

        .checkout-btn {
            padding: 11px 24px;
            background: #0057b8;
            color: #fff;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 700;
            font-size: 14px;
            font-family: inherit;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background 0.2s;
        }

        .checkout-btn:hover:not(:disabled) {
            background: #004494;
        }

        .checkout-btn:disabled {
            background: #cbd5e1;
            cursor: not-allowed;
        }

        /* Modal */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            z-index: 120;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal {
            background: #fff;
            max-width: 720px;
            width: 100%;
            max-height: 85vh;
            overflow-y: auto;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.25);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e5e7eb;
        }

        .close-modal {
            background: #f3f4f6;
            border: none;
            width: 34px;
            height: 34px;
            border-radius: 8px;
            font-size: 20px;
            cursor: pointer;
            color: #374151;
        }

        .modal-content-body {
            line-height: 1.75;
            color: #374151;
            font-size: 15px;
        }

        .modal-content-body p {
            margin-bottom: 12px;
        }

        .modal-content-body img {
            max-width: 100%;
            border-radius: 10px;
            margin-bottom: 14px;
        }

        /* Toast */
        .toast {
            position: fixed;
            bottom: 84px;
            left: 24px;
            background: #111827;
            color: #fff;
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 13px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
            display: none;
            z-index: 200;
        }

        .toast.show {
            display: block;
        }

        /* Right Sidebar Drawer */
        .drawer-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.5);
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.25s ease, visibility 0.25s ease;
            z-index: 90;
        }

        .drawer-backdrop.open {
            opacity: 1;
            visibility: visible;
        }

        .order-drawer {
            position: fixed;
            top: 0;
            right: 0;
            width: min(490px, 100vw);
            height: 100vh;
            background: #f8fafc;
            box-shadow: -8px 0 32px rgba(15, 23, 42, 0.22);
            transform: translateX(100%);
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);
            z-index: 100;
            display: flex;
            flex-direction: column;
        }

        .order-drawer.open {
            transform: translateX(0);
        }

        .drawer-header {
            background: linear-gradient(135deg, #0057b8 0%, #003e85 100%);
            color: #fff;
            padding: 16px 20px 12px;
            flex-shrink: 0;
        }

        .drawer-header-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 12px;
        }

        .drawer-header h2 {
            font-size: 17px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .drawer-close {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            background: rgba(255, 255, 255, 0.14);
            color: #fff;
            font-size: 18px;
            cursor: pointer;
        }

        .drawer-tabs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }

        .drawer-tab {
            padding: 8px 10px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .drawer-tab.active {
            background: #fff;
            color: #0057b8;
            border-color: #fff;
        }

        .drawer-body {
            flex: 1;
            overflow-y: auto;
            padding: 16px 18px 24px;
        }

        .drawer-footer {
            background: #fff;
            border-top: 1px solid #e5e7eb;
            padding: 14px 18px;
            box-shadow: 0 -4px 14px rgba(0, 0, 0, 0.06);
            flex-shrink: 0;
        }

        .slide-panel {
            display: none;
            animation: slideIn 0.22s ease;
        }

        .slide-panel.active {
            display: block;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(14px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .step-indicator {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 14px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 10px 12px;
        }

        .step-pill {
            flex: 1;
            text-align: center;
            font-size: 11.5px;
            font-weight: 600;
            color: #6b7280;
            padding: 6px 4px;
            border-radius: 7px;
            background: #f3f4f6;
        }

        .step-pill.active {
            background: #0057b8;
            color: #fff;
        }

        .step-pill.done {
            background: #dcfce7;
            color: #166534;
        }

        .card-box {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 14px;
            margin-bottom: 14px;
        }

        .card-box-title {
            font-size: 13.5px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .drawer-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 9px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13px;
        }

        .drawer-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .drawer-item-name {
            font-weight: 600;
            color: #111827;
        }

        .drawer-item-sub {
            font-size: 12px;
            color: #6b7280;
        }

        .form-group {
            margin-bottom: 12px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            font-size: 12.5px;
            margin-bottom: 5px;
            color: #1f2937;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 13.5px;
            font-family: inherit;
            background: #fff;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #0057b8;
            box-shadow: 0 0 0 3px rgba(0, 87, 184, 0.12);
        }

        .form-row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        #shippingMap {
            width: 100%;
            height: 190px;
            border-radius: 10px;
            border: 1px solid #d1d5db;
            overflow: hidden;
            margin-bottom: 8px;
            background: #e5e7eb;
        }

        .map-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-size: 11.5px;
            color: #4b5563;
            flex-wrap: wrap;
        }

        .gps-btn {
            padding: 5px 10px;
            border-radius: 6px;
            border: 1px solid #bfdbfe;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 11.5px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .courier-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .courier-card {
            border: 2px solid #e5e7eb;
            border-radius: 11px;
            padding: 10px;
            background: #fff;
            cursor: pointer;
            transition: all 0.18s;
            position: relative;
        }

        .courier-card:hover {
            border-color: #93c5fd;
        }

        .courier-card.selected {
            border-color: #0057b8;
            background: #eff6ff;
            box-shadow: 0 4px 12px rgba(0, 87, 184, 0.14);
        }

        .courier-logo {
            height: 28px;
            width: auto;
            display: block;
            margin-bottom: 6px;
        }

        .courier-zone {
            display: inline-block;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 999px;
            background: #e5e7eb;
            color: #374151;
            margin-bottom: 4px;
        }

        .courier-zone.in-city {
            background: #dcfce7;
            color: #166534;
        }

        .courier-zone.out-city {
            background: #dbeafe;
            color: #1e3a8a;
        }

        .courier-service {
            font-size: 12.5px;
            font-weight: 700;
            color: #111827;
        }

        .courier-eta {
            font-size: 11px;
            color: #6b7280;
            margin-bottom: 5px;
        }

        .courier-price {
            font-size: 14px;
            font-weight: 800;
            color: #0057b8;
        }

        .footer-total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            gap: 10px;
        }

        .footer-breakdown {
            font-size: 11.5px;
            color: #6b7280;
        }

        .footer-grand-total {
            font-size: 19px;
            font-weight: 800;
            color: #0057b8;
        }

        .bank-card {
            background: linear-gradient(135deg, #003e85 0%, #0060AF 100%);
            color: #fff;
            border-radius: 14px;
            padding: 18px;
            margin-bottom: 14px;
            box-shadow: 0 8px 20px rgba(0, 96, 175, 0.25);
        }

        .bank-card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
        }

        .bank-account-number {
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 1.5px;
            margin: 6px 0;
        }

        .copy-btn {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.4);
            color: #fff;
            padding: 5px 10px;
            border-radius: 7px;
            font-size: 11.5px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .copy-btn-dark {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 600;
            cursor: pointer;
        }

        .upload-zone {
            border: 2px dashed #93c5fd;
            background: #f0f7ff;
            border-radius: 12px;
            padding: 18px;
            text-align: center;
            cursor: pointer;
            transition: background 0.15s;
        }

        .upload-zone:hover {
            background: #e0f0ff;
        }

        .upload-preview {
            max-width: 100%;
            max-height: 180px;
            border-radius: 10px;
            margin-top: 10px;
            display: none;
            border: 1px solid #d1d5db;
        }

        .drawer-error {
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 12.5px;
            margin-bottom: 12px;
            display: none;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
        }

        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-info { background: #dbeafe; color: #1e40af; }
        .badge-primary { background: #e0e7ff; color: #3730a3; }
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-gray { background: #f3f4f6; color: #374151; }

        .timeline {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin: 12px 0;
        }

        .timeline-step {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: #6b7280;
        }

        .timeline-dot {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #e5e7eb;
            color: #6b7280;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            flex-shrink: 0;
        }

        .timeline-step.completed {
            color: #111827;
            font-weight: 600;
        }

        .timeline-step.completed .timeline-dot {
            background: #16a34a;
            color: #fff;
        }

        .timeline-step.current .timeline-dot {
            background: #0057b8;
            color: #fff;
            box-shadow: 0 0 0 4px rgba(0, 87, 184, 0.18);
        }

        .recent-order-chip {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            padding: 9px 12px;
            border-radius: 9px;
            border: 1px solid #e5e7eb;
            background: #f9fafb;
            cursor: pointer;
            font-family: inherit;
            font-size: 12.5px;
            margin-bottom: 6px;
            text-align: left;
        }

        .recent-order-chip:hover {
            border-color: #0057b8;
            background: #eff6ff;
        }

        @media (max-width: 640px) {
            .hero h1 { font-size: 24px; }
            .courier-grid, .form-row-2 { grid-template-columns: 1fr; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <header class="header">
        <div class="header-inner">
            <a href="{{ route('catalog.index') }}" class="logo">
                <span class="logo-icon"><i class="fas fa-receipt"></i></span>
                <span class="logo-text">
                    <strong>{{ config('store.brand', 'Toko XCORA') }}</strong>
                    <span>By {{ config('store.company', 'PT. Pilar Cerah Sejahtera') }}</span>
                </span>
            </a>
            <nav class="nav-buttons">
                <a href="{{ route('catalog.index') }}" class="tab-btn {{ request()->routeIs('catalog.index') ? 'active' : '' }}">
                    <i class="fas fa-store"></i> Katalog
                </a>
                @if (request()->routeIs('catalog.index'))
                    <button type="button" class="tab-btn" onclick="openSidebar('track')">
                        <i class="fas fa-truck-fast"></i> Lacak Pesanan &amp; Kurir
                    </button>
                    <button type="button" class="tab-btn" onclick="openSidebar('checkout')">
                        <i class="fas fa-shopping-cart"></i> Checkout
                        <span class="badge-count" id="headerCartCount">{{ $cart['total_count'] ?? 0 }}</span>
                    </button>
                @else
                    <a href="{{ route('catalog.index', ['open_track' => 1]) }}" class="tab-btn">
                        <i class="fas fa-truck-fast"></i> Lacak Pesanan &amp; Kurir
                    </a>
                    <a href="{{ route('catalog.index', ['open_checkout' => 1]) }}" class="tab-btn">
                        <i class="fas fa-shopping-cart"></i> Checkout
                    </a>
                @endif
                <a href="/admin" class="tab-btn">
                    <i class="fas fa-shield-alt"></i> Admin Panel
                </a>
            </nav>
        </div>
    </header>

    <main class="main-content">
        @yield('content')
    </main>

    @yield('bottom-bar')

    <footer class="footer">
        &copy; {{ date('Y') }} <strong>{{ config('store.name', 'Toko XCORA By Pilar Cerah Sejahtera') }}</strong>
        &mdash; Label Thermal, Barcode &amp; Struk Kasir &middot; Laravel MVC &amp; Filament Admin.
    </footer>

    <div id="toast" class="toast"></div>

    @stack('scripts')
</body>
</html>
