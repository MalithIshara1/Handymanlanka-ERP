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
            <h2>Update Supplier Payment</h2>
            <a href="{{ url(Auth::user()->usertype . '/supplierPayment') }}" class="back-button"><i class="fas fa-arrow-left"></i> Back to Supplier Payment</a>
        </div>

        <div class="form-container">

            <form action="{{ url(Auth::user()->usertype . '/updateSupplierPaymentDB', $supplierPayments->supplierPaymentId) }}" method="post" class="flex-form">

              @csrf

              <div class="form-group form-50-group">
                <label for="supplier-payment-id">Supplier Payment ID</label>

                @error('supplier_payment_id')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="supplier-payment-id" value="{{ $supplierPayments->supplierPaymentId }}" name="supplier_payment_id" placeholder="Enter Supplier Payment ID">
              </div>

              <div class="form-group form-50-group">

                <label for="supplier_id">Supplier</label>

                @error('supplier_id')
                  <p class="error">{{ $message }}</p>
                @enderror

                <!-- Datalist for Supplier -->
                <input type="text" list="supplier-list" id="supplier-input" value="{{ $supplierPayments->supplier_name }}" placeholder="Select Supplier" oninput="updateSupplierId()" autocomplete="off">

                <datalist id="supplier-list">
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->supplierName }}" data-id="{{ $supplier->supplierId }}" ></option>
                    @endforeach
                </datalist>

                <!-- Hidden input to store selected Supplier ID -->
                <input type="hidden" id="supplier-id" name="supplier_id" value="{{ $supplierPayments->supplierId }}">

              </div>

              <div class="form-group form-50-group">
                <label for="payment-date">Payment Date</label>

                @error('payment_date')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="date" id="payment_date" value="{{ $supplierPayments->paymentDate->format('Y-m-d') }}" name="payment_date">
              </div>

              <div class="form-group form-50-group">
                <label for="amount">Amount</label>

                @error('payment_amount')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="number" id="amount" value="{{ $supplierPayments->paymentAmount }}" name="payment_amount">
              </div>

              <div class="form-group form-50-group">
                <label for="payment-method">Payment Method</label>

                @error('payment_method')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="payment-method" value="{{ $supplierPayments->paymentMethod }}" name="payment_method">
              </div>

              <div class="form-group form-50-group">
                <label for="status">Status</label>

                @error('status')
                  <p class="error">{{ $message }}</p>
                @enderror
                <select id="status" name="status">
                  <option value="">Select Status</option>

                  <option value="Pending" {{ $supplierPayments->status === 'Pending' ? 'selected' : '' }}>Pending</option>
                  <option value="Paid" {{ $supplierPayments->status === 'Paid' ? 'selected' : '' }}>Paid</option>

                </select>
              </div>

              <button type="submit" class="submit-button">Update Supplier Payment</button>

            </form>

        </div>
    </x-admin_layout>

    <script>

        function updateSupplierId() {
          
          const supplierNameInput = document.getElementById('supplier-input');
          const datalist = document.getElementById('supplier-list');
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