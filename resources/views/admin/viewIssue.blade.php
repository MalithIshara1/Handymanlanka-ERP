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
            <h2>Material Issue : {{ $issues->issueId }}</h2>
            <a href=" {{ url(Auth::user()->usertype . '/issue') }} " class="back-button">
              <i class="fas fa-arrow-left"></i> Back to Material Issues
            </a>
        </div>


        <div class="content-body">
            <table class="content-body-table fixed-layout-table bottom-border-table">
                <thead>
                      <tr>
                      <th>Issue ID</th>
                      <th>Project ID</th>
                      <th>Project Name</th>
                      <th>Issued To</th>
                      <th>Issued By</th>
                      <th>Issue Date</th>
                      <th>Status</th>
                      </tr>
                </thead>
                <tbody>

                        <tr>
                            <td>{{ $issues->issueId }}</td>
                            <td>{{ $issues->projectId }}</td>
                            <td>{{ $issues->projectName }}</td>
                            <td>{{ $issues->employeeName }}</td>
                            <td>{{ $issues->issuedBy }}</td>
                            <td>{{\Carbon\Carbon::parse($issues->issueDate)->format('Y-m-d')}}</td>
                            <td>{{ $issues->status }}</td>
                        </tr>


                </tbody>
            </table>


            <label class="view-processed-items-label">Issued Items:</label>
            <table class="processed-items-container-table">
                <thead>
                    <tr>
                        <th></th>
                        <th>Items Category</th>
                        <th>Items</th>
                        <th>Quantity</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($issueItems as $issueItem)
                        
                        <tr>
                            <td>{{ $issueItem->sequenceNumber }}</td>
                            <td>{{ $issueItem->categoryName }}</td>
                            <td>{{ $issueItem->itemName }}</td>
                            <td>{{ $issueItem->quantity }}</td>
                        </tr>
                        
                    @endforeach

                </tbody>
            </table>

        
            <div class="invoice-btn-container">

                <form method="POST" action="{{ url(Auth::user()->usertype . '/downloadIssueInvoice', urlencode($issues->issueId)) }}" style="display: inline;">
                    @csrf
                    
                    <button type="submit" class="approve-btn"><i class="fa-solid fa-download"></i> Download Invoice</button>
                </form>

                {{-- <form method="POST" action="{{ route('work-order.decline', urlencode($workOrders->workOrderId)) }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="decline-btn">Decline</button>
                </form>

                <form method="POST" action="{{ route('work-order.reset', urlencode($workOrders->workOrderId)) }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="reset-btn">Reset</button>
                </form> --}}

            </div>

        </div>
        
    </div>
    {{-- </x-admin_layout> --}}

</body>
</html>