<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">


    <title>{{env('APP_NAME')}}</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body>
    
    <div class="container">

        <div class="sidebar">
            <ul class="sidebar-nav">

                <li ><a href="{{ url(Auth::user()->usertype . '/dashboard') }}" class="{{ Request::is('*/dashboard') ? 'active' : '' }}">
                    <i class="fas fa-grip-horizontal"></i> Dashboard</a>
                </li>

                <li><a href=" {{ url(Auth::user()->usertype . '/projectCategory') }} " class="{{ Request::is('*/projectCategory', '*/addProjectCategory', '*/editProjectCategory/*') ? 'active' : '' }}">
                    <i class="fas fa-list"></i> Project Category</a>
                </li>

                <li><a href=" {{ url(Auth::user()->usertype . '/projectDetails') }} " class="{{ Request::is('*/projectDetails', '*/addProjectDetails', '*/editProjectDetails/*') ? 'active' : '' }}">
                    <i class="fa-solid fa-bars-progress"></i> Project Details</a>
                </li>

                <li><a href=" {{ url(Auth::user()->usertype . '/itemCategory') }} " class="{{ Request::is('*/itemCategory', '*/addCategory', '*/editCategory/*') ? 'active' : '' }}">
                    <i class="fas fa-list"></i> Item Category</a>
                </li>

                <li><a href=" {{ url(Auth::user()->usertype . '/item') }} " class="{{ Request::is('*/item', '*/addItem', '*/editItem/*') ? 'active' : '' }}">
                    <i class="fas fa-boxes"></i> Item</a>
                </li>

                <li><a href=" {{ url(Auth::user()->usertype . '/employee') }} " class="{{ Request::is('*/employee', '*/addEmployee', '*/editEmployee/*') ? 'active' : '' }}">
                    <i class="fas fa-boxes"></i> Employees</a>
                </li>

                <li><a href=" {{ url(Auth::user()->usertype . '/expensesCategory') }} " class="{{ Request::is('*/expensesCategory', '*/addExpensesCategory', '*/editExpensesCategory/*') ? 'active' : '' }}">
                    <i class="fa-solid fa-money-bill-1-wave"></i> Expenses Category</a>
                </li>

                <li><a href=" {{ url(Auth::user()->usertype . '/expenses') }} " class="{{ Request::is('*/expenses', '*/addExpenses', '*/editExpenses/*') ? 'active' : '' }}">
                    <i class="fa-solid fa-money-bill-1-wave"></i> Project Expenses</a>
                </li>

                <li><a href=" {{ url(Auth::user()->usertype . '/pettyCashExpenses') }} " class="{{ Request::is('*/pettyCashExpenses', '*/addPettyCashExpenses', '*/editPettyCashExpenses/*') ? 'active' : '' }}">
                    <i class="fa-solid fa-money-bill-1-wave"></i> Petty Cash Expenses</a>
                </li>

                <li><a href=" {{ url(Auth::user()->usertype . '/supplier')}} " class="{{ Request::is('*/supplier', '*/addSupplier', '*/editSupplier/*') ? 'active' : '' }}">
                    <i class="fas fa-truck"></i> Supplier</a>
                </li>

                <li><a href=" {{ url(Auth::user()->usertype . '/supplierPayment')}} " class="{{ Request::is('*/supplierPayment', '*/addSupplierPayment', '*/editSupplierPayment/*') ? 'active' : '' }}">
                    <i class="fas fa-truck"></i> Supplier Payment</a>
                </li>

                <li><a href=" {{ url(Auth::user()->usertype . '/projectIncome') }} " class="{{ Request::is('*/projectIncome', '*/addProjectIncome', '*/editProjectIncome/*') ? 'active' : '' }}">
                    <i class="fa-solid fa-money-bill-1-wave"></i> Project Income</a>
                </li>

                <li><a href=" {{ url(Auth::user()->usertype . '/purchaseRequest') }} " class="{{ Request::is('*/purchaseRequest', '*/addPurchaseRequest', '*/editPurchaseRequest/*') ? 'active' : '' }}">
                    <i class="fas fa-building"></i> Purchase Request</a>
                </li>

                <li><a href=" {{ url(Auth::user()->usertype . '/purchaseOrder') }} " class="{{ Request::is('*/purchaseOrder', '*/addPurchaseOrder', '*/editPurchaseOrder/*') ? 'active' : '' }}">
                    <i class="fas fa-clipboard-list"></i> Purchase Order</a>
                </li>

                <li><a href=" {{ url(Auth::user()->usertype . '/goodsReceivedNote') }} " class="{{ Request::is('*/goodsReceivedNote', '*/addGoodsReceivedNote', '*/editGoodsReceivedNote/*') ? 'active' : '' }}">
                    <i class="fas fa-receipt"></i> Goods Received Note</a>
                </li>

                <li><a href=" {{ url(Auth::user()->usertype . '/issue') }} " class="{{ Request::is('*/issue', '*/addIssue', '*/editIssue/*') ? 'active' : '' }}">
                    <i class="fas fa-share-square"></i> Material Issue</a>
                </li>

                <li><a href=" {{ url(Auth::user()->usertype . '/workOrder') }} " class="{{ Request::is('*/workOrder', '*/addWorkOrder', '*/editWorkOrder/*') ? 'active' : '' }}">
                    <i class="fas fa-bell"></i> Work Order</a>
                </li>

                <li class="logout-button">
                    <a>
                        <i class="fas fa-sign-out-alt"></i>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                    
                            <input style="background: none; border: none; color: inherit; cursor: pointer; font-size: 16px; font-weight: 500;  " type="submit" value="Logout">
                        </form>
                    </a>
                </li>
                
            </ul>
        </div>
   
        <div class="{{ Request::is('*/dashboard') ? 'dashboard-content' : 'content' }}">
  
            {{$slot}}
          
        </div>

    </div>


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Restore scroll position
            if (localStorage.getItem("sidebarScroll")) {
                document.querySelector(".sidebar").scrollTop = localStorage.getItem("sidebarScroll");
            }
    
            // Save scroll position
            document.querySelector(".sidebar").addEventListener("scroll", function() {
                localStorage.setItem("sidebarScroll", this.scrollTop);
            });
        });
    </script>
    
</body>
</html>