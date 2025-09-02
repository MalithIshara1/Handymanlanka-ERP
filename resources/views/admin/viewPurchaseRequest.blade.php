<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <title>{{env('APP_NAME')}}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body>
    {{-- <x-admin_layout> --}}
    <div class="view-content-container">
        <div class="content-header">
            <h2>Purchase Request : {{ $purchaseRequests->purchaseRequestId }}</h2>
            <a href=" {{ url(Auth::user()->usertype . '/purchaseRequest') }} " class="back-button">
              <i class="fas fa-arrow-left"></i> Back to Purchase Requests
            </a>
        </div>


        <div class="content-body">
            <table class="content-body-table fixed-layout-table bottom-border-table">
                <thead>
                      <tr>
                      <th>Purchase Request ID</th>
                      <th>Supplier</th>
                      <th>Order Date</th>
                      <th>Expected Delivery</th>
                      <th>Grand Total</th>
                      <th>Status</th>
                      </tr>
                </thead>
                <tbody>

                        <tr>
                            <td>{{ $purchaseRequests->purchaseRequestId }}</td>
                            <td>{{ $purchaseRequests->supplierName }}</td>
                            <td>{{\Carbon\Carbon::parse($purchaseRequests->purchaseRequestDate)->format('Y-m-d')}}</td>
                            <td>{{\Carbon\Carbon::parse($purchaseRequests->expectedDelivery)->format('Y-m-d')}}</td>
                            <td>{{ number_format($purchaseRequests->grandTotal, 2, '.', '') }} LKR</td>
                            <td>{{ $purchaseRequests->status }}</td>
                        </tr>


                </tbody>
            </table>


            <label class="view-processed-items-label">Ordering Items:</label>
            <table class="processed-items-container-table">
                <thead>
                    <tr>
                        <th></th>
                        <th>Items Category</th>
                        <th>Items</th>
                        <th>Unit Price</th>
                        <th>Quantity</th>
                        <th>Total Amount</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($purchaseRequestItems as $purchaseRequestItem)
                        
                        <tr>
                            <td>{{ $purchaseRequestItem->sequenceNumber }}</td>
                            <td>{{ $purchaseRequestItem->categoryName }}</td>
                            <td>{{ $purchaseRequestItem->itemName }}</td>
                            <td>{{ number_format($purchaseRequestItem->unitPrice, 2, '.', '') }} LKR</td>
                            <td>{{ $purchaseRequestItem->quantity }}</td>
                            <td>{{ number_format($purchaseRequestItem->totalAmount, 2, '.', '') }} LKR</td>
                        </tr>
                        
                    @endforeach

                </tbody>
            </table>

        
            <div class="view-ui-buttons-container">
               
                @if (Auth::user() && Auth::user()->usertype === 'admin')

                    <form method="POST" action="{{ route('purchase-request.approve', urlencode($purchaseRequests->purchaseRequestId)) }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="approve-btn">Approve</button>
                    </form>

                    <form method="POST" action="{{ route('purchase-request.decline', urlencode($purchaseRequests->purchaseRequestId)) }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="decline-btn">Decline</button>
                    </form>

                    <form method="POST" action="{{ route('purchase-request.reset', urlencode($purchaseRequests->purchaseRequestId)) }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="reset-btn">Reset</button>
                    </form>

                @endif

                    <form method="POST" action="{{ url(Auth::user()->usertype . '/downloadPRInvoice', urlencode($purchaseRequests->purchaseRequestId)) }}" style="display: inline;">
                        @csrf
                        
                        <button type="submit" class="approve-btn"><i class="fa-solid fa-download"></i> Download Invoice</button>
                    </form>

            </div>

        </div>
        
    </div>
    {{-- </x-admin_layout> --}}

</body>
</html>