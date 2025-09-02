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
            <h2>Update Purchase Request</h2>
            <a href=" {{ url(Auth::user()->usertype . '/purchaseRequest') }} " class="back-button">
              <i class="fas fa-arrow-left"></i> Back to Purchase Requests
            </a>
        </div>
  
        <div class="form-container">

            @if ($errors->any())
              <div id="error-popup" style="display:none;">
                <ul>
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif


            <form action=" {{ url(Auth::user()->usertype . '/updatePurchaseRequestDB', $purchaseRequest->purchaseRequestId) }} " method="post" class="flex-form">
              @csrf

              <div class="form-group form-50-group">
                <label for="purchase-request-id">Purchase Request ID</label>

                @error('purchase_request_id')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="purchase-request-id" value="{{ $purchaseRequest->purchaseRequestId }}" name="purchase_request_id">
              </div>

              <div class="form-group form-50-group">
                <label for="supplier_name_id">Supplier</label>

                @error('supplier_name_id')
                  <p class="error">{{ $message }}</p>
                @enderror

                <!-- Datalist for Supplier Name -->
                <input type="text" list="supplier_list" id="supplier-input" value="{{ $purchaseRequest->supplier_name }}" placeholder="Select Supplier" oninput="updateSupplierId()" autocomplete="off">

                <datalist id="supplier_list">
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->supplierName }}" data-id="{{ $supplier->supplierId }}"></option>
                    @endforeach
                </datalist>
                <!-- Hidden input to store the selected Supplier ID -->
                <input type="hidden" id="supplier-id" name="supplier_name_id" value="{{ $purchaseRequest->supplierId }}">

              </div>

              <div class="form-group form-50-group">
                <label for="order-date">Order Date</label>

                @error('order_date')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="date" id="order-date" value="{{ $purchaseRequest->purchaseRequestDate->format('Y-m-d') }}" name="order_date">
              </div>

              <div class="form-group form-50-group">
                <label for="expected-delivery">Expected Delivery</label>

                @error('expected_delivery')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="date" id="expected-delivery" value="{{ $purchaseRequest->expectedDelivery->format('Y-m-d') }}" name="expected_delivery">
              </div>
  
              <table class="items-selector-table">
                <thead>
                  <tr>
                    <th>Items Category</th>
                    <th>Items</th>
                    <th>Quantity</th>
                    <th>Unit Prize</th>
                    {{-- <th>Total Amount</th> --}}
                    <th>Add Items</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>

                    <td>
                      <div class="form-group">

                        <label for="category-input"></label>

                        @error('category_name_id')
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
                        <input type="hidden" id="category-id" name="category_name_id[]">

                      </div>

                    </td>

                    <td>

                      {{-- <div class="form-group">

                        <!-- Datalist for Item Name -->
                        <input type="text" list="item_list" id="item-input" placeholder="Select Item" oninput="updateItemId()" autocomplete="off">

                        <datalist id="item_list">
                            @foreach($items as $item)
                                <option value="{{ $item->itemName }}" data-id="{{ $item->itemId }}"></option>
                            @endforeach
                        </datalist>
                        <!-- Hidden input to store the selected Item ID -->
                        <input type="hidden" id="item-id" name="item_name_id[]">

                      </div> --}}

                      <div class="form-group">
                        <!-- Datalist for Item Name -->
                        <input type="text" list="item_list" id="item-input" placeholder="Select Item" oninput="updateItemId()" autocomplete="off">
                        <datalist id="item_list"></datalist>
                        <!-- Hidden input to store the selected Item ID -->
                        <input type="hidden" id="item-id" name="item_name_id[]">
                      </div>

                    </td>

                    <td>
                      <div class="form-group">
                        <label for="quantity"></label>

                        @error('quantity')
                          <p class="error">{{ $message }}</p>
                        @enderror

                        <input type="number" id="quantity" name="quantity[]" min="1">
                      </div>
                    </td>

                    <td>
                      <div class="form-group">
                        <label for="unit-price"></label>

                        @error('unit_price')
                          <p class="error">{{ $message }}</p>
                        @enderror

                        <input type="number" id="unit-price" name="unit_price[]" min="1" step="1">
                      </div>
                    </td>

                    {{-- <td>
                      <div class="form-group">
                        <label for="total-amount"></label>

                        @error('total_amount')
                          <p class="error">{{ $message }}</p>
                        @enderror

                        <input type="number" id="total-amount" name="total_amount" readonly>
                      </div>
                    </td> --}}
                    
                    <td>
                      <button type="submit" onclick="addNewItemRow(event)">Add Item</button>
                    </td>

                  </tr>
                </tbody>
              </table>
  
              <div class="processed-items-container">
                <label>Ordering Items:</label>
                <table class="processed-items-container-table">
                  <thead>
                    <tr>
                      <th>Items Category</th>
                      <th>Items</th>
                      <th>Unit Price</th>
                      <th>Quantity</th>
                      <th>Total Amount</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($purchaseRequestItems as $index => $purchaseRequestItem )

                        <tr>
                          <td>{{ $purchaseRequestItem->category_name }}</td>
                          <td>{{ $purchaseRequestItem->item_name }}</td>
                          <td>{{ $purchaseRequestItem->unitPrice }}</td>
                          <td>{{ $purchaseRequestItem->quantity }}</td>
                          <td>{{ $purchaseRequestItem->totalAmount }}</td>
                          <td>
                            <a class="action-buttons" onclick="deleteRow(this)"><i class="fas fa-trash"></i> Delete</a>
                          </td>
                        </tr>
                        
                    @endforeach
                  </tbody>
                </table>
              </div>

              <!-- Hidden fields to submit items as an array -->
              <div id="items-container"></div>
  
              <div class="form-group form-50-group">
                <label for="po-grand-total">Grand Total</label>

                @error('po_grand_total')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="number" id="po-grand-total" value="{{ $purchaseRequest->grandTotal }}" name="po_grand_total" readonly>
              </div>
              
              <div class="form-group form-50-group">
                <label for="status">Status</label>

                @error('status')
                  <p class="error">{{ $message }}</p>
                @enderror
                <select id="status" name="status">
                  <option value="">Select Status</option>
                  <option value="Pending" {{ $purchaseRequest->status === 'Pending' ? 'selected' : '' }}>Pending</option>
                  <option value="Approved" {{ $purchaseRequest->status === 'Approved' ? 'selected' : '' }}>Approved</option>
                  <option value="Declined" {{ $purchaseRequest->status === 'Declined' ? 'selected' : '' }}>Declined</option>
                </select>
              </div>
  
              <button type="submit" class="submit-button">Update Purchase Request</button>
  
            </form>
        </div>

    </x-admin_layout>

    <script>
      const itemsByCategory = @json($categoriesWithItems);



      function updateCategoryId() {
  const categoryInput = document.getElementById('category-input');
  const hiddenCategoryId = document.getElementById('category-id');
  const datalist = document.getElementById('category_list');

  // Match input value with the datalist option to get the category ID
  const option = Array.from(datalist.options).find(opt => opt.value === categoryInput.value);
  if (option) {
    hiddenCategoryId.value = option.getAttribute('data-id');
    filterItemsByCategory(hiddenCategoryId.value); // Filter items when category changes
  } else {
    hiddenCategoryId.value = ''; // Clear category ID if no match
    document.getElementById('item_list').innerHTML = ''; // Clear item list
  }
}

function filterItemsByCategory(categoryId) {
  const itemList = document.getElementById('item_list');
  itemList.innerHTML = ''; // Clear existing datalist options

  if (itemsByCategory[categoryId]) {
    // Populate datalist with items from the selected category
    itemsByCategory[categoryId].forEach(item => {
      const option = document.createElement('option');
      option.value = item.itemName;
      option.setAttribute('data-id', item.itemId);
      itemList.appendChild(option);
    });
  }
}

function updateItemId() {
  const itemInput = document.getElementById('item-input');
  const hiddenItemId = document.getElementById('item-id');
  const datalist = document.getElementById('item_list');

  // Match input value with the datalist option to get the item ID
  const option = Array.from(datalist.options).find(opt => opt.value === itemInput.value);
  if (option) {
    hiddenItemId.value = option.getAttribute('data-id');
  } else {
    hiddenItemId.value = ''; // Clear item ID if no match
  }
}



    </script>

    
    <script>

        document.addEventListener('DOMContentLoaded', function () {
            const errorPopup = document.getElementById('error-popup');
            if (errorPopup) {
                alert(errorPopup.textContent.trim());
            }
        });

      
        // document.addEventListener('DOMContentLoaded', function () {
        //   const itemsContainer = document.getElementById('items-container'); // The container for hidden inputs
        //   const processedItemsTable = document.querySelector('.processed-items-container-table tbody');

        //   // Iterate through the rows in the processed items table
        //   Array.from(processedItemsTable.querySelectorAll('tr')).forEach((row, index) => {
        //       const categoryId = "{{ $purchaseRequestItems[$index]->itemCategoryId }}"; // Dynamically passed from backend
        //       const itemId = "{{ $purchaseRequestItems[$index]->itemId }}";
        //       const quantity = "{{ $purchaseRequestItems[$index]->quantity }}";
        //       const unitPrice = "{{ $purchaseRequestItems[$index]->unitPrice }}";
        //       const totalAmount = quantity * unitPrice;

        //       // Create hidden input fields for each row
        //       const hiddenFields = `
        //           <input type="hidden" name="items[${index}][purchase_request_id]" value="${purchaseRequestId}">
        //           <input type="hidden" name="items[${index}][category_id]" value="${categoryId}">
        //           <input type="hidden" name="items[${index}][item_id]" value="${itemId}">
        //           <input type="hidden" name="items[${index}][quantity]" value="${quantity}">
        //           <input type="hidden" name="items[${index}][unit_price]" value="${unitPrice}">
        //           <input type="hidden" name="items[${index}][total_amount]" value="${totalAmount}">
        //       `;
        //       itemsContainer.innerHTML += hiddenFields;
        //   });
        // });







        document.addEventListener('DOMContentLoaded', function () {
          const itemsContainer = document.getElementById('items-container'); // The container for hidden inputs
          const processedItemsTable = document.querySelector('.processed-items-container-table tbody');

          // Iterate through the rows in the processed items table
          Array.from(processedItemsTable.querySelectorAll('tr')).forEach((row, index) => {
              const categoryId = "{{ $purchaseRequestItems[$index]->itemCategoryId }}"; // Dynamically passed from backend
              const itemId = "{{ $purchaseRequestItems[$index]->itemId }}";
              const quantity = "{{ $purchaseRequestItems[$index]->quantity }}";
              const unitPrice = "{{ $purchaseRequestItems[$index]->unitPrice }}";
              const totalAmount = quantity * unitPrice;
              const purchaseRequestId = "{{ $purchaseRequestId }}"; // Assuming you have this value from the backend

              // Add hidden input fields for each row
              const hiddenFields = `
                  <input type="hidden" name="items[${index}][purchase_request_id]" value="${purchaseRequestId}">
                  <input type="hidden" name="items[${index}][category_id]" value="${categoryId}">
                  <input type="hidden" name="items[${index}][item_id]" value="${itemId}">
                  <input type="hidden" name="items[${index}][quantity]" value="${quantity}">
                  <input type="hidden" name="items[${index}][unit_price]" value="${unitPrice}">
                  <input type="hidden" name="items[${index}][total_amount]" value="${totalAmount}">
              `;
              itemsContainer.innerHTML += hiddenFields;
          });
        });








      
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

      // function updateCategoryId() {
      //     const categoryNameInput = document.getElementById('category-input');
      //     const datalist = document.getElementById('category_list');
      //     const hiddenCategoryIdInput = document.getElementById('category-id');
  
      //     const selectedOption = Array.from(datalist.options).find(option => option.value === categoryNameInput.value);
  
      //     if (selectedOption) {
      //         hiddenCategoryIdInput.value = selectedOption.getAttribute('data-id');
      //     } else {
      //         hiddenCategoryIdInput.value = ''; // Clear the value if no match is found
      //     }
      // }

      // function updateItemId() {
      //     const itemNameInput = document.getElementById('item-input');
      //     const datalist = document.getElementById('item_list');
      //     const hiddenItemIdInput = document.getElementById('item-id');
  
      //     const selectedOption = Array.from(datalist.options).find(option => option.value === itemNameInput.value);
  
      //     if (selectedOption) {
      //         hiddenItemIdInput.value = selectedOption.getAttribute('data-id');
      //     } else {
      //         hiddenItemIdInput.value = ''; // Clear the value if no match is found
      //     }
      // }

    //   function addNewItemRow(event) {
    //     event.preventDefault(); // Prevent form submission

    //     // Get input values
    //     const categoryInput = document.getElementById('category-input').value;
    //     const categoryId = document.getElementById('category-id').value;
    //     const itemInput = document.getElementById('item-input').value;
    //     const itemId = document.getElementById('item-id').value;
    //     const quantity = parseInt(document.getElementById('quantity').value, 10);
    //     const unitPrice = parseFloat(document.getElementById('unit-price').value, 10);
    //     const totalAmount = quantity * unitPrice;

    //     // Get the purchase_request_id from the main form
    //     const purchaseRequestId = document.getElementById('purchase-request-id').value;

    //     // Validate inputs
    //     if (!categoryInput || !itemInput || !quantity || !unitPrice || isNaN(totalAmount)) {
    //         alert('Please fill in all fields with valid values.');
    //         return;
    //     }


    //     // Update hidden items container
    //     const itemsContainer = document.getElementById('items-container');
    //     // const itemIndex = itemsContainer.childElementCount;
    //     const newIndex = Array.from(itemsContainer.children).filter(child => child.tagName === 'INPUT').length / 6; // Adjust for the number of inputs per item

    //     // const newIndex = tableBody.children.length; // Get the current number of rows


    //     const hiddenFields = `
    //         <input type="hidden" name="items[${newIndex}][purchase_request_id]" value="${purchaseRequestId}">
    //         <input type="hidden" name="items[${newIndex}][category_id]" value="${categoryId}">
    //         <input type="hidden" name="items[${newIndex}][item_id]" value="${itemId}">
    //         <input type="hidden" name="items[${newIndex}][quantity]" value="${quantity}">
    //         <input type="hidden" name="items[${newIndex}][unit_price]" value="${unitPrice}">
    //         <input type="hidden" name="items[${newIndex}][total_amount]" value="${totalAmount}">
    //     `;
    //     itemsContainer.innerHTML += hiddenFields;


    //     // Get the processed items table body
    //     const tableBody = document.querySelector('.processed-items-container-table tbody');

    //     // Create a new table row
    //     const newRow = document.createElement('tr');

    //     // Populate the row with the new item details
    //     newRow.innerHTML = `
    //         <td>${categoryInput}</td>
    //         <td>${itemInput}</td>
    //         <td>${unitPrice.toFixed(2)}</td>
    //         <td>${quantity}</td>
    //         <td>${totalAmount.toFixed(2)}</td>
    //         <td>
    //             <a class="action-buttons" onclick="deleteRow(this)"><i class="fas fa-trash"></i> Delete</a>
    //         </td>
    //     `;

    //     // Append the new row to the table
    //     tableBody.appendChild(newRow);

    //     // Update the grand total
    //     updateGrandTotal();

    //     // Clear inputs
    //     document.getElementById('category-input').value = '';
    //     document.getElementById('category-id').value = '';
    //     document.getElementById('item-input').value = '';
    //     document.getElementById('item-id').value = '';
    //     document.getElementById('quantity').value = '';
    //     document.getElementById('unit-price').value = '';
    //     document.getElementById('total-amount').value = '';
    // }






    function addNewItemRow(event) {
    event.preventDefault(); // Prevent form submission

    // Get input values
    const categoryInput = document.getElementById('category-input').value;
    const categoryId = document.getElementById('category-id').value;
    const itemInput = document.getElementById('item-input').value;
    const itemId = document.getElementById('item-id').value;
    const quantity = parseInt(document.getElementById('quantity').value, 10);
    const unitPrice = parseFloat(document.getElementById('unit-price').value, 10);
    const totalAmount = quantity * unitPrice;

    // Get the purchase_request_id from the main form
    const purchaseRequestId = document.getElementById('purchase-request-id').value;

    // Validate inputs
    if (!categoryInput || !itemInput || !quantity || !unitPrice || isNaN(totalAmount)) {
        alert('Please fill in all fields with valid values.');
        return;
    }

    // Get the items container and calculate the next index
    const itemsContainer = document.getElementById('items-container');
    const existingItemsCount = Array.from(itemsContainer.children).filter(
        child => child.tagName === 'INPUT'
    ).length / 6; // Adjust for the number of inputs per item

    const newIndex = existingItemsCount;

    

    // Add hidden input fields for the new item
    const hiddenFields = `
        <input type="hidden" name="items[${newIndex}][purchase_request_id]" value="${purchaseRequestId}">
        <input type="hidden" name="items[${newIndex}][category_id]" value="${categoryId}">
        <input type="hidden" name="items[${newIndex}][item_id]" value="${itemId}">
        <input type="hidden" name="items[${newIndex}][quantity]" value="${quantity}">
        <input type="hidden" name="items[${newIndex}][unit_price]" value="${unitPrice}">
        <input type="hidden" name="items[${newIndex}][total_amount]" value="${totalAmount}">
    `;
    itemsContainer.innerHTML += hiddenFields;

    // Update the processed items table
    const tableBody = document.querySelector('.processed-items-container-table tbody');

    const newRow = document.createElement('tr');
    newRow.innerHTML = `
        <td>${categoryInput}</td>
        <td>${itemInput}</td>
        <td>${unitPrice.toFixed(2)}</td>
        <td>${quantity}</td>
        <td>${totalAmount.toFixed(2)}</td>
        <td>
            <a class="action-buttons" onclick="deleteRow(this)"><i class="fas fa-trash"></i> Delete</a>
        </td>
    `;
    tableBody.appendChild(newRow);

    updateGrandTotal();

    // Clear inputs
    document.getElementById('category-input').value = '';
    document.getElementById('category-id').value = '';
    document.getElementById('item-input').value = '';
    document.getElementById('item-id').value = '';
    document.getElementById('quantity').value = '';
    document.getElementById('unit-price').value = '';
    document.getElementById('total-amount').value = '';
}









    function updateGrandTotal() {
        const rows = document.querySelectorAll('.processed-items-container-table tbody tr');
        let grandTotal = 0;

        // Sum up all the total amounts
        rows.forEach(row => {
            const totalAmount = parseFloat(row.children[4].innerText);
            grandTotal += totalAmount;
        });

        // Update the grand total input
        document.getElementById('po-grand-total').value = grandTotal.toFixed(2);
    }



    
    function deleteRow(button) {
    // Get the row to be deleted
    const row = button.closest('tr');
    const tableBody = row.parentNode; // Parent of the row (tbody)
    const index = Array.from(tableBody.children).indexOf(row); // Get the index of the row

    // Remove the row from the table
    row.remove();

    // Remove corresponding hidden inputs if they exist
    const itemsContainer = document.getElementById('items-container');
    if (itemsContainer) {
        Array.from(itemsContainer.querySelectorAll(`[name^="items[${index}]"]`)).forEach(input => input.remove());

        // Adjust indices of remaining inputs (if necessary)
        Array.from(itemsContainer.querySelectorAll('[name^="items["]')).forEach((input, idx) => {
            const newName = input.name.replace(/items\[\d+]/, `items[${idx}]`);
            input.setAttribute('name', newName);
        });
    }

    // // Re-index remaining rows (optional, if needed for logical consistency)
    // Array.from(tableBody.children).forEach((row, idx) => {
    //     row.dataset.index = idx; // Update data-index attribute
    // });
}


    </script>

</body>
</html>