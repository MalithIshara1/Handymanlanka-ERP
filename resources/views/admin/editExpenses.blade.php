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
            <h2>Update Project Expenses</h2>
            <a href="{{ url(Auth::user()->usertype . '/expenses') }}" class="back-button"><i class="fas fa-arrow-left"></i> Back to Project Expenses</a>
        </div>
        <div class="form-container">
            <form action="{{ url(Auth::user()->usertype . '/updateExpensesDB',$expense->expensesId) }}" method="post" class="flex-form">
              @csrf

              <div class="form-group form-50-group">
                <label for="expenses-id">Project Expenses ID</label>

                @error('expenses_id')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="expenses-id" value="{{ $expense->expensesId }}" name="expenses_id" placeholder="Enter Expenses ID">
              </div>

              <div class="form-group form-50-group">
                <label for="expenses-category">Expenses Category</label>

                @error('expenses_category')
                  <p class="error">{{ $message }}</p>
                @enderror

                <!-- Datalist for Expenses Category -->
                <input type="text" list="expenses-category-list" id="expenses-category-input" value="{{ $expense->category_name }}" placeholder="Select Expenses Category" oninput="updateExpensesCategoryId()" autocomplete="off">

                <datalist id="expenses-category-list">
                    @foreach($categories as $category)
                        <option value="{{ $category->categoryName }}" data-id="{{ $category->expensesCategoryId }}" ></option>
                    @endforeach
                </datalist>

                <!-- Hidden input to store selected Expenses Category ID -->
                <input type="hidden" id="expenses-category-id" name="expenses_category" value="{{ $expense->expensesCategoryId }}">

              </div>

              <div class="form-group form-50-group">
                <label for="project-id">Project ID</label>
                @error('project_id')
                    <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" list="project_id_list" id="project-id" name="project_id" value="{{ $expense->projectId }}" placeholder="Select Project" oninput="updateProjectFields()" autocomplete="off">

                <datalist id="project_id_list">
                    @foreach ($projects as $project)
                        <option value="{{ $project->projectId }}" data-id="{{ $project->projectId }}"></option>
                    @endforeach
                </datalist>
              </div>

              <div class="form-group form-50-group">
                <label for="project-name">Project Name</label>
                @error('project_name_name')
                    <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" list="project_name_list" id="project-name" value="{{ $expense->project_name }}" placeholder="Select Project" oninput="updateProjectFields()" autocomplete="off">

                <datalist id="project_name_list">
                    @foreach ($projects as $project)
                        <option value="{{ $project->projectName }}" data-id="{{ $project->projectId }}"></option>
                    @endforeach
                </datalist>

                <!-- Hidden input to store the selected project ID -->
                <input type="hidden" id="hidden-project-id" name="project_name" value="{{ $expense->projectId }}">
              </div>

              <div class="form-group form-50-group">
                <label for="expense-date">Date</label>

                @error('expense_date')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="date" id="expense-date" value="{{ $expense->date->format('Y-m-d') }}" name="expense_date">
              </div>

              <div class="form-group">
                <label for="description">Description</label>

                @error('description')
                  <p class="error">{{ $message }}</p>
                @enderror
                <textarea id="description" name="description"  rows="3" placeholder="Enter Description..." >{{ $expense->description }}</textarea>
              </div>

              <div class="form-group form-50-group">
                <label for="voucher-number">Voucher Number</label>

                @error('voucher_number')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="voucher-number"value="{{ $expense->voucherNo }}" name="voucher_number">
              </div>

              <div class="form-group form-50-group">
                <label for="amount">Amount</label>

                @error('amount')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="number" id="amount" value="{{ $expense->amount }}" name="amount">
              </div>

              <button type="submit" class="submit-button">Update Project Expense</button>

            </form>
        </div>
    </x-admin_layout>

    <script>

      function updateExpensesCategoryId() {
          const categoryInput = document.getElementById('expenses-category-input');
          const datalist = document.getElementById('expenses-category-list');
          const hiddenCategoryIdInput = document.getElementById('expenses-category-id');
  
          const selectedOption = Array.from(datalist.options).find(option => option.value === categoryInput.value);
  
          if (selectedOption) {
              hiddenCategoryIdInput.value = selectedOption.getAttribute('data-id');
          } else {
              hiddenCategoryIdInput.value = ''; // Clear the value if no match is found
          }
      }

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

        document.getElementById('project-id').addEventListener('input', updateProjectFields);
        document.getElementById('project-name').addEventListener('input', updateProjectFields);

    </script>
</body>
</html>