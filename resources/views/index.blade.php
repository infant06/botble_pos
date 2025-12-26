<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ trans('plugins/pos::pos.pos_system') }} - {{ setting('admin_title', config('app.name')) }}</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/@ericblade/quagga2/dist/quagga.min.js"></script>

    <style>
        :root {
            --pos-primary: #126b59;
            --pos-primary-dark: #0d5546;
            --pos-primary-light: #1a9e7e;
            --pos-blue: #3b82f6;
            --pos-blue-dark: #2563eb;
            --pos-gray-50: #f9fafb;
            --pos-gray-100: #f3f4f6;
            --pos-gray-200: #e5e7eb;
            --pos-gray-300: #d1d5db;
            --pos-gray-400: #9ca3af;
            --pos-gray-500: #6b7280;
            --pos-gray-600: #4b5563;
            --pos-gray-700: #374151;
            --pos-gray-800: #1f2937;
            --pos-gray-900: #111827;
            --pos-success: #22c55e;
            --pos-warning: #f59e0b;
            --pos-danger: #ef4444;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--pos-gray-100);
            color: var(--pos-gray-800);
            overflow: hidden;
        }

        .pos-header {
            background: linear-gradient(135deg, #1e3a5f 0%, #0f2744 100%);
            color: white;
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 60px;
        }

        .pos-header-left {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .back-btn {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.875rem;
            text-decoration: none;
        }

        .back-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .pos-title {
            font-size: 1.125rem;
            font-weight: 600;
        }

        .pos-header-center {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 500;
            background: #22c55e;
            color: white;
        }

        .header-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            color: rgba(255, 255, 255, 0.8);
        }

        .pos-header-right {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--pos-gray-300);
        }

        .user-details {
            text-align: right;
        }

        .user-name {
            font-size: 0.875rem;
            font-weight: 600;
        }

        .user-email {
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.7);
        }

        .pos-main {
            display: flex;
            height: calc(100vh - 60px);
        }

        .products-panel {
            flex: 1;
            padding: 1.5rem;
            overflow-y: auto;
            background: white;
        }

        .products-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }

        .products-title {
            font-size: 1.25rem;
            font-weight: 600;
        }

        .search-container {
            position: relative;
            width: 400px;
        }

        .search-input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 3rem;
            border: 1px solid var(--pos-gray-200);
            border-radius: 8px;
            font-size: 0.875rem;
            background: var(--pos-gray-50);
        }

        .search-input:focus {
            outline: none;
            border-color: var(--pos-blue);
            background: white;
        }

        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--pos-gray-400);
        }

        .barcode-btn {
            position: absolute;
            right: 0.5rem;
            top: 50%;
            transform: translateY(-50%);
            background: var(--pos-gray-100);
            border: none;
            padding: 0.5rem;
            border-radius: 6px;
            cursor: pointer;
            color: var(--pos-gray-600);
        }

        .barcode-btn:hover {
            background: var(--pos-primary);
            color: white;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 1rem;
        }

        .product-card {
            background: white;
            border: 1px solid var(--pos-gray-200);
            border-radius: 12px;
            padding: 1rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .product-card:hover {
            border-color: var(--pos-blue);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .product-image {
            width: 100%;
            aspect-ratio: 1;
            object-fit: contain;
            background: var(--pos-gray-50);
            border-radius: 8px;
            margin-bottom: 0.75rem;
        }

        .product-stock {
            display: inline-flex;
            font-size: 0.625rem;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            margin-bottom: 0.5rem;
        }

        .stock-in {
            background: #dcfce7;
            color: #166534;
        }

        .stock-out {
            background: #fee2e2;
            color: #991b1b;
        }

        .product-sku {
            font-size: 0.75rem;
            color: var(--pos-gray-500);
            margin-bottom: 0.25rem;
        }

        .product-name {
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
            line-height: 1.3;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .product-price {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.75rem;
        }

        .current-price {
            font-size: 1rem;
            font-weight: 600;
            color: var(--pos-primary);
        }

        .original-price {
            font-size: 0.875rem;
            color: var(--pos-gray-400);
            text-decoration: line-through;
        }

        .add-to-cart-btn {
            width: 100%;
            padding: 0.625rem 1rem;
            border: none;
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background: var(--pos-blue);
            color: white;
        }

        .add-to-cart-btn:hover {
            background: var(--pos-blue-dark);
        }

        .add-to-cart-btn:disabled {
            background: var(--pos-gray-300);
            cursor: not-allowed;
        }

        .cart-panel {
            width: 420px;
            background: white;
            border-left: 1px solid var(--pos-gray-200);
            display: flex;
            flex-direction: column;
        }

        .cart-header {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--pos-gray-200);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .cart-title {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.125rem;
            font-weight: 600;
        }

        .cart-delete-btn {
            background: none;
            border: none;
            color: var(--pos-gray-400);
            cursor: pointer;
            padding: 0.5rem;
        }

        .cart-delete-btn:hover {
            color: #ef4444;
        }

        .order-tabs {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--pos-gray-200);
        }

        .order-tab {
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            border: 1px solid var(--pos-gray-200);
            background: white;
        }

        .order-tab.active {
            background: var(--pos-blue);
            color: white;
            border-color: var(--pos-blue);
        }

        .cart-body {
            flex: 1;
            overflow-y: auto;
            padding: 1rem 1.5rem;
        }

        .section-title {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--pos-gray-700);
            margin-bottom: 0.75rem;
        }

        .customer-section {
            margin-bottom: 1rem;
        }

        .customer-input {
            width: 100%;
            padding: 0.625rem 1rem;
            border: 1px solid var(--pos-gray-200);
            border-radius: 6px;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }

        .customer-input:focus {
            outline: none;
            border-color: var(--pos-blue);
        }

        .add-customer-btn {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.625rem 1rem;
            border: 1px dashed var(--pos-primary);
            border-radius: 6px;
            background: none;
            color: var(--pos-primary);
            font-size: 0.875rem;
            cursor: pointer;
            width: 100%;
            justify-content: center;
        }

        .add-customer-btn:hover {
            background: rgba(18, 107, 89, 0.05);
        }

        /* Selected Customer Display */
        .selected-customer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.75rem 1rem;
            background: #f0fdf9;
            border: 1px solid #d1fae5;
            border-radius: 8px;
            margin-bottom: 0.5rem;
        }

        .selected-customer-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #047857;
            font-weight: 500;
        }

        .selected-customer-info i {
            font-size: 1.125rem;
        }

        .change-customer-btn {
            background: none;
            border: none;
            color: var(--pos-blue);
            cursor: pointer;
            padding: 0.25rem;
            border-radius: 4px;
        }

        .change-customer-btn:hover {
            background: rgba(59, 130, 246, 0.1);
        }

        .walkin-customer-btn {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border: 1px solid #d1fae5;
            border-radius: 6px;
            background: #f0fdf9;
            color: #047857;
            font-size: 0.8rem;
            cursor: pointer;
            width: 100%;
            justify-content: center;
            margin-top: 0.5rem;
        }

        .walkin-customer-btn:hover {
            background: #d1fae5;
        }

        .customer-search-results {
            max-height: 150px;
            overflow-y: auto;
            margin-bottom: 0.5rem;
        }

        .customer-result-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem;
            cursor: pointer;
            border-radius: 6px;
            font-size: 0.8rem;
        }

        .customer-result-item:hover {
            background: var(--pos-gray-100);
        }

        .customer-result-item i {
            color: var(--pos-primary);
        }

        .cart-items-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.75rem;
        }

        .items-count {
            background: var(--pos-blue);
            color: white;
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
        }

        .cart-empty {
            text-align: center;
            padding: 2rem 1rem;
        }

        .cart-empty-icon {
            font-size: 3rem;
            color: var(--pos-gray-300);
            margin-bottom: 0.5rem;
        }

        .cart-empty-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--pos-gray-700);
        }

        .cart-empty-text {
            font-size: 0.75rem;
            color: var(--pos-gray-500);
        }

        .cart-item {
            display: flex;
            gap: 0.75rem;
            padding: 0.5rem 0;
            border-bottom: 1px solid var(--pos-gray-100);
        }

        .cart-item-image {
            width: 40px;
            height: 40px;
            border-radius: 6px;
            object-fit: cover;
            background: var(--pos-gray-100);
        }

        .cart-item-details {
            flex: 1;
        }

        .cart-item-name {
            font-size: 0.8rem;
            font-weight: 500;
            margin-bottom: 0.125rem;
        }

        .cart-item-meta {
            font-size: 0.7rem;
            color: var(--pos-gray-500);
        }

        .cart-item-actions {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 0.25rem;
        }

        .cart-item-remove {
            background: none;
            border: none;
            color: var(--pos-gray-400);
            cursor: pointer;
            font-size: 0.75rem;
        }

        .cart-item-remove:hover {
            color: #ef4444;
        }

        .cart-item-qty {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .qty-btn {
            width: 22px;
            height: 22px;
            border: 1px solid var(--pos-gray-200);
            border-radius: 4px;
            background: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
        }

        .qty-btn:hover {
            background: var(--pos-gray-100);
        }

        .qty-value {
            font-size: 0.8rem;
            font-weight: 500;
            min-width: 20px;
            text-align: center;
        }

        .cart-item-price {
            font-size: 0.8rem;
            font-weight: 600;
        }

        /* Tax & Discount Section */
        .adjustments-section {
            margin-top: 1rem;
            padding: 1rem;
            background: var(--pos-gray-50);
            border-radius: 8px;
        }

        .adjustment-row {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 0.75rem;
            align-items: center;
        }

        .adjustment-label {
            font-size: 0.75rem;
            font-weight: 500;
            width: 60px;
        }

        .adjustment-type {
            padding: 0.375rem 0.5rem;
            border: 1px solid var(--pos-gray-200);
            border-radius: 4px;
            font-size: 0.75rem;
            background: white;
        }

        .adjustment-input {
            flex: 1;
            padding: 0.375rem 0.5rem;
            border: 1px solid var(--pos-gray-200);
            border-radius: 4px;
            font-size: 0.75rem;
            width: 70px;
        }

        .adjustment-input:focus,
        .adjustment-type:focus {
            outline: none;
            border-color: var(--pos-blue);
        }

        /* Coupon Section */
        .coupon-section {
            margin-top: 0.75rem;
        }

        .coupon-row {
            display: flex;
            gap: 0.5rem;
        }

        .coupon-input {
            flex: 1;
            padding: 0.5rem;
            border: 1px solid var(--pos-gray-200);
            border-radius: 6px;
            font-size: 0.8rem;
        }

        .coupon-btn {
            padding: 0.5rem 1rem;
            background: var(--pos-primary);
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 0.8rem;
            cursor: pointer;
        }

        .coupon-btn:hover {
            background: var(--pos-primary-dark);
        }

        .coupon-applied {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.5rem;
            background: #dcfce7;
            border-radius: 6px;
            margin-top: 0.5rem;
        }

        .coupon-applied-text {
            font-size: 0.75rem;
            color: #166534;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .coupon-remove {
            background: none;
            border: none;
            color: #991b1b;
            cursor: pointer;
            font-size: 0.75rem;
        }

        /* Order Summary */
        .order-summary {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid var(--pos-gray-200);
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            font-size: 0.8rem;
            margin-bottom: 0.375rem;
        }

        .summary-row.discount {
            color: var(--pos-success);
        }

        .summary-row.total {
            font-size: 1rem;
            font-weight: 700;
            padding-top: 0.5rem;
            border-top: 1px solid var(--pos-gray-200);
            margin-top: 0.5rem;
        }

        .summary-total-value {
            color: var(--pos-primary);
            font-size: 1.25rem;
        }

        /* Cash Payment Section */
        .payment-section {
            margin-top: 1rem;
            padding: 1rem;
            background: var(--pos-gray-50);
            border-radius: 8px;
        }

        .payment-row {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 0.75rem;
            align-items: center;
        }

        .payment-label {
            font-size: 0.8rem;
            font-weight: 500;
            width: 100px;
        }

        .payment-input {
            flex: 1;
            padding: 0.5rem;
            border: 1px solid var(--pos-gray-200);
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .payment-input:focus {
            outline: none;
            border-color: var(--pos-blue);
        }

        .change-display {
            flex: 1;
            padding: 0.5rem;
            background: #dcfce7;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 700;
            color: #166534;
            text-align: right;
        }

        .change-negative {
            background: #fee2e2;
            color: #991b1b;
        }

        .payment-methods {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 0.75rem;
        }

        .payment-method-btn {
            flex: 1;
            padding: 0.75rem;
            border: 2px solid var(--pos-gray-200);
            border-radius: 8px;
            background: white;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.25rem;
        }

        .payment-method-btn.active {
            border-color: var(--pos-primary);
            background: rgba(18, 107, 89, 0.05);
        }

        .payment-method-btn i {
            font-size: 1.25rem;
            color: var(--pos-gray-600);
        }

        .payment-method-btn.active i {
            color: var(--pos-primary);
        }

        .payment-method-btn span {
            font-size: 0.75rem;
            font-weight: 500;
        }

        .cart-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid var(--pos-gray-200);
        }

        .checkout-btn {
            width: 100%;
            padding: 1rem;
            background: var(--pos-primary);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }

        .checkout-btn:hover {
            background: var(--pos-primary-dark);
        }

        .checkout-btn:disabled {
            background: var(--pos-gray-300);
            cursor: not-allowed;
        }

        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal {
            background: white;
            border-radius: 12px;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--pos-gray-200);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .modal-title {
            font-size: 1.125rem;
            font-weight: 600;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--pos-gray-500);
            cursor: pointer;
        }

        .modal-body {
            padding: 1.5rem;
        }

        .modal-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid var(--pos-gray-200);
            display: flex;
            justify-content: flex-end;
            gap: 0.75rem;
        }

        .modal-btn {
            padding: 0.75rem 1.5rem;
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
        }

        .btn-cancel {
            background: white;
            border: 1px solid var(--pos-gray-200);
            color: var(--pos-gray-700);
        }

        .btn-confirm {
            background: var(--pos-blue);
            border: none;
            color: white;
        }

        .option-group {
            margin-bottom: 1rem;
        }

        .option-label {
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
            display: block;
        }

        /* Receipt Modal */
        .receipt {
            background: white;
            padding: 1.5rem;
            text-align: center;
        }

        .receipt-header {
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px dashed var(--pos-gray-300);
        }

        .receipt-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .receipt-subtitle {
            font-size: 0.75rem;
            color: var(--pos-gray-500);
        }

        .receipt-row {
            display: flex;
            justify-content: space-between;
            padding: 0.25rem 0;
            font-size: 0.875rem;
        }

        .receipt-row.total {
            font-weight: 700;
            font-size: 1rem;
            border-top: 1px dashed var(--pos-gray-300);
            margin-top: 0.5rem;
            padding-top: 0.5rem;
        }

        .receipt-row.change {
            background: #dcfce7;
            padding: 0.5rem;
            border-radius: 4px;
            margin-top: 0.5rem;
        }

        .receipt-footer {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px dashed var(--pos-gray-300);
            font-size: 0.75rem;
            color: var(--pos-gray-500);
        }

        .receipt-status {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.25rem 0.75rem;
            background: #dcfce7;
            color: #166534;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
            margin-top: 0.5rem;
        }

        .toast {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background: var(--pos-primary);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            transform: translateY(100px);
            opacity: 0;
            transition: all 0.3s;
            z-index: 2000;
        }

        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        .toast.error {
            background: #ef4444;
        }

        .loading {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 3px solid var(--pos-gray-200);
            border-top-color: var(--pos-blue);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        #barcode-scanner video {
            width: 100%;
            border-radius: 8px;
        }
    </style>
</head>

<body>
    <div id="pos-app">
        <header class="pos-header">
            <div class="pos-header-left">
                <a href="{{ route('dashboard.index') }}" class="back-btn">
                    <i class="ti ti-arrow-left"></i> Back to Dashboard
                </a>
                <span class="pos-title">POS System</span>
            </div>
            <div class="pos-header-center">
                <div class="header-info"><i class="ti ti-lock-open"></i><span class="status-badge">Open</span></div>
                <div class="header-info"><i
                        class="ti ti-currency-dollar"></i><span>{{ $defaultCurrency->title ?? 'INR' }}</span></div>
                <div class="header-info"><i class="ti ti-clock"></i><span id="current-time">--:--:--</span></div>
            </div>
            <div class="pos-header-right">
                <div class="user-info">
                    <div class="user-details">
                        <div class="user-name">{{ Auth::user()->name }}</div>
                        <div class="user-email">{{ Auth::user()->email }}</div>
                    </div>
                    <img src="{{ Auth::user()->avatar_url }}" alt="" class="user-avatar">
                </div>
            </div>
        </header>

        <main class="pos-main">
            <section class="products-panel">
                <div class="products-header">
                    <h2 class="products-title">Products</h2>
                    <div class="search-container">
                        <i class="ti ti-search search-icon"></i>
                        <input type="text" class="search-input" id="product-search"
                            placeholder="Search by name, SKU, or barcode...">
                        <button class="barcode-btn" id="barcode-scan-btn" title="Scan Barcode"><i
                                class="ti ti-barcode"></i></button>
                    </div>
                </div>
                <div class="products-grid" id="products-grid">
                    <div class="loading">
                        <div class="spinner"></div>
                    </div>
                </div>
            </section>

            <aside class="cart-panel">
                <div class="cart-header">
                    <div class="cart-title"><i class="ti ti-shopping-cart"></i> Cart</div>
                    <button class="cart-delete-btn" id="clear-cart-btn"><i class="ti ti-trash"></i></button>
                </div>
                <div class="order-tabs">
                    <button class="order-tab active">Order #1</button>
                </div>
                <div class="cart-body">
                    <div class="customer-section">
                        <div class="section-title">Customer</div>
                        <div class="selected-customer" id="selected-customer-display">
                            <div class="selected-customer-info">
                                <i class="ti ti-user"></i>
                                <span id="selected-customer-name">Walk-in Customer</span>
                            </div>
                            <button class="change-customer-btn" id="change-customer-btn"><i
                                    class="ti ti-edit"></i></button>
                        </div>
                        <div id="customer-search-container" style="display:none;">
                            <input type="text" class="customer-input" id="customer-search"
                                placeholder="Search customer...">
                            <div class="customer-search-results" id="customer-search-results"></div>
                            <button class="add-customer-btn" id="add-customer-btn"><i class="ti ti-plus"></i> Add New
                                Customer</button>
                            <button class="walkin-customer-btn" id="walkin-customer-btn"><i class="ti ti-walk"></i> Use
                                Walk-in Customer</button>
                        </div>
                    </div>

                    <div class="cart-items-section">
                        <div class="cart-items-header">
                            <span class="section-title">Cart Items</span>
                            <span class="items-count" id="cart-count">0 items</span>
                        </div>
                        <div id="cart-items">
                            <div class="cart-empty">
                                <div class="cart-empty-icon"><i class="ti ti-shopping-cart"></i></div>
                                <div class="cart-empty-title">Your cart is empty</div>
                                <div class="cart-empty-text">Add products to begin</div>
                            </div>
                        </div>
                    </div>

                    <!-- Tax & Discount Adjustments -->
                    <div class="adjustments-section" id="adjustments-section" style="display:none;">
                        <div class="section-title">Tax & Discount</div>
                        <div class="adjustment-row">
                            <span class="adjustment-label">Tax:</span>
                            <select class="adjustment-type" id="tax-type">
                                <option value="percentage">%</option>
                                <option value="flat">Flat</option>
                            </select>
                            <input type="number" class="adjustment-input" id="tax-value" value="0" min="0" step="0.01"
                                placeholder="0">
                        </div>
                        <div class="adjustment-row">
                            <span class="adjustment-label">Discount:</span>
                            <select class="adjustment-type" id="discount-type">
                                <option value="percentage">%</option>
                                <option value="flat">Flat</option>
                            </select>
                            <input type="number" class="adjustment-input" id="discount-value" value="0" min="0"
                                step="0.01" placeholder="0">
                        </div>

                        <div class="coupon-section">
                            <div class="section-title">Coupon Code</div>
                            <div class="coupon-row">
                                <input type="text" class="coupon-input" id="coupon-code"
                                    placeholder="Enter coupon code...">
                                <button class="coupon-btn" id="apply-coupon-btn">Apply</button>
                            </div>
                            <div class="coupon-applied" id="coupon-applied" style="display:none;">
                                <span class="coupon-applied-text"><i class="ti ti-check"></i> <span
                                        id="applied-coupon-text">Coupon Applied</span></span>
                                <button class="coupon-remove" id="remove-coupon-btn"><i class="ti ti-x"></i></button>
                            </div>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="order-summary" id="order-summary" style="display:none;">
                        <div class="section-title">Order Summary</div>
                        <div class="summary-row"><span>Subtotal</span><span id="subtotal">$0.00</span></div>
                        <div class="summary-row discount" id="discount-row" style="display:none;">
                            <span>Discount</span><span id="discount-amount">-$0.00</span>
                        </div>
                        <div class="summary-row discount" id="coupon-row" style="display:none;"><span>Coupon (<span
                                    id="coupon-code-display"></span>)</span><span id="coupon-amount">-$0.00</span></div>
                        <div class="summary-row" id="tax-row"><span>Tax</span><span id="tax-amount">$0.00</span></div>
                        <div class="summary-row total"><span>Total</span><span class="summary-total-value"
                                id="total">$0.00</span></div>
                    </div>

                    <!-- Payment Section -->
                    <div class="payment-section" id="payment-section" style="display:none;">
                        <div class="section-title">Payment</div>
                        <div class="payment-methods">
                            <button class="payment-method-btn active" data-method="cash">
                                <i class="ti ti-cash"></i>
                                <span>Cash</span>
                            </button>
                            <button class="payment-method-btn" data-method="card">
                                <i class="ti ti-credit-card"></i>
                                <span>Card</span>
                            </button>
                        </div>
                        <div id="cash-payment-section">
                            <div class="payment-row">
                                <span class="payment-label">Cash Received:</span>
                                <input type="number" class="payment-input" id="cash-received" placeholder="0.00" min="0"
                                    step="0.01">
                            </div>
                            <div class="payment-row">
                                <span class="payment-label">Change:</span>
                                <div class="change-display" id="change-display">$0.00</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="cart-footer">
                    <button class="checkout-btn" id="checkout-btn" disabled>
                        <i class="ti ti-shopping-cart-check"></i> Checkout
                    </button>
                </div>
            </aside>
        </main>

        <!-- Customer Modal -->
        <div class="modal-overlay" id="customer-modal">
            <div class="modal">
                <div class="modal-header">
                    <h3 class="modal-title">New Customer</h3>
                    <button class="modal-close" onclick="POS.closeCustomerModal()">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="option-group">
                        <label class="option-label">Customer Name *</label>
                        <input type="text" class="customer-input" id="new-customer-name">
                    </div>
                    <div class="option-group">
                        <label class="option-label">Customer Email</label>
                        <input type="email" class="customer-input" id="new-customer-email">
                    </div>
                    <div class="option-group">
                        <label class="option-label">Customer Phone</label>
                        <input type="tel" class="customer-input" id="new-customer-phone">
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="modal-btn btn-cancel" onclick="POS.closeCustomerModal()">Cancel</button>
                    <button class="modal-btn btn-confirm" onclick="POS.createCustomer()">Create Customer</button>
                </div>
            </div>
        </div>

        <!-- Barcode Scanner Modal -->
        <div class="modal-overlay" id="scanner-modal">
            <div class="modal">
                <div class="modal-header">
                    <h3 class="modal-title">Scan Barcode</h3>
                    <button class="modal-close" onclick="POS.closeScannerModal()">&times;</button>
                </div>
                <div class="modal-body">
                    <div id="barcode-scanner"></div>
                    <div class="option-group" style="margin-top: 1rem;">
                        <label class="option-label">Or enter barcode manually:</label>
                        <input type="text" class="customer-input" id="manual-barcode"
                            placeholder="Enter barcode or SKU...">
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="modal-btn btn-cancel" onclick="POS.closeScannerModal()">Cancel</button>
                    <button class="modal-btn btn-confirm" onclick="POS.searchBarcode()">Search</button>
                </div>
            </div>
        </div>

        <!-- Receipt Modal -->
        <div class="modal-overlay" id="receipt-modal">
            <div class="modal">
                <div class="modal-header">
                    <h3 class="modal-title">Order Complete</h3>
                    <button class="modal-close" onclick="POS.closeReceiptModal()">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="receipt" id="receipt-content">
                        <!-- Receipt will be generated here -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="modal-btn btn-cancel" onclick="POS.closeReceiptModal()">Close</button>
                    <button class="modal-btn btn-confirm" onclick="POS.printReceipt()"><i class="ti ti-printer"></i>
                        Print Receipt</button>
                </div>
            </div>
        </div>

        <div class="toast" id="toast">
            <div class="toast-icon"><i class="ti ti-check"></i></div>
            <span id="toast-message">Success!</span>
        </div>
    </div>

    <script>
        const POS = {
            cart: [],
            products: [],
            selectedCustomer: { id: null, name: 'Walk-in Customer', isWalkin: true },
            selectedPaymentMethod: 'cash',
            appliedCoupon: null,
            quaggaStarted: false,
            currencySymbol: "{{ $defaultCurrency->symbol ?? '$' }}",

            init() {
                this.loadProducts();
                this.setupEventListeners();
                this.updateClock();
                setInterval(() => this.updateClock(), 1000);
            },

            updateClock() {
                document.getElementById('current-time').textContent = new Date().toLocaleTimeString();
            },

            async loadProducts(search = '') {
                const grid = document.getElementById('products-grid');
                grid.innerHTML = '<div class="loading"><div class="spinner"></div></div>';

                try {
                    const url = `/admin/pos/products${search ? '?search=' + encodeURIComponent(search) : ''}`;
                    const response = await fetch(url, {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });

                    if (!response.ok) throw new Error('Failed to load products');

                    const data = await response.json();

                    if (data.data && data.data.items) {
                        this.products = data.data.items;
                        this.renderProducts();
                    } else {
                        this.products = [];
                        this.renderProducts();
                    }
                } catch (error) {
                    console.error('Error:', error);
                    grid.innerHTML = `<p style="padding: 2rem; text-align: center; color: #ef4444;">Error: ${error.message}</p>`;
                }
            },

            renderProducts() {
                const grid = document.getElementById('products-grid');
                if (!this.products.length) {
                    grid.innerHTML = '<p style="padding: 2rem; text-align: center;">No products found</p>';
                    return;
                }

                grid.innerHTML = this.products.map(p => `
                    <div class="product-card" onclick="POS.addToCart(${p.id})">
                        <img src="${p.image || '/vendor/core/core/base/images/placeholder.png'}" class="product-image" alt="${p.name}">
                        <span class="product-stock ${p.quantity > 0 ? 'stock-in' : 'stock-out'}">${p.quantity > 0 ? 'In stock' : 'Out'}</span>
                        <div class="product-sku">${p.sku || 'N/A'}</div>
                        <div class="product-name" title="${p.name}">${p.name}</div>
                        <div class="product-price">
                            <span class="current-price">${this.currencySymbol}${(p.price || 0).toFixed(2)}</span>
                        </div>
                        <button class="add-to-cart-btn" ${p.quantity <= 0 ? 'disabled' : ''}>
                            <i class="ti ti-plus"></i> Add
                        </button>
                    </div>
                `).join('');
            },

            addToCart(productId) {
                const product = this.products.find(p => p.id === productId);
                if (!product || product.quantity <= 0) return;

                const existing = this.cart.find(c => c.product_id === productId);
                if (existing) {
                    existing.quantity++;
                } else {
                    this.cart.push({
                        product_id: product.id,
                        name: product.name,
                        sku: product.sku,
                        price: product.price,
                        image: product.image,
                        quantity: 1
                    });
                }
                this.renderCart();
                this.showToast('Added to cart!');
            },

            removeFromCart(index) {
                this.cart.splice(index, 1);
                this.renderCart();
            },

            updateQty(index, delta) {
                this.cart[index].quantity = Math.max(1, this.cart[index].quantity + delta);
                this.renderCart();
            },

            clearCart() {
                if (confirm('Clear all items?')) {
                    this.cart = [];
                    this.appliedCoupon = null;
                    this.renderCart();
                }
            },

            renderCart() {
                const container = document.getElementById('cart-items');
                const count = document.getElementById('cart-count');
                const adjustments = document.getElementById('adjustments-section');
                const summary = document.getElementById('order-summary');
                const payment = document.getElementById('payment-section');
                const checkoutBtn = document.getElementById('checkout-btn');

                const totalItems = this.cart.reduce((s, i) => s + i.quantity, 0);
                count.textContent = `${totalItems} items`;

                if (!this.cart.length) {
                    container.innerHTML = `<div class="cart-empty"><div class="cart-empty-icon"><i class="ti ti-shopping-cart"></i></div><div class="cart-empty-title">Your cart is empty</div></div>`;
                    adjustments.style.display = 'none';
                    summary.style.display = 'none';
                    payment.style.display = 'none';
                    checkoutBtn.disabled = true;
                    return;
                }

                container.innerHTML = this.cart.map((item, idx) => `
                    <div class="cart-item">
                        <img src="${item.image || '/vendor/core/core/base/images/placeholder.png'}" class="cart-item-image">
                        <div class="cart-item-details">
                            <div class="cart-item-name">${item.name}</div>
                            <div class="cart-item-meta">${this.currencySymbol}${item.price.toFixed(2)} x ${item.quantity}</div>
                        </div>
                        <div class="cart-item-actions">
                            <button class="cart-item-remove" onclick="POS.removeFromCart(${idx})"><i class="ti ti-trash"></i></button>
                            <div class="cart-item-qty">
                                <button class="qty-btn" onclick="POS.updateQty(${idx},-1)">-</button>
                                <span class="qty-value">${item.quantity}</span>
                                <button class="qty-btn" onclick="POS.updateQty(${idx},1)">+</button>
                            </div>
                            <div class="cart-item-price">${this.currencySymbol}${(item.price * item.quantity).toFixed(2)}</div>
                        </div>
                    </div>
                `).join('');

                adjustments.style.display = 'block';
                summary.style.display = 'block';
                payment.style.display = 'block';
                checkoutBtn.disabled = false;
                this.updateSummary();
            },

            updateSummary() {
                const subtotal = this.cart.reduce((s, i) => s + (i.price * i.quantity), 0);

                // Get tax settings
                const taxType = document.getElementById('tax-type').value;
                const taxValue = parseFloat(document.getElementById('tax-value').value) || 0;

                // Get discount settings
                const discountType = document.getElementById('discount-type').value;
                const discountValue = parseFloat(document.getElementById('discount-value').value) || 0;

                // Calculate discount
                let discountAmount = 0;
                if (discountValue > 0) {
                    discountAmount = discountType === 'percentage' ? subtotal * (discountValue / 100) : discountValue;
                }

                // Calculate coupon discount
                let couponAmount = 0;
                if (this.appliedCoupon) {
                    couponAmount = this.appliedCoupon.type === 'percentage'
                        ? subtotal * (this.appliedCoupon.value / 100)
                        : this.appliedCoupon.value;
                }

                const afterDiscount = Math.max(0, subtotal - discountAmount - couponAmount);

                // Calculate tax
                let taxAmount = 0;
                if (taxValue > 0) {
                    taxAmount = taxType === 'percentage' ? afterDiscount * (taxValue / 100) : taxValue;
                }

                const total = afterDiscount + taxAmount;

                // Update display
                document.getElementById('subtotal').textContent = `${this.currencySymbol}${subtotal.toFixed(2)}`;

                const discountRow = document.getElementById('discount-row');
                if (discountAmount > 0) {
                    discountRow.style.display = 'flex';
                    document.getElementById('discount-amount').textContent = `-${this.currencySymbol}${discountAmount.toFixed(2)}`;
                } else {
                    discountRow.style.display = 'none';
                }

                const couponRow = document.getElementById('coupon-row');
                if (couponAmount > 0 && this.appliedCoupon) {
                    couponRow.style.display = 'flex';
                    document.getElementById('coupon-code-display').textContent = this.appliedCoupon.code;
                    document.getElementById('coupon-amount').textContent = `-${this.currencySymbol}${couponAmount.toFixed(2)}`;
                } else {
                    couponRow.style.display = 'none';
                }

                document.getElementById('tax-amount').textContent = `${this.currencySymbol}${taxAmount.toFixed(2)}`;
                document.getElementById('total').textContent = `${this.currencySymbol}${total.toFixed(2)}`;

                // Update change calculation
                this.updateChange();
            },

            updateChange() {
                const totalText = document.getElementById('total').textContent;
                // Safely remove currency symbol - escape regex special chars if needed, or just replace substring
                const total = parseFloat(totalText.replace(this.currencySymbol, '')) || 0;
                const cashReceived = parseFloat(document.getElementById('cash-received').value) || 0;
                const change = cashReceived - total;

                const changeDisplay = document.getElementById('change-display');
                changeDisplay.textContent = `${this.currencySymbol}${Math.abs(change).toFixed(2)}`;
                changeDisplay.className = 'change-display' + (change < 0 ? ' change-negative' : '');
            },

            async applyCoupon() {
                const code = document.getElementById('coupon-code').value.trim();
                if (!code) {
                    this.showToast('Enter a coupon code', true);
                    return;
                }

                const subtotal = this.cart.reduce((s, i) => s + (i.price * i.quantity), 0);

                try {
                    const response = await fetch('/admin/pos/apply-coupon', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ code, subtotal })
                    });

                    const data = await response.json();

                    if (data.error) throw new Error(data.message);

                    this.appliedCoupon = {
                        code: data.data.code,
                        type: data.data.type,
                        value: data.data.value,
                        discount: data.data.discount
                    };

                    document.getElementById('coupon-applied').style.display = 'flex';
                    document.getElementById('applied-coupon-text').textContent = `${data.data.code} - ${data.data.type === 'percentage' ? data.data.value + '%' : this.currencySymbol + data.data.value} off`;
                    document.getElementById('coupon-code').value = '';

                    this.updateSummary();
                    this.showToast('Coupon applied!');
                } catch (error) {
                    this.showToast(error.message || 'Invalid coupon', true);
                }
            },

            removeCoupon() {
                this.appliedCoupon = null;
                document.getElementById('coupon-applied').style.display = 'none';
                document.getElementById('coupon-code').value = '';
                this.updateSummary();
            },

            async checkout() {
                if (!this.cart.length) return;

                const totalText = document.getElementById('total').textContent;
                const total = parseFloat(totalText.replace(this.currencySymbol, '')) || 0;
                const cashReceived = parseFloat(document.getElementById('cash-received').value) || 0;

                if (this.selectedPaymentMethod === 'cash' && cashReceived < total) {
                    this.showToast('Insufficient cash received', true);
                    return;
                }

                const btn = document.getElementById('checkout-btn');
                btn.disabled = true;
                btn.innerHTML = '<div class="spinner" style="width:20px;height:20px;"></div> Processing...';

                try {
                    const response = await fetch('/admin/pos/checkout', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            items: this.cart.map(i => ({ product_id: i.product_id, quantity: i.quantity })),
                            customer_id: this.selectedCustomer?.id || null,
                            payment_method: this.selectedPaymentMethod,
                            tax_type: document.getElementById('tax-type').value,
                            tax_value: parseFloat(document.getElementById('tax-value').value) || 0,
                            discount_type: document.getElementById('discount-type').value,
                            discount_value: parseFloat(document.getElementById('discount-value').value) || 0,
                            coupon_code: this.appliedCoupon?.code || null,
                            cash_received: cashReceived
                        })
                    });

                    const data = await response.json();
                    if (data.error) throw new Error(data.message);

                    // Show receipt
                    this.showReceipt(data.data);

                    // Reset cart
                    this.cart = [];
                    this.appliedCoupon = null;
                    document.getElementById('tax-value').value = 0;
                    document.getElementById('discount-value').value = 0;
                    document.getElementById('cash-received').value = '';
                    this.renderCart();
                    this.loadProducts();

                } catch (error) {
                    this.showToast(error.message || 'Checkout failed', true);
                } finally {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="ti ti-shopping-cart-check"></i> Checkout';
                }
            },

            showReceipt(orderData) {
                const receiptContent = document.getElementById('receipt-content');
                const change = orderData.change || 0;
                const sym = this.currencySymbol;

                receiptContent.innerHTML = `
                    <div class="receipt-header">
                        <div class="receipt-title">Order ${orderData.order_code}</div>
                        <div class="receipt-subtitle">${new Date().toLocaleString()}</div>
                        <div class="receipt-status"><i class="ti ti-check"></i> ${orderData.payment_status}</div>
                    </div>
                    <div class="receipt-row"><span>Subtotal</span><span>${sym}${orderData.subtotal.toFixed(2)}</span></div>
                    ${orderData.discount > 0 ? `<div class="receipt-row" style="color: #22c55e;"><span>Discount</span><span>-${sym}${orderData.discount.toFixed(2)}</span></div>` : ''}
                    <div class="receipt-row"><span>Tax</span><span>${sym}${orderData.tax.toFixed(2)}</span></div>
                    <div class="receipt-row total"><span>Total</span><span>${sym}${orderData.total.toFixed(2)}</span></div>
                    <div class="receipt-row"><span>Payment Method</span><span>${orderData.payment_method}</span></div>
                    <div class="receipt-row"><span>Cash Received</span><span>${sym}${orderData.cash_received.toFixed(2)}</span></div>
                    <div class="receipt-row change"><span>Change</span><span>${sym}${change.toFixed(2)}</span></div>
                    <div class="receipt-footer">Thank you for your purchase!</div>
                `;

                document.getElementById('receipt-modal').classList.add('active');
            },

            closeReceiptModal() {
                document.getElementById('receipt-modal').classList.remove('active');
            },

            printReceipt() {
                const content = document.getElementById('receipt-content').innerHTML;
                const printWindow = window.open('', '_blank');
                printWindow.document.write(`
                    <html><head><title>Receipt</title>
                    <style>
                        body { font-family: 'Courier New', monospace; max-width: 300px; margin: 0 auto; padding: 20px; }
                        .receipt-header { text-align: center; border-bottom: 1px dashed #333; padding-bottom: 10px; margin-bottom: 10px; }
                        .receipt-title { font-size: 18px; font-weight: bold; }
                        .receipt-subtitle { font-size: 12px; color: #666; }
                        .receipt-status { display: inline-block; padding: 2px 8px; background: #dcfce7; color: #166534; border-radius: 10px; font-size: 12px; margin-top: 5px; }
                        .receipt-row { display: flex; justify-content: space-between; padding: 4px 0; }
                        .receipt-row.total { font-weight: bold; border-top: 1px dashed #333; margin-top: 5px; padding-top: 5px; }
                        .receipt-row.change { background: #dcfce7; padding: 5px; border-radius: 4px; }
                        .receipt-footer { text-align: center; margin-top: 10px; padding-top: 10px; border-top: 1px dashed #333; font-size: 12px; }
                    </style></head><body>${content}</body></html>
                `);
                printWindow.document.close();
                printWindow.print();
            },

            openScannerModal() {
                document.getElementById('scanner-modal').classList.add('active');
                document.getElementById('manual-barcode').value = '';
            },

            closeScannerModal() {
                document.getElementById('scanner-modal').classList.remove('active');
            },

            async searchBarcode() {
                const code = document.getElementById('manual-barcode').value.trim();
                if (!code) { this.showToast('Enter a barcode', true); return; }

                try {
                    const response = await fetch(`/admin/pos/barcode/${encodeURIComponent(code)}`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await response.json();

                    if (data.error) throw new Error(data.message);

                    this.closeScannerModal();
                    const product = data.data;
                    const existing = this.cart.find(c => c.product_id === product.id);
                    if (existing) {
                        existing.quantity++;
                    } else {
                        this.cart.push({
                            product_id: product.id,
                            name: product.name,
                            sku: product.sku,
                            price: product.price,
                            image: product.image,
                            quantity: 1
                        });
                    }
                    this.renderCart();
                    this.showToast(`${product.name} added!`);
                } catch (error) {
                    this.showToast(error.message || 'Not found', true);
                }
            },

            openCustomerModal() {
                document.getElementById('customer-modal').classList.add('active');
            },

            closeCustomerModal() {
                document.getElementById('customer-modal').classList.remove('active');
            },

            async createCustomer() {
                const name = document.getElementById('new-customer-name').value.trim();
                const email = document.getElementById('new-customer-email').value.trim();
                const phone = document.getElementById('new-customer-phone').value.trim();

                if (!name) { this.showToast('Enter customer name', true); return; }

                try {
                    const response = await fetch('/admin/pos/customers', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ name, email, phone })
                    });

                    const data = await response.json();
                    if (data.error) throw new Error(data.message);

                    this.selectedCustomer = { id: data.data.id, name: data.data.name, isWalkin: false };
                    this.updateCustomerDisplay();
                    document.getElementById('customer-search-container').style.display = 'none';
                    document.getElementById('selected-customer-display').style.display = 'flex';
                    this.closeCustomerModal();
                    this.showToast('Customer created!');
                } catch (error) {
                    this.showToast(error.message || 'Failed', true);
                }
            },

            // Customer selection methods
            showCustomerSearch() {
                document.getElementById('selected-customer-display').style.display = 'none';
                document.getElementById('customer-search-container').style.display = 'block';
                document.getElementById('customer-search').focus();
            },

            selectWalkinCustomer() {
                this.selectedCustomer = { id: null, name: 'Walk-in Customer', isWalkin: true };
                this.updateCustomerDisplay();
                document.getElementById('customer-search-container').style.display = 'none';
                document.getElementById('selected-customer-display').style.display = 'flex';
            },

            selectCustomer(customer) {
                this.selectedCustomer = { id: customer.id, name: customer.name, isWalkin: false };
                this.updateCustomerDisplay();
                document.getElementById('customer-search-container').style.display = 'none';
                document.getElementById('selected-customer-display').style.display = 'flex';
                document.getElementById('customer-search-results').innerHTML = '';
            },

            updateCustomerDisplay() {
                document.getElementById('selected-customer-name').textContent = this.selectedCustomer.name;
            },

            async searchCustomers(query) {
                if (!query || query.length < 2) {
                    document.getElementById('customer-search-results').innerHTML = '';
                    return;
                }

                try {
                    const response = await fetch(`/admin/pos/customers?search=${encodeURIComponent(query)}`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await response.json();

                    const results = document.getElementById('customer-search-results');
                    if (data.data && data.data.length > 0) {
                        results.innerHTML = data.data.map(c => `
                            <div class="customer-result-item" onclick="POS.selectCustomer({id: ${c.id}, name: '${c.name.replace(/'/g, "\\'")}', email: '${c.email || ''}'})">
                                <i class="ti ti-user"></i>
                                <span>${c.name}${c.phone ? ' - ' + c.phone : ''}</span>
                            </div>
                        `).join('');
                    } else {
                        results.innerHTML = '<div style="padding: 0.5rem; font-size: 0.75rem; color: #6b7280;">No customers found</div>';
                    }
                } catch (error) {
                    console.error('Error searching customers:', error);
                }
            },

            showToast(message, isError = false) {
                const toast = document.getElementById('toast');
                document.getElementById('toast-message').textContent = message;
                toast.className = 'toast show' + (isError ? ' error' : '');
                setTimeout(() => toast.className = 'toast', 3000);
            },

            setupEventListeners() {
                let searchTimeout;
                document.getElementById('product-search').addEventListener('input', (e) => {
                    clearTimeout(searchTimeout);
                    searchTimeout = setTimeout(() => this.loadProducts(e.target.value), 300);
                });

                document.getElementById('clear-cart-btn').addEventListener('click', () => this.clearCart());
                document.getElementById('checkout-btn').addEventListener('click', () => this.checkout());
                document.getElementById('add-customer-btn').addEventListener('click', () => this.openCustomerModal());
                document.getElementById('barcode-scan-btn').addEventListener('click', () => this.openScannerModal());
                document.getElementById('apply-coupon-btn').addEventListener('click', () => this.applyCoupon());
                document.getElementById('remove-coupon-btn').addEventListener('click', () => this.removeCoupon());

                // Customer selection
                document.getElementById('change-customer-btn').addEventListener('click', () => this.showCustomerSearch());
                document.getElementById('walkin-customer-btn').addEventListener('click', () => this.selectWalkinCustomer());

                // Customer search
                let customerSearchTimeout;
                document.getElementById('customer-search').addEventListener('input', (e) => {
                    clearTimeout(customerSearchTimeout);
                    customerSearchTimeout = setTimeout(() => this.searchCustomers(e.target.value), 300);
                });

                // Tax & Discount changes
                ['tax-type', 'tax-value', 'discount-type', 'discount-value'].forEach(id => {
                    document.getElementById(id).addEventListener('change', () => this.updateSummary());
                    document.getElementById(id).addEventListener('input', () => this.updateSummary());
                });

                // Cash received
                document.getElementById('cash-received').addEventListener('input', () => this.updateChange());

                // Payment methods
                document.querySelectorAll('.payment-method-btn').forEach(btn => {
                    btn.addEventListener('click', () => {
                        document.querySelectorAll('.payment-method-btn').forEach(b => b.classList.remove('active'));
                        btn.classList.add('active');
                        this.selectedPaymentMethod = btn.dataset.method;
                        document.getElementById('cash-payment-section').style.display =
                            btn.dataset.method === 'cash' ? 'block' : 'none';
                    });
                });

                document.querySelectorAll('.modal-overlay').forEach(overlay => {
                    overlay.addEventListener('click', (e) => {
                        if (e.target === overlay) overlay.classList.remove('active');
                    });
                });

                // Hardware barcode scanner
                let barcodeBuffer = '';
                let barcodeTimeout;
                document.addEventListener('keypress', (e) => {
                    if (document.activeElement.tagName === 'INPUT') return;
                    clearTimeout(barcodeTimeout);
                    barcodeBuffer += e.key;
                    barcodeTimeout = setTimeout(() => {
                        if (barcodeBuffer.length > 5) {
                            document.getElementById('manual-barcode').value = barcodeBuffer;
                            this.searchBarcode();
                        }
                        barcodeBuffer = '';
                    }, 100);
                });
            }
        };

        document.addEventListener('DOMContentLoaded', () => POS.init());
    </script>
</body>

</html>