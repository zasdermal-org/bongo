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
                <!-- begin::Invoice 3-->
                <div class="card">
                    <!-- begin::Body-->
                    <div class="card-body py-20">
                        <!-- begin::Wrapper-->
                        <div class="mw-lg-950px mx-auto w-100">
                            <div id="invoice-content">
                                <!-- begin::Header-->
                                <div class="d-flex justify-content-between flex-column flex-sm-row mb-19">
                                    <h4 class="fw-boldest text-gray-800 fs-2qx pe-5 pb-7">{{ $invoice->invoice_number }}</h4>
                                    <!--end::Logo-->
                                    <div class="text-sm-end">
                                        <!--begin::Logo-->
                                        <a href="javascript:void(0);" class="d-block mw-150px ms-sm-auto" style="font-size:20px;">Bongo Agritech
                                            {{-- <img alt="Logo" src="assets/media/svg/brand-logos/lloyds-of-london-logo.svg" class="w-100" /> --}}
                                        </a>
                                        <!--end::Logo-->
                                        <!--begin::Text-->
                                        <div class="text-sm-end fw-bold fs-4 mt-7">
                                            <div>80, Nurjehan Tower, 22 Mymensing Rd</div>
                                            <div>Dhaka 1000</div>
                                        </div>
                                        <!--end::Text-->
                                    </div>
                                </div>
                                <!--end::Header-->

                                <!--begin::Body-->
                                <div class="pb-12">
                                    <!--begin::Wrapper-->
                                    <div class="d-flex flex-column gap-7 gap-md-5">
                                        <!--begin::Message-->
                                        <div class="fw-bolder fs-2">
                                            <span class="fs-2">Requested By,</span>
                                        </div>
                                        <!--begin::Message-->

                                        <div class="flex-root d-flex flex-column">
                                            <span>Emp ID:
                                                <span class="fs-5">{{ $invoice->requestByUser->username }}</span>
                                            </span>
                                            
                                            <span>Emp Name:
                                                <span class="fs-5">{{ $invoice->requestByUser->name }}</span>
                                            </span>

                                            <span>Requsition Date:
                                                <span class="fs-5">{{ $invoice->created_at->setTimezone('Asia/Dhaka')->format('d M, Y / h:i A') }}</span>
                                            </span>
                                        </div>

                                        <!--begin::Separator-->
                                        <div class="separator"></div>
                                        <!--begin::Separator-->

                                        <!--begin:Order summary-->
                                        <div class="d-flex justify-content-between flex-column">
                                            <!--begin::Table-->
                                            <div class="table-responsive border-bottom mb-9">
                                                <table class="table align-middle table-row-dashed fs-6 gy-5 mb-0">
                                                    <thead>
                                                        <tr class="border-bottom fs-6 fw-bolder">
                                                            <th class="min-w-50px pb-2">S.N</th>
                                                            <th class="min-w-70px pb-2">Product Name</th>
                                                            <th class="min-w-80px text-end pb-2">SKU</th>
                                                            <th class="min-w-80px text-end pb-2">Qty</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody class="text-black-600">
                                                        <!--begin::Products-->
                                                        @foreach ($invoice->samples as $key => $sample)
                                                            <tr>
                                                                <!--begin::S.N-->
                                                                <td>{{ $key + 1 }}</td>
                                                                <!--end::S.N-->

                                                                <!--begin::Product Name-->
                                                                <td>{{ $sample->product_name }}</td>
                                                                <!--end::Product Name-->

                                                                <!--begin::SKU-->
                                                                <td class="text-end">{{ $sample->sku }}</td>
                                                                <!--end::SKU-->

                                                                <!--begin::Qty-->
                                                                <td class="text-end">{{ $sample->quantity }}</td>
                                                                <!--end::Qty-->
                                                            </tr>
                                                        @endforeach
                                                        <!--end::Products-->
                                                    </tbody>
                                                </table>
                                            </div>
                                            <!--end::Table-->
                                        </div>
                                        <!--end:Order summary-->
                                    </div>
                                    <!--end::Wrapper-->
                                </div>
                                <!--end::Body-->
                            </div>
                        </div>
                        <!-- end::Wrapper-->
                    </div>
                    <!-- end::Body-->
                </div>
                <!-- end::Invoice 1-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Post-->
    </div>
@endsection