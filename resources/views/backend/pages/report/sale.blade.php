@extends('backend.layouts.master')
@section('section-title', __('Report'))
@section('page-title', __('Sale Report'))

@push('css')
    <style>
        @media print {

            table,
            table th,
            table td {
                color: black !important;
            }

            #h-hide {
                display: none;
            }
        }
    </style>
@endpush

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card card-body card_style mb-2" style="margin-top: -5px;" id="h-hide">
                <form action="{{ route('report.sale') }}">
                    <div class="form-row align-items-end">
                        <div class="col-md-2 col-12 mb-3">
                            <label class="font-weight-bold text-muted small uppercase mb-1">{{ __('Category') }}</label>
                            <select class="select2" name="category_id">
                                <option selected value="">{{ __('Select Category') }}</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @if (env('APP_SUB_CATEGORY') == 'yes')
                            <div class="col-md-2 col-12 mb-3">
                                <label class="font-weight-bold text-muted small uppercase mb-1">{{ __('Sub Category') }}</label>
                                <select class="select2" name="sub_category_id">
                                    <option selected value="">{{ __('Select Sub Category') }}</option>
                                    @foreach ($subCategories ?? [] as $subCat)
                                        <option value="{{ $subCat->id }}" {{ request('sub_category_id') == $subCat->id ? 'selected' : '' }}>
                                            {{ $subCat->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                        <div class="col-md-2 col-12 mb-3">
                            <label class="font-weight-bold text-muted small uppercase mb-1">{{ __('Product') }}</label>
                            <select class="select2" name="product_id">
                                <option selected value="">{{ __('Select Product') }}</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}"
                                        @isset($oneProduct) @if ($product->id == $oneProduct->id) selected @endif @endisset>
                                        {{ $product->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 col-12 mb-3">
                            <label class="font-weight-bold text-muted small uppercase mb-1">{{ __('Start Date') }}</label>
                            <input type="date" name="start_date" class="form-control" style="height: 38px !important;"
                                value="{{ isset($sdate) ? date('Y-m-d', strtotime($sdate)) : '' }}">
                        </div>
                        <div class="col-md-2 col-12 mb-3">
                            <label class="font-weight-bold text-muted small uppercase mb-1">{{ __('End Date') }}</label>
                            <input type="date" name="end_date" class="form-control" style="height: 38px !important;"
                                value="{{ isset($edate) ? date('Y-m-d', strtotime($edate)) : '' }}">
                        </div>
                        <div class="col-md-4 col-12 mb-3">
                            <div class="d-flex align-items-center" style="gap: 5px;">
                                <button type="submit" class="btn add_list_btn flex-grow-1" style="height: 38px !important; display: flex; align-items: center; justify-content: center;">
                                    <i class="fa fa-sliders mr-1"></i> {{ __('Filter') }}
                                </button>
                                <a href="{{ route('report.sale') }}" class="btn add_list_btn_reset flex-grow-1" style="height: 38px !important; display: flex; align-items: center; justify-content: center;">
                                    <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                                </a>
                                <a href="#" class="btn add_list_btn flex-grow-1" style="height: 38px !important; display: flex; align-items: center; justify-content: center;" onclick="window.print()">
                                    <i class="feather icon-printer mr-1"></i> {{ __('Print') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="card m-b-30 print_area card_style">
                <div class="card-header">
                    <h4 style="text-align: center; font-weight:bold; margin-top:25px;font-size:30px">{{ __('Sale Report') }}
                        ({{ isset($sdate) ? date('m-d-Y', strtotime($sdate)) : '' }} -
                        {{ isset($edate) ? date('m-d-Y', strtotime($edate)) : '' }})</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        @if (isset($invoiceItem))
                            <table class="table">
                                <thead>
                                    <tr class="header_bg">
                                        <th class="header_style_left">{{ __('SL.') }}</th>
                                        <th>{{ __('Date') }}</th>
                                        <th>{{ __('Invoice No') }}</th>
                                        <th>{{ __('Product') }}</th>
                                        <th>{{ __('Quantity') }}</th>
                                        <th>{{ __('Unit Price') }}</th>
                                        <th>{{ __('Sub Total') }}</th>
                                        <th>{{ __('Discount') }}</th>
                                        <th class="header_style_right">{{ __('Total') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $sub_total = 0;
                                        $total_sale = 0;
                                        $total_goods = 0;
                                        $total_discount = 0;
                                        $total_delivery_charge = 0;
                                        $total_profit = 0;
                                        $total_amount = 0;
                                        $service_amount = 0;
                                        $total_qty = 0;
                                        $fmtQty = function ($val) {
                                            $v = (float) $val;
                                            if (abs($v - round($v)) < 0.01) {
                                                return (string) (int) round($v);
                                            }
                                            return rtrim(rtrim(number_format($v, 2, '.', ''), '0'), '.');
                                        };
                                    @endphp
                                    @forelse($invoiceItem as $key => $data)
                                        @php
                                            $isEditOnlyRow = empty($has_item_filter) && !empty($data->is_edit_adjustment_only);
                                        @endphp
                                        @if ($isEditOnlyRow)
                                            @php
                                                $rowSubtotal = (float) ($data->attributed_amount ?? 0);
                                                $rowDiscount = 0.0;
                                                $rowTotal = (float) ($data->attributed_amount ?? 0);
                                                $grossProfit = (float) ($data->attributed_profit ?? 0);
                                                $sub_total += $rowSubtotal;
                                                $total_sale += $rowTotal;
                                                $total_discount += $rowDiscount;
                                                $total_profit += $grossProfit;
                                                $total_amount += $rowTotal;
                                                $editLogsInRange = $data->relationLoaded('editLogs') ? $data->editLogs : collect();
                                            @endphp
                                            <tr>
                                                <td class="table_data_style_left">{{ $key + 1 }}</td>
                                                <td>
                                                    {{ date('m-d-Y', strtotime($data->display_date ?? $data->date)) }}
                                                    <br><small class="text-muted">{{ __('Orig:') }} {{ date('m-d-Y', strtotime($data->date)) }}</small>
                                                </td>
                                                <td>
                                                    {{ $data->invoice_no }}
                                                    <br><span class="badge badge-info">{{ __('Edit / Exchange') }}</span>
                                                </td>
                                                <td>
                                                    <ul>
                                                        @if ($editLogsInRange->count() > 0)
                                                            @foreach ($editLogsInRange as $eLog)
                                                                <li>
                                                                    <strong>{{ $eLog->action }}:</strong> {{ $eLog->product_name }}
                                                                    @if (!empty($eLog->new_value))
                                                                        <br><small class="text-muted">{{ $eLog->new_value }}</small>
                                                                    @endif
                                                                </li>
                                                            @endforeach
                                                        @else
                                                            <li>{{ __('Invoice Edit / Exchange Adjustment') }}</li>
                                                        @endif
                                                        @if(can_view_purchase_price())
                                                            <li><small class="text-success font-weight-bold">{{ __('Profit:') }} {{ number_format($grossProfit, 2) }}</small></li>
                                                        @endif
                                                    </ul>
                                                </td>
                                                <td>—</td>
                                                <td>—</td>
                                                <td>{{ number_format($rowSubtotal, 2) }}</td>
                                                <td>{{ number_format($rowDiscount, 2) }}
                                                    {{ empty(get_setting('com_currency')) ?: get_setting('com_currency') }}
                                                </td>
                                                <td class="table_data_style_right">
                                                    {{ number_format($rowTotal, 2) }}
                                                    {{ empty(get_setting('com_currency')) ?: get_setting('com_currency') }}
                                                </td>
                                            </tr>
                                        @else
                                        @php
                                            $items = $data->invoiceItems;
                                            $groupedItems = $items->groupBy(function ($it) {
                                                return $it->product_id . '_' . ($it->product_variation_id ?? 0);
                                            })->map(function ($grp) {
                                                $first = $grp->first();
                                                $grossMain = (float) $grp->sum('main_qty');
                                                $rtnMain = (float) $grp->sum('rtn_main');
                                                $netMain = max(0, $grossMain - $rtnMain);
                                                $netMain = abs($netMain - round($netMain)) < 0.01 ? (float) round($netMain) : round($netMain, 2);

                                                $grossSub = (float) $grp->sum('sub_qty');
                                                $rtnSub = (float) $grp->sum('rtn_sub');
                                                $netSub = max(0, $grossSub - $rtnSub);
                                                $netSub = abs($netSub - round($netSub)) < 0.01 ? (float) round($netSub) : round($netSub, 2);

                                                $grossSubtotal = (float) $grp->sum('subtotal');
                                                $rtnTotal = (float) $grp->sum('rtn_total');
                                                $netSubtotal = max(0, $grossSubtotal - $rtnTotal);

                                                $grossInvSub = (float) $grp->sum('inv_subtotal');
                                                $netSale = max(0, $grossInvSub - $rtnTotal);

                                                $purSub = (float) $grp->sum('pur_subtotal');
                                                $unitCost = $grossMain > 0 ? ($purSub / $grossMain) : 0;
                                                $netPurchase = max(0, $purSub - ($unitCost * $rtnMain));

                                                return (object) [
                                                    'product' => $first->product,
                                                    'rate' => $first->rate,
                                                    'imei' => $grp->pluck('imei')->filter()->implode(', '),
                                                    'net_main' => $netMain,
                                                    'net_sub' => $netSub,
                                                    'net_subtotal' => $netSubtotal,
                                                    'net_sale' => $netSale,
                                                    'net_purchase' => $netPurchase,
                                                    'profit' => $netSale - $netPurchase,
                                                ];
                                            })->values();

                                            $saleAmt = 0;
                                            $goodCost = 0;
                                            foreach ($groupedItems as $gItem) {
                                                $saleAmt += $gItem->net_sale;
                                                $goodCost += $gItem->net_purchase;
                                                if (($gItem->product?->is_service ?? 0) == 1) {
                                                    $service_amount += $gItem->net_subtotal;
                                                }
                                                $total_qty += $gItem->net_main;
                                            }
                                            $rowSubtotal = (float) $groupedItems->sum('net_subtotal');
                                            $sub_total += $rowSubtotal;

                                            if (empty($has_item_filter)) {
                                                $rowDiscount = (float) ($data->discount_amount ?? 0);
                                                $rowDelivery = (float) ($data->delivery_charge ?? 0);
                                                $rowTotal = (float) ($data->attributed_amount ?? $data->total_amount ?? 0);
                                                $grossProfit = (float) ($data->attributed_profit ?? ($rowTotal - $goodCost));
                                            } else {
                                                $allItemsOfInvoice = App\Models\InvoiceItem::where('invoice_id', $data->id)->get();
                                                $totalInvSub = (float) $allItemsOfInvoice->sum(fn($i) => max(0, (float) $i->subtotal - (float) $i->rtn_total));
                                                if ($totalInvSub > 0 && $rowSubtotal < $totalInvSub) {
                                                    $ratio = $rowSubtotal / $totalInvSub;
                                                    $rowDiscount = round(((float) ($data->discount_amount ?? 0)) * $ratio, 2);
                                                    $rowDelivery = round(((float) ($data->delivery_charge ?? 0)) * $ratio, 2);
                                                    $rowVat = round(((float) ($data->vat_amount ?? 0)) * $ratio, 2);
                                                } else {
                                                    $rowDiscount = (float) ($data->discount_amount ?? 0);
                                                    $rowDelivery = (float) ($data->delivery_charge ?? 0);
                                                    $rowVat = (float) ($data->vat_amount ?? 0);
                                                }
                                                $rowTotal = round(max(0, $rowSubtotal - $rowDiscount) + $rowDelivery + $rowVat, 2);
                                                $grossProfit = $rowTotal - $goodCost;
                                            }

                                            $total_sale += $saleAmt;
                                            $total_goods += $goodCost;
                                            $total_discount += $rowDiscount;
                                            $total_delivery_charge += $rowDelivery;
                                            $total_profit += $grossProfit;
                                            $total_amount += $rowTotal;
                                        @endphp
                                        @if ($groupedItems->count() > 0)
                                            <tr>
                                                <td class="table_data_style_left">{{ $key + 1 }}</td>
                                                <td>{{ date('m-d-Y', strtotime($data->date)) }}</td>
                                                <td>{{ $data->invoice_no }}</td>
                                                <td>
                                                    @foreach ($groupedItems as $item)
                                                        <ul>
                                                            <li>
                                                                {{ $item->product?->name }}
                                                                @if (env('APP_IMEI') == 'yes' && !empty($item->imei))
                                                                    <br>
                                                                    IMEI: {{ str_replace(',', ', ', $item->imei) }}
                                                                @endif
                                                                @if(can_view_purchase_price())
                                                                <br><small class="text-success font-weight-bold">{{ __('Profit:') }} {{ number_format($item->profit, 2) }}</small>
                                                                @endif
                                                            </li>
                                                        </ul>
                                                    @endforeach
                                                </td>
                                                <td>
                                                    @foreach ($groupedItems as $item)
                                                        @if ($item->product?->unit?->related_unit == null)
                                                            <ul>
                                                                <li>{{ $fmtQty($item->net_main) . ' ' . ($item->product?->unit?->name ?? 'pcs') }}
                                                                </li>
                                                            </ul>
                                                        @else
                                                            <ul>
                                                                <li>{{ $fmtQty($item->net_main) . ' ' . $item->product->unit->name . ' ' . $fmtQty($item->net_sub) . ' ' . $item->product->unit->related_unit->name }}
                                                                </li>
                                                            </ul>
                                                        @endif
                                                    @endforeach
                                                </td>
                                                <td>
                                                    @foreach ($groupedItems as $item)
                                                        <ul>
                                                            <li>{{ number_format((float) $item->rate, 2) }}
                                                            </li>
                                                        </ul>
                                                    @endforeach
                                                </td>
                                                <td>
                                                    @foreach ($groupedItems as $item)
                                                        <ul>
                                                            <li>{{ number_format((float) $item->net_subtotal, 2) }}
                                                            </li>
                                                        </ul>
                                                    @endforeach
                                                </td>
                                                <td>{{ number_format($rowDiscount, 2) }}
                                                    {{ empty(get_setting('com_currency')) ?: get_setting('com_currency') }}
                                                </td>
                                                <td class="table_data_style_right">
                                                    {{ number_format($rowTotal, 2) }}
                                                    {{ empty(get_setting('com_currency')) ?: get_setting('com_currency') }}
                                                    @if(empty($has_item_filter) && abs((float) ($data->outside_edit_delta ?? 0)) > 0.005)
                                                        <br><small class="text-muted">({{ __('Full:') }} {{ number_format((float) $data->total_amount, 2) }})</small>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endif
                                        @endif
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center text-danger no_data_style">{{ __('No Data Found') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                <tfoot>
                                        <tr class="header_bg" style="font-size: 16px; font-weight: 700; font-family:sans-serif">
                                            <td class="header_style_left" colspan="4"><strong class="text-white">{{ __('Total:') }}</strong></td>
                                            <td class="text-white">{{ $fmtQty($total_qty) }} pcs</td>
                                            <td></td>
                                            <td class="text-white">{{ number_format($sub_total, 2) }}</td>
                                            <td class="text-white"><strong>{{ number_format($total_discount, 2) }} {{ empty(get_setting('com_currency')) ?: get_setting('com_currency') }}</strong></td>
                                            <td class="header_style_right text-white"><strong>{{ number_format($total_amount, 2) }} {{ empty(get_setting('com_currency')) ?: get_setting('com_currency') }}</strong></td>
                                        </tr>
                                        <tr style="background: #1e293b; color: white; font-size: 15px; font-weight: 600;">
                                            <td colspan="3" class="text-left text-white py-2" style="border-top: 1px solid rgba(255,255,255,0.2);">
                                                {{ __('Total Return:') }} <strong class="text-danger">{{ number_format($total_return_amount ?? 0, 2) }} {{ empty(get_setting('com_currency')) ?: get_setting('com_currency') }}</strong>
                                            </td>
                                            <td colspan="3" class="text-center text-white py-2" style="border-top: 1px solid rgba(255,255,255,0.2);">
                                                {{ __('Net Sale:') }} <strong class="text-primary">{{ number_format($total_amount, 2) }} {{ empty(get_setting('com_currency')) ?: get_setting('com_currency') }}</strong>
                                            </td>
                                            <td colspan="3" class="text-right text-white py-2" style="border-top: 1px solid rgba(255,255,255,0.2);">
                                                @if(can_view_purchase_price())
                                                {{ __('Overall Profit:') }} <strong class="text-success">{{ number_format($total_profit, 2) }} {{ empty(get_setting('com_currency')) ?: get_setting('com_currency') }}</strong>
                                                @endif
                                            </td>
                                        </tr>
                                    </tfoot>
                            </table>
                            @if (env('APP_SERVICE') == 'yes')
                            {{-- <div>
                                @php
                                    $product_amount = $total_amount - $service_amount;
                                @endphp
                                <h4 class="text-right">Total Service Amount : {{ $service_amount }}
                                    {{ empty(get_setting('com_currency')) ?: get_setting('com_currency') }}</h4>
                                <h4 class="text-right">Total Product Amount : {{ $product_amount }}
                                    {{ empty(get_setting('com_currency')) ?: get_setting('com_currency') }}</h4>
                            </div> --}}
                            @endif
                        @else
                            <div class="col-md-12" style="padding-bottom: 30px;">
                                <div class="alert alert-danger text-right" role="alert"> {{ __('Please Select Start and End Month') }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
