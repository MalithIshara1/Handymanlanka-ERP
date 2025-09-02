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
            <h2>Add Project Details</h2>
            <a href="{{ url(Auth::user()->usertype . '/projectDetails') }}" class="back-button"><i class="fas fa-arrow-left"></i> Back to Project Details</a>
        </div>
        <div class="form-container">
            <form action="{{ url(Auth::user()->usertype . '/addProjectDetailsDB') }}" method="post">

              @csrf

              <div class="form-group">
                <label for="project-id">Project ID</label>

                @error('project_id')
                  <p class="error">{{ $message }}</p>
                @enderror

                <input type="text" id="project-id"  name="project_id" value="{{ old('project_id') }}" placeholder="Enter Project ID">

              </div>
              <div class="form-group">
                <label for="project-name ">Project Name</label>

                @error('project_name')
                  <p class="error">{{ $message }}</p>
                @enderror

                <input type="text" id="project-name" name="project_name" value="{{ old('project_name') }}" placeholder="Enter Project name" >

              </div>

              <div class="form-group">
                <label for="project_category_id">Category Name</label>

                @error('project_category_id')
                  <p class="error">{{ $message }}</p>
                @enderror
 
                <!-- Datalist for Category Name -->
                <input type="text" list="category_list" id="category-input" placeholder="Select Project Category" oninput="updateCategoryId()" autocomplete="off">

                <datalist id="category_list">
                    @foreach($projectCategory as $projectCategory)
                        <option value="{{ $projectCategory->projectCategoryName  }}" data-id="{{ $projectCategory->projectCategoryId }}"></option>
                    @endforeach
                </datalist>
                <!-- Hidden input to store the selected Category ID -->
                <input type="hidden" id="category-id" name="project_category_id">

              </div>

              <div class="form-group">
                <label for="client-name">Client Name</label>

                @error('client_name')
                  <p class="error">{{ $message }}</p>
                @enderror

                <input type="text" id="client-name" name="client_name" value="{{ old('client_name') }}" placeholder="Enter Client name" >

              </div>
              <div class="form-group">
                <label for="contact-number">Contact Number</label>

                @error('contact_number')
                  <p class="error">{{ $message }}</p>
                @enderror

                <input type="number" id="contact-number" name="contact_number" value="{{ old('contact_number') }}" placeholder="Enter Contact Number">

              </div>

              <div class="form-group">
                <label for="description">Description</label>
                @error('description')
                    <p class="error">{{ $message }}</p>
                @enderror
                <textarea id="description" name="description" rows="3" placeholder="Enter Description..."></textarea>
              </div>

              <div class="form-group">
                <label for="client-address">Address</label>

                @error('client_address_street')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="client-address-street" name="client_address_street" value="{{ old('client_address_street') }}" placeholder="Enter Street">

                @error('client_address_city')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="client-address-city" name="client_address_city" value="{{ old('client_address_city') }}" placeholder="Enter City">

                @error('client_address_postal_code')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="client-address-postal-code" name="client_address_postal_code" value="{{ old('client_address_postal_code') }}" placeholder="Enter Postal Code">

              </div>

              <button type="submit" class="submit-button">Add Project Details</button>
              
            </form>
        </div>
    </x-admin_layout>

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
    </script>

</body>
</html>