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
            <h2>Material Issues</h2>
            <div class="search-bar">
                <form action="{{ url(Auth::user()->usertype . '/issue') }}" method="GET">
                    <i class="fas fa-search"></i>
                    <input type="search" name="search" placeholder="Search Issue..." maxlength="50" value="{{ request()->get('search') }}">
                </form>
            </div>
            
            @if (Auth::user() && Auth::user()->usertype == 'admin')
                
                <a href=" {{ url(Auth::user()->usertype . '/addIssue') }} " class="add-new-button"><i class="fas fa-plus"></i> New Issue</a>
            @endif
            
        </div>
  
        <div class="content-body">
            <table class="content-body-table">
                <thead>
                    <tr>
                        <th>Issue ID</th>
                        {{-- <th>Work Order ID</th> --}}
                        <th>Project ID</th>
                        <th>Project Name</th>
                        <th>Issued to</th>
                        <th>Issued by</th>
                        <th>Issue Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($issues as $issue)

                    <tr>
                        <td>{{ $issue->issueId }}</td>
                        {{-- <td>R001</td> --}}
                        <td>{{ $issue->projectId }}</td>
                        <td>{{ $issue->project_name }}</td>
                        <td>{{ $issue->employee_name }}</td>
                        <td>{{ $issue->issuedBy }}</td>
                        <td>{{ \Carbon\Carbon::parse($issue->issueDate)->format('Y-m-d') }}</td>
                        <td>{{ $issue->status }}</td>
                        <td class="action-buttons-container-cell">

                                <a href=" {{ url(Auth::user()->usertype . '/viewIssue', urlencode($issue->issueId)) }} "><i class="fas fa-eye"></i> View</a>

                                {{-- <a href=" {{ url('admin/editIssue') }} "><i class="fas fa-edit"></i> Edit</a> --}}
                            
                            @if(Auth::user() && Auth::user()->usertype == 'admin')
                                <a href= "">
                                    <i class="fas fa-trash"></i>
                                    <form action="{{ url(Auth::user()->usertype . '/deleteIssue/' . urlencode($issue->issueId)) }}" method="POST" onclick="deleteSubmit(event)" >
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