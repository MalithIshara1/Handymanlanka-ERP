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
            <h2>Update Employee</h2>
            <a href= {{ url(Auth::user()->usertype . '/employee') }} class="back-button">
              <i class="fas fa-arrow-left"></i> Back to Employees
            </a>
        </div>
  
        <div class="form-container">
            <form action="{{ url(Auth::user()->usertype . '/updateEmployeeDB', $employee->employeeId) }}" method="post" class="flex-form">
              @csrf

              <div class="form-50-group">
                <label for="employee-id">Employee ID</label>

                @error('employee_id')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="employee-id" value="{{ $employee->employeeId }}" name="employee_id" placeholder="Enter Employee ID">
              </div>

              <div class="form-50-group">
                <label for="employee-name">Employee Name</label>

                @error('employee_name')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="name" value="{{ $employee->employeeName }}" name="employee_name" placeholder="Enter Employee Name">
              </div>

              <div class="form-group form-50-group">
                <label for="gender">Gender</label>

                @error('gender')
                  <p class="error">{{ $message }}</p>
                @enderror
                <select id="gender" name="gender">
                  <option value="">Select Gender</option>
                  <option value="Male" {{ $employee->employeeGender === 'Male' ? 'selected' : '' }}>Male</option>
                  <option value="Female" {{ $employee->employeeGender === 'Female' ? 'selected' : '' }}>Female</option>
                  <option value="Other" {{ $employee->employeeGender === 'Other' ? 'selected' : '' }}>Other</option>
                </select>
              </div>

              <div class="form-group form-50-group">
                <label for="dob">Date of Birth</label>
                @error('dob')
                    <p class="error">{{ $message }}</p>
                @enderror
                <input type="date" id="dob" value="{{ $employee->employeeDateOfBirth->format('Y-m-d') }}" name="dob">
              </div>

              <div class="form-50-group">
                <label for="employee-email">Email</label>

                @error('email')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="employee-email" value="{{ $employee->employeeEmail }}" name="email" placeholder="Enter Email">
              </div>

              <div class="form-50-group">
                <label for="phone">Phone</label>

                @error('phone_one')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="phone" value="{{ $employee->employeeContact }}" name="phone" placeholder="Enter Phone Number">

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
                <input type="text" id="employee-position" value="{{ $employee->employeePosition }}" name="employee_position" placeholder="Enter Position">
              </div>

              <div class="form-group">
                <label for="employee-address">Address</label>

                @error('street')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="employee-address-street" value="{{ $employee->employeeAddressStreet }}" name="street" placeholder="Enter Street">

                @error('city')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="employee-address-city" value="{{ $employee->employeeAddressCity }}" name="city" placeholder="Enter City">

                @error('postal_code')
                  <p class="error">{{ $message }}</p>
                @enderror
                <input type="text" id="employee-address-postal-code" value="{{ $employee->employeeAddressPostalCode }}" name="postal_code" placeholder="Enter Postal Code">
              </div>

              <div class="form-group">
                <label>Status</label>
                <div class="radio-group">
                  <label><input type="radio" name="status" value="Active" {{ $employee->employeeStatus === 'Active' ? 'checked' : '' }}> Active</label>
                  <label><input type="radio" name="status" value="Inactive" {{ $employee->employeeStatus === 'Inactive' ? 'checked' : '' }}> Inactive</label>
                  <label><input type="radio" name="status" value="On Leave" {{ $employee->employeeStatus === 'On Leave' ? 'checked' : '' }}> On Leave</label>
                </div>
              </div>

              <button type="submit" class="submit-button">Save Employee</button>

            </form>
        </div>
    </x-admin_layout>
</body>
</html>