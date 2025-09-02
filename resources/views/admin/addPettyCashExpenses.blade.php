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
            <h2>Add New Petty Cash Expense</h2>
            <a href="{{ url(Auth::user()->usertype . '/pettyCashExpenses') }}" class="back-button"><i class="fas fa-arrow-left"></i> Back to Petty Cash Expenses</a>
        </div>
        <div class="form-container">


            <form action="{{ url(Auth::user()->usertype . '/addPettyCashExpensesDB') }}" method="post" class="flex-form">
              @csrf

              <div class="form-group form-50-group">
                <label for="petty-cash-id">Petty Cash ID</label>

                @error('petty_cash_id')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="petty-cash-id" name="petty_cash_id" placeholder="Enter Petty Cash ID">
              </div>

              <div class="form-group form-50-group">
                <label for="project-id">Project Name</label>

                @error('project_name')
                  <p class="error">{{ $message }}</p>
                @enderror

                <input type="text" list="project_name_list" id="project-name" placeholder="Select Project" oninput="updateProjectId()" autocomplete="off">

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

              <div class="form-group form-50-group">
                <label for="employee-id">Employee Name</label>

                @error('employee_id')
                  <p class="error">{{ $message }}</p>
                @enderror

                <!-- Datalist for Category Name -->
                <input type="text" list="employee_list" id="employee-id-input" placeholder="Select Employee" oninput="updateEmployeeId()" autocomplete="off">

                <datalist id="employee_list">
                    @foreach($employees as $employee)
                        <option value="{{ $employee->employeeName }}" data-id="{{ $employee->employeeId }}"></option>
                    @endforeach
                </datalist>
                <!-- Hidden input to store the selected Category ID -->
                <input type="hidden" id="employee-id" name="employee_id">

              </div>

              <div class="form-group form-50-group">
                <label for="amount">Amount</label>

                @error('amount')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="number" id="amount" name="amount">
              </div>

              <div class="form-group">
                <label for="description">Description</label>

                @error('description')
                  <p class="error">{{ $message }}</p>
                @enderror
                <textarea id="description" name="description" rows="3" placeholder="Enter Description..." ></textarea>
              </div>

              <button type="submit" class="submit-button">Add New Petty Cash Expense</button>

            </form>
        </div>
    </x-admin_layout>

    <script>
      function updateProjectId() {
          const projectNameInput = document.getElementById('project-name');
          const datalist = document.getElementById('project_name_list');
          const hiddenProjectIdInput = document.getElementById('project-id');

          const selectedOption = Array.from(datalist.options).find(option => option.value === projectNameInput.value);

          if (selectedOption) {
              hiddenProjectIdInput.value = selectedOption.getAttribute('data-id');
          } else {
              hiddenProjectIdInput.value = ''; // Clear the value if no match is found
          }
      }

      function updateEmployeeId() {
          const employeeNameInput = document.getElementById('employee-id-input');
          const datalist = document.getElementById('employee_list');
          const hiddenEmployeeIdInput = document.getElementById('employee-id');

          const selectedOption = Array.from(datalist.options).find(option => option.value === employeeNameInput.value);

          if (selectedOption) {
              hiddenEmployeeIdInput.value = selectedOption.getAttribute('data-id');
          } else {
              hiddenEmployeeIdInput.value = ''; // Clear the value if no match is found
          }
      }
    </script>

</body>
</html>