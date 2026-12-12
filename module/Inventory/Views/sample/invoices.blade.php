@extends('Access::layouts.app')

@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Toolbar-->
        @include('Access::layouts.breadcrumb')
        <!--end::Toolbar-->

        <!--begin::Post-->
        <div class="post d-flex flex-column-fluid" id="kt_post">
            <!--begin::Container-->
            <div id="kt_content_container" class="container-xxl">
                <!--begin::Products-->
                <div class="card card-flush">
                    <!--begin::Card header-->
                    <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                        <!--begin::Card title-->
                        <div class="card-title">
                            <form class="d-flex align-items-center position-relative my-1" action="{{ route('sample.invoices') }}" method="GET">
                                <!--begin::Svg Icon | path: icons/duotune/general/gen021.svg-->
                                <span class="svg-icon svg-icon-1 position-absolute ms-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor" />
                                        <path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="currentColor" />
                                    </svg>
                                </span>
                                <!--end::Svg Icon-->

                                <input type="text" data-kt-ecommerce-order-filter="search" class="form-control form-control-solid w-250px ps-14 me-2" placeholder="Search Invoice" />

                                <div class="w-110 mw-120px me-2">
                                    <input name="from_date" type="date" value="{{ request('from_date') ?? \Carbon\Carbon::now()->toDateString() }}" class="form-control form-control-solid" />
                                </div>

                                <div class="w-110 mw-120px me-2">
                                    <input name="to_date" type="date" value="{{ request('to_date') ?? \Carbon\Carbon::now()->toDateString() }}" class="form-control form-control-solid" />
                                </div>

                                <div class="w-110 mw-120px me-2">
                                    <select name="status" class="form-select form-select-solid" data-control="select2" data-hide-search="true">
                                        <option value="">All Status</option>
                                        <option value="Store Out" {{ request('status') == 'Store Out' ? 'selected' : '' }}>Store Out</option>
                                    </select>
                                </div>
        
                                <button type="submit" class="btn btn-light-primary">Search</button>
                            </form>
                        </div>
                        <!--end::Card title-->
                    </div>
                    <!--end::Card header-->

                    <!--begin::Card body-->
                    <div class="card-body pt-0">
                        <!--begin::Table-->
                        <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_ecommerce_report_views_table">
                            <!--begin::Table head-->
                            <thead>
                                <!--begin::Table row-->
                                <tr class="text-start text-black-400 fw-bolder fs-7 text-uppercase gs-0">
                                    <th class="min-w-10px">S.N</th>
                                    <th class="min-w-80px">Invoice No</th>
                                    <th class="min-w-80px">Request By</th>
                                    <th class="min-w-80px">Remarks</th>
                                    <th class="min-w-80px">Data</th>
                                    <th class="min-w-80px">Status</th>
                                    {{-- <th class="min-w-50px text-end">Total Qty</th> --}}
                                    <th class="min-w-60px text-end">Actions</th>
                                </tr>
                                <!--end::Table row-->
                            </thead>
                            <!--end::Table head-->

                            <!--begin::Table body-->
                            <tbody class="text-black-600">
                                <!--begin::Table row-->
                                @foreach ($invoices as $key => $sample_invoice)
                                    <tr>
                                        <!--begin::S.N=-->
                                        <td>
                                            <span>{{ $key + 1 }}</span>
                                        </td>
                                        <!--end::S.N=-->

                                        <!--begin::Invoice No=-->
                                        <td>
                                            <a href="{{ route('sample.invoice', $sample_invoice->id) }}" >{{ $sample_invoice->invoice_number }}</a>
                                        </td>
                                        <!--end::Invoice No=-->

                                        <!--begin::Request By=-->
                                        <td>
                                            <span>{{ $sample_invoice->requestByUser->name }} ({{ $sample_invoice->requestByUser->username }})</span>
                                        </td>
                                        <!--end::Request By=-->

                                        <!--begin::Request By=-->
                                        <td>
                                            {{ $sample_invoice->remarks }}
                                        </td>
                                        <!--end::Request By=-->

                                        <!--begin::Approve Date=-->
                                        <td>
                                            {{ optional($sample_invoice->created_at)->format('d M, Y') }}
                                        </td>

                                        <!--begin::Status=-->
                                        <td>
                                            @if ($sample_invoice->status === 'Requested')
                                                <div class="badge badge-light-warning">
                                                    {{ $sample_invoice->status }}
                                                </div>
                                            @endif

                                            @if ($sample_invoice->status === 'Rejected')
                                                <div class="badge badge-light-danger">
                                                    {{ $sample_invoice->status }}
                                                </div>
                                            @endif

                                            @if (in_array($sample_invoice->status, ['Accepted', 'Store Out', 'Delivered']))
                                                <div class="badge badge-light-success">
                                                    {{ $sample_invoice->status }}
                                                </div>
                                            @endif
                                        </td>
                                        <!--end::Status=-->
                                        
                                        <!--end::Approve Date=-->

                                        <!--begin::Total Amount=-->
                                        {{-- <td class="pe-0 text-end">
                                            <span>5</span>
                                        </td> --}}
                                        <!--end::Total Amount=-->

                                        <!--begin::Action=-->
                                        <td class="text-end">
                                            <a href="#" class="btn btn-sm btn-light btn-active-light-primary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                                Actions

                                                <!--begin::Svg Icon | path: icons/duotune/arrows/arr072.svg-->
                                                <span class="svg-icon svg-icon-5 m-0">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                        <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
                                                    </svg>
                                                </span>
                                                <!--end::Svg Icon-->
                                            </a>

                                            <!--begin::Menu-->
                                            <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-125px py-4" data-kt-menu="true">
                                                <!--begin::Menu item-->
                                                <div class="menu-item px-3">
                                                    <a href="{{ route('sample.invoice', $sample_invoice->id) }}" class="menu-link px-3">View</a>
                                                </div>
                                                <!--end::Menu item-->
                                            </div>
                                            <!--end::Menu-->
                                        </td>
                                        <!--end::Action=-->
                                    </tr>
                                @endforeach
                                <!--end::Table row-->
                            </tbody>
                            <!--end::Table body-->
                        </table>
                        <!--end::Table-->
                    </div>
                    <!--end::Card body-->
                </div>
                <!--end::Products-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Post-->
    </div>
@endsection