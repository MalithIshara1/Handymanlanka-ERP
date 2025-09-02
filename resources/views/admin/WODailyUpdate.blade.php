<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <title>{{env('APP_NAME')}}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body>
    <x-admin_layout>

        <div class="content-header">
            <h2>Work Order: {{ $workOrders->workOrderId }} - Daily Update </h2>
            <a href="{{ url(Auth::user()->usertype . '/workOrder') }}" class="back-button">
              <i class="fas fa-arrow-left"></i> Back to Work Orders
            </a>
        </div>

        <div class="form-container">
            <form action=" {{ url(Auth::user()->usertype . '/addWODailyUpdateDB', urlencode($workOrders->workOrderId)) }} " method="POST" class="flex-form">
              @csrf

                <input type="hidden" name="daily_progress_id" value="{{ $newWorkOrderProgressId }}">

                <div class="form-group form-50-group">
                    <label for="work-order-id">Work Order ID</label>

                    @error('work_order_id')
                    <p class="error">{{ $message }}</p>
                    @enderror
                    <input type="text" id="work-order-id" name="work_order_id" value="{{ $workOrders->workOrderId }}" readonly>
                </div>

                <div class="form-group form-50-group">
                    <label for="updated-by">Updated By:</label>

                    @error('updated_by')
                    <p class="error">{{ $message }}</p>
                    @enderror
                    <input type="text" id="updated-by" name="updated_by" value="{{ Auth::user()->name }}" readonly>
                </div>

                <div class="form-group form-50-group">
                    <label for="date">Date</label>

                    @error('date')
                    <p class="error">{{ $message }}</p>
                    @enderror
                    <input type="date" id="date" name="date">
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
    
                    @error('description')
                      <p class="error">{{ $message }}</p>
                    @enderror
                    <textarea id="description" name="description" rows="3" placeholder="Enter Description..." ></textarea>
                </div>


                <label>Add Used Items:</label>
                <table class="items-selector-table">

                    <thead>
                      <tr>
                        <th>Items Category</th>
                        <th>Items</th>
                        <th>Quantity</th>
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
                            <label for="quantity"></label>
    
                            @error('quantity')
                              <p class="error">{{ $message }}</p>
                            @enderror
    
                            <input type="text" id="quantity" name="quantity[]" min="1">
                          </div>
                        </td>
                        
                        <td>
                          <button type="submit" onclick="addNewItemRow(event)">Add Item</button>
                        </td>
    
                      </tr>
    
                    </tbody>
    
                </table>

                <div class="processed-items-container">
                    <label>Used Items:</label>
                    <table class="processed-items-container-table">
                      <thead>
                        <tr>
                          <th>Items Category</th>
                          <th>Items</th>
                          <th>Quantity</th>
                          <th>Actions</th>
                        </tr>
                      </thead>
                      <tbody>
    
    
                      </tbody>
                    </table>
                </div>
                  
                <!-- Hidden fields to submit items as an array -->
                <div id="items-container">
                    <table class="items-container-table">
                      <thead>
                        <tr>
                          <th>Sequence No</th>
                          <th>Work Order ID</th>
                          <th>Items Category</th>
                          <th>Items</th>
                          <th>Quantity</th>
                        </tr>
                      </thead>
                      <tbody>
                        
                      </tbody>
                    </table>
                </div>



                <label>Add Worked Employees:</label>
                <table class="labours-selector-table">

                    <thead>
                      <tr>
                        <th>Employee</th>
                        <th>Shift Start Time</th>
                        <th>Shift End Time</th>
                        <th>Worked Hours</th>
                        <th>Payments</th>
                        <th>Add Employee</th>
                      </tr>
                    </thead>
    
                    <tbody>
    
                      <tr>
    
                        <td>
                          <div class="form-group">
    
                            @error('employee_id')
                              <p class="error">{{ $message }}</p>
                            @enderror
    
                            <!-- Datalist for Employee Name -->
                            <input type="text" list="employee_list" id="employee-input" placeholder="Select employee" oninput="updateEmployeeId()" autocomplete="off">
    
                            <datalist id="employee_list">
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->employeeName }}" data-id="{{ $employee->employeeId }}"></option>
                                @endforeach
                            </datalist>

                            <!-- Hidden input to store the selected employee ID -->
                            <input type="hidden" id="employee-id" name="employee_id[]">
                          </div>
    
                        </td>
    
                        <td>
                            <div class="form-group">

                              @error('start_time')
                                <p class="error">{{ $message }}</p>
                              @enderror
                              <input type="time" id="start-time" name="start_time" class="start-time time-input">
                            </div>
                        </td>
    
                        <td>
                            <div class="form-group">

                              @error('end_time')
                                <p class="error">{{ $message }}</p>
                              @enderror
                              <input type="time" id="end-time" name="end_time" class="end-time time-input">
                            </div>
                        </td>
    
                        <td>
                            <div class="form-group">

                              @error('worked_hours')
                                <p class="error">{{ $message }}</p>
                              @enderror
                              <input type="text" id="worked-hours" name="worked_hours[]" class="worked-hours" placeholder="Worked Hours" readonly>
                            </div>
                        </td>
                        
                        <td>
                          <div class="form-group">
    
                            @error('payment')
                              <p class="error">{{ $message }}</p>
                            @enderror
    
                            <input type="number" id="payment" name="payment[]" placeholder="Enter Payment" >
                          </div>
                        </td>
                        
                        <td>
                          <button type="submit" onclick="addNewEmployeeRow(event)">Add Employee</button>
                        </td>
    
                      </tr>
    
                    </tbody>
    
                </table>

                <div class="processed-labours-container">
                    <label>Worked Employees:</label>
                    <table class="processed-labours-container-table">
                      <thead>
                        <tr>
                          <th>Employee</th>
                          <th>Shift Start Time</th>
                          <th>Shift End Time</th>
                          <th>Worked Hours</th>
                          <th>Payment</th>
                          <th>Actions</th>
                        </tr>
                      </thead>
                      <tbody>
    
    
                      </tbody>
                    </table>
                </div>
                  
                <!-- Hidden fields to submit labours as an array -->
                <div id="labours-container">
                    <table class="labours-container-table">
                      <thead>
                        <tr>
                          <th>Sequence No</th>
                          <th>Work Order ID</th>
                          <th>Employee</th>
                          <th>Shift Start Time</th>
                          <th>Shift End Time</th>
                          <th>Worked Hours</th>
                          <th>Payment</th>
                        </tr>
                      </thead>
                      <tbody>
                        
                      </tbody>
                    </table>
                </div>
      
                  
                


                <div class="form-group form-50-group">
                    <label for="status">Status</label>

                    @error('status')
                    <p class="error">{{ $message }}</p>
                    @enderror
                    <select id="status" name="status">
                        <option value="Completed">Completed</option>
                        <option value="In Progress">In Progress</option>
                    </select>
                </div>

                <button type="submit" class="submit-button">Place Work Order</button>

            </form>
        </div>

    </x-admin_layout>


    <script>
        // Get today's date
        const today = new Date();
        const formattedDate = today.toISOString().split('T')[0]; // Format as yyyy-MM-dd
      
        // Set the value of the input field
        document.getElementById('date').value = formattedDate;
    </script>



  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const timeRows = document.querySelectorAll('tr'); // Or loop through each labor row if applicable
    
      timeRows.forEach(row => {
        const startInput = row.querySelector('.start-time');
        const endInput = row.querySelector('.end-time');
        const workedInput = row.querySelector('.worked-hours');
    
        if (startInput && endInput && workedInput) {
          const calculateWorkedHours = () => {
            const start = startInput.value;
            const end = endInput.value;
    
            if (start && end) {
              const startTime = new Date(`1970-01-01T${start}:00`);
              const endTime = new Date(`1970-01-01T${end}:00`);
    
              let diffMs = endTime - startTime;
    
              // Handle overnight shift
              if (diffMs < 0) {
                diffMs += 24 * 60 * 60 * 1000;
              }
    
              const hours = Math.floor(diffMs / (1000 * 60 * 60));
              const minutes = Math.floor((diffMs % (1000 * 60 * 60)) / (1000 * 60));
    
              workedInput.value = `${hours}h ${minutes}m`;
            }
          };
    
          startInput.addEventListener('change', calculateWorkedHours);
          endInput.addEventListener('change', calculateWorkedHours);
        }
      });
    });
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


    function updateSequenceNumbers() {
      const hiddenRows = document.querySelectorAll('.items-container-table tbody tr');

      const hiddenEmployeeRows = document.querySelectorAll('.labours-container-table tbody tr');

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


    function updateLabourSequenceNumbers() {
      const hiddenEmployeeRows = document.querySelectorAll('.labours-container-table tbody tr');

      hiddenEmployeeRows.forEach((row, index) => {
        const sequenceNumber = index + 1; // Start sequence numbers from 1

        const hiddenSequenceInput = row.querySelector(
          `input[name^="employees"][name$="[sequence_number]"]`
        );

        if (hiddenSequenceInput) {
          hiddenSequenceInput.value = sequenceNumber; // Update hidden sequence number
        }
      });

    }

    



    let itemCounter = 1;

    function addNewItemRow(event) {
      event.preventDefault(); // Prevent form submission 

      // Get input values
      const categoryInput = document.getElementById('category-input').value;
      const categoryId = document.getElementById('category-id').value;
      const itemInput = document.getElementById('item-input').value;
      const itemId = document.getElementById('item-id').value;
      const quantity = parseFloat(document.getElementById('quantity').value, 10);

      // Get the purchase_request_id from the main form
      const workOrderId = document.getElementById('work-order-id').value;

      // Validate inputs
      if (!categoryInput || !itemInput || !quantity) {
          alert('Please fill in all fields with valid values.');
          return;
      }

      // Check if the item is already in the container
      const tableBody = document.querySelector('.processed-items-container-table tbody');
      const rows = tableBody.querySelectorAll('tr');
      for (const row of rows) {
          const existingItemId = row.querySelector('td:nth-child(2)').innerText; // Assuming the item name/id is in the second column
          if (existingItemId === itemInput) {
              alert('This item is already added to the list.');
              // Clear inputs
              document.getElementById('category-input').value = '';
              document.getElementById('category-id').value = '';
              document.getElementById('item-input').value = '';
              document.getElementById('item-id').value = '';
              document.getElementById('quantity').value = '';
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
                  <input type="hidden" name="items[${itemCounter}][daily_progress_id]" value="{{$newWorkOrderProgressId}}">  
              </td>
              <td>
                  <input type="hidden" name="items[${itemCounter}][sequence_number]" value="${itemCounter}">
              </td>
              <td>
                  <input type="hidden" name="items[${itemCounter}][work_order_id]" value="${workOrderId}">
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
          <td>${quantity}</td>
          <td>
              <a class="action-buttons" onclick="deleteRow(this)">
                  <i class="fas fa-trash"></i> Delete
              </a>
          </td>
      `;

      // Append the new visible row to the table
      tableBody.appendChild(newRow);

      // Increment the item counter for the next row
      itemCounter++;


      updateSequenceNumbers();

      // Clear inputs
      document.getElementById('category-input').value = '';
      document.getElementById('category-id').value = '';
      document.getElementById('item-input').value = '';
      document.getElementById('item-id').value = '';
      document.getElementById('quantity').value = '';
    }
  

    function deleteRow(button) {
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

      updateSequenceNumbers();

    }


    function deleteemployeeRow(button) {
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

      updateLabourSequenceNumbers();
    }


  </script>


  <script>


    function updateEmployeeId() {
      const employeeNameInput = document.getElementById('employee-input');
      const datalist = document.getElementById('employee_list');
      const hiddenEmployeeIdInput = document.getElementById('employee-id');

      const selectedOption = Array.from(datalist.options).find(option => option.value === employeeNameInput.value);

      if (selectedOption) {
          hiddenEmployeeIdInput.value = selectedOption.getAttribute('data-id');
      } else {
          hiddenEmployeeIdInput.value = ''; // Clear the value if no match is found
      }
    }





    let employeeCounter = 1; // Declare employeeCounter globally

    function addNewEmployeeRow(event) {
      event.preventDefault();

      const employeeName = document.getElementById('employee-input').value;
      const employeeId = document.getElementById('employee-id').value;
      const startTime = document.getElementById('start-time').value;
      const endTime = document.getElementById('end-time').value;
      const workedHours = document.getElementById('worked-hours').value;
      const payment = document.getElementById('payment').value;

      // Get the purchase_request_id from the main form
      const workOrderId = document.getElementById('work-order-id').value;

      // Validate inputs
      if (!employeeName || !workedHours || !payment) {
          alert('Please fill in all fields with valid values.');
          return;
      }

      // Check if the item is already in the container
      const tableBody = document.querySelector('.processed-labours-container-table tbody');
      const rows = tableBody.querySelectorAll('tr');
      for (const row of rows) {
          const existingEmployeeId = row.querySelector('td:nth-child(1)').innerText; // Assuming the item name/id is in the second column
          const existingStartTime = row.querySelector('td:nth-child(2)').innerText;
          const existingEndTime = row.querySelector('td:nth-child(3)').innerText;
          const existingEmploueePayment = row.querySelector('td:nth-child(5)').innerText;
          if (existingEmployeeId === employeeName && existingEmploueePayment === payment) {
              alert('This employee is already added to the list.');
              // Clear inputs
              document.getElementById('employee-input').value = '';
              document.getElementById('payment').value = '';
              return; // Stop further execution
          }else if(existingEmployeeId === employeeName && existingStartTime === startTime && existingEndTime === endTime){
              alert('This employee is already added to the list.');
              // Clear inputs
              document.getElementById('employee-input').value = '';
              document.getElementById('payment').value = '';
              document.getElementById('start-time').value = '';
              document.getElementById('end-time').value = '';
              document.getElementById('worked-hours').value = '';
              return; // Stop further execution
          }else if(existingEmployeeId === employeeName && existingEndTime > startTime){
              alert('This employee is already added to the list.');
              // Clear inputs
              document.getElementById('employee-input').value = '';
              document.getElementById('payment').value = '';
              document.getElementById('start-time').value = '';
              document.getElementById('end-time').value = '';
              document.getElementById('worked-hours').value = '';
              return; // Stop further execution
          }
      }


      // Update hidden items container
      // const itemsContainer = document.getElementById('items-container');
      // const tableBody = document.querySelector('.processed-items-container-table tbody');
      const laboursContainer = document.querySelector('.labours-container-table tbody'); // Container for hidden rows

      // Create a unique ID for linking the visible and hidden rows
      const hiddenRowId = `row-${employeeCounter}`;

      // Create and append the hidden row
      const hiddenFields = `
          <tr id="${hiddenRowId}">
              <td>
                  <input type="hidden" name="employees[${employeeCounter}][daily_progress_id]" value="{{$newWorkOrderProgressId}}">  
              </td>
              <td>  
                  <input type="hidden" name="employees[${employeeCounter}][sequence_number]" value="${employeeCounter}">
              </td>
              <td>
                  <input type="hidden" name="employees[${employeeCounter}][work_order_id]" value="${workOrderId}">
              </td>
              <td>
                  <input type="hidden" name="employees[${employeeCounter}][employee_id]" value="${employeeId}">
              </td>
              <td>
                  <input type="hidden" name="employees[${employeeCounter}][start_time]" value="${startTime}">
              </td>
              <td>
                  <input type="hidden" name="employees[${employeeCounter}][end_time]" value="${endTime}">
              </td>
              <td>
                  <input type="hidden" name="employees[${employeeCounter}][worked_hours]" value="${workedHours}">
              </td>
              <td>
                  <input type="hidden" name="employees[${employeeCounter}][payment]" value="${payment}">
              </td>
          </tr>
      `;
      laboursContainer.innerHTML += hiddenFields;

      // Create a new visible table row
      const newRow = document.createElement('tr');
      newRow.setAttribute('data-hidden-row-id', hiddenRowId); // Link visible row to hidden row

      // Populate the row with the new item details
      newRow.innerHTML = `
          <td>${employeeName}</td>
          <td>${startTime}</td>
          <td>${endTime}</td>
          <td>${workedHours}</td>
          <td>${payment}</td>
          <td>
              <a class="action-buttons" onclick="deleteemployeeRow(this)">
                  <i class="fas fa-trash"></i> Delete
              </a>
          </td>
      `;

      // Append the new visible row to the table
      tableBody.appendChild(newRow);

      // Increment the item counter for the next row
      employeeCounter++;


      updateLabourSequenceNumbers();

      // Clear inputs
      document.getElementById('employee-input').value = '';
      document.getElementById('start-time').value = '';
      document.getElementById('end-time').value = '';
      document.getElementById('worked-hours').value = '';
      document.getElementById('payment').value = '';
          
    }


  </script>


</body>
</html>