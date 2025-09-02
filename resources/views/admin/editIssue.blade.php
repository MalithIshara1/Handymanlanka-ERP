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
            <h2>Update Issue</h2>
            <a href=" {{ url('admin/issue') }} " class="back-button">
              <i class="fas fa-arrow-left"></i> Back to Material Issue
            </a>
        </div>
  
        <div class="form-container">
  
            <form action="" method="" class="flex-form">
  
              <div class="form-group form-50-group">
                <label for="issue-id">Issue ID</label>
                <input type="number" id="issue-id" name="issue-id" min="1" required="">
              </div>
              <div class="form-group form-50-group">
                <label for="work-order-id">Work Order ID</label>
                <select id="work-order-id" name="work-order-id" required="">
                  <option value="">Select Work Order</option>
                  <option value="1">001</option>
                  <option value="2">005</option>
                </select>
              </div>
              <div class="form-group form-50-group">
                <label for="project-id">Project ID</label>
                <select id="project-id" name="project-id" required="">
                  <option value="">Select Project</option>
                  <option value="1">002</option>
                  <option value="2">003</option>
                </select>
              </div>
              <div class="form-group form-50-group">
                <label for="issue-date">Issue Date</label>
                <input type="date" id="issue-date" name="issue-date" required="">
              </div>
  
              <table class="items-selector-table">
                <thead>
                  <tr>
                    <th>Items Category</th>
                    <th>Items</th>
                    <th>Quantity</th>
                    <th>Add Items</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>
                      <div class="form-group">
                        <select id="items-category" name="items-category" required="">
                          <option value="">Select Category</option>
                          <option value="abc-supplies">ABC Suppliers</option>
                          <option value="xyz-distributors">XYZ Distributors</option>
                          <option value="acme-co">Acme Co.</option>
                        </select>
                      </div>
                    </td>
                    <td>
                      <div class="form-group">
                        <select id="items" name="items" required="">
                          <option value="">Select Items</option>
                          <option value="chicken">Chicken</option>
                          <option value="flour">Flour</option>
                          <option value="cooking-oil">Cooking Oil</option>
                        </select>
                      </div>
                    </td>
                    <td>
                      <div class="form-group">
                        <input type="number" id="issued-qty" name="issued-qty" min="1" step="1" required="">
                      </div>
                    </td>
                    <td>
                      <button type="submit">Add Item</button>
                    </td>
                    
                  </tr>
                </tbody>
              </table>
  
              <div class="processed-items-container">
                <label>Issued Items:</label>
                <table class="processed-items-container-table">
                  <thead>
                    <tr>
                      <th>Items Category</th>
                      <th>Items</th>
                      <th>Issued Quantity</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Electronics</td>
                      <td>Product A</td>
                      <td>50</td>
                      <td>
                        {{-- <a class="action-buttons"><i class="fas fa-edit"></i> Edit</a> --}}
                        <a class="action-buttons"><i class="fas fa-trash"></i> Delete</a>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
              
              <button type="submit" class="submit-button">Update Issue</button>
              <!-- <button type="reset">Reset</button> -->
              
            </form>
        </div>
    </x-admin_layout>
</body>
</html>