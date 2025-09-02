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
            <h2>Add New Item</h2>
            <a href=" {{ url(Auth::user()->usertype . '/item') }} " class="back-button">
              <i class="fas fa-arrow-left"></i> Back to Items
            </a>
        </div>
          
        <div class="form-container">
  
            <form action="{{ url(Auth::user()->usertype . '/addItemDB') }}" method="post" class="flex-form">
              @csrf

              <input type="hidden" name="batch_number" value="{{$newBatchNumber}}">
              
              <div class="form-group form-50-group">
                <label for="item-id">Item ID</label>

                @error('item_id')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="item-id" name="item_id" placeholder="Enter Item ID">
              </div>

              <div class="form-group form-50-group">
                <label for="item-name">Item Name</label>

                @error('item_name')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="item-name" name="item_name" placeholder="Enter Item Name">
              </div>

              <div class="form-group form-50-group">
                <label for="item_category_id">Category Name</label>

                @error('item_category_id')
                  <p class="error">{{ $message }}</p>
                @enderror

                <!-- Datalist for Category Name -->
                <input type="text" list="category_list" id="category-input" placeholder="Select Category" oninput="updateCategoryId()" autocomplete="off">

                <datalist id="category_list">
                    @foreach($categories as $category)
                        <option value="{{ $category->categoryName }}" data-id="{{ $category->itemCategoryId }}"></option>
                    @endforeach
                </datalist>
                <!-- Hidden input to store the selected Category ID -->
                <input type="hidden" id="category-id" name="item_category_id">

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

              <div class="form-group form-33-group">
                <div class="price-form-group">
                  <label for="price">Price</label>
                  <label for="price">Fixed: <input type="checkbox" id="price_checkbox" name="price_checkbox" checked onchange="togglePriceInput()"></label>
                </div>

                @error('price')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="number" class="price-form-group-input" id="price" name="price" placeholder="Enter item price" step="1" disabled>
              </div>

              <div class="form-group form-33-group">
                <label for="quantity">Quantity</label>

                @error('quantity')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="quantity" name="quantity" placeholder="Enter item quantity" min="0">
              </div>

              <div class="form-group form-33-group">
                <label for="stock-unit">Stock Unit</label>

                @error('stock_unit')
                  <p class="error">{{ $message }}</p>
                @enderror
                <select id="stock-unit" name="stock_unit">
                  <option value="">Select stock unit</option>
                  <option value="pieces">Pieces</option>
                  <option value="KG">Kilograms</option>
                  <option value="liters">Liters</option>
                  <option value="Meters">Meters</option>
                  <option value="Bundles">Bundles</option>
                  <option value="Pairs">Pairs</option>
                </select>
              </div>

              <div class="form-group">
                <label>Status</label>
                <div class="radio-group">
                  <label><input type="radio" name="status" value="Active" checked=""> Active</label>
                  <label><input type="radio" name="status" value="Inactive"> Inactive</label>
                </div>
              </div>

              <button type="submit" class="submit-button">Save Item</button>
              
            </form>
  
        </div>
    </x-admin_layout>

    <!-- JavaScript to handle updating hidden inputs -->
    <script>
      function updateCategoryId() {
          const categoryNameInput = document.getElementById('category-input');
          const datalist = document.getElementById('category_list');
          const hiddenCategoryIdInput = document.getElementById('category-id');
  
          const selectedOption = Array.from(datalist.options).find(option => option.value === categoryNameInput.value);
  
          if (selectedOption) {
              hiddenCategoryIdInput.value = selectedOption.getAttribute('data-id');
          } else {
              hiddenCategoryIdInput.value = ''; // Clear the value if no match is found
          }
      }
  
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


      function togglePriceInput() {
      const priceInput = document.getElementById('price');
      const priceCheckbox = document.getElementById('price_checkbox');
      
      // Enable input only if the checkbox is unchecked
      priceInput.disabled = priceCheckbox.checked;
    }


    </script>


</body>
</html>