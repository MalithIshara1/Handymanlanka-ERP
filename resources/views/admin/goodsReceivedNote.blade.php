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
            <h2>Goods Received Note</h2>
            <div class="search-bar">
                <form action="{{ url(Auth::user()->usertype . '/goodsReceivedNote') }}" method="GET">
                    <i class="fas fa-search"></i>
                    <input type="search" name="search" placeholder="Search GRN..." maxlength="50" value="{{ request()->get('search') }}">
                </form>
            </div>
            <a href=" {{ url(Auth::user()->usertype . '/addGoodsReceivedNote') }} " class="add-new-button"><i class="fas fa-plus"></i> Create New GRN</a>
        </div>
  
        <div class="content-body">
            <table class="content-body-table">
                <thead>
                    <tr>
                        <th class="content-body-table-id-column">GRN ID</th>
                        <th>Supplier Name</th>
                        <th>Purchase Order</th>
                        <th>GRN Date</th>
                        <th>Discount</th>
                        <th>VAT</th>
                        <th>Grand Total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($grns as $grn)

                        <tr>
                            <td>{{ $grn->grnId }}</td>
                            <td>{{ $grn->supplier_name }}</td>
                            <td>{{ $grn->purchaseOrderId }}</td>
                            <td>{{ \Carbon\Carbon::parse($grn->grnDate)->format('Y-m-d') }}</td>
                            <td>{{ number_format($grn->discount, 2, '.', '') }}%</td>
                            <td>{{ number_format($grn->vat, 2, '.', '') }}%</td>
                            <td>{{ number_format($grn->grandTotal, 2, '.', '') }} LKR</td>

                            <td class="action-buttons-container-cell">
                                    <a href=" {{ url(Auth::user()->usertype . '/viewGoodsReceivedNote', urlencode($grn->grnId)) }} "><i class="fas fa-eye"></i> View</a>
                                    {{--
                                    <a href="" class="action-button">
                                    <i class="fas fa-edit"></i> Edit
                                    </a> --}}
                                
                                @if(Auth::user() && Auth::user()->usertype == 'admin')
                                    <a href= "">
                                        <i class="fas fa-trash"></i>
                                        <form action="{{ url(Auth::user()->usertype . '/deleteGoodsReceivedNote/' . urlencode($grn->grnId)) }}" method="POST" onclick="deleteSubmit(event)" >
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