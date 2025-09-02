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
            <h2>Update Purchase Order</h2>
            <a href=" {{ url(Auth::user()->usertype . '/purchaseOrder') }} " class="back-button">
              <i class="fas fa-arrow-left"></i> Back to Purchase Orders
            </a>
        </div>
  
        <div class="form-container">
            <form action="" method="" class="flex-form">
              <div class="form-group form-50-group">
                <label for="purchase-order-id">Purchase Order ID</label>
                <input type="number" id="purchase-order-id" name="purchase-order-id" min="1" required="">
              </div>
              <div class="form-group form-50-group">
                <label for="supplier">Supplier</label>
                <select id="supplier" name="supplier" required="">
                  <option value="">Select Supplier</option>
                  <option value="abc-supplies">ABC Supplies</option>
                  <option value="xyz-distributors">XYZ Distributors</option>
                  <option value="acme-co">Acme Co.</option>
                </select>
              </div>
              <div class="form-group form-50-group">
                <label for="order-date">Order Date</label>
                <input type="date" id="order-date" name="order-date" required="">
              </div>
              <div class="form-group form-50-group">
                <label for="expected-delivery">Expected Delivery</label>
                <input type="date" id="expected-delivery" name="expected-delivery" required="">
              </div>
  
              <table class="items-selector-table">
                <thead>
                  <tr>
                    <th>Items Category</th>
                    <th>Items</th>
                    <th>Quantity</th>
                    <th>Unit Prize</th>
                    <th>Total Amount</th>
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
                        <input type="number" id="quantity" name="quantity" min="1" required="">
                      </div>
                    </td>
                    <td>
                      <div class="form-group">
                        <input type="number" id="unit-price" name="unit-price" min="0.01" step="0.01" required="">
                      </div>
                    </td>
                    <td>
                      <div class="form-group">
                        <input type="number" id="total-amount" name="total-amount" min="0.01" step="0.01" required="">
                      </div>
                    </td>
                    <td>
                      <button type="submit">Add Item</button>
                    </td>
                  </tr>
                </tbody>
              </table>
  
              <div class="processed-items-container">
                <label>Ordering Items:</label>
                <table class="processed-items-container-table">
                  <thead>
                    <tr>
                      <th>Items Category</th>
                      <th>Items</th>
                      <th>Unit Price</th>
                      <th>Quantity</th>
                      <th>Total Amount</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Electronics</td>
                      <td>Product A</td>
                      <td>$9.99</td>
                      <td>12</td>
                      <td>10000</td>
                      <td>
                        {{-- <a class="action-buttons"><i class="fas fa-edit"></i> Edit</a> --}}
                        <a class="action-buttons"><i class="fas fa-trash"></i> Delete</a>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
  
              <div class="form-group form-50-group">
                <label for="po-grand-total">Grand Total</label>
                <input type="number" id="po-grand-total" name="po-grand-total" min="1" required="">
              </div>
              <div class="form-group form-50-group">
                <label for="status">Status</label>
                <select id="status" name="status" required="">
                  <option value="">Select Status</option>
                  <option value="pending">Pending</option>
                  <option value="delivered">Delivered</option>
                  <option value="received">Received</option>
                </select>
              </div>
  
              
              <button type="submit" class="submit-button">Update Purchase Order</button>
  
            </form>
        </div>
    </x-admin_layout>
</body>
</html>