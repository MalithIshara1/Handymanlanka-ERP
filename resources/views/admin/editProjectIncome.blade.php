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
            <h2>Update Project Income</h2>
            <a href="{{ url(Auth::user()->usertype . '/projectIncome') }}" class="back-button"><i class="fas fa-arrow-left"></i> Back to Project Income</a>
        </div>
        <div class="form-container">

            <form action="{{ url(Auth::user()->usertype . '/updateProjectIncomeDB', $project_incomes->projectIncomeId) }}" method="post" class="flex-form">

              @csrf
              <div class="form-group form-50-group">
                <label for="project-income-id">Project Income ID</label>

                @error('project_income_id')  
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="project-income-id" value="{{ $project_incomes->projectIncomeId }}" name="project_income_id" placeholder="Enter Project Income ID">
              </div>

              <div class="form-group form-50-group">
                <label for="project-id">Project Name</label>

                @error('project_id')  
                  <p class="error">{{ $message }}</p>
                @enderror

                <!-- Datalist for Project -->
                <input type="text" list="project-list" id="project-input" value="{{ $project_incomes->project_name }}" placeholder="Select Project" oninput="updateProjectId()" autocomplete="off">

                <datalist id="project-list">
                    @foreach($projects as $project)
                        <option value="{{ $project->projectName }}" data-id="{{ $project->projectId }}"></option>
                    @endforeach
                </datalist>

                <!-- Hidden input to store selected Project ID -->
                <input type="hidden" id="project-id" name="project_id" value="{{ $project_incomes->projectId }}">

              </div>
              
              <div class="form-group form-50-group">
                <label for="expense-date">Date</label>

                @error('expense_date')  
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="date" id="expense-date" value="{{ $project_incomes->date->format('Y-m-d') }}" name="expense_date">
              </div>

              <div class="form-group form-50-group">
                <label for="amount">Amount</label>

                @error('amount')  
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="number" id="amount" value="{{ $project_incomes->amount }}" name="amount">
              </div>

              <div class="form-group">
                <label for="description">Description</label>

                @error('description')  
                  <p class="error">{{ $message }}</p>
                @enderror
                <textarea id="description" name="description"   rows="3" placeholder="Enter Description..." >{{ $project_incomes->description }}</textarea>
              </div>

              <button type="submit" class="submit-button">Update Project Income</button>
              
            </form>
        </div>
    </x-admin_layout>

    <script>

      function updateProjectId() {
        const projectInput = document.getElementById('project-input');
        const datalist = document.getElementById('project-list');
        const hiddenProjectIdInput = document.getElementById('project-id');

        const selectedOption = Array.from(datalist.options).find(option => option.value === projectInput.value);

        if (selectedOption) {
            hiddenProjectIdInput.value = selectedOption.getAttribute('data-id');
        } else {
            hiddenProjectIdInput.value = ''; // Clear the value if no match is found
        }
      }

    </script>
    
</body>
</html>