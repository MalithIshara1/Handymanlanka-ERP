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
            <h2>Welcome, {{ Auth::user()->name }}</h2>
            <a href="{{ route('dashboard') }}" class="back-button">Profile</a>
        </div>
  
        <div class="grid-container">  
  
            <div class="grid-item">
              <i class="fas fa-chart-line"></i>
              <h3>Sales Overview</h3>
              <p>Detailed sales analysis and insights</p>
            </div>
  
            <div class="grid-item">
              <i class="fas fa-warehouse"></i>
              <h3>Inventory Status</h3>
              <p>Current stock levels and trends</p>
            </div>
  
            <div class="grid-item">
              <i class="fas fa-dollar-sign"></i>
              <h3>Financial Reports</h3>
              <p>Comprehensive financial data and analytics</p>
            </div>
  
            <div class="grid-item">
              <i class="fas fa-truck-loading"></i>
              <h3>Supply Chain</h3>
              <p>Supplier and procurement management</p>
            </div>
  
            <div class="grid-item">
              <i class="fas fa-user-cog"></i>
              <h3>User Management</h3>
              <p>Manage user accounts and permissions</p>
            </div>
  
            <div class="grid-item">
              <i class="fas fa-cog"></i>
              <h3>System Settings</h3>
              <p>Configure system preferences and options</p>
            </div>
  
        </div>
    </x-admin_layout>
    
</body>

</html>
