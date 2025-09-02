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
            <h2>Add New Employee</h2>
            <a href= {{ url(Auth::user()->usertype . '/employee') }} class="back-button">
              <i class="fas fa-arrow-left"></i> Back to Employees
            </a>
        </div>
  
        <div class="form-container">
            <form action="{{ url(Auth::user()->usertype . '/addEmployeeDB') }}" method="post" class="flex-form">
              @csrf

              <div class="form-50-group">
                <label for="employee-id">Employee ID</label>

                @error('employee_id')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="employee-id" name="employee_id" placeholder="Enter Employee ID">
              </div>

              <div class="form-50-group">
                <label for="employee-name">Employee Name</label>

                @error('employee_name')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="name" name="employee_name" placeholder="Enter Employee Name">
              </div>

              <div class="form-group form-50-group">
                <label for="gender">Gender</label>

                @error('gender')
                  <p class="error">{{ $message }}</p>
                @enderror
                <select id="gender" name="gender">
                  <option value="">Select Gender</option>
                  <option value="Male">Male</option>
                  <option value="Female">Female</option>
                  <option value="Other">Other</option>
                </select>
              </div>

              <div class="form-group form-50-group">
                <label for="dob">Date of Birth</label>
                @error('dob')
                    <p class="error">{{ $message }}</p>
                @enderror
                <input type="date" id="dob" name="dob">
              </div>

              <div class="form-50-group">
                <label for="employee-email">Email</label>

                @error('email')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="employee-email" name="email" placeholder="Enter Email">
              </div>

              <div class="form-50-group">
                <label for="phone">Phone</label>

                @error('phone_one')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="phone" name="phone" placeholder="Enter Phone Number">

                {{-- @error('phone_two')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="phone" name="phone_two" placeholder="Enter Another Phone Number"> --}}
              </div>

              <div class="form-50-group">
                <label for="employee-position">Position</label>

                @error('employee_position')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="employee-position" name="employee_position" placeholder="Enter Position">
              </div>

              <div class="form-group">
                <label for="employee-address">Address</label>

                @error('street')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="employee-address-street" name="street" placeholder="Enter Street">

                @error('city')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="employee-address-city" name="city" placeholder="Enter City">

                @error('postal_code')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="employee-address-postal-code" name="postal_code" placeholder="Enter Postal Code">
              </div>

              <div class="form-group">
                <label>Status</label>
                <div class="radio-group">
                  <label><input type="radio" name="status" value="Active" checked=""> Active</label>
                  <label><input type="radio" name="status" value="Inactive"> Inactive</label>
                  <label><input type="radio" name="status" value="On Leave"> On Leave</label>
                </div>
              </div>

              <button type="submit" class="submit-button">Save Employee</button>

            </form>
        </div>
    </x-admin_layout>
</body>
</html>