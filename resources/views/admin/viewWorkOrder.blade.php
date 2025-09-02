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
<body
    {{-- <x-admin_layout> --}}
    <div class="view-content-container">
        <div class="content-header">
            <h2>Work Order : {{ $workOrders->workOrderId }}</h2>
            <a href=" {{ url(Auth::user()->usertype . '/workOrder') }} " class="back-button">
              <i class="fas fa-arrow-left"></i> Back to Work Orders
            </a>
        </div>


        <div class="content-body">
            <table class="content-body-table fixed-layout-table bottom-border-table">
                <thead>
                      <tr>
                      <th>Work Order ID</th>
                      <th>Project ID</th>
                      <th>Project Name</th>
                      <th>Assigned To</th>
                      <th>Description</th>
                      <th>Start Date</th>
                      <th>End Date</th>
                      <th>Status</th>
                      </tr>
                </thead>
                <tbody>

                        <tr>
                            <td>{{ $workOrders->workOrderId }}</td>
                            <td>{{ $workOrders->projectId }}</td>
                            <td>{{ $workOrders->projectName }}</td>
                            <td>{{ $workOrders->employeeName }}</td>
                            <td>{{ $workOrders->description }}</td>
                            <td>{{\Carbon\Carbon::parse($workOrders->startDate)->format('Y-m-d')}}</td>
                            <td>{{\Carbon\Carbon::parse($workOrders->endDate)->format('Y-m-d')}}</td>
                            <td>{{ $workOrders->status }}</td>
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
                        <th>Quantity</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($workOrderItems as $workOrderItem)
                        
                        <tr>
                            <td>{{ $workOrderItem->sequenceNumber }}</td>
                            <td>{{ $workOrderItem->categoryName }}</td>
                            <td>{{ $workOrderItem->itemName }}</td>
                            <td>{{ $workOrderItem->quantity }}</td>
                        </tr>
                        
                    @endforeach

                </tbody>
            </table>

            
        
            <div class="view-ui-buttons-container">

                @if (Auth::user() && Auth::user()->usertype == 'admin')

                <form method="POST" action="{{ route('work-order.approve',urlencode($workOrders->workOrderId)) }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="approve-btn">Approve</button>
                </form>

                <form method="POST" action="{{ route('work-order.decline', urlencode($workOrders->workOrderId)) }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="decline-btn">Decline</button>
                </form>

                <form method="POST" action="{{ route('work-order.reset', urlencode($workOrders->workOrderId)) }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="reset-btn">Reset</button>
                </form>

                <form method="POST" action="{{ route('work-order.completed',urlencode($workOrders->workOrderId)) }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="approve-btn">Completed</button>
                </form>

            @endif
            
            
                <form method="POST" action="{{ url(Auth::user()->usertype . '/downloadWOInvoice', urlencode($workOrders->workOrderId)) }}" style="display: inline;">
                    @csrf
                    
                    <button type="submit" class="approve-btn"><i class="fa-solid fa-download"></i> Download</button>
                </form>

            </div>

        </div>

        {{-- @if ($workOrderProgress) --}}
            
            @foreach ($workOrderProgress as $progress)
                
            

            <div class="content-header">
                <h2>Daily Update On: {{ \Carbon\Carbon::parse($progress->date)->format('Y-m-d')}} </h2>
                
            </div>

            <div class="content-body">
                <table class="content-body-table fixed-layout-table bottom-border-table">
                    <thead>
                        <tr>
                            <th>Work Order ID</th>
                            <th>Updated By</th>
                            <th>Description</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                            
                            <tr>
                                <td>{{ $progress->workOrderId }}</td>
                                <td>{{ $progress->updatedBy }}</td>
                                <td>{{ $progress->description }}</td>
                                <td>{{ $progress->status }}</td>
                            </tr>

                    </tbody>
                </table>

                <label class="view-processed-items-label">Used Items:</label>
                <table class="content-body-table fixed-layout-table bottom-border-table">
                    <thead>
                        <tr>
                            <th></th>
                            <th>Items Category</th>
                            <th>Items</th>
                            <th>Quantity</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($workOrderProgressItems[$progress->WorkOrderProgressId] ?? [] as $workOrderProgressItem)
                            
                            <tr>
                                <td>{{ $workOrderProgressItem->sequenceNumber }}</td>
                                <td>{{ $workOrderProgressItem->categoryName }}</td>
                                <td>{{ $workOrderProgressItem->itemName }}</td>
                                <td>{{ $workOrderProgressItem->quantity }}</td>
                            </tr>
                            
                        @endforeach

                    </tbody>
                </table>

                <label class="view-processed-items-label">Worked Employees:</label>
                <table class="content-body-table fixed-layout-table bottom-border-table">
                    <thead>
                        <tr>
                            <th></th>
                            <th>Employee Name</th>
                            <th>Start Time</th>
                            <th>End Time</th>
                            <th>Worked Hours</th>
                            <th>Payments</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($workOrderProgressEmployees[$progress->WorkOrderProgressId] ?? [] as $workOrderProgressEmployee)

                            <tr>
                                <td>{{ $workOrderProgressEmployee->sequenceNumber }}</td>
                                <td>{{ $workOrderProgressEmployee->employeeName }}</td>
                                <td>{{ \Carbon\Carbon::parse($workOrderProgressEmployee->startTime)->format('h:i A') }}</td>
                                <td>{{ \Carbon\Carbon::parse($workOrderProgressEmployee->endTime)->format('h:i A') }}</td>
                                <td>{{ $workOrderProgressEmployee->workedHours }}</td>
                                <td>{{ $workOrderProgressEmployee->payment }} LKR</td>
                            </tr>

                        @endforeach

                    </tbody>
                </table>

            </div>

            @endforeach

        {{-- @endif --}}
        
    </div>
    {{-- </x-admin_layout> --}}

</body>
</html>