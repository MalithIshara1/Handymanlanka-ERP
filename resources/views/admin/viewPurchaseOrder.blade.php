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
            <h2>Purchase Order : {{ $purchaseOrders->purchaseOrderId }}</h2>
            <a href=" {{ url(Auth::user()->usertype . '/purchaseOrder') }} " class="back-button">
              <i class="fas fa-arrow-left"></i> Back to Purchase Orders
            </a>
        </div>


        <div class="content-body">
            <table class="content-body-table fixed-layout-table bottom-border-table">
                <thead>
                      <tr>
                      <th>Purchase Order ID</th>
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
                            <td>{{ $purchaseOrders->purchaseOrderId }}</td>
                            <td>{{ $purchaseOrders->purchaseRequestId }}</td>
                            <td>{{ $purchaseOrders->supplierName }}</td>
                            <td>{{\Carbon\Carbon::parse($purchaseOrders->purchaseOrderDate)->format('Y-m-d')}}</td>
                            <td>{{\Carbon\Carbon::parse($purchaseOrders->expectedDelivery)->format('Y-m-d')}}</td>
                            <td>{{ number_format($purchaseOrders->grandTotal, 2, '.', '') }} LKR</td>
                            <td>{{ $purchaseOrders->status }}</td>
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

                    @foreach ($purchaseOrderItems as $purchaseOrderItem)
                        
                        <tr>
                            <td>{{ $purchaseOrderItem->sequenceNumber }}</td>
                            <td>{{ $purchaseOrderItem->categoryName }}</td>
                            <td>{{ $purchaseOrderItem->itemName }}</td>
                            <td>{{ number_format($purchaseOrderItem->unitPrice, 2, '.', '') }} LKR</td>
                            <td>{{ $purchaseOrderItem->quantity }}</td>
                            <td>{{ number_format($purchaseOrderItem->totalAmount, 2, '.', '') }} LKR</td>
                        </tr>
                        
                    @endforeach

                </tbody>
            </table>

        
            <div class="view-ui-buttons-container">

                @if (Auth::user() && Auth::user()->usertype === 'admin')

                    <form method="POST" action="{{ route('purchase-order.approve', urlencode($purchaseOrders->purchaseOrderId)) }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="approve-btn">Approve</button>
                    </form>

                    <form method="POST" action="{{ route('purchase-order.decline', urlencode($purchaseOrders->purchaseOrderId)) }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="decline-btn">Decline</button>
                    </form>

                    <form method="POST" action="{{ route('purchase-order.reset', urlencode($purchaseOrders->purchaseOrderId)) }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="reset-btn">Reset</button>
                    </form>
                
                @endif

                    <form method="POST" action="{{ url(Auth::user()->usertype . '/downloadPOInvoice', urlencode($purchaseOrders->purchaseOrderId)) }}" style="display: inline;">
                        @csrf
                        
                        <button type="submit" class="approve-btn"><i class="fa-solid fa-download"></i> Download Invoice</button>
                    </form>

            </div>

        </div>
        
    </div>
    {{-- </x-admin_layout> --}}

</body>
</html>