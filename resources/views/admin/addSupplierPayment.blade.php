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
            <h2>Create New Supplier Payment</h2>
            <a href="{{ url(Auth::user()->usertype . '/supplierPayment') }}" class="back-button"><i class="fas fa-arrow-left"></i> Back to Supplier Payment</a>
        </div>
        <div class="form-container">

            <form action="{{ url(Auth::user()->usertype . '/addSupplierPaymentDB') }}" method="post" class="flex-form">
              @csrf

              <div class="form-group form-50-group">
                <label for="supplier-payment-id">Supplier Payment ID</label>

                @error('supplier_payment_id')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="supplier-payment-id" name="supplier_payment_id" placeholder="Enter Supplier Payment ID">
              </div>

              <div class="form-group form-50-group">
                <label for="supplier_name_id">Supplier</label>

                @error('supplier_name_id')
                  <p class="error">{{ $message }}</p>
                @enderror

                <!-- Datalist for Supplier Name -->
                <input type="text" list="supplier_list" id="supplier-input" placeholder="Select Supplier" oninput="updateSupplierId()" autocomplete="off">

                <datalist id="supplier_list">
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->supplierName }}" data-id="{{ $supplier->supplierId }}"></option>
                    @endforeach
                </datalist>
                <!-- Hidden input to store the selected Supplier ID -->
                <input type="hidden" id="supplier-id" name="supplier_name_id">

              </div>

              <div class="form-group form-50-group">
                <label for="payment-date">Payment Date</label>

                @error('payment_date')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="date" id="payment-date" name="payment_date">
              </div>

              <div class="form-group form-50-group">
                <label for="amount">Amount</label>

                @error('amount')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="number" id="amount" name="amount">
              </div>

              <div class="form-group form-50-group">
                <label for="payment-method">Payment Method</label>

                @error('payment_method')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="payment-method" name="payment_method">
              </div>

              <div class="form-group form-50-group">
                <label for="status">Status</label>

                @error('status')
                  <p class="error">{{ $message }}</p>
                @enderror
                <select id="status" name="status">
                  <option value="">Select Status</option>
                  <option value="Pending">Pending</option>
                  <option value="Paid">Paid</option>
                </select>
              </div>

              <button type="submit" class="submit-button">Create New Payment</button>

            </form>

        </div>
    </x-admin_layout>

    <script>
      
      function updateSupplierId() {
          const supplierNameInput = document.getElementById('supplier-input');
          const datalist = document.getElementById('supplier_list');
          const hiddenSupplierIdInput = document.getElementById('supplier-id');
  
          const selectedOption = Array.from(datalist.options).find(option => option.value === supplierNameInput.value);
  
          if (selectedOption) {
              hiddenSupplierIdInput.value = selectedOption.getAttribute('data-id');
          } else {
              hiddenSupplierIdInput.value = ''; // Clear the value if no match is found
          }
      }

    </script>
</body>
</html>