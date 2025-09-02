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
            <h2>Update Project Category</h2>
            <a href="{{ url(Auth::user()->usertype . '/projectCategory') }}" class="back-button"><i class="fas fa-arrow-left"></i> Back to Project Categories</a>
        </div>
        <div class="form-container">
            <form action="{{ url(Auth::user()->usertype . '/updateProjectCategoryDB', $projectCategory->projectCategoryId) }}" method="post">
              @csrf

              <div class="form-group">
                <label for="category-id">Project Category ID</label>

                @error('category_id')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="category-id" value="{{ $projectCategory->projectCategoryId }}" name="category_id" placeholder="Enter Project Category ID">
              </div>

              <div class="form-group">
                <label for="category-name">Project Category Name</label>

                @error('category_name')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="category-name" value="{{ $projectCategory->projectCategoryName }}" name="category_name" placeholder="Enter Project Category Name">
              </div>

              <button type="submit" class="submit-button">Update Project Category</button>

            </form>
        </div>
    </x-admin_layout>
</body>
</html>