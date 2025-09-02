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
            <h2>Create New Expenses Category</h2>
            <a href="{{ url(Auth::user()->usertype . '/expensesCategory') }}" class="back-button"><i class="fas fa-arrow-left"></i> Back to Expenses Category</a>
        </div>
        <div class="form-container">
            <form action="{{ url(Auth::user()->usertype . '/addExpensesCategoryDB') }}" method="post">
              @csrf

              <div class="form-group">
                <label for="expenses-category-id">Expenses Category ID</label>

                @error('expenses_category_id')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="expenses-category-id" name="expenses_category_id" placeholder="Enter Expenses Category ID">
              </div>

              <div class="form-group">
                <label for="expenses-category-name">Expenses Category Name</label>

                @error('expenses_category_name')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="expenses-category-name" name="expenses_category_name" placeholder="Enter Expenses Category name">
              </div>

              <button type="submit" class="submit-button">Create Expenses Category</button>

            </form>
        </div>
    </x-admin_layout>
</body>
</html>