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
            <h2>New Department</h2>
            <a href="{{ route('department') }}" class="back-button">
              <i class="fas fa-arrow-left"></i> Back to Department
            </a>
        </div>
        <div class="form-container">
            <form action="" method="" class="flex-form">
              <div class="form-group">
                <label for="department-id">Department ID</label>
                <input type="text" id="department-id" name="department-id" placeholder="Enter Department ID" required="">
              </div>
              <div class="form-group">
                <label for="department-name">Department Name</label>
                <input type="text" id="department-name" name="department-name" placeholder="Enter Department Name" required="">
              </div>
              <div class="form-group">
                <label for="department-head">Department Head</label>
                <input type="text" id="department-head" name="department-head" placeholder="Enter Department Head" required="">
              </div>
              <button type="submit" class="submit-button">Save Department</button>
            </form>
        </div>
    </x-admin_layout>
</body>
</html>