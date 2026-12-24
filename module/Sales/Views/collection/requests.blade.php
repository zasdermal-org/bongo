@extends('Access::layouts.app')

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">

    @include('Access::layouts.breadcrumb')

    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">

            {{-- STEP 1: CUSTOMER REQUEST LIST --}}
            <div class="card card-flush" id="requestListSection">

                <div class="card-header mt-5">
                    <div class="card-title">
                        <h3>Pending Customer Collections</h3>
                    </div>
                </div>

                <div class="card-body pt-0">

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table align-middle table-row-dashed fs-6 gy-5">

                            <thead>
                                <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase">
                                    <th>S.N</th>
                                    <th>Customer</th>
                                    <th>Submitted By</th>
                                    <th>Invoice Type</th>
                                    <th class="text-end">Collection</th>
                                    <th class="text-end">Adjustment</th>
                                    <th>Payment Type</th>
                                    <th>Receipt Number</th>
                                    <th>Collection Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody class="text-gray-700">

                                @forelse($collectionRequests as $key => $item)

                                    <tr>
                                        <td>{{ $key + 1 }}</td>

                                        <td>
                                            <div class="fw-bold">
                                                {{ $item->salePoint->name ?? 'N/A' }}
                                            </div>
                                        </td>

                                        <td>
                                            {{ $item->submittedByUser->name ?? 'N/A' }}
                                        </td>

                                        <td>{{ $item->invoice_type }}</td>

                                        <td class="text-end fw-bold">
                                            {{ number_format($item->total_collect ?? 0, 2) }}
                                        </td>

                                        <td class="text-end">
                                            {{ number_format($item->adjustment_amt ?? 0, 2) }}
                                        </td>

                                        <td>{{ $item->payment_type }}</td>

                                        <td>{{ $item->receipt_number ?? 'N/A' }}</td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($item->collection_date)->format('d M, Y') }}
                                        </td>

                                        <td>
                                            <span class="badge badge-light-warning">
                                                {{ $item->status }}
                                            </span>
                                        </td>

                                        <td>
                                            <button type="button"
                                                class="btn btn-sm btn-light-primary select-customer"
                                                data-id="{{ $item->id }}"
                                                data-invoices-url="{{ route('collection.requests.invoices', $item->id) }}"
                                                data-approve-url="{{ route('collection.requests.update', $item->id) }}">

                                                <i class="fa fa-eye"></i>
                                                Select Customer
                                            </button>
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="11" class="text-center py-10">
                                            No pending collection requests found.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>
                        </table>
                    </div>

                </div>
            </div>


            {{-- STEP 2: CUSTOMER INVOICE SELECTION --}}
            <div class="card card-flush d-none" id="invoiceSelectionSection">

                <div class="card-header mt-5">

                    <div class="card-title">
                        <div>
                            <h3 id="selectedCustomerName">Customer Invoices</h3>
                            <div class="text-muted fs-7">
                                Select invoices to apply this collection.
                            </div>
                        </div>
                    </div>

                    <div class="card-toolbar">
                        <button type="button"
                            class="btn btn-sm btn-light"
                            id="backToRequests">

                            <i class="fa fa-arrow-left"></i>
                            Back to Customers
                        </button>
                    </div>

                </div>

                <div class="card-body pt-0">

                    {{-- Request information --}}
                    <div class="row g-5 mb-7">

                        <div class="col-md-3">
                            <label class="text-muted fs-7">Submitted By</label>
                            <div class="fw-bold fs-5" id="requestSubmittedBy">-</div>
                        </div>

                        <div class="col-md-3">
                            <label class="text-muted fs-7">Invoice Type</label>
                            <div class="fw-bold fs-5" id="requestInvoiceType">-</div>
                        </div>

                        <div class="col-md-3">
                            <label class="text-muted fs-7">Payment Type</label>
                            <div class="fw-bold fs-5" id="requestPaymentType">-</div>
                        </div>

                        <div class="col-md-3">
                            <label class="text-muted fs-7">Receipt Number</label>
                            <div class="fw-bold fs-5" id="requestReceipt">-</div>
                        </div>

                        <div class="col-md-3">
                            <label class="text-muted fs-7">Collection Amount</label>
                            <div class="fw-bold fs-4 text-success" id="requestCollection">0.00 Tk</div>
                        </div>

                        <div class="col-md-3">
                            <label class="text-muted fs-7">Adjustment Amount</label>
                            <div class="fw-bold fs-4 text-primary" id="requestAdjustment">0.00 Tk</div>
                        </div>

                        <div class="col-md-3">
                            <label class="text-muted fs-7">Collection Date</label>
                            <div class="fw-bold fs-5" id="requestDate">-</div>
                        </div>

                        <div class="col-md-3">
                            <label class="text-muted fs-7">Remark</label>
                            <div class="fw-bold fs-5" id="requestRemark">-</div>
                        </div>

                    </div>


                    {{-- Invoice Table --}}
                    <form id="approvalForm" method="POST">

                        @csrf

                        <div class="table-responsive">

                            <table class="table align-middle table-row-dashed fs-6 gy-5">

                                <thead>
                                    <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase">

                                        <th>S.N</th>
                                        <th>Invoice No</th>
                                        <th>Invoice Date</th>
                                        <th>Payment Type</th>
                                        <th class="text-end">Invoice Value</th>
                                        <th class="text-end">Discount</th>
                                        <th class="text-end">Paid</th>
                                        <th class="text-end">Adjustment</th>
                                        <th class="text-end">Due</th>

                                        <th class="text-end">
                                            <div class="form-check form-check-sm form-check-custom form-check-solid">
                                                <input type="checkbox"
                                                    class="form-check-input"
                                                    id="selectAllInvoices">
                                            </div>
                                        </th>

                                    </tr>
                                </thead>

                                <tbody id="invoiceTableBody" class="text-gray-700">

                                </tbody>

                                <tfoot>

                                    <tr class="text-end">
                                        <td colspan="8" class="fw-bold">
                                            Selected Invoice Due:
                                        </td>

                                        <td colspan="2">
                                            <div id="selectedDue"
                                                class="badge badge-light-info fs-6">
                                                0.00 Tk
                                            </div>
                                        </td>
                                    </tr>

                                </tfoot>

                            </table>

                        </div>


                        {{-- Payment Summary --}}
                        <div class="row mt-7 g-5">

                            <div class="col-md-3">
                                <label class="form-label">Requested Collection</label>

                                <input type="text"
                                    id="summaryCollection"
                                    class="form-control form-control-solid"
                                    readonly>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Requested Adjustment</label>

                                <input type="text"
                                    id="summaryAdjustment"
                                    class="form-control form-control-solid"
                                    readonly>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Selected Invoice Count</label>

                                <input type="text"
                                    id="selectedCount"
                                    class="form-control form-control-solid"
                                    value="0"
                                    readonly>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Total Requested</label>

                                <input type="text"
                                    id="summaryTotal"
                                    class="form-control form-control-solid fw-bold"
                                    readonly>
                            </div>

                        </div>


                        {{-- Selected Invoice IDs --}}
                        <div id="selectedInvoicesContainer"></div>


                        {{-- Submit --}}
                        <div class="d-flex justify-content-end mt-7">

                            <button type="submit"
                                id="approveButton"
                                class="btn btn-success"
                                disabled>

                                <i class="fa fa-check"></i>
                                Approve Collection

                            </button>

                        </div>

                    </form>

                </div>
            </div>

            {{-- Loading --}}
            <div id="invoiceLoading" class="text-center py-10 d-none">
                <span class="spinner-border text-primary"></span>
                <div class="mt-3 text-muted">
                    Loading customer invoices...
                </div>
            </div>

        </div>
    </div>
</div>
@endsection


@push('scripts')

<script>
$(document).ready(function () {

    let selectedRequestId = null;

    function numberFormat(number) {
        return Number(number || 0).toLocaleString("en-US", {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    // Escape database values before inserting them into HTML.
    function escapeHtml(value) {
        return $('<div>').text(value ?? '').html();
    }

    function formatDate(date) {
        if (!date) return '-';

        let parsed = new Date(date);

        if (isNaN(parsed.getTime())) return '-';

        return parsed.toLocaleDateString('en-GB', {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
            timeZone: 'Asia/Dhaka'
        });
    }


    // STEP 1: Select customer
    $(document).on('click', '.select-customer', function () {

        let button = $(this);

        selectedRequestId = button.data('id');

        let invoicesUrl = button.data('invoices-url');

        let approveUrl = button.data('approve-url');

        $('#requestListSection').addClass('d-none');

        $('#invoiceSelectionSection').addClass('d-none');

        $('#invoiceLoading').removeClass('d-none');

        $('#invoiceTableBody').empty();

        $('#approvalForm').attr('action', approveUrl);

        $('#selectedInvoicesContainer').empty();

        $.ajax({

            url: invoicesUrl,
            type: 'GET',
            dataType: 'json',

            success: function (response) {

                if (response.status !== 'SUCCESS') {
                    toastr.error('Unable to load invoices.');
                    return;
                }

                let request = response.collectionRequest;

                let salePoint = response.salePoint;

                let submittedBy = response.submittedBy;

                let invoices = response.invoices;


                // Customer details
                $('#selectedCustomerName').text(
                    salePoint ? salePoint.name : 'Customer Invoices'
                );

                $('#requestSubmittedBy').text(
                    submittedBy ? submittedBy.name : 'N/A'
                );

                $('#requestInvoiceType').text(request.invoice_type || 'N/A');

                $('#requestPaymentType').text(request.payment_type || 'N/A');

                $('#requestReceipt').text(request.receipt_number || 'N/A');

                $('#requestCollection').text(
                    numberFormat(request.total_collect) + ' Tk'
                );

                $('#requestAdjustment').text(
                    numberFormat(request.adjustment_amt) + ' Tk'
                );

                $('#requestDate').text(formatDate(request.collection_date));

                $('#requestRemark').text(request.remark || 'N/A');


                // Payment summary
                let collection = parseFloat(request.total_collect) || 0;

                let adjustment = parseFloat(request.adjustment_amt) || 0;

                $('#summaryCollection').val(numberFormat(collection));

                $('#summaryAdjustment').val(numberFormat(adjustment));

                $('#summaryTotal').val(
                    numberFormat(collection + adjustment) + ' Tk'
                );


                // Generate invoice rows
                let rows = '';

                if (invoices.length > 0) {

                    $.each(invoices, function (index, invoice) {

                        let due = parseFloat(invoice.due) || 0;

                        let discount = parseFloat(invoice.discount_value) || 0;

                        let totalAmount = parseFloat(invoice.total_amount) || 0;

                        let paid = parseFloat(invoice.paid) || 0;

                        let adjustmentAmt = parseFloat(invoice.adjustment_amt) || 0;

                        rows += `
                            <tr>

                                <td>${index + 1}</td>

                                <td>${escapeHtml(invoice.invoice_number)}</td>

                                <td>${formatDate(invoice.invoice_date)}</td>

                                <td>${escapeHtml(invoice.payment_type)}</td>

                                <td class="text-end">
                                    ${numberFormat(totalAmount)}
                                </td>

                                <td class="text-end">
                                    ${numberFormat(discount)}
                                </td>

                                <td class="text-end">
                                    ${numberFormat(paid)}
                                </td>

                                <td class="text-end">
                                    ${numberFormat(adjustmentAmt)}
                                </td>

                                <td class="text-end fw-bold">
                                    ${numberFormat(due)}
                                </td>

                                <td class="text-end">

                                    <div class="form-check form-check-sm form-check-custom form-check-solid">

                                        <input type="checkbox"
                                            class="form-check-input invoice-checkbox"
                                            value="${Number(invoice.id)}"
                                            data-due="${due}">

                                    </div>

                                </td>

                            </tr>
                        `;
                    });

                } else {

                    rows = `
                        <tr>
                            <td colspan="10" class="text-center py-10">
                                No outstanding invoices found for this customer.
                            </td>
                        </tr>
                    `;

                }

                $('#invoiceTableBody').html(rows);

                $('#selectAllInvoices').prop('checked', false);

                calculateSelectedInvoices();

                $('#invoiceLoading').addClass('d-none');

                $('#invoiceSelectionSection').removeClass('d-none');

            },

            error: function (xhr) {

                $('#invoiceLoading').addClass('d-none');

                $('#requestListSection').removeClass('d-none');

                let message = xhr.responseJSON?.message ||
                    'Failed to load customer invoices.';

                toastr.error(message);

            }

        });

    });


    // Calculate selected invoices
    function calculateSelectedInvoices() {

        let totalDue = 0;

        let selectedCount = 0;

        $('#selectedInvoicesContainer').empty();

        $('.invoice-checkbox:checked').each(function () {

            let invoiceId = $(this).val();

            let due = parseFloat($(this).data('due')) || 0;

            totalDue += due;

            selectedCount++;

            $('#selectedInvoicesContainer').append(
                `<input type="hidden" name="selected_invoices[]" value="${invoiceId}">`
            );

        });

        $('#selectedDue').text(numberFormat(totalDue) + ' Tk');

        $('#selectedCount').val(selectedCount);

        $('#approveButton').prop('disabled', selectedCount === 0);

        $('#selectAllInvoices').prop(
            'checked',
            $('.invoice-checkbox').length > 0 &&
            $('.invoice-checkbox:checked').length === $('.invoice-checkbox').length
        );

    }


    // Individual invoice selection
    $(document).on('change', '.invoice-checkbox', function () {

        calculateSelectedInvoices();

    });


    // Select all invoices
    $('#selectAllInvoices').on('change', function () {

        let checked = $(this).is(':checked');

        $('.invoice-checkbox').prop('checked', checked);

        calculateSelectedInvoices();

    });


    // Back to customer list
    $('#backToRequests').on('click', function () {

        selectedRequestId = null;

        $('#invoiceSelectionSection').addClass('d-none');

        $('#requestListSection').removeClass('d-none');

        $('#invoiceTableBody').empty();

        $('#selectedInvoicesContainer').empty();

    });


    // Final approval confirmation
    $('#approvalForm').on('submit', function (e) {

        if ($('.invoice-checkbox:checked').length === 0) {

            e.preventDefault();

            toastr.error('Please select at least one invoice.');

            return false;

        }

        if (!confirm('Are you sure you want to approve this collection request?')) {

            e.preventDefault();

            return false;

        }

        $('#approveButton')
            .prop('disabled', true)
            .html('<span class="spinner-border spinner-border-sm me-2"></span> Processing...');

    });

});
</script>

@endpush