@extends('backend.layouts.master')
@section('section-title', __('Report'))
@section('page-title', __('Balance Sheet'))

@push('css')
    <style>
        .bs-outer-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            max-width: 960px;
            margin: 12px auto 30px auto;
            padding: 26px 38px 42px 38px;
            color: #1e293b;
        }
        .bs-top-bar {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 6px;
        }
        .bs-print-btn {
            background-color: #3b82f6 !important;
            border: 1px solid #3b82f6 !important;
            color: #ffffff !important;
            padding: 7px 22px !important;
            border-radius: 5px !important;
            font-size: 13.5px !important;
            font-weight: 500 !important;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }
        .bs-print-btn:hover {
            background-color: #2563eb !important;
            border-color: #2563eb !important;
            color: #ffffff !important;
        }
        .bs-header {
            text-align: center;
            padding-bottom: 14px;
            border-bottom: 1px solid #94a3b8;
            margin-bottom: 18px;
        }
        .bs-date {
            font-size: 14.5px;
            font-weight: 400;
            color: #334155;
            margin-bottom: 3px;
        }
        .bs-title {
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }
        .bs-main-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        .bs-col-cell {
            width: 50%;
            vertical-align: top;
            padding: 0;
        }
        .bs-col-left {
            border-right: 1px solid #94a3b8;
            padding-right: 26px;
        }
        .bs-col-right {
            padding-left: 26px;
        }
        .bs-col-heading {
            text-align: center;
            font-size: 14.5px;
            font-weight: 700;
            color: #1e293b;
            padding: 4px 0 12px 0;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 8px;
        }
        .bs-inner-table {
            width: 100%;
            border-collapse: collapse;
        }
        .bs-inner-table td {
            padding: 9px 2px;
            font-size: 14.5px;
            color: #334155;
            border: none;
            line-height: 1.4;
        }
        .bs-inner-table td.bs-lbl {
            text-align: left;
        }
        .bs-inner-table td.bs-val {
            text-align: right;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }
        .bs-inner-table tr.bs-total-row td {
            border-top: 1px solid #e2e8f0;
            padding-top: 14px;
            padding-bottom: 8px;
            font-weight: 700;
            color: #1e293b;
        }
        .bs-footer-pl {
            text-align: center;
            margin-top: 26px;
            padding-top: 6px;
            font-size: 15px;
            font-weight: 700;
            color: #1e293b;
            font-variant-numeric: tabular-nums;
        }
        .bs-footer-pl .bs-pl-val {
            margin-left: 16px;
        }

        /* Keep crisp white paper styling even in dark mode */
        #balanceSheetPrintable,
        #balanceSheetPrintable table,
        #balanceSheetPrintable tbody,
        #balanceSheetPrintable tr,
        #balanceSheetPrintable td {
            background: #ffffff !important;
            background-color: #ffffff !important;
            color: #1e293b !important;
        }
        #balanceSheetPrintable tr:hover,
        #balanceSheetPrintable tr:nth-child(even),
        #balanceSheetPrintable tr:nth-child(odd) {
            background: #ffffff !important;
            background-color: #ffffff !important;
        }

        @media screen and (max-width: 767px) {
            .bs-outer-card {
                padding: 18px 16px 28px 16px;
            }
            .bs-col-cell {
                display: block;
                width: 100%;
            }
            .bs-col-left {
                border-right: none;
                border-bottom: 1px solid #cbd5e1;
                padding-right: 0;
                padding-bottom: 16px;
                margin-bottom: 16px;
            }
            .bs-col-right {
                padding-left: 0;
            }
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 14mm 15mm;
            }
            html, body {
                background: #ffffff !important;
                background-color: #ffffff !important;
                color: #000000 !important;
            }
            .print-hide,
            .leftbar,
            .modern-sidebar,
            .sidebar-overlay,
            header,
            footer,
            nav,
            .topbar,
            .topbar-mobile,
            .footerbar,
            .breadcrumbbar,
            #ai-chatbot-container,
            .chatbot-btn,
            #paymentQrModal {
                display: none !important;
            }
            .main-container,
            #containerbar,
            .rightbar,
            .contentbar {
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                background: #ffffff !important;
            }
            .bs-outer-card {
                box-shadow: none !important;
                border: none !important;
                margin: 0 auto !important;
                padding: 8px 6px !important;
                max-width: 100% !important;
                width: 100% !important;
            }
            .bs-main-table {
                display: table !important;
                width: 100% !important;
                table-layout: fixed !important;
            }
            .bs-main-table > tbody {
                display: table-row-group !important;
            }
            .bs-main-table > tbody > tr {
                display: table-row !important;
            }
            .bs-col-cell {
                display: table-cell !important;
                width: 50% !important;
                vertical-align: top !important;
            }
            .bs-col-left {
                border-right: 1px solid #64748b !important;
                border-bottom: none !important;
                padding-right: 22px !important;
                padding-bottom: 0 !important;
                margin-bottom: 0 !important;
            }
            .bs-col-right {
                padding-left: 22px !important;
            }
        }
    </style>
@endpush

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="bs-outer-card" id="balanceSheetPrintable">
                <div class="bs-top-bar print-hide">
                    <button type="button" class="btn bs-print-btn" onclick="window.print()">
                        {{ __('Print') }}
                    </button>
                </div>

                <div class="bs-header">
                    <div class="bs-date">{{ __('Date:') }} {{ $reportDate }}</div>
                    <h4 class="bs-title">{{ __('Balance Sheet') }}</h4>
                </div>

                <table class="bs-main-table">
                    <tbody>
                        <tr>
                            {{-- LEFT COLUMN: LIABILITIES --}}
                            <td class="bs-col-cell bs-col-left">
                                <div class="bs-col-heading">{{ __('Liabilities') }}</div>
                                <table class="bs-inner-table">
                                    <tbody>
                                        <tr>
                                            <td class="bs-lbl">{{ __('Capital Account') }}</td>
                                            <td class="bs-val">{{ number_format($capitalAccount, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td class="bs-lbl">{{ __('Supplier Payable') }}</td>
                                            <td class="bs-val">{{ number_format($supplierPayable, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td class="bs-lbl">{{ __('Order Advance') }}</td>
                                            <td class="bs-val">{{ number_format($orderAdvance, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td class="bs-lbl">{{ __('Plain Loan Liabilities') }}</td>
                                            <td class="bs-val">{{ number_format($plainLoanLiabilities, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td class="bs-lbl">{{ __('CC Loan') }}</td>
                                            <td class="bs-val">{{ number_format($ccLoan, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td class="bs-lbl">{{ __('Term Loan') }}</td>
                                            <td class="bs-val">{{ number_format($termLoan, 2) }}</td>
                                        </tr>
                                        <tr class="bs-total-row">
                                            <td class="bs-lbl">{{ __('Total Liabilities') }}</td>
                                            <td class="bs-val">{{ number_format($totalLiabilities, 2) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>

                            {{-- RIGHT COLUMN: ASSETS --}}
                            <td class="bs-col-cell bs-col-right">
                                <div class="bs-col-heading">{{ __('Assets') }}</div>
                                <table class="bs-inner-table">
                                    <tbody>
                                        <tr>
                                            <td class="bs-lbl">{{ __('Fixed Assets') }}</td>
                                            <td class="bs-val">{{ number_format($fixedAssets, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td class="bs-lbl">{{ __('Stock Value') }}</td>
                                            <td class="bs-val">{{ number_format($stockValue, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td class="bs-lbl">{{ __('Customer Receivable') }}</td>
                                            <td class="bs-val">{{ number_format($customerReceivable, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td class="bs-lbl">{{ __('Plain Loan Assets') }}</td>
                                            <td class="bs-val">{{ number_format($plainLoanAssets, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td class="bs-lbl">{{ __('Bank Balance') }}</td>
                                            <td class="bs-val">{{ number_format($bankBalance, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td class="bs-lbl">{{ __('Cash in Hand') }}</td>
                                            <td class="bs-val">{{ number_format($cashInHand, 2) }}</td>
                                        </tr>
                                        <tr class="bs-total-row">
                                            <td class="bs-lbl">{{ __('Total Assets') }}</td>
                                            <td class="bs-val">{{ number_format($totalAssets, 2) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div class="bs-footer-pl">
                    <span>{{ __('Profit & Loss A/C') }}</span>
                    <span class="bs-pl-val">{{ number_format($profitAndLossAc, 2) }}</span>
                </div>
            </div>
        </div>
    </div>
@endsection
