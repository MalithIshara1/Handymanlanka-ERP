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
            <h2>Update Item Category</h2>
            <a href="{{ url(Auth::user()->usertype . '/itemCategory') }}" class="back-button"><i class="fas fa-arrow-left"></i> Back to Categories</a>
        </div>
        <div class="form-container">
            <form action="{{ url(Auth::user()->usertype . '/updateCategoryDB', $item->itemCategoryId) }}" method="post">
              @csrf

              <div class="form-group">
                <label for="category-id">Category ID</label>

                @error('category_id')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="category-id" value="{{ $item->itemCategoryId }}" name="category_id" placeholder="Enter category ID">
              </div>

              <div class="form-group">
                <label for="category-name">Category Name</label>

                @error('category_name')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="category-name" value="{{ $item->categoryName }}" name="category_name" placeholder="Enter category name">
              </div>

              <button type="submit" class="submit-button">Update Item Category</button>

            </form>
        </div>
    </x-admin_layout>
</body>
</html>