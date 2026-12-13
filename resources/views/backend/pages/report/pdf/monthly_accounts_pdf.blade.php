<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>Monthly Accounts Report ({{ $dateFromLabel }} to {{ $dateUptoLabel }})</title>
    <style>
        @page {
            margin: 35px 40px;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            color: #000000;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            padding-bottom: 5px;
        }
        .company-name {
            font-size: 17px;
            font-weight: bold;
            margin-bottom: 2px;
        }
        .company-address {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 4px;
        }
        .rule {
            border: none;
            border-top: 1.5px solid #000000;
            margin: 4px 0;
        }
        .title-block {
            text-align: center;
            padding: 3px 0 4px 0;
        }
        .report-title {
            font-size: 14px;
            font-weight: bold;
        }
        .date-line {
            font-size: 12px;
            font-weight: bold;
            margin-top: 2px;
        }
        .meta-line {
            font-size: 10px;
            color: #333333;
            margin-top: 2px;
        }
        .main-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2px;
        }
        .col-left {
            width: 50%;
            vertical-align: top;
            border-right: 1.5px solid #000000;
            padding-right: 10px;
        }
        .col-right {
            width: 50%;
            vertical-align: top;
            padding-left: 10px;
        }
        .inner-table {
            width: 100%;
            border-collapse: collapse;
        }
        .inner-table td {
            padding: 3px 2px;
            font-size: 12px;
            line-height: 1.4;
        }
        .lbl {
            text-align: left;
        }
        .val {
            text-align: right;
            white-space: nowrap;
        }
        .total-row td {
            border-top: 1.5px solid #000000;
            font-weight: bold;
            padding-top: 4px;
            padding-bottom: 4px;
        }
        .spacer td {
            height: 18px;
        }
    </style>
</head>
<body>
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

    <div class="header">
        <div class="company-name">{{ $companyName }}</div>
        @if(!empty($addressLine))
            <div class="company-address">{{ $addressLine }}</div>
        @endif
    </div>

    <hr class="rule">

    <div class="title-block">
        <div class="report-title">Monthly Accounts Report</div>
        <div class="date-line">
            Date From: {{ $dateFromLabel }} &nbsp;&nbsp;&nbsp;&nbsp; Date Upto: {{ $dateUptoLabel }}
        </div>
        <div class="meta-line">
            Branch: {{ $branchName }} | Currency: {{ $currency }}
        </div>
    </div>

    <hr class="rule">

    <table class="main-table">
        <tr>
            <td class="col-left">
                <table class="inner-table">
                    <tr>
                        <td class="lbl">Sales :</td>
                        <td class="val">{{ $fmtAmount($grossSales) }}</td>
                    </tr>
                    <tr>
                        <td class="lbl">Discount on Bill</td>
                        <td class="val">{{ $fmtAmount($discountOnBill) }}</td>
                    </tr>
                    <tr>
                        <td class="lbl">Sales Return :</td>
                        <td class="val">{{ $fmtAmount($salesReturn) }}</td>
                    </tr>
                    <tr class="total-row">
                        <td class="lbl">Net Sales :</td>
                        <td class="val">{{ $currency }} {{ $fmtAmount($netSales) }}</td>
                    </tr>
                    <tr>
                        <td class="lbl">Cost of Goods :</td>
                        <td class="val">{{ $fmtAmount($costOfGoods) }}</td>
                    </tr>
                    <tr>
                        <td class="lbl">Gross Profit :</td>
                        <td class="val">{{ $fmtAmount($grossProfit) }}</td>
                    </tr>
                    <tr>
                        <td class="lbl">Total Expenses:</td>
                        <td class="val">{{ $fmtAmount($totalExpenses) }}</td>
                    </tr>
                    <tr class="total-row">
                        <td class="lbl">Net Profit :</td>
                        <td class="val">{{ $currency }} {{ $fmtAmount($netProfit) }}</td>
                    </tr>
                </table>
            </td>

            <td class="col-right">
                <table class="inner-table">
                    @forelse($expenseRows as $exp)
                        <tr>
                            <td class="lbl">{{ $formatCatLabel($exp['name']) }}</td>
                            <td class="val">{{ $fmtAmount($exp['amount']) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="lbl">No Expense Categories</td>
                            <td class="val">0</td>
                        </tr>
                    @endforelse
                    <tr class="total-row">
                        <td class="lbl">{{ $totalExpenseLabel }}</td>
                        <td class="val">{{ $currency }} {{ $fmtAmount($totalExpenses) }}</td>
                    </tr>
                    <tr class="spacer">
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="lbl">Purchase</td>
                        <td class="val">{{ $fmtAmount($grossPurchase) }}</td>
                    </tr>
                    <tr>
                        <td class="lbl">Purchase Return</td>
                        <td class="val">{{ $fmtAmount($purchaseReturn) }}</td>
                    </tr>
                    <tr class="total-row">
                        <td class="lbl">Net Purchase</td>
                        <td class="val">{{ $currency }} {{ $fmtAmount($netPurchase) }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
