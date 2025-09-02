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
            <h2>Update Supplier</h2>
            <a href= {{ url(Auth::user()->usertype . '/supplier') }} class="back-button">
              <i class="fas fa-arrow-left"></i> Back to Suppliers 
            </a>
        </div>
  
        <div class="form-container">

            <form action="{{ url(Auth::user()->usertype . '/updateSupplierDB', $supplier->supplierId) }}" method="post" class="flex-form">

              @csrf

              <div class="form-group">
                <label for="supplier-id">Supplier ID</label>

                @error('supplier_id')
                  <p class="error">{{ $message }}</p>
                  
                @enderror
                <input type="text" id="supplier-id" value="{{ $supplier->supplierId }}" name="supplier_id" placeholder="Enter Supplier ID">
              </div>

              <div class="form-group">
                <label for="supplier-name">Supplier Name</label>

                @error('supplier_name')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="name" value="{{ $supplier->supplierName }}" name="supplier_name" placeholder="Enter supplier name">
              </div>

              <div class="form-group">
                <label for="supplier-contact-person">Contact Person</label>

                @error('contact_person')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="supplier-contact-person" value="{{ $supplier->contactPerson }}" name="contact_person" placeholder="Enter Contact Person">
              </div>

              <div class="form-group">
                <label for="supplier-email">Email</label>

                @error('email')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="email" id="supplier-email" value="{{ $supplier->email }}" name="email" placeholder="Enter Email">
              </div>

              <div class="form-group">
                <label for="phone">Phone</label>

                @error('phone_one')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="tel" id="phone" value="{{ $supplier->phoneOne }}" name="phone_one" placeholder="Enter Phone Number">

                @error('phone_two')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="tel" id="phone" value="{{ $supplier->phoneTwo }}" name="phone_two" placeholder="Enter Another Phone Number">
              </div>

              <div class="form-group">
                <label for="supplier-address">Address</label>

                @error('street')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="supplier-address-street" value="{{ $supplier->street }}" name="street" placeholder="Enter Street">

                @error('city')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="supplier-address-city" value="{{ $supplier->city }}" name="city" placeholder="Enter City">

                @error('postal_code')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="supplier-address-postal-code" value="{{ $supplier->postalCode }}" name="postal_code" placeholder="Enter Postal Code">
              </div>

              <button type="submit" class="submit-button">Update Supplier</button>

            </form>
        </div>
    </x-admin_layout>
</body>
</html>