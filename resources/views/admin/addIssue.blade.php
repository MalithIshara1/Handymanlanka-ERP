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
            <h2>Create New Material Issue</h2>
            <a href=" {{ url(Auth::user()->usertype . '/issue') }} " class="back-button">
              <i class="fas fa-arrow-left"></i> Back to Material Issue
            </a>
        </div>
  
        <div class="form-container">
  
            <form action="{{ url(Auth::user()->usertype . '/addIssueDB') }}" method="POST" class="flex-form">
              @csrf
  
              <div class="form-group form-33-group">
                <label for="issue-id">Issue ID</label>

                @error('issue_id')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="issue-id" name="issue_id">
              </div>

              <div class="form-group form-33-group">
                <label for="project-id">Project ID</label>

                @error('project_id')
                    <p class="error">{{ $message }}</p>
                @enderror

                <input type="text" list="project_id_list" id="project-id" name="project_id" placeholder="Select Project" oninput="updateProjectFields()" autocomplete="off">

                <datalist id="project_id_list">
                    @foreach ($projects as $project)
                        <option value="{{ $project->projectId }}" data-id="{{ $project->projectId }}"></option>
                    @endforeach
                </datalist>
              </div>
        
              <div class="form-group form-33-group">
                <label for="project-name">Project Name</label>

                @error('project_name')
                    <p class="error">{{ $message }}</p>
                @enderror

                <input type="text" list="project_name_list" id="project-name" placeholder="Select Project" oninput="updateProjectFields()" autocomplete="off" readonly>

                <datalist id="project_name_list">
                    @foreach ($projects as $project)
                        <option value="{{ $project->projectName }}" data-id="{{ $project->projectId }}"></option>
                    @endforeach
                </datalist>
                <!-- Hidden input to store the selected project ID -->
                <input type="hidden" id="hidden-project-id" name="project_name">
              </div>

              <div class="form-group form-50-group">
                <label for="issued-to">Issued To</label>

                @error('issued_to')
                  <p class="error">{{ $message }}</p>
                @enderror

                <input type="text" list="employee_list" id="issued-to" placeholder="Select Employee" autocomplete="off" oninput="updateEmployeeFields()">

                <datalist id="employee_list">
                    @foreach ($employees as $employee)
                        <option value="{{ $employee->employeeName }}" data-id="{{ $employee->employeeId }}"></option>
                    @endforeach
                </datalist>
                <!-- Hidden input to store the selected employee ID -->
                <input type="hidden" id="hidden-employee-id" name="issued_to">

              </div>

              <div class="form-group form-50-group">
                <label for="issued-by">Issued By</label>

                @error('issued_by')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="issued-by" name="issued_by" value="{{ Auth::user()->name }}" readonly>
              </div>

              <div class="form-group form-50-group">
                <label for="issue-date">Issue Date</label>

                @error('issue_date')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="date" id="issue-date" name="issue_date">
              </div>

              <div class="form-group form-50-group">
                <label for="status">Status</label>

                @error('status')
                  <p class="error">{{ $message }}</p>
                @enderror
                <select id="status" name="status">
                  <option value="Open">Open</option>
                  <option value="Closed">Closed</option>
                </select>
              </div>
  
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

                        <input type="text" id="quantity" name="quantity[]" oninput="this.value = Math.min(this.value, this.max)">
                      </div>
                    </td>
                    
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
                      <th>Issue ID</th>
                      <th>Items Category</th>
                      <th>Items</th>
                      <th>Quantity</th>
                    </tr>
                  </thead>
                  <tbody>
                    
                  </tbody>
                </table>
              </div>
              
              <button type="submit" class="submit-button">Create Issue</button>
              
            </form>
        </div>
    </x-admin_layout>


    <script>
      // Get today's date
      const today = new Date();
      const formattedDate = today.toISOString().split('T')[0]; // Format as yyyy-MM-dd
    
      // Set the value of the input field
      document.getElementById('issue-date').value = formattedDate;
    </script>


    <script>

        function updateProjectFields() {
          const projectIdInput = document.getElementById('project-id');
          const projectNameInput = document.getElementById('project-name');
          const projectIdDatalist = document.getElementById('project_id_list');
          const projectNameDatalist = document.getElementById('project_name_list');
          const hiddenProjectIdInput = document.getElementById('hidden-project-id');

          // Auto-fill Project Name when Project ID is selected
          const selectedProjectById = Array.from(projectIdDatalist.options).find(
              option => option.value === projectIdInput.value
          );

          if (selectedProjectById) {
              const correspondingProjectName = Array.from(projectNameDatalist.options).find(
                  option => option.getAttribute('data-id') === selectedProjectById.value
              );
              if (correspondingProjectName) {
                  projectNameInput.value = correspondingProjectName.value;
                  hiddenProjectIdInput.value = correspondingProjectName.value; // Save project name
              }
          } else {
              projectNameInput.value = ''; // Clear the field if no match is found
              hiddenProjectIdInput.value = '';
          }

          // Auto-fill Project ID when Project Name is selected
          const selectedProjectByName = Array.from(projectNameDatalist.options).find(
              option => option.value === projectNameInput.value
          );

          if (selectedProjectByName) {
              projectIdInput.value = selectedProjectByName.getAttribute('data-id');
              hiddenProjectIdInput.value = selectedProjectByName.value; // Save project name
          } else {
              projectIdInput.value = ''; // Clear the field if no match is found
              hiddenProjectIdInput.value = '';
          }
        }


        // Attach the function to both input events
        document.getElementById('project-id').addEventListener('input', updateProjectFields);
        document.getElementById('project-name').addEventListener('input', updateProjectFields);


        function updateEmployeeFields() {
          const issuedToInput = document.getElementById('issued-to');
          const hiddenEmployeeIdInput = document.getElementById('hidden-employee-id');
          const datalist = document.getElementById('employee_list');
          const options = Array.from(datalist.options);

          // Find the selected option in the datalist
          const selectedOption = options.find(option => option.value === issuedToInput.value);

          if (selectedOption) {
              // Update the hidden field with the corresponding employee ID
              hiddenEmployeeIdInput.value = selectedOption.getAttribute('data-id');
          } else {
              // Clear the hidden field if no match is found
              hiddenEmployeeIdInput.value = '';
          }
        }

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

      // function filterItemsByCategory(categoryId) {
      //   const itemList = document.getElementById('item_list');
      //   itemList.innerHTML = ''; // Clear existing datalist options

      //   if (itemsByCategory[categoryId]) {
      //     // Populate datalist with items from the selected category
      //     itemsByCategory[categoryId].forEach(item => {
      //       const option = document.createElement('option');
      //       option.value = item.itemName;
      //       option.setAttribute('data-id', item.itemId);
      //       itemList.appendChild(option);
      //     });
      //   }
      // }


      function filterItemsByCategory(categoryId) {
        const itemList = document.getElementById('item_list');
        itemList.innerHTML = ''; // Clear existing datalist options

        if (itemsByCategory[categoryId]) {
            // Populate datalist with items from the selected category
            itemsByCategory[categoryId].forEach(item => {
                const option = document.createElement('option');
                option.value = item.itemName;
                option.setAttribute('data-id', item.itemId);
                option.setAttribute('data-max', item.total_quantity); // Add max quantity as a data attribute
                itemList.appendChild(option);
            });
        }
      }




      // function updateItemId() {
      //   const itemInput = document.getElementById('item-input');
      //   const hiddenItemId = document.getElementById('item-id');
      //   const datalist = document.getElementById('item_list');

      //   // Match input value with the datalist option to get the item ID
      //   const option = Array.from(datalist.options).find(opt => opt.value === itemInput.value);
      //   if (option) {
      //     hiddenItemId.value = option.getAttribute('data-id');
      //   } else {
      //     hiddenItemId.value = ''; // Clear item ID if no match
      //   }
      // }



      function updateItemId() {
        const itemInput = document.getElementById('item-input');
        const hiddenItemId = document.getElementById('item-id');
        const quantityInput = document.getElementById('quantity');
        const datalist = document.getElementById('item_list');

        // Match input value with the datalist option to get the item ID and max quantity
        const option = Array.from(datalist.options).find(opt => opt.value === itemInput.value);
        if (option) {
          hiddenItemId.value = option.getAttribute('data-id');
          const maxQuantity = option.getAttribute('data-max');
            if (maxQuantity) {
              quantityInput.max = maxQuantity; // Set the max attribute
              quantityInput.placeholder = `Max: ${maxQuantity}`; // Optional placeholder
            }
        } else {
          hiddenItemId.value = ''; // Clear item ID if no match
          quantityInput.removeAttribute('max'); // Remove max if no valid item
          quantityInput.placeholder = ''; // Clear placeholder
        }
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
        const issueId = document.getElementById('issue-id').value;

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
                    <input type="hidden" name="items[${itemCounter}][sequence_number]" value="${itemCounter}">
                </td>
                <td>
                    <input type="hidden" name="items[${itemCounter}][issue_id]" value="${issueId}">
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


    </script>


</body>
</html>