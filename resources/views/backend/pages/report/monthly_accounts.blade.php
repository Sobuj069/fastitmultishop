@extends('backend.layouts.master')
@section('section-title', __('Report'))
@section('page-title', __('Monthly Accounts Report'))

@push('css')
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        .monthly-statement-wrapper {
            background: #ffffff;
            color: #000000;
            max-width: 780px;
            margin: 10px auto 25px auto;
            padding: 34px 40px 44px 40px;
            border: 1px solid #cbd5e1;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.08);
            font-family: 'Calibri', 'Noto Sans Bengali', 'Segoe UI', Arial, sans-serif;
        }
        .ms-header {
            text-align: center;
            padding-bottom: 6px;
        }
        .ms-company {
            font-size: 19px;
            font-weight: 700;
            color: #000000;
            line-height: 1.3;
        }
        .ms-address {
            font-size: 14.5px;
            font-weight: 700;
            color: #000000;
            line-height: 1.35;
        }
        .ms-rule {
            border: 0;
            border-top: 1.5px solid #000000;
            margin: 4px 0;
        }
        .ms-title-block {
            text-align: center;
            padding: 3px 0 4px 0;
        }
        .ms-title {
            font-size: 16px;
            font-weight: 700;
            color: #000000;
        }
        .ms-date-row {
            font-size: 14.5px;
            font-weight: 700;
            color: #000000;
            margin-top: 2px;
        }
        .ms-currency-note {
            font-size: 11.5px;
            font-weight: 600;
            color: #334155;
            margin-top: 2px;
        }
        .ms-body-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2px;
            table-layout: fixed;
        }
        .ms-col-cell {
            width: 50%;
            vertical-align: top;
            padding: 0;
        }
        .ms-col-left {
            border-right: 1.5px solid #000000;
            padding-right: 10px;
        }
        .ms-col-right {
            padding-left: 10px;
        }
        .ms-inner-table {
            width: 100%;
            border-collapse: collapse;
        }
        .ms-inner-table td {
            padding: 2.5px 2px;
            font-size: 14.5px;
            line-height: 1.45;
            color: #000000;
            border: none;
        }
        .ms-inner-table td.ms-lbl {
            text-align: left;
            word-break: break-word;
        }
        .ms-inner-table td.ms-val {
            text-align: right;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
            padding-left: 8px;
        }
        .ms-inner-table tr.ms-total-row td {
            border-top: 1.5px solid #000000;
            font-weight: 700;
            padding-top: 4px;
            padding-bottom: 4px;
        }
        .ms-spacer-row td {
            height: 22px;
        }
        #monthlyAccountsStatement,
        #monthlyAccountsStatement table,
        #monthlyAccountsStatement tbody,
        #monthlyAccountsStatement tr,
        #monthlyAccountsStatement td {
            background: #ffffff !important;
            background-color: #ffffff !important;
            color: #000000 !important;
        }
        #monthlyAccountsStatement tr:hover,
        #monthlyAccountsStatement tr:nth-child(even),
        #monthlyAccountsStatement tr:nth-child(odd) {
            background: #ffffff !important;
            background-color: #ffffff !important;
        }
        .ms-action-btn {
            height: 38px !important;
            padding: 0 15px !important;
            border-radius: 6px !important;
            font-size: 13.5px !important;
            font-weight: 600 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 6px !important;
            cursor: pointer !important;
            text-decoration: none !important;
            border: 1px solid transparent !important;
            white-space: nowrap !important;
        }
        .ms-btn-print {
            background-color: #1e293b !important;
            border-color: #1e293b !important;
            color: #ffffff !important;
        }
        .ms-btn-print:hover {
            background-color: #0f172a !important;
            color: #ffffff !important;
        }
        .ms-btn-pdf {
            background-color: #dc2626 !important;
            border-color: #dc2626 !important;
            color: #ffffff !important;
        }
        .ms-btn-pdf:hover {
            background-color: #b91c1c !important;
            color: #ffffff !important;
        }

        @media screen and (max-width: 767px) {
            .monthly-statement-wrapper {
                padding: 18px 14px;
            }
            .ms-col-cell {
                display: block;
                width: 100%;
            }
            .ms-col-left {
                border-right: none;
                border-bottom: 1.5px solid #000000;
                padding-right: 0;
                padding-bottom: 14px;
                margin-bottom: 14px;
            }
            .ms-col-right {
                padding-left: 0;
            }
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 12mm 14mm;
            }
            html, body {
                background: #ffffff !important;
                background-color: #ffffff !important;
                color: #000000 !important;
            }
            #h-hide,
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
            .card_style {
                border: none !important;
                box-shadow: none !important;
                background: #ffffff !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            #monthlyAccountsStatement,
            #monthlyAccountsStatement * {
                visibility: visible !important;
            }
            .monthly-statement-wrapper {
                box-shadow: none !important;
                border: none !important;
                margin: 0 auto !important;
                padding: 6px 10px !important;
                max-width: 100% !important;
                width: 100% !important;
                background: #ffffff !important;
            }
            .ms-body-table {
                display: table !important;
                width: 100% !important;
                table-layout: fixed !important;
            }
            .ms-body-table > tbody {
                display: table-row-group !important;
            }
            .ms-body-table > tbody > tr {
                display: table-row !important;
            }
            .ms-col-cell {
                display: table-cell !important;
                width: 50% !important;
                vertical-align: top !important;
            }
            .ms-col-left {
                border-right: 1.5px solid #000000 !important;
                border-bottom: none !important;
                padding-right: 10px !important;
                padding-bottom: 0 !important;
                margin-bottom: 0 !important;
            }
            .ms-col-right {
                padding-left: 10px !important;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $fmtAmount = function ($val) {
            $v = (float) $val;
            if (abs($v - round($v)) < 0.005) {
                return number_format(round($v), 0, '.', '');
            }
            return number_format($v, 2, '.', '');
        };

        $formatCatLabel = function ($name) {
            $trimmed = trim((string) $name);
            if ($trimmed === '') {
                return '';
            }
            if (str_ends_with($trimmed, ':') || str_ends_with($trimmed, 'ঃ')) {
                return $trimmed;
            }
            return $trimmed . ' :';
        };

        $addressParts = [];
        if (!empty($companyAddress)) {
            $addressParts[] = $companyAddress;
        }
        if (!empty($companyPhone)) {
            $addressParts[] = 'Mob ' . $companyPhone;
        }
        $addressLine = implode('. ', $addressParts);
        $totalExpenseLabel = app()->getLocale() === 'bn' ? 'মোট খরচ :' : 'Total Expenses :';
    @endphp

    <div class="row">
        <div class="col-lg-12">
            {{-- Filter Card --}}
            <div class="card card-body card_style mb-3" style="margin-top: -5px;" id="h-hide">
                <form action="{{ route('report.monthly-accounts') }}" method="GET" id="monthlyAccountsFilterForm">
                    <div class="form-row align-items-end">
                        <div class="col-md-2 col-sm-6 col-12 mb-2">
                            <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('Month') }}</label>
                            <input type="month" name="month" id="monthPickerInput" class="form-control" style="height: 38px !important;"
                                value="{{ $monthValue }}">
                        </div>
                        <div class="col-md-2 col-sm-6 col-12 mb-2">
                            <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('Start Date') }}</label>
                            <input type="date" name="start_date" id="startDateInput" class="form-control" style="height: 38px !important;"
                                value="{{ $sdate }}">
                        </div>
                        <div class="col-md-2 col-sm-6 col-12 mb-2">
                            <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('End Date') }}</label>
                            <input type="date" name="end_date" id="endDateInput" class="form-control" style="height: 38px !important;"
                                value="{{ $edate }}">
                        </div>
                        <div class="col-md-6 col-12 mb-2">
                            <div class="d-flex flex-wrap align-items-center" style="gap: 6px;">
                                <button type="submit" class="btn add_list_btn" style="height: 38px !important; display: inline-flex; align-items: center; justify-content: center;">
                                    <i class="fa fa-sliders mr-1"></i> {{ __('Filter') }}
                                </button>
                                <a href="{{ route('report.monthly-accounts') }}" class="btn add_list_btn_reset" style="height: 38px !important; display: inline-flex; align-items: center; justify-content: center;">
                                    <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                                </a>
                                <button type="button" onclick="window.print()" class="btn ms-action-btn ms-btn-print" style="background-color: #1e293b !important; color: #ffffff !important;">
                                    <i class="feather icon-printer"></i> <span>{{ __('Print') }}</span>
                                </button>
                                <button type="button" id="downloadMonthlyPdfBtn" class="btn ms-action-btn ms-btn-pdf" style="background-color: #dc2626 !important; color: #ffffff !important;">
                                    <i class="fa fa-file-pdf"></i> <span>{{ __('Download PDF') }}</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Statement Sheet --}}
            <div class="mb-4">
                <div class="monthly-statement-wrapper" id="monthlyAccountsStatement">
                    {{-- Shop Header --}}
                    <div class="ms-header">
                        <div class="ms-company">{{ $companyName }}</div>
                        @if(!empty($addressLine))
                            <div class="ms-address">{{ $addressLine }}</div>
                        @endif
                    </div>

                    <hr class="ms-rule">

                    {{-- Report Title & Period --}}
                    <div class="ms-title-block">
                        <div class="ms-title">Monthly Accounts Report</div>
                        <div class="ms-date-row">
                            <span>Date From: {{ $dateFromLabel }}</span>
                            <span style="display: inline-block; width: 22px;"></span>
                            <span>Date Upto: {{ $dateUptoLabel }}</span>
                        </div>
                        <div class="ms-currency-note">
                            {{ __('Branch') }}: {{ $branchName }} &nbsp;|&nbsp; {{ __('Currency') }}: {{ $currency }}
                        </div>
                    </div>

                    <hr class="ms-rule">

                    {{-- Two-Column Statement --}}
                    <table class="ms-body-table">
                        <tr>
                            {{-- LEFT COLUMN: Sales, Returns, COGS, Gross & Net Profit --}}
                            <td class="ms-col-cell ms-col-left">
                                <table class="ms-inner-table">
                                    <tr>
                                        <td class="ms-lbl">Sales :</td>
                                        <td class="ms-val">{{ $fmtAmount($grossSales) }}</td>
                                    </tr>
                                    <tr>
                                        <td class="ms-lbl">Discount on Bill</td>
                                        <td class="ms-val">{{ $fmtAmount($discountOnBill) }}</td>
                                    </tr>
                                    <tr>
                                        <td class="ms-lbl">Sales Return :</td>
                                        <td class="ms-val">{{ $fmtAmount($salesReturn) }}</td>
                                    </tr>
                                    <tr class="ms-total-row">
                                        <td class="ms-lbl">Net Sales :</td>
                                        <td class="ms-val">{{ $currency }} {{ $fmtAmount($netSales) }}</td>
                                    </tr>
                                    <tr>
                                        <td class="ms-lbl">Cost of Goods :</td>
                                        <td class="ms-val">{{ $fmtAmount($costOfGoods) }}</td>
                                    </tr>
                                    <tr>
                                        <td class="ms-lbl">Gross Profit :</td>
                                        <td class="ms-val">{{ $fmtAmount($grossProfit) }}</td>
                                    </tr>
                                    <tr>
                                        <td class="ms-lbl">Total Expenses:</td>
                                        <td class="ms-val">{{ $fmtAmount($totalExpenses) }}</td>
                                    </tr>
                                    <tr class="ms-total-row">
                                        <td class="ms-lbl">Net Profit :</td>
                                        <td class="ms-val">{{ $currency }} {{ $fmtAmount($netProfit) }}</td>
                                    </tr>
                                </table>
                            </td>

                            {{-- RIGHT COLUMN: Expenses by Category & Purchase Summary --}}
                            <td class="ms-col-cell ms-col-right">
                                <table class="ms-inner-table">
                                    @forelse($expenseRows as $exp)
                                        <tr>
                                            <td class="ms-lbl">{{ $formatCatLabel($exp['name']) }}</td>
                                            <td class="ms-val">{{ $fmtAmount($exp['amount']) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td class="ms-lbl">{{ __('No Expense Categories') }}</td>
                                            <td class="ms-val">0</td>
                                        </tr>
                                    @endforelse
                                    <tr class="ms-total-row">
                                        <td class="ms-lbl">{{ $totalExpenseLabel }}</td>
                                        <td class="ms-val">{{ $currency }} {{ $fmtAmount($totalExpenses) }}</td>
                                    </tr>
                                    <tr class="ms-spacer-row">
                                        <td colspan="2"></td>
                                    </tr>
                                    <tr>
                                        <td class="ms-lbl">Purchase</td>
                                        <td class="ms-val">{{ $fmtAmount($grossPurchase) }}</td>
                                    </tr>
                                    <tr>
                                        <td class="ms-lbl">Purchase Return</td>
                                        <td class="ms-val">{{ $fmtAmount($purchaseReturn) }}</td>
                                    </tr>
                                    <tr class="ms-total-row">
                                        <td class="ms-lbl">Net Purchase</td>
                                        <td class="ms-val">{{ $currency }} {{ $fmtAmount($netPurchase) }}</td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="{{ asset('backend/plugins/datatables/pdfmake.min.js') }}"></script>
    <script src="{{ asset('backend/plugins/datatables/vfs_fonts.js') }}"></script>
    <script>
        (function () {
            // Auto-sync Month selector -> Start Date & End Date
            var monthInput = document.getElementById('monthPickerInput');
            var startInput = document.getElementById('startDateInput');
            var endInput = document.getElementById('endDateInput');

            if (monthInput && startInput && endInput) {
                monthInput.addEventListener('change', function () {
                    if (!this.value) return;
                    var parts = this.value.split('-');
                    if (parts.length !== 2) return;
                    var y = parseInt(parts[0], 10);
                    var m = parseInt(parts[1], 10);
                    var lastDay = new Date(y, m, 0).getDate();
                    var mm = String(m).padStart(2, '0');
                    var dd = String(lastDay).padStart(2, '0');
                    startInput.value = y + '-' + mm + '-01';
                    endInput.value = y + '-' + mm + '-' + dd;
                });
            }

            @php
                $reportPayload = [
                    'sdate'          => $sdate,
                    'edate'          => $edate,
                    'dateFromLabel'  => $dateFromLabel,
                    'dateUptoLabel'  => $dateUptoLabel,
                    'companyName'    => $companyName,
                    'addressLine'    => $addressLine,
                    'branchName'     => $branchName,
                    'currency'       => $currency,
                    'grossSales'     => $fmtAmount($grossSales),
                    'discountOnBill' => $fmtAmount($discountOnBill),
                    'salesReturn'    => $fmtAmount($salesReturn),
                    'netSales'       => $currency . ' ' . $fmtAmount($netSales),
                    'costOfGoods'    => $fmtAmount($costOfGoods),
                    'grossProfit'    => $fmtAmount($grossProfit),
                    'totalExpenses'  => $fmtAmount($totalExpenses),
                    'netProfit'      => $currency . ' ' . $fmtAmount($netProfit),
                    'expenseRows'    => collect($expenseRows)->map(function ($r) use ($fmtAmount, $formatCatLabel) {
                        return [
                            'label'  => $formatCatLabel($r['name']),
                            'amount' => $fmtAmount($r['amount']),
                        ];
                    })->values()->all(),
                    'totalExpenseLabel' => $totalExpenseLabel,
                    'totalExpenseVal'   => $currency . ' ' . $fmtAmount($totalExpenses),
                    'grossPurchase'     => $fmtAmount($grossPurchase),
                    'purchaseReturn'    => $fmtAmount($purchaseReturn),
                    'netPurchase'       => $currency . ' ' . $fmtAmount($netPurchase),
                    'fallbackPdfUrl'    => route('report.monthly-accounts.pdf', ['start_date' => $sdate, 'end_date' => $edate]),
                ];
            @endphp
            var reportData = @json($reportPayload);

            function drawCrispLine(ctx, x1, y1, x2, y2, width) {
                ctx.save();
                ctx.strokeStyle = '#000000';
                ctx.lineWidth = width || 3;
                ctx.beginPath();
                ctx.moveTo(x1, y1);
                ctx.lineTo(x2, y2);
                ctx.stroke();
                ctx.restore();
            }

            function renderReportPagesToImages(data) {
                var PAGE_W = 1654; // A4 @ 200 DPI (8.27in * 200)
                var PAGE_H = 2339; // A4 @ 200 DPI (11.69in * 200)
                var MARGIN_X = 140;
                var LEFT_X = MARGIN_X;
                var RIGHT_X = PAGE_W - MARGIN_X;
                var MID_X = PAGE_W / 2;
                var COL_PAD = 18;
                var ROW_H = 44;
                var SPACER_H = 38;
                var FONT_BASE = '"Calibri", "Noto Sans Bengali", "Nirmala UI", "Vrinda", "Segoe UI", Arial, sans-serif';

                function createPageCanvas() {
                    var c = document.createElement('canvas');
                    c.width = PAGE_W;
                    c.height = PAGE_H;
                    var ctx = c.getContext('2d');
                    ctx.fillStyle = '#ffffff';
                    ctx.fillRect(0, 0, PAGE_W, PAGE_H);
                    ctx.fillStyle = '#000000';
                    ctx.textBaseline = 'middle';
                    return { canvas: c, ctx: ctx };
                }

                var pages = [];
                var p = createPageCanvas();
                var ctx = p.ctx;
                var curY = 120;

                // Header
                ctx.textAlign = 'center';
                ctx.font = 'bold 34px ' + FONT_BASE;
                ctx.fillText(String(data.companyName || ''), MID_X, curY);
                curY += 42;

                if (data.addressLine) {
                    ctx.font = 'bold 26px ' + FONT_BASE;
                    ctx.fillText(String(data.addressLine), MID_X, curY);
                    curY += 34;
                }

                drawCrispLine(ctx, LEFT_X, curY, RIGHT_X, curY, 3);
                curY += 32;

                ctx.font = 'bold 30px ' + FONT_BASE;
                ctx.fillText('Monthly Accounts Report', MID_X, curY);
                curY += 38;

                ctx.font = 'bold 26px ' + FONT_BASE;
                ctx.fillText('Date From: ' + data.dateFromLabel + '      Date Upto: ' + data.dateUptoLabel, MID_X, curY);
                curY += 32;

                ctx.font = '600 21px ' + FONT_BASE;
                ctx.fillStyle = '#334155';
                ctx.fillText('Branch: ' + data.branchName + '   |   Currency: ' + data.currency, MID_X, curY);
                ctx.fillStyle = '#000000';
                curY += 22;

                drawCrispLine(ctx, LEFT_X, curY, RIGHT_X, curY, 3);
                var tableStartY = curY;

                // Build Left Rows
                var leftRows = [
                    { label: 'Sales :', val: data.grossSales, bold: false, topRule: false },
                    { label: 'Discount on Bill', val: data.discountOnBill, bold: false, topRule: false },
                    { label: 'Sales Return :', val: data.salesReturn, bold: false, topRule: false },
                    { label: 'Net Sales :', val: data.netSales, bold: true, topRule: true },
                    { label: 'Cost of Goods :', val: data.costOfGoods, bold: false, topRule: false },
                    { label: 'Gross Profit :', val: data.grossProfit, bold: false, topRule: false },
                    { label: 'Total Expenses:', val: data.totalExpenses, bold: false, topRule: false },
                    { label: 'Net Profit :', val: data.netProfit, bold: true, topRule: true }
                ];

                // Build Right Rows
                var rightRows = [];
                (data.expenseRows || []).forEach(function (exp) {
                    rightRows.push({ label: exp.label, val: exp.amount, bold: false, topRule: false });
                });
                rightRows.push({ label: data.totalExpenseLabel, val: data.totalExpenseVal, bold: true, topRule: true });
                rightRows.push({ spacer: true });
                rightRows.push({ label: 'Purchase', val: data.grossPurchase, bold: false, topRule: false });
                rightRows.push({ label: 'Purchase Return', val: data.purchaseReturn, bold: false, topRule: false });
                rightRows.push({ label: 'Net Purchase', val: data.netPurchase, bold: true, topRule: true });

                // Render left column on page 1
                var leftY = tableStartY;
                leftRows.forEach(function (r) {
                    if (r.topRule) {
                        drawCrispLine(ctx, LEFT_X, leftY + 2, MID_X - COL_PAD, leftY + 2, 3);
                    }
                    var rowMid = leftY + (ROW_H / 2) + 4;
                    ctx.font = (r.bold ? 'bold ' : '') + '25px ' + FONT_BASE;
                    ctx.textAlign = 'left';
                    ctx.fillText(String(r.label), LEFT_X + 2, rowMid);
                    ctx.textAlign = 'right';
                    ctx.fillText(String(r.val), MID_X - COL_PAD, rowMid);
                    leftY += ROW_H;
                });

                // Render right column with multi-page pagination support if long
                var rightY = tableStartY;
                var pageTableTop = tableStartY;
                var pageMaxRightY = tableStartY;
                var BOTTOM_LIMIT = PAGE_H - 120;

                rightRows.forEach(function (r) {
                    var stepH = r.spacer ? SPACER_H : ROW_H;
                    if (rightY + stepH > BOTTOM_LIMIT) {
                        var vEnd = Math.max(leftY, pageMaxRightY);
                        drawCrispLine(ctx, MID_X, pageTableTop, MID_X, vEnd + 6, 3);
                        pages.push(p.canvas.toDataURL('image/png'));

                        p = createPageCanvas();
                        ctx = p.ctx;
                        rightY = 120;
                        pageTableTop = rightY;
                        leftY = rightY;
                        pageMaxRightY = rightY;
                    }

                    if (r.spacer) {
                        rightY += stepH;
                        pageMaxRightY = Math.max(pageMaxRightY, rightY);
                        return;
                    }

                    if (r.topRule) {
                        drawCrispLine(ctx, MID_X + COL_PAD, rightY + 2, RIGHT_X, rightY + 2, 3);
                    }
                    var rowMid = rightY + (ROW_H / 2) + 4;
                    ctx.font = (r.bold ? 'bold ' : '') + '25px ' + FONT_BASE;
                    ctx.textAlign = 'left';
                    var maxLabelWidth = (RIGHT_X - (MID_X + COL_PAD)) - 170;
                    ctx.fillText(String(r.label), MID_X + COL_PAD, rowMid, maxLabelWidth);
                    ctx.textAlign = 'right';
                    ctx.fillText(String(r.val), RIGHT_X - 2, rowMid);

                    rightY += stepH;
                    pageMaxRightY = Math.max(pageMaxRightY, rightY);
                });

                var finalEndY = Math.max(leftY, pageMaxRightY);
                drawCrispLine(ctx, MID_X, pageTableTop, MID_X, finalEndY + 6, 3);
                pages.push(p.canvas.toDataURL('image/png'));

                return pages;
            }

            var downloadBtn = document.getElementById('downloadMonthlyPdfBtn');
            if (downloadBtn) {
                downloadBtn.addEventListener('click', function () {
                    if (typeof pdfMake === 'undefined') {
                        window.location.href = reportData.fallbackPdfUrl;
                        return;
                    }
                    var origHtml = downloadBtn.innerHTML;
                    downloadBtn.disabled = true;
                    downloadBtn.innerHTML = '<i class="fa fa-spinner fa-spin mr-1"></i> Generating PDF...';

                    var finish = function () {
                        downloadBtn.disabled = false;
                        downloadBtn.innerHTML = origHtml;
                    };

                    var generate = function () {
                        try {
                            var imgPages = renderReportPagesToImages(reportData);
                            var content = imgPages.map(function (img, idx) {
                                var node = { image: img, width: 595.28 };
                                if (idx < imgPages.length - 1) {
                                    node.pageBreak = 'after';
                                }
                                return node;
                            });
                            var fileName = 'Monthly_Accounts_Report_' + reportData.sdate + '_to_' + reportData.edate + '.pdf';
                            pdfMake.createPdf({
                                pageSize: 'A4',
                                pageMargins: [0, 0, 0, 0],
                                content: content
                            }).download(fileName);
                            setTimeout(finish, 400);
                        } catch (err) {
                            console.error('Client PDF generation error, using server fallback:', err);
                            finish();
                            window.location.href = reportData.fallbackPdfUrl;
                        }
                    };

                    if (document.fonts && document.fonts.ready) {
                        document.fonts.ready.then(generate);
                    } else {
                        generate();
                    }
                });
            }
        })();
    </script>
@endpush
