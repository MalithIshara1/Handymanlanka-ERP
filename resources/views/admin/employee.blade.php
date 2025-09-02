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

            <h2>Employee Management</h2>

            <div class="search-bar">
              <form action="{{ url(Auth::user()->usertype . '/employee') }}" method="GET">
                <i class="fas fa-search"></i>
                <input type="search" name="search" placeholder="Search Employee..." maxlength="50" value="{{ request()->get('search') }}">
              </form>
            </div>

            <a href= {{ url(Auth::user()->usertype . '/addEmployee') }} class="add-new-button">
              <i class="fas fa-plus"></i> Add Employee
            </a>

        </div>
  
        <div class="content-body">
            <table class="content-body-table fixed-layout-table">
              <thead>
                    <tr>
                      <th class="content-body-table-id-column">Employee ID</th>
                      <th>Name</th>
                      <th>Gender</th>
                      {{-- <th>Date of Birth</th> --}}
                      <th>Email</th>
                      <th>Phone</th>
                      <th>Position</th>
                      {{-- <th>Street</th>
                      <th>City</th>
                      <th>Postal Code</th> --}}
                      <th>Status</th>
                      <th>Actions</th>
                    </tr>
              </thead>
              <tbody>
                  @foreach ($employee as $employee)
                    
                    <tr>
                      <td>{{ $employee->employeeId }}</td>
                      <td>{{ $employee->employeeName }}</td>
                      <td>{{ $employee->employeeGender }}</td>
                      {{-- <td>{{\Carbon\Carbon::parse($employee->employeeDateOfBirth)->format('Y-m-d')}}</td> --}}
                      <td>{{ $employee->employeeEmail }}</td>
                      <td>{{ $employee->employeeContact }}</td>
                      <td>{{ $employee->employeePosition }}</td>
                      {{-- <td>{{ $employee->employeeAddressStreet }}</td>
                      <td>{{ $employee->employeeAddressCity }}</td>
                      <td>{{ $employee->employeeAddressPostalCode }}</td> --}}
                      <td>{{ $employee->employeeStatus }}</td>
                      <td >
                          <a href=" {{ url(Auth::user()->usertype . '/editEmployee', urlencode($employee->employeeId)) }} "><i class="fas fa-edit"></i> Edit</a>

                        @if(Auth::user() && Auth::user()->usertype === 'admin')
                          <a href= "">
                            <i class="fas fa-trash">
                              <form action="{{ url(Auth::user()->usertype . '/deleteEmployee/' . $employee->employeeId) }}" method="POST" onclick="deleteSubmit(event)" >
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