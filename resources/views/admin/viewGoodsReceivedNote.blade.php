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
            <h2>Goods Received Note : {{ $grn->grnId }}</h2>
            <a href=" {{ url(Auth::user()->usertype . '/goodsReceivedNote') }} " class="back-button">
              <i class="fas fa-arrow-left"></i> Back to Goods Received Note
            </a>
        </div>


        <div class="content-body">
            <table class="content-body-table fixed-layout-table bottom-border-table">
                <thead>
                      <tr>
                      <th>GRN ID</th>
                      <th>GRN Date</th>
                      <th>Supplier</th>
                      <th>Purchase Order</th>
                      <th>Discount</th>
                      <th>VAT</th>
                      <th>Grand Total</th>
                      </tr>
                </thead>
                <tbody>

                        <tr>
                            <td>{{ $grn->grnId }}</td>
                            <td>{{\Carbon\Carbon::parse($grn->grnDate)->format('Y-m-d')}}</td>
                            <td>{{ $grn->supplierName }}</td>
                            <td>{{ $grn->purchaseOrderId }}</td>
                            <td>{{ number_format($grn->discount, 2, '.', '') }}%</td>
                            <td>{{ number_format($grn->vat, 2, '.', '') }}%</td>
                            <td>{{ number_format($grn->grandTotal, 2, '.', '') }} LKR</td>
                        </tr>


                </tbody>
            </table>


            <label class="view-processed-items-label">Received Items:</label>
            <table class="processed-items-container-table">
                <thead>
                    <tr>
                        <th></th>
                        <th>Items Category</th>
                        <th>Items</th>
                        <th>Unit Price</th>
                        <th>Received Quantity</th>
                        <th>Batch Number</th>
                        <th>Total Amount</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($grnItems as $grnItem)
                        
                        <tr>
                            <td>{{ $grnItem->sequenceNumber }}</td>
                            <td>{{ $grnItem->categoryName }}</td>
                            <td>{{ $grnItem->itemName }}</td>
                            <td>{{ number_format($grnItem->unitPrice, 2, '.', '') }} LKR</td>
                            <td>{{ $grnItem->receivedQuantity }}</td>
                            <td>{{ $grnItem->batchNumber }}</td>
                            <td>{{ number_format($grnItem->totalAmount, 2, '.', '') }} LKR</td>
                        </tr>
                        
                    @endforeach

                </tbody>
            </table>

        
            <div class="invoice-btn-container">

                <form method="POST" action="{{ url(Auth::user()->usertype . '/downloadGRNInvoice', urlencode($grn->grnId)) }}" style="display: inline;">
                    @csrf
                    
                    <button type="submit" class="approve-btn"><i class="fa-solid fa-download"></i> Download Invoice</button>
                </form>

                {{-- <form method="POST" action="{{ route('goods-received-note.decline', $grn->grnId) }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="decline-btn">Decline</button>
                </form>

                <form method="POST" action="{{ route('goods-received-note.reset', $grn->grnId) }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="reset-btn">Reset</button>
                </form> --}}

            </div>

        </div>
        
    </div>
    {{-- </x-admin_layout> --}}

</body>
</html>