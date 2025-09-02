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
            <h2>Update Good Received Note</h2>
            <a href=" {{url('admin/goodsReceivedNote')}} " class="back-button">
              <i class="fas fa-arrow-left"></i> Back to GRN
            </a>
        </div>
  
        <div class="form-container">
  
            <form action="" method="" class="flex-form">
  
              <div class="form-group form-50-group">
                <label for="grn-id">GRN ID</label>
                <input type="number" id="grn-id" name="grn-id" min="1" required="">
              </div>
              <div class="form-group form-50-group">
                <label for="grn-date">GRN Date</label>
                <input type="date" id="grn-date" name="grn-date" required="">
              </div>
              <div class="form-group form-50-group">
                <label for="supplier">Supplier Name</label>
                <select id="supplier" name="supplier" required="">
                  <option value="">Select Supplier</option>
                  <option value="1">ABC Supplies</option>
                  <option value="2">XYZ Supplies</option>
                </select>
              </div>
              <div class="form-group form-50-group">
                <label for="purchase-order">Purchase Order</label>
                <select id="purchase-order" name="purchase-order" required="">
                  <option value="">Select Purchase Order</option>
                  <option value="1">PO-0123</option>
                  <option value="2">PO-0456</option>
                </select>
              </div>
  
              <table class="items-selector-table">
                <thead>
                  <tr>
                    <th>Items Category</th>
                    <th>Items</th>
                    <th>Unit Price</th>
                    <th>Received Quantity</th>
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
                        <input type="number" id="unit-price" name="unit-price" min="1" required="">
                      </div>
                    </td>
                    <td>
                      <div class="form-group">
                        <input type="number" id="received-qty" name="received-qty" min="1" step="1" required="">
                      </div>
                    </td>
                    <td>
                      <div class="form-group">
                        <input type="number" id="total-amount" name="total-amount" min="1" step="1" required="">
                      </div>
                    </td>
                    <td>
                      <button type="submit">Add Item</button>
                    </td>
                  </tr>
                  {{-- <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td><span>Total:</span> 55000</td>
                    <td></td>
                  </tr> --}}
  
                </tbody>
              </table>
  
              <div class="processed-items-container">
                <label>Received Items:</label>
                <table class="processed-items-container-table">
                  <thead>
                    <tr>
                      <th>Items Category</th>
                      <th>Items</th>
                      <th>Unit Price</th>
                      <th>Received Quantity</th>
                      <th>Total Amount</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Electronics</td>
                      <td>Product A</td>
                      <td>$9.99</td>
                      <td>50</td>
                      <td>10000</td>
                      <td>
                        {{-- <a class="action-buttons"><i class="fas fa-edit"></i> Edit</a> --}}
                        <a class="action-buttons"><i class="fas fa-trash"></i> Delete</a>
                      </td>
                    </tr>
                    <tr>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td><span>Total:</span> 55000</td>
                      <td></td>
                    </tr>
                  </tbody>
                </table>
              </div>
  
              <div class="form-group form-33-group">
                <label for="grn-discount">Discount (%)</label>
                <input type="number" id="grn-discount" name="grn-discount" min="0" step="1" required="">
              </div>
              <div class="form-group form-33-group">
                <label for="grn-vat">VAT (%)</label>
                <input type="number" id="grn-vat" name="grn-vat" min="0" step="1" required="">
              </div>
              <div class="form-group form-33-group">
                <label for="grn-grand-total">Grand Total</label>
                <input type="number" id="grn-grand-total" name="grn-grand-total" min="0" step="1" required="">
              </div>
              
              <button type="submit" class="submit-button">Update Goods Received Note</button>
              <!-- <button type="reset">Reset</button> -->
              
            </form>
        </div>
    </x-admin_layout>
</body>
</html>