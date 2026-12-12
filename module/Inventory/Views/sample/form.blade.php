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
                <!--begin::Layout-->
                <div class="d-flex flex-column flex-lg-row">
                    <!--begin::Sidebar-->
                    <div class="flex-lg-auto min-w-lg-400px me-xl-10 me-lg-7">
                        <!--begin::Card-->
                        <div class="card" data-kt-sticky="true" data-kt-sticky-name="invoice" data-kt-sticky-offset="{default: false, lg: '200px'}" data-kt-sticky-width="{lg: '250px', lg: '300px'}" data-kt-sticky-left="auto" data-kt-sticky-top="150px" data-kt-sticky-animation="false" data-kt-sticky-zindex="95">
                            <!--begin::Card body-->
                            <div class="card-body p-10">
                                <!--begin::Input group-->
                                <div class="mb-10">
                                    <!--begin::Label-->
                                    <label class="form-label fw-bolder fs-6 text-gray-700 required">Products</label>
                                    <!--end::Label-->

                                    <!--begin::Select Product-->
                                    <select id="product_id" data-control="select2" data-placeholder="Select a product" class="form-select form-select-solid">
                                        <option></option>
                                        @foreach ($stocks as $stock)
                                            <option 
                                                value="{{ $stock->id }}"
                                                data-product_name="{{ $stock->product->title }}"
                                                data-sku="{{ $stock->sku }}"
                                                >
                                                {{ ucfirst($stock->product->title) }} - ({{ $stock->quantity }} in stock)
                                            </option>
                                        @endforeach
                                    </select>
                                    <!--end::Select Product-->
                                </div>
                                <!--end::Input group-->

                                <!--begin::Input group-->
                                <div class="mb-10">
                                    <!--begin::Label-->
                                    <label class="form-label fw-bolder fs-6 text-gray-700 required">Request Quantity</label>
                                    <!--end::Label-->

                                    <!--begin::Quantity-->
                                    <input id="quantity" class="form-control form-control-solid" type="text" placeholder="0" required />
                                    <!--end::Quantity-->
                                </div>
                                <!--end::Input group-->

                                <!--begin::Actions-->
                                <div class="mb-0">
                                    <button onclick="addProduct()" class="btn btn-primary w-100">
                                        <!--begin::Svg Icon | path: icons/duotune/general/gen016.svg-->
                                        <span class="svg-icon svg-icon-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <path d="M15.43 8.56949L10.744 15.1395C10.6422 15.282 10.5804 15.4492 10.5651 15.6236C10.5498 15.7981 10.5815 15.9734 10.657 16.1315L13.194 21.4425C13.2737 21.6097 13.3991 21.751 13.5557 21.8499C13.7123 21.9488 13.8938 22.0014 14.079 22.0015H14.117C14.3087 21.9941 14.4941 21.9307 14.6502 21.8191C14.8062 21.7075 14.9261 21.5526 14.995 21.3735L21.933 3.33649C22.0011 3.15918 22.0164 2.96594 21.977 2.78013C21.9376 2.59432 21.8452 2.4239 21.711 2.28949L15.43 8.56949Z" fill="currentColor" />
                                                <path opacity="0.3" d="M20.664 2.06648L2.62602 9.00148C2.44768 9.07085 2.29348 9.19082 2.1824 9.34663C2.07131 9.50244 2.00818 9.68731 2.00074 9.87853C1.99331 10.0697 2.04189 10.259 2.14054 10.4229C2.23919 10.5869 2.38359 10.7185 2.55601 10.8015L7.86601 13.3365C8.02383 13.4126 8.19925 13.4448 8.37382 13.4297C8.54839 13.4145 8.71565 13.3526 8.85801 13.2505L15.43 8.56548L21.711 2.28448C21.5762 2.15096 21.4055 2.05932 21.2198 2.02064C21.034 1.98196 20.8409 1.99788 20.664 2.06648Z" fill="currentColor" />
                                            </svg>
                                        </span>
                                        <!--end::Svg Icon-->
                                        Add Product
                                    </button>
                                </div>
                                <!--end::Actions-->
                            </div>
                            <!--end::Card body-->
                        </div>
                        <!--end::Card-->
                    </div>
                    <!--end::Sidebar-->

                    <!--begin::Content-->
                    <div class=" flex-lg-row-fluid mb-10 mb-lg-0 ">
                        <!--begin::Card-->
                        <div class="card">
                            <!--begin::Card body-->
                            <div class="card-body p-12">
                                <!--begin::Form-->
                                <form method="POST" action="{{ route('sample.store') }}" onsubmit="store()" id="kt_invoice_form" enctype="multipart/form-data">
                                    @csrf

                                    <input type="hidden" name="product_list" id="product_list">

                                    <!--begin::Wrapper-->
                                    <div class="d-flex flex-column align-items-start flex-xxl-row">
                                        <!--begin::Input group-->
                                        <div class="d-flex align-items-center  flex-equal order-3 fw-row" data-bs-toggle="tooltip">
                                            <div class="fv-row mb-7">
                                                <!--begin::Label-->
                                                <label class="fs-6 fw-bolder text-gray-700 required form-label">Requested By</label>
                                                <!--end::Label-->
                                                
                                                <!--begin::Select2-->
                                                <select name="user_id" class="form-select form-select-solid mb-2" data-control="select2" data-placeholder="Select user" required>
                                                    <option></option>
                                                    @foreach ($users as $user)
                                                        <option 
                                                            value="{{ $user->id }}"
                                                            >
                                                            {{ ucfirst($user->name) }} - ({{ $user->username }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <!--end::Select2-->
                                            </div>
                                        </div>
                                        <!--end::Input group-->
                                    </div>
                                    <!--end::Wrapper-->

                                    <!--begin::Separator-->
                                    <div class="separator separator-dashed my-2"></div>
                                    <!--end::Separator-->

                                    <!--begin::Wrapper-->
                                    <div class="mb-0">
                                        <!--begin::Table wrapper-->
                                        <div class="table-responsive mb-15">
                                            <!--begin::Table-->
                                            <table class="table g-5 gs-0 mb-0 fw-bolder text-gray-700" data-kt-element="items">
                                                <!--begin::Table head-->
                                                <thead>
                                                    <tr class="border-bottom fs-7 fw-bolder text-gray-700 text-uppercase">
                                                        <th class="min-w-300px w-400px">Product Name</th>
                                                        <th class="min-w-100px w-100px">SKU</th>
                                                        <th class="min-w-100px w-100px">QTY</th>
                                                        <th class="min-w-75px w-75px text-end">Action</th>
                                                    </tr>
                                                </thead>
                                                <!--end::Table head-->

                                                <!--begin::Table body-->
                                                <tbody id="sample_invoice">
                                                    <!--tbody data will populate from js function (displayProducts())-->
                                                </tbody>
                                                <!--end::Table body-->

                                                <!--begin::Table foot-->
                                                {{-- <tfoot id="invoice_footer">
                                                    <tr class="border-top border-top-dashed align-top fs-6 fw-bolder text-gray-700">
                                                        <th></th>

                                                        <th colspan="3" class="border-bottom border-bottom-dashed">
                                                            <div class="d-flex flex-column align-items-start">
                                                                <div class="fs-5">Total Quantity</div>
                                                            </div>
                                                        </th>
                                                        
                                                        <th colspan="3" class="border-bottom border-bottom-dashed text-end">
                                                            <span data-kt-element="sub-total">10</span>
                                                        </th>
                                                    </tr>
                                                    
                                                    <tr class="align-top fw-bolder text-gray-700"></tr>
                                                </tfoot> --}}
                                                <!--end::Table foot-->
                                            </table>
                                        </div>
                                        <!--end::Table-->

                                        <div class="row">
                                            <!-- Remarks -->
                                            <div class="col-md-6 mb-10">
                                                <label class="form-label fs-6 fw-bolder text-gray-700">Remarks</label>
                                                <textarea name="remarks" class="form-control form-control-solid" rows="2" placeholder="Write Remarks"></textarea>
                                            </div>

                                            <!-- Image Upload -->
                                            <div class="col-md-6 mb-10">
                                                <label class="form-label fs-6 fw-bolder text-gray-700">Attach Document</label>
                                                <input type="file" name="document" class="form-control form-control-solid" accept="image/*">

                                                <div class="form-text">
                                                    Allowed formats: JPG, JPEG, PNG, WEBP
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--end::Wrapper-->

                                    <div class="d-flex justify-content-end">
                                        <!--begin::Button-->
                                        <a href="{{ route('dashboard') }}" id="kt_ecommerce_add_product_cancel" class="btn btn-light me-5">Cancel</a>
                                        <!--end::Button-->

                                        <!--begin::Button-->
                                        <button type="submit" class="btn btn-primary">
                                            <span class="indicator-label">Submit</span>
                                        </button>
                                        <!--end::Button-->
                                    </div>
                                </form>
                                <!--end::Form-->
                            </div>
                            <!--end::Card body-->
                        </div>
                        <!--end::Card-->
                    </div>
                    <!--end::Content-->
                </div>
                <!--end::Layout-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Post-->
    </div>
@endsection

@push('scripts')
    <script>
        let productList = JSON.parse(localStorage.getItem('productList')) || [];

        // Load products on page load
        $(document).ready(function() {
            displayProducts();
        });

        function addProduct() {
            let product_id = $('#product_id').val();
            let product_name = $('#product_id').find('option:selected').data('product_name');
            let sku = $('#product_id').find('option:selected').data('sku');

            let quantity = $('#quantity').val();

            if (!product_id || !quantity || quantity <= 0) {
                alert("Please fill in all fields.");
                return;
            }

            let productDetails = {
                product_id: product_id,
                product_name: product_name,
                sku: sku,
                quantity: quantity
            };

            productList.push(productDetails);
            localStorage.setItem('productList', JSON.stringify(productList));  // Save to localStorage
            displayProducts();
        }

        function displayProducts() {
            let sample_tbody = $('#sample_invoice');
            sample_tbody.empty();

            productList.forEach((product, index) => {
                let row =   `<tr class="border-bottom border-bottom-dashed" data-kt-element="item">
                                <td>${product.product_name}</td>
                                <td>${product.sku}</td>
                                <td>${product.quantity}</td>

                                <td class="pt-3 text-end">
                                    <button type="button" class="btn btn-sm btn-icon btn-active-color-primary" onclick="removeProduct(${index})">
                                        <span class="svg-icon svg-icon-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <path d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z" fill="currentColor" />
                                                <path opacity="0.5" d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z" fill="currentColor" />
                                            </svg>
                                        </span>
                                    </button>
                                </td>
                            </tr>`;

                sample_tbody.append(row);
            });
        }

        function removeProduct(index) {
            productList.splice(index, 1);
            localStorage.setItem('productList', JSON.stringify(productList));
            displayProducts();
        }

        function store() {
            // Retrieve the product list from localStorage (assuming it's stored as 'productList')
            let productList = JSON.parse(localStorage.getItem('productList'));

            if (!productList || productList.length === 0) {
                alert('No products to submit!');
                return false; // Prevent form submission if no products are in the list
            }

            // Set the hidden input with the JSON string of products
            $('#product_list').val(JSON.stringify(productList));

            // Clear the LocalStorage after form submission
            localStorage.removeItem('productList');
        }
    </script>
@endpush