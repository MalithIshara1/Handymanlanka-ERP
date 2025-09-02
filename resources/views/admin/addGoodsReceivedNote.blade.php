<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

</head>
<body>
    <x-admin_layout>
        <div class="content-header">
            <h2>Create Goods Received Note</h2>
            <a href=" {{url(Auth::user()->usertype . '/goodsReceivedNote')}} " class="back-button">
              <i class="fas fa-arrow-left"></i> Back to GRN
            </a>
        </div>
  
        <div class="form-container">
  
            <form action="{{ url(Auth::user()->usertype . '/addGoodsReceivedNoteDB') }}" method="POST" class="flex-form">
              @csrf

              {{-- <input type="hidden" name="batch_number" id="batch-number" value="{{ $nextBatchNumber }}"> --}}
  
              <div class="form-group form-50-group">
                <label for="grn-id">GRN ID</label>

                @error('grn_id')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="grn-id" name="grn_id">
              </div>

              <div class="form-group form-50-group">
                <label for="grn-date">GRN Date</label>

                @error('grn_date')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="date" id="grn-date" name="grn_date">
              </div>

              <div class="form-group form-50-group">
                <label for="purchase-order-id">Purchase Order ID</label>

                @error('purchase_order_id')
                  <p class="error">{{ $message }}</p>
                @enderror

                <!-- Datalist for Supplier Name -->
                <input type="text" list="purchase_order_list" id="po-input" name="purchase_order_id" placeholder="Select Purchase Order" oninput="fetchPurchaseOrderDetails()" autocomplete="off">

                <datalist id="purchase_order_list">
                    @foreach($purchaseOrders as $purchaseOrder)
                        <option value="{{ $purchaseOrder->purchaseOrderId }}"></option>
                    @endforeach
                </datalist>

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
  
              <table class="items-selector-table">
                <thead>

                  <tr>
                    <th>Items Category</th>
                    <th>Items</th>
                    <th>Received Quantity</th>
                    <th>Unit Price</th>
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
                      <div class="form-group">
                        <label for="item-input"></label>
                        
                        <!-- Datalist for Item Name -->
                        <input type="text" list="item_list" id="item-input" placeholder="Select Item" oninput="updateItemId()" autocomplete="off">
                        <datalist id="item_list"></datalist>
                        <!-- Hidden input to store the selected Item ID -->
                        <input type="hidden" id="item-id" name="item_name_id[]">
                      </div>
                    </td>

                    <td>
                      <div class="form-group">
                        <label for="received-qty"></label>

                        @error('received_qty')
                          <p class="error">{{ $message }}</p>
                        @enderror

                        <input type="number" id="received-qty" name="received_qty[]">
                      </div>
                    </td>

                    <td>
                      <div class="form-group">
                        <label for="unit-price"></label>

                        @error('unit_price')
                          <p class="error">{{ $message }}</p>
                        @enderror

                        <input type="number" id="unit-price" name="unit_price[]">
                      </div>
                    </td>

                    {{-- <td>
                      <div class="form-group">
                        <input type="text" id="total-amount" name="total_amount">
                      </div>
                    </td> --}}

                    <td>
                      <button type="submit" onclick="addNewItemRow(event)">Add Item</button>
                    </td>

                  </tr>
  
                </tbody>

              </table>
  
              <div class="processed-items-container">
                <label>Received Items:</label>
                <table class="processed-items-container-table">
                  <thead>
                    <tr>
                      <th>Items Category</th>
                      <th>Items</th>
                      <th>Unit Price</th>
                      <th>Received Quantity</th>
                      <th>Total Amount</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    {{-- <tr>
                      <td colspan="4"></td>
                      <td><span>Sub Total:</span></td>
                      <td></td>
                    </tr> --}}
                  </tbody>
                </table>
              </div>


              <!-- Hidden fields to submit items as an array -->
              <div id="items-container">
                <table class="items-container-table">
                  <thead>
                    <tr>
                      <th>Sequence No</th>
                      <th>Batch No</th>
                      <th>GRN ID</th>
                      <th>Items Category</th>
                      <th>Items</th>
                      <th>Unit price</th>
                      <th>Received Quantity</th>
                      <th>Total Amount</th>
                    </tr>
                  </thead>
                  <tbody>
                    
                  </tbody>
                </table>
              </div>


  
              <div class="form-group form-33-group">
                <label for="grn-discount">Discount (%)</label>

                @error('grn_discount')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="number" id="grn-discount" name="grn_discount" value="0">
              </div>

              <div class="form-group form-33-group">
                <label for="grn-vat">VAT (%)</label>

                @error('grn_vat')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="number" id="grn-vat" name="grn_vat" value="0">
              </div>

              <div class="form-group form-33-group">
                <label for="grn-grand-total">Grand Total</label>

                @error('grn_grand_total')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="number" id="grn-grand-total" name="grn_grand_total" readonly>
              </div>
              
              <button type="submit" class="submit-button">Create GRN</button>
              <!-- <button type="reset">Reset</button> -->
              
            </form>
        </div>
    </x-admin_layout>


    <script>
      // Get today's date
      const today = new Date();
      const formattedDate = today.toISOString().split('T')[0]; // Format as yyyy-MM-dd
    
      // Set the value of the input field
      document.getElementById('grn-date').value = formattedDate;
    </script>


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



        function fetchPurchaseOrderDetails() {
          const purchaseOrderId = document.getElementById('po-input').value;

          fetch('{{ route('fetch.purchase.order') }}', {
              method: 'POST',
              headers: {
                  'Content-Type': 'application/json',
                  'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
              },
              body: JSON.stringify({ purchase_order_id: purchaseOrderId })
          })
              .then(response => response.json())
              .then(data => {
                  if (data.success) {
                    populateSupplierField(data.supplier); // Populate supplier
                    // populatePurchaseRequestDetails(data.details);
                    populateItemsTable(data.items); // Populate items
                  } else {
                      alert(data.message);
                  }
              });
        }



        let grandTotal = 0; // Initialize the grand total at the start
        let newBatchNo = {{$newBatchNumber}};

        function populateItemsTable(items) {
            const grnId = document.getElementById('grn-id').value;
            const tableBody = document.querySelector('.processed-items-container-table tbody');
            const hiddenItemsContainer = document.querySelector('.items-container-table tbody'); // The hidden row container
            tableBody.innerHTML = ''; // Clear the visible table
            hiddenItemsContainer.innerHTML = ''; // Clear the hidden rows
            grandTotal = 0; // Reset the grand total

            items.forEach(item => {
                const rowId = `row-${itemCounter}`;

                // Create and append visible row
                const row = document.createElement('tr');
                row.setAttribute('id', rowId);
                row.innerHTML = `
                    <td>${item.categoryName}</td>
                    <td>${item.itemName}</td>
                    <td>${item.unitPrice.toFixed(2)}</td>
                    <td>${item.quantity}</td>
                    <td>${item.totalAmount.toFixed(2)}</td>
                    <td>
                        <a class="action-buttons" onclick="deleteRoww('${rowId}', ${item.totalAmount})">
                            <i class="fas fa-trash"></i> Delete
                        </a>
                    </td>
                `;
                tableBody.appendChild(row);

                // Add to grand total
                grandTotal += parseFloat(item.totalAmount);

                // Create and append the hidden row
                const hiddenFields = `
                    <tr id="hidden-row-${itemCounter}">
                        <td><input type="hidden" name="items[${itemCounter}][sequence_number]" value="${itemCounter}"></td>
                        <td><input type="hidden" name="items[${itemCounter}][grn_id]" value="${grnId}"></td>
                        <td><input type="hidden" name="items[${itemCounter}][batch_number]" value="${newBatchNo}"></td>
                        <td><input type="hidden" name="items[${itemCounter}][category_id]" value="${item.itemCategoryId}"></td>
                        <td><input type="hidden" name="items[${itemCounter}][item_id]" value="${item.itemId}"></td>
                        <td><input type="hidden" name="items[${itemCounter}][quantity]" value="${item.quantity}"></td>
                        <td><input type="hidden" name="items[${itemCounter}][unit_price]" value="${item.unitPrice}"></td>
                        <td><input type="hidden" name="items[${itemCounter}][total_amount]" value="${item.totalAmount}"></td>
                    </tr>
                `;
                hiddenItemsContainer.insertAdjacentHTML('beforeend', hiddenFields);

                itemCounter++; // Increment the counter for the next row
                newBatchNo++;

            });

            updateGrandTotalDisplay();
            updateSequenceNumbers();
        }


        // Function to update the grand total display
        function updateGrandTotalDisplay() {
            const grandTotalElement = document.getElementById('grn-grand-total'); // Assuming this is the element where grand total is displayed
            grandTotalElement.value = grandTotal.toFixed(2); // Format to 2 decimal places
        }



        function updateSequenceNumbers() {
            const hiddenRows = document.querySelectorAll('.items-container-table tbody tr');

            hiddenRows.forEach((row, index) => {
                const sequenceNumber = index + 1; // Start sequence numbers from 1

                const hiddenSequenceInput = row.querySelector(
                    `input[name^="items"][name$="[sequence_number]"]`
                );

                if (hiddenSequenceInput) {
                    hiddenSequenceInput.value = sequenceNumber; // Update hidden sequence number
                }
            });
        }


        function deleteRoww(rowId, rowTotalAmount) {
            const row = document.getElementById(rowId);
            const hiddenRow = document.getElementById('hidden-' + rowId);

            if (row && hiddenRow) {
                row.remove();
                hiddenRow.remove(); // Remove both the visible and hidden rows

                // Update the grand total after removing this row
                grandTotal -= parseFloat(rowTotalAmount);

                updateGrandTotalDisplay(); // Update the displayed grand total

                updateSequenceNumbers();
            }
        }


        function populateSupplierField(supplier) {
            if (!supplier) {
                alert("Supplier details not found!");
                return;
            }

            const supplierInput = document.getElementById('supplier-input');
            supplierInput.value = supplier.supplierName;

            const supplierIdInput = document.getElementById('supplier-id');
            supplierIdInput.value = supplier.supplierId;
        }





      let itemCounter = 1; // Declare itemCounter globally

      function addNewItemRow(event) {
        event.preventDefault(); // Prevent form submission 

        // Get input values
        const categoryInput = document.getElementById('category-input').value;
        const categoryId = document.getElementById('category-id').value;
        const itemInput = document.getElementById('item-input').value;
        const itemId = document.getElementById('item-id').value;
        const quantity = parseFloat(document.getElementById('received-qty').value, 10);
        const unitPrice = parseFloat(document.getElementById('unit-price').value, 10);
        const totalAmount = quantity * unitPrice;

        // Get the grn_id from the main form
        const grnId = document.getElementById('grn-id').value;

        // Validate inputs
        if (!categoryInput || !itemInput || !quantity || !unitPrice || isNaN(totalAmount)) {
            alert('Please fill in all fields with valid values.');
            return;
        }

        // Check if the item is already in the container
        const tableBody = document.querySelector('.processed-items-container-table tbody');
        const rows = tableBody.querySelectorAll('tr');
        for (const row of rows) {
            const existingItemId = row.querySelector('td:nth-child(2)').innerText; // Assuming the item name/id is in the second column
            const existingUnitPrice = parseFloat(row.querySelector('td:nth-child(3)').innerText);
            if (existingItemId === itemInput && existingUnitPrice === unitPrice) {
                alert('This item is already added to the list.');
                // Clear inputs
                document.getElementById('category-input').value = '';
                document.getElementById('category-id').value = '';
                document.getElementById('item-input').value = '';
                document.getElementById('item-id').value = '';
                document.getElementById('received-qty').value = '';
                document.getElementById('unit-price').value = '';
                document.getElementById('total-amount').value = '';
                return; // Stop further execution
            }
        }


        // Update hidden items container
        // const itemsContainer = document.getElementById('items-container');
        // const tableBody = document.querySelector('.processed-items-container-table tbody');
        const itemsContainer = document.querySelector('.items-container-table tbody'); // Container for hidden rows

        // Create a unique ID for linking the visible and hidden rows
        const hiddenRowId = `row-${itemCounter}`;

        // Create and append the hidden row
        const hiddenFields = `
            <tr id="${hiddenRowId}">

                <td>
                    <input type="hidden" name="items[${itemCounter}][sequence_number]" value="${itemCounter}">
                </td>
                <td>
                    <input type="hidden" name="items[${itemCounter}][grn_id]" value="${grnId}">
                </td>
                <td>
                    <input type="hidden" name="items[${itemCounter}][batch_number]" value="${newBatchNo}">
                </td>
                <td>
                    <input type="hidden" name="items[${itemCounter}][category_id]" value="${categoryId}">
                </td>
                <td>
                    <input type="hidden" name="items[${itemCounter}][item_id]" value="${itemId}">
                </td>
                <td>
                    <input type="hidden" name="items[${itemCounter}][quantity]" value="${quantity}">
                </td>
                <td>
                    <input type="hidden" name="items[${itemCounter}][unit_price]" value="${unitPrice}">
                </td>
                <td>
                    <input type="hidden" name="items[${itemCounter}][total_amount]" value="${totalAmount}">
                </td>
                
            </tr>
        `;
        itemsContainer.innerHTML += hiddenFields;

        // Create a new visible table row
        const newRow = document.createElement('tr');
        newRow.setAttribute('data-hidden-row-id', hiddenRowId); // Link visible row to hidden row

        // Populate the row with the new item details
        newRow.innerHTML = `
            <td>${categoryInput}</td>
            <td>${itemInput}</td>
            <td>${unitPrice.toFixed(2)}</td>
            <td>${quantity}</td>
            <td>${totalAmount.toFixed(2)}</td>
            <td>
                <a class="action-buttons" onclick="deleteRow(this, ${totalAmount})">
                    <i class="fas fa-trash"></i> Delete
                </a>
            </td>
        `;

        // Append the new visible row to the table
        tableBody.appendChild(newRow);

        // Increment the item counter for the next row
        itemCounter++;
        newBatchNo++;

        // Update the grand total
        updateGrandTotal(totalAmount);

        updateSequenceNumbers();

        // Clear inputs
        document.getElementById('category-input').value = '';
        document.getElementById('category-id').value = '';
        document.getElementById('item-input').value = '';
        document.getElementById('item-id').value = '';
        document.getElementById('received-qty').value = '';
        document.getElementById('unit-price').value = '';
        document.getElementById('total-amount').value = '';
      }


    function updateGrandTotal() {
      const rows = document.querySelectorAll('.processed-items-container-table tbody tr');
      const discount = parseFloat(document.getElementById('grn-discount').value, 10);
      const vat = parseFloat(document.getElementById('grn-vat').value, 10);
      let grandTotal = 0;

      // Sum up all the total amounts
      if(rows){
        rows.forEach(row => {
          const totalAmount = parseFloat(row.children[4].innerText);
          grandTotal += totalAmount;
        });
      }

      // Apply discount and VAT
      grandTotal -= grandTotal * (discount / 100);
      grandTotal += grandTotal * (vat / 100);

      // Update the grand total input
      document.getElementById('grn-grand-total').value = grandTotal.toFixed(2);
    }

    // Attach the function to both input events
    document.getElementById('grn-discount').addEventListener('input', updateGrandTotal);
    document.getElementById('grn-vat').addEventListener('input', updateGrandTotal);


    function deleteRow(button, totalAmount) {
      // Get the visible row
      const visibleRow = button.parentElement.parentElement;

      // Find the corresponding hidden row using the `data-hidden-row-id`
      const hiddenRowId = visibleRow.getAttribute('data-hidden-row-id');
      const hiddenRow = document.getElementById(hiddenRowId);

      // Remove the hidden row if it exists
      if (hiddenRow) {
          hiddenRow.remove();
      }

      // Remove the visible row
      visibleRow.remove();

      // Update the grand total by deducting the removed item's total amount
      updateGrandTotal(-totalAmount);
    }


    </script>



</body>
</html>