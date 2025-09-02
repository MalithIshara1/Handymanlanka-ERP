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
            <h2>Add New Project Expenses</h2>
            <a href="{{ url(Auth::user()->usertype . '/expenses') }}" class="back-button"><i class="fas fa-arrow-left"></i> Back to Project Expenses</a>
        </div>
        <div class="form-container">

          <form action="{{ url(Auth::user()->usertype . '/addExpensesDB') }}" method="post" class="flex-form">
            @csrf
        
            <div class="form-group form-50-group">
                <label for="expenses-id">Project Expenses ID</label>
                @error('expenses_id')
                    <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="expenses-id" name="expenses_id" placeholder="Enter Expenses ID">
            </div>
        
            <div class="form-group form-50-group">
                <label for="expenses-category">Expenses Category</label>

                @error('expenses_category')
                    <p class="error">{{ $message }}</p>
                @enderror

                <input type="text" id="expenses-category" name="expenses_category_name" list="expenses_category_list" oninput="updateCategoryId()" placeholder="Select Expenses Category" autocomplete="off">

                <datalist id="expenses_category_list">
                    @foreach ($expensesCategory as $category)
                        <option value="{{ $category->categoryName }}" data-id="{{ $category->expensesCategoryId }}"></option>
                    @endforeach
                </datalist>

                <!-- Hidden input to store the selected category ID -->
                <input type="hidden" id="category-id" name="expenses_category">
                
            </div>

            <div class="form-group form-50-group">
                <label for="project-id">Project ID</label>

                @error('project_id')
                    <p class="error">{{ $message }}</p>
                @enderror

                <input type="text" list="project_id_list" id="project-id" name="project_id" placeholder="Select Project" oninput="updateProjectFields()" autocomplete="off">

                <datalist id="project_id_list">
                    @foreach ($projectName as $project)
                        <option value="{{ $project->projectId }}" data-id="{{ $project->projectId }}"></option>
                    @endforeach
                </datalist>
            </div>
        
            <div class="form-group form-50-group">
                <label for="project-name">Project Name</label>

                @error('project_name')
                    <p class="error">{{ $message }}</p>
                @enderror

                <input type="text" list="project_name_list" id="project-name" placeholder="Select Project" oninput="updateProjectFields()" autocomplete="off">

                <datalist id="project_name_list">
                    @foreach ($projectName as $project)
                        <option value="{{ $project->projectName }}" data-id="{{ $project->projectId }}"></option>
                    @endforeach
                </datalist>
                <!-- Hidden input to store the selected project ID -->
                <input type="hidden" id="project-id" name="project_name">
            </div>
        
            <div class="form-group form-50-group">
                <label for="expense-date">Date</label>
                @error('expense_date')
                    <p class="error">{{ $message }}</p>
                @enderror
                <input type="date" id="expense_date" name="expense_date">
            </div>
        
            <div class="form-group">
                <label for="description">Description</label>
                @error('description')
                    <p class="error">{{ $message }}</p>
                @enderror
                <textarea id="description" name="description" rows="3" placeholder="Enter Description..."></textarea>
            </div>
        
            <div class="form-group form-50-group">
                <label for="voucher-number">Voucher Number</label>
                @error('voucher_number')
                    <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="voucher-number" name="voucher_number">
            </div>
        
            <div class="form-group form-50-group">
                <label for="amount">Amount</label>
                @error('amount')
                    <p class="error">{{ $message }}</p>
                @enderror
                <input type="number" id="amount" name="amount">
            </div>
        
            <button type="submit" class="submit-button">Add New Project Expense</button>
          </form>
        </div>
    </x-admin_layout>

    <script>

      function updateCategoryId() {
          const categoryNameInput = document.getElementById('expenses-category');
          const datalist = document.getElementById('expenses_category_list');
          const hiddenCategoryIdInput = document.getElementById('category-id');
  
          const selectedOption = Array.from(datalist.options).find(option => option.value === categoryNameInput.value);
  
          if (selectedOption) {
              hiddenCategoryIdInput.value = selectedOption.getAttribute('data-id');
          } else {
              hiddenCategoryIdInput.value = ''; // Clear the value if no match is found
          }
      }

    //   function updateProjectId() {
    //       const projectNameInput = document.getElementById('project-name');
    //       const datalist = document.getElementById('project_name_list');
    //       const hiddenProjectIdInput = document.getElementById('project-id');

    //       const selectedOption = Array.from(datalist.options).find(option => option.value === projectNameInput.value);

    //       if (selectedOption) {
    //           hiddenProjectIdInput.value = selectedOption.getAttribute('data-id');
    //       } else {
    //           hiddenProjectIdInput.value = ''; // Clear the value if no match is found
    //       }
    //   }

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
                    hiddenProjectIdInput.value = selectedProjectById.value;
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
                hiddenProjectIdInput.value = selectedProjectByName.getAttribute('data-id');
            } else {
                projectIdInput.value = ''; // Clear the field if no match is found
                hiddenProjectIdInput.value = '';
            }
        }

        // Attach the function to both input events
        document.getElementById('project-id').addEventListener('input', updateProjectFields);
        document.getElementById('project-name').addEventListener('input', updateProjectFields);

    </script>
  

</body>
</html>