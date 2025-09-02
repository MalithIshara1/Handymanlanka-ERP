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

            <h2>Project Expenses</h2>

            <div class="search-bar">
              <form action="{{ url(Auth::user()->usertype . '/expenses') }}" method="GET" >
                <i class="fas fa-search"></i>
                <input type="search" name="search" placeholder="Search Project Expenses..." maxlength="50" value="{{ request()->get('search') }}">
              </form>
            </div>

            <a href=" {{ url(Auth::user()->usertype . '/addExpenses') }} " class="add-new-button">
              <i class="fas fa-plus"></i> Add New Project Expenses
            </a>

        </div>
        <div class="content-body">
            <table class="content-body-table">
              <thead>
                <tr>
                  <th class="content-body-table-id-column">Expenses ID</th>
                  <th>Expenses Category</th>
                  <th>Project ID</th>
                  <th>Project Name</th>
                  <th>Date</th>
                  <th>Description</th>
                  <th>Voucher Number</th>
                  <th>Amount</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>

                @foreach ($expenses as $expenses)
                <tr>
                  <td>{{$expenses->expensesId}}</td>
                  <td>{{$expenses->category_name}}</td>
                  <td>{{$expenses->project_id}}</td>
                  <td>{{$expenses->project_name}}</td>
                  <td>{{\Carbon\Carbon::parse($expenses->date)->format('Y-m-d')}}</td>
                  <td>{{$expenses->description}}</td>
                  <td>{{$expenses->voucherNo}}</td>
                  <td>{{$expenses->amount}} LKR</td>

                  <td class="flex-table-cell">
                      <a href=" {{ url(Auth::user()->usertype . '/editExpenses', urlencode($expenses->expensesId)) }} "><i class="fas fa-edit"></i> Edit</a>
                      
                    @if(Auth::user() && Auth::user()->usertype === 'admin')
                      <a href= "">
                        <i class="fas fa-trash">
                          <form action="{{ url(Auth::user()->usertype . '/deleteExpenses/' . urlencode($expenses->expensesId)) }}" method="POST" onclick="deleteSubmit(event)" >
                            @csrf
                            @method('POST') <!-- Change this to POST -->
                            <!-- Hidden input field for the username -->
                            <input type="hidden" name="deletedBy" value="{{ Auth::user()->name}}">
                            <button type="submit" class="btn btn-danger">Delete</button>
                          </form>
                        </i>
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