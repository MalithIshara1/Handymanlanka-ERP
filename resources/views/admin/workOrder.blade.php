<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

</head>
<body>
    <x-admin_layout>
        <div class="content-header">
            <h2>Work Order Requests</h2>
            <div class="search-bar">
                <form action="{{ url(Auth::user()->usertype . '/workOrder') }}" method="GET">
                    <i class="fas fa-search"></i>
                    <input type="search" name="search" placeholder="Search Work Order..." maxlength="50" value="{{ request()->get('search') }}">
                </form>
            </div>
            <a href=" {{ url(Auth::user()->usertype . '/addWorkOrder') }} " class="add-new-button">
                <i class="fas fa-plus"></i> New Work Order
            </a>
        </div>

        <div class="content-body">
            <table class="content-body-table ">
                <thead>
                    <tr>
                        <th>Work Order ID</th>
                        <th>Project ID</th>
                        <th>Description</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($workOrders as $workOrder)

                        <tr>
                            <td>{{ $workOrder->workOrderId }}</td>
                            <td>{{ $workOrder->projectId }}</td>
                            <td>{{ $workOrder->description }}</td>
                            <td>{{\Carbon\Carbon::parse($workOrder->startDate)->format('Y-m-d')}}</td>
                            <td>{{\Carbon\Carbon::parse($workOrder->endDate)->format('Y-m-d')}}</td>
                            <td>{{ $workOrder->status }}</td>
                            <td class="action-buttons-container-cell">
                                
                                    <a href=" {{ url(Auth::user()->usertype . '/viewWorkOrder', urlencode($workOrder->workOrderId)) }} "><i class="fas fa-eye"></i> View</a>

                                    <a href=" {{ url(Auth::user()->usertype . '/WODailyUpdate', urlencode($workOrder->workOrderId)) }} " class="action-button">
                                        <i class="fas fa-edit"></i> Daily Update
                                    </a>
                                
                                @if(Auth::user() && Auth::user()->usertype == 'admin')

                                    <a href=" {{ url(Auth::user()->usertype . '/editWorkOrder/' . urlencode($workOrder->workOrderId)) }} " class="action-button">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>

                                    <a href= "">
                                        <i class="fas fa-trash"></i>
                                        <form action="{{ url(Auth::user()->usertype . '/deleteWorkOrder/' . urlencode($workOrder->workOrderId)) }}" method="POST" onclick="deleteSubmit(event)" >
                                            @csrf
                                            @method('POST') <!-- Change this to POST -->
                                            <!-- Hidden input field for the username -->
                                            <input type="hidden" name="deletedBy" value="{{ Auth::user()->name}}">
                                            <button type="submit" class="btn btn-danger">Delete</button>
                                        </form>
                                    </a>
                                @endif
                                 
                            </td>
                        </tr>

                    @endforeach

                </tbody>
            </table>
        </div>
    </x-admin_layout>


    <script>

        function deleteSubmit(event) {
          event.preventDefault();
  
          const form = event.currentTarget.closest('form');
  
          swal({
            title: "Are you sure?",
            text: "Once deleted, you will not be able to recover this project!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
  
          }).then((willDelete) => {
            if (willDelete) {
              form.submit();
            }
          });
        }
      </script>
  
      <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

</body>
</html>