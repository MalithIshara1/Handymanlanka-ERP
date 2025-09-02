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
            <h2>Update Item</h2>
            <a href=" {{ url(Auth::user()->usertype . '/item') }} " class="back-button">
              <i class="fas fa-arrow-left"></i> Back to Items
            </a>
        </div>
          
        <div class="form-container">
  
            <form action="{{ url(Auth::user()->usertype . '/updateItemDB',$items->itemId) }}" method="post" class="flex-form">

              @csrf

              <input type="hidden" name="batch_number" value="{{$items->batchNumber}}">

              <div class="form-group form-50-group">
                <label for="item-id">Item ID</label>

                @error('item_id')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="item-id" value="{{ $items->itemId }}" name="item_id" placeholder="Enter Item ID">
              </div>

              <div class="form-group form-50-group">
                <label for="item-name">Item Name</label>

                @error('item_name')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="item-name" value="{{ $items->itemName }}" name="item_name" placeholder="Enter Item Name">
              </div>

              <div class="form-group form-50-group">
                <label for="category_id">Category Name</label>

                @error('category_id')
                  <p class="error">{{ $message }}</p>
                @enderror

                <!-- Datalist for Category -->
                <input type="text" list="category-list" id="category-input" value="{{ $items->item_category_name }}" placeholder="Select Category" oninput="updateCategoryId()" autocomplete="off">

                <datalist id="category-list">
                    @foreach($categories as $category)
                        <option value="{{ $category->categoryName }}" data-id="{{ $category->itemCategoryId }}" ></option>
                    @endforeach
                </datalist>

                <!-- Hidden input to store selected Category ID -->
                <input type="hidden" id="category-id" name="category_id" value="{{ $items->itemCategoryId }}">

              </div>

              <div class="form-group form-50-group">
                <label for="supplier_id">Supplier</label>

                @error('supplier_id')
                  <p class="error">{{ $message }}</p>
                @enderror

                <!-- Datalist for Supplier -->
                <input type="text" list="supplier-list" id="supplier-input" value="{{ $items->supplier_name }}" placeholder="Select Supplier" oninput="updateSupplierId()" autocomplete="off">

                <datalist id="supplier-list">
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->supplierName }}" data-id="{{ $supplier->supplierId }}" ></option>
                    @endforeach
                </datalist>

                <!-- Hidden input to store selected Supplier ID -->
                <input type="hidden" id="supplier-id" name="supplier_id" value="{{ $items->supplierId }}">

              </div>
              
              <div class="form-group form-33-group">

                <div class="price-form-group">
                  <label for="price">Price</label>

                  <label for="price">Fixed: 
                    <input type="checkbox" id="price-checkbox" 
                             name="price_checkbox" 
                             value="1" 
                             {{ $items->fixed ? 'checked' : '' }} onchange="togglePriceInput()"> <!-- Check if fixed is true -->
                  </label>
                </div>

                @error('price')
                  <p class="error">{{ $message }}</p>
                @enderror

                <input type="number" class="price-form-group-input" id="price" value="{{ $items->latest_price }}" name="price" placeholder="Enter item price" step="1" {{ $items->fixed ? 'disabled' : '' }}>

              </div>

              <div class="form-group form-33-group">
                <label for="quantity">Quantity</label>

                @error('quantity')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="number" id="quantity" value="{{ $items->total_quantity }}" name="quantity" placeholder="Enter item quantity" min="0">
              </div>

              <div class="form-group form-33-group">
                <label for="stock_unit">Stock Unit</label>

                @error('stock_unit')
                  <p class="error">{{ $message }}</p>
                @enderror
                <select id="stock_unit" name="stock_unit">
                    <option value="">Select Stock Unit</option>
                    <option value="pieces" {{ $items->stockUnit === 'pieces' ? 'selected' : '' }}>Pieces</option>
                    <option value="kg" {{ $items->stockUnit === 'kg' ? 'selected' : '' }}>Kilograms</option>
                    <option value="liters" {{ $items->stockUnit === 'liters' ? 'selected' : '' }}>Liters</option>
                    <option value="Meters" {{ $items->stockUnit === 'Meters' ? 'selected' : '' }}>Meters</option>
                    <option value="Bundles" {{ $items->stockUnit === 'Bundles' ? 'selected' : '' }}>Bundles</option>
                    <option value="Pairs" {{ $items->stockUnit === 'Pairs' ? 'selected' : '' }}>Pairs</option>
                </select>
              </div>
            
              <div class="form-group">
                <label>Status</label>
                <div class="radio-group">
                    <label>
                        <input type="radio" name="status" value="Active" {{ $items->status === 'Active' ? 'checked' : '' }}> Active
                    </label>
                    <label>
                        <input type="radio" name="status" value="Inactive" {{ $items->status === 'Inactive' ? 'checked' : '' }}> Inactive
                    </label>
                </div>
              </div>
            

              <button type="submit" class="submit-button">Update Item</button>

            </form>
  
        </div>
    </x-admin_layout>

    <script>

        function updateCategoryId() {

          const categoryInput = document.getElementById('category-input');
          const datalist = document.getElementById('category-list');
          const hiddenProjectIdInput = document.getElementById('category-id');

          const selectedOption = Array.from(datalist.options).find(option => option.value === categoryInput.value);

          if (selectedOption) {
              hiddenProjectIdInput.value = selectedOption.getAttribute('data-id');
          } else {
              hiddenProjectIdInput.value = ''; // Clear the value if no match is found
          }

        }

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

        // function togglePriceInput() {
        //   // Get the checkbox and price input elements
        //   const checkbox = document.getElementById('price-checkbox');
        //   const priceInput = document.getElementById('price');

        //   // Enable or disable the price input based on the checkbox state
        //   if (checkbox.checked) {
        //     priceInput.disabled = true; // Disable the input if fixed is checked
        //     priceInput.value = ''; // Clear the value if needed
        //   } else {
        //     priceInput.disabled = false; // Enable the input if fixed is unchecked
        //   }
        // }

        // // Initialize the input state on page load (if the page is being edited)
        // document.addEventListener('DOMContentLoaded', function () {
        //   togglePriceInput();
        // });


    </script>
</body>
</html>