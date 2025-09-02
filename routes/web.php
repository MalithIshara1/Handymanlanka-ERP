<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('admin/dashboard', [AdminController::class, 'dashboard'])->middleware('auth', 'admin');

// Route::get('admin/dashboard', [AdminController::class, 'dashboard'])->middleware('auth', 'admin');



// Project Details Admin

Route::get('admin/projectDetails', [AdminController::class, 'projectDetails'])->middleware('auth', 'admin');

Route::get('admin/addProjectDetails', [AdminController::class, 'addProjectDetails'])->middleware('auth', 'admin');

Route::get('admin/editProjectDetails/{projectId}', [AdminController::class, 'editProjectDetails'])->where('projectId', '.*')->middleware('auth', 'admin');

Route::post('admin/addProjectDetailsDB', [AdminController::class, 'addProjectDetailsDB'])->middleware('auth', 'admin');

Route::post('admin/UpdateProjectDetailsDB/{projectId}', [AdminController::class, 'UpdateProjectDetailsDB'])->where('projectId', '.*')->middleware('auth', 'admin');

Route::post('admin/deleteProjectDetails/{projectId}', [AdminController::class, 'deleteProjectDetails'])->where('projectId', '.*')->middleware('auth', 'admin');


// Project Category Admin

Route::get('admin/projectCategory', [AdminController::class, 'projectCategory'])->middleware('auth', 'admin');

Route::get('admin/addProjectCategory', [AdminController::class, 'addProjectCategory'])->middleware('auth', 'admin');

Route::get('admin/editProjectCategory/{projectCategoryId}', [AdminController::class, 'editProjectCategory'])->where('projectCategoryId', '.*')->middleware('auth', 'admin');

Route::post('admin/addProjectCategoryDB', [AdminController::class, 'addProjectCategoryDB'])->middleware('auth', 'admin');

Route::post('admin/updateProjectCategoryDB/{projectCategoryId}', [AdminController::class, 'updateProjectCategoryDB'])->where('projectCategoryId', '.*')->middleware('auth', 'admin');

Route::post('admin/deleteProjectCategory/{projectCategoryId}', [AdminController::class, 'deleteProjectCategory'])->where('projectCategoryId', '.*')->middleware('auth', 'admin');


// Item Category Admin


Route::get('admin/itemCategory', [AdminController::class, 'itemCategory'])->middleware('auth', 'admin');

Route::get('admin/addCategory', [AdminController::class, 'addCategory'])->middleware('auth', 'admin');

Route::get('admin/editCategory/{itemCategoryId}', [AdminController::class, 'editCategory'])->where('itemCategoryId', '.*')->middleware('auth', 'admin');

Route::post('admin/addCategoryDB', [AdminController::class, 'addCategoryDB'])->middleware('auth', 'admin');

Route::post('admin/updateCategoryDB/{itemCategoryId}', [AdminController::class, 'updateCategoryDB'])->where('itemCategoryId', '.*')->middleware('auth', 'admin');

Route::post('admin/deleteCategory/{itemCategoryId}', [AdminController::class, 'deleteCategory'])->where('itemCategoryId', '.*')->middleware('auth', 'admin');


// Employee Admin

Route::get('admin/employee', [AdminController::class, 'employee'])->middleware('auth', 'admin');

Route::get('admin/addEmployee', [AdminController::class, 'addEmployee'])->middleware('auth', 'admin');

Route::get('admin/editEmployee/{employeeId}', [AdminController::class, 'editEmployee'])->where('employeeId', '.*')->middleware('auth', 'admin');

Route::post('admin/addEmployeeDB', [AdminController::class, 'addEmployeeDB'])->middleware('auth', 'admin');

Route::post('admin/updateEmployeeDB/{employeeId}', [AdminController::class, 'updateEmployeeDB'])->where('employeeId', '.*')->middleware('auth', 'admin');

Route::post('admin/deleteEmployee/{employeeId}', [AdminController::class, 'deleteEmployee'])->where('employeeId', '.*')->middleware('auth', 'admin');


// Expenses Category Admin


Route::get('admin/expensesCategory', [AdminController::class, 'expensesCategory'])->middleware('auth', 'admin');

Route::get('admin/addExpensesCategory', [AdminController::class, 'addExpensesCategory'])->middleware('auth', 'admin');

Route::get('admin/editExpensesCategory/{expensesCategoryId}', [AdminController::class, 'editExpensesCategory'])->where('expensesCategoryId', '.*')->middleware('auth', 'admin');

Route::post('admin/addExpensesCategoryDB', [AdminController::class, 'addExpensesCategoryDB'])->middleware('auth', 'admin');

Route::post('admin/updateExpensesCategoryDB/{expensesCategoryId}', [AdminController::class, 'updateExpensesCategoryDB'])->where('expensesCategoryId', '.*')->middleware('auth', 'admin');

Route::post('admin/deleteExpensesCategory/{expensesCategoryId}', [AdminController::class, 'deleteExpensesCategory'])->where('expensesCategoryId', '.*')->middleware('auth', 'admin');


// Expense Admin

Route::get('admin/expenses', [AdminController::class, 'expenses'])->middleware('auth', 'admin');

Route::get('admin/addExpenses', [AdminController::class, 'addExpenses'])->middleware('auth', 'admin');

Route::get('admin/editExpenses/{expensesId}', [AdminController::class, 'editExpenses'])->where('expensesId', '.*')->middleware('auth', 'admin');

Route::post('admin/addExpensesDB', [AdminController::class, 'addExpensesDB'])->middleware('auth', 'admin');

Route::post('admin/updateExpensesDB/{expensesId}', [AdminController::class, 'updateExpensesDB'])->where('expensesId', '.*')->middleware('auth', 'admin');

Route::post('admin/deleteExpenses/{expensesId}', [AdminController::class, 'deleteExpenses'])->where('expensesId', '.*')->middleware('auth', 'admin');


// PettyCashExpenses Admin


Route::get('admin/pettyCashExpenses', [AdminController::class, 'pettyCashExpenses'])->middleware('auth', 'admin');

Route::get('admin/addPettyCashExpenses', [AdminController::class, 'addPettyCashExpenses'])->middleware('auth', 'admin');

Route::get('admin/editPettyCashExpenses/{pettyCashId}', [AdminController::class, 'editPettyCashExpenses'])->where('pettyCashId', '.*')->middleware('auth', 'admin');

Route::post('admin/addPettyCashExpensesDB', [AdminController::class, 'addPettyCashExpensesDB'])->middleware('auth', 'admin');

Route::post('admin/updatePettyCashExpensesDB/{pettyCashId}', [AdminController::class, 'updatePettyCashExpensesDB'])->where('pettyCashId', '.*')->middleware('auth', 'admin');

Route::post('admin/deletePettyCashExpenses/{pettyCashId}', [AdminController::class, 'deletePettyCashExpenses'])->where('pettyCashId', '.*')->middleware('auth', 'admin');



// ProjectIncome Admin

Route::get('admin/projectIncome', [AdminController::class, 'projectIncome'])->middleware('auth', 'admin');

Route::get('admin/addProjectIncome', [AdminController::class, 'addProjectIncome'])->middleware('auth', 'admin');

Route::get('admin/editProjectIncome/{projectIncomeId}', [AdminController::class, 'editProjectIncome'])->where('projectIncomeId', '.*')->middleware('auth', 'admin');

Route::post('admin/addProjectIncomeDB', [AdminController::class, 'addProjectIncomeDB'])->middleware('auth', 'admin');

Route::post('admin/updateProjectIncomeDB/{projectIncomeId}', [AdminController::class, 'updateProjectIncomeDB'])->where('projectIncomeId', '.*')->middleware('auth', 'admin');

Route::post('admin/deleteProjectIncome/{projectIncomeId}', [AdminController::class, 'deleteProjectIncome'])->where('projectIncomeId', '.*')->middleware('auth', 'admin');


// Item Admin

Route::get('admin/item', [AdminController::class, 'item'])->middleware('auth', 'admin');

Route::get('admin/addItem', [AdminController::class, 'addItem'])->middleware('auth', 'admin');

Route::get('admin/editItem/{itemId}', [AdminController::class, 'editItem'])->where('itemId', '.*')->middleware('auth', 'admin');

Route::post('admin/addItemDB', [AdminController::class, 'addItemDB'])->middleware('auth', 'admin');

Route::post('admin/updateItemDB/{itemId}', [AdminController::class, 'updateItemDB'])->where('itemId', '.*')->middleware('auth', 'admin');

Route::post('admin/deleteItem/{itemId}', [AdminController::class, 'deleteItem'])->where('itemId', '.*')->middleware('auth', 'admin');


// Supplier


Route::get('admin/supplier', [AdminController::class, 'supplier'])->middleware('auth', 'admin');

Route::get('admin/addSupplier', [AdminController::class, 'addSupplier'])->middleware('auth', 'admin');

Route::get('admin/editSupplier/{supplierId}', [AdminController::class, 'editSupplier'])->where('supplierId', '.*')->middleware('auth', 'admin');

Route::post('admin/addSupplierDB', [AdminController::class, 'addSupplierDB'])->middleware('auth', 'admin');

Route::post('admin/updateSupplierDB/{supplierId}', [AdminController::class, 'updateSupplierDB'])->where('supplierId', '.*')->middleware('auth', 'admin');

Route::post('admin/deleteSupplier/{supplierId}', [AdminController::class, 'deleteSupplier'])->where('supplierId', '.*')->middleware('auth', 'admin');



//Supplier Payment

Route::get('admin/supplierPayment', [AdminController::class, 'supplierPayment'])->middleware('auth', 'admin');

Route::get('admin/addSupplierPayment', [AdminController::class, 'addSupplierPayment'])->middleware('auth', 'admin');

Route::get('admin/editSupplierPayment/{supplierPaymentId}', [AdminController::class, 'editSupplierPayment'])->where('supplierPaymentId', '.*')->middleware('auth', 'admin');

Route::post('admin/addSupplierPaymentDB', [AdminController::class, 'addSupplierPaymentDB'])->middleware('auth', 'admin');

Route::post('admin/updateSupplierPaymentDB/{supplierPaymentId}', [AdminController::class, 'updateSupplierPaymentDB'])->where('supplierPaymentId', '.*')->middleware('auth', 'admin');

Route::post('admin/deleteSupplierPayment/{supplierPaymentId}', [AdminController::class, 'deleteSupplierPayment'])->where('supplierPaymentId', '.*')->middleware('auth', 'admin');




// Purchase Request

Route::get('admin/purchaseRequest', [AdminController::class, 'purchaseRequest'])->middleware('auth', 'admin');

Route::get('admin/addPurchaseRequest', [AdminController::class, 'addPurchaseRequest'])->middleware('auth', 'admin');

Route::get('admin/editPurchaseRequest/{purchaseRequestId}', [AdminController::class, 'editPurchaseRequest'])->where('purchaseRequestId', '.*')->middleware('auth', 'admin');

Route::post('admin/addPurchaseRequestDB', [AdminController::class, 'addPurchaseRequestDB'])->middleware('auth', 'admin');

Route::post('admin/updatePurchaseRequestDB/{purchaseRequestId}', [AdminController::class, 'updatePurchaseRequestDB'])->where('purchaseRequestId', '.*')->middleware('auth', 'admin');

Route::post('admin/deletePurchaseRequest/{purchaseRequestId}', [AdminController::class, 'deletePurchaseRequest'])->where('purchaseRequestId', '.*')->middleware('auth', 'admin');

Route::get('admin/viewPurchaseRequest/{purchaseRequestId}', [AdminController::class, 'viewPurchaseRequest'])->where('purchaseRequestId', '.*')->middleware('auth', 'admin');

Route::post('/purchase-request/approve/{purchaseRequestId}', [AdminController::class, 'approvePurchaseRequest'])->where('purchaseRequestId', '.*')->name('purchase-request.approve');

Route::post('/purchase-request/decline/{purchaseRequestId}', [AdminController::class, 'declinePurchaseRequest'])->where('purchaseRequestId', '.*')->name('purchase-request.decline');

Route::post('/purchase-request/reset/{purchaseRequestId}', [AdminController::class, 'resetPurchaseRequest'])->where('purchaseRequestId', '.*')->name('purchase-request.reset');

Route::post('/admin/downloadPRInvoice/{purchaseRequestId}', [AdminController::class, 'downloadPRInvoice'])->where('purchaseRequestId', '.*')->middleware('auth', 'admin');



// Purchase Order

Route::get('admin/purchaseOrder', [AdminController::class, 'purchaseOrder'])->middleware('auth', 'admin');

Route::get('admin/addPurchaseOrder', [AdminController::class, 'addPurchaseOrder'])->middleware('auth', 'admin');

Route::post('/fetch-purchase-request', [AdminController::class, 'fetchPurchaseRequestDetails'])->name('fetch.purchase.request');

Route::get('admin/editPurchaseOrder', [AdminController::class, 'editPurchaseOrder'])->middleware('auth', 'admin');

Route::post('admin/addPurchaseOrderDB', [AdminController::class, 'addPurchaseOrderDB'])->middleware('auth', 'admin');

Route::post('admin/updatePurchaseOrderDB/{purchaseOrderId}', [AdminController::class, 'updatePurchaseOrderDB'])->where('purchaseOrderId', '.*')->middleware('auth', 'admin');

Route::post('admin/deletePurchaseOrder/{purchaseOrderId}', [AdminController::class, 'deletePurchaseOrder'])->where('purchaseOrderId', '.*')->middleware('auth', 'admin');

Route::get('admin/viewPurchaseOrder/{purchaseOrderId}', [AdminController::class, 'viewPurchaseOrder'])->where('purchaseOrderId', '.*')->middleware('auth', 'admin');

Route::post('/purchase-order/approve/{purchaseOrderId}', [AdminController::class, 'approvePurchaseOrder'])->where('purchaseOrderId', '.*')->name('purchase-order.approve');

Route::post('/purchase-order/decline/{purchaseOrderId}', [AdminController::class, 'declinePurchaseOrder'])->where('purchaseOrderId', '.*')->name('purchase-order.decline');

Route::post('/purchase-order/reset/{purchaseOrderId}', [AdminController::class, 'resetPurchaseOrder'])->where('purchaseOrderId', '.*')->name('purchase-order.reset');

Route::post('/admin/downloadPOInvoice/{purchaseOrderId}', [AdminController::class, 'downloadPOInvoice'])->where('purchaseOrderId', '.*')->middleware('auth', 'admin');






// Goods Received Note

Route::get('admin/goodsReceivedNote', [AdminController::class, 'goodsReceivedNote'])->middleware('auth', 'admin');

Route::get('admin/addGoodsReceivedNote', [AdminController::class, 'addGoodsReceivedNote'])->middleware('auth', 'admin');

Route::post('/fetch-purchase-order', [AdminController::class, 'fetchPurchaseOrderDetails'])->name('fetch.purchase.order');

Route::get('admin/editGoodsReceivedNote', [AdminController::class, 'editGoodsReceivedNote'])->middleware('auth', 'admin');

Route::post('admin/addGoodsReceivedNoteDB', [AdminController::class, 'addGoodsReceivedNoteDB'])->middleware('auth', 'admin');

Route::post('admin/updateGoodsReceivedNoteDB/{grnId}', [AdminController::class, 'updateGoodsReceivedNoteDB'])->where('grnId', '.*')->middleware('auth', 'admin');

Route::post('admin/deleteGoodsReceivedNote/{grnId}', [AdminController::class, 'deleteGoodsReceivedNote'])->where('grnId', '.*')->middleware('auth', 'admin');

Route::get('admin/viewGoodsReceivedNote/{grnId}', [AdminController::class, 'viewGoodsReceivedNote'])->where('grnId', '.*')->middleware('auth', 'admin');

Route::post('/admin/downloadGRNInvoice/{grnId}', [AdminController::class, 'downloadGRNInvoice'])->where('grnId', '.*')->middleware('auth', 'admin');

// Route::post('/goods-received-note/approve/{grnId}', [AdminController::class, 'approveGoodsReceivedNote'])->name('goods-received-note.approve');

// Route::post('/goods-received-note/decline/{grnId}', [AdminController::class, 'declineGoodsReceivedNote'])->name('goods-received-note.decline');

// Route::post('/goods-received-note/reset/{grnId}', [AdminController::class, 'resetGoodsReceivedNote'])->name('goods-received-note.reset');



// Work Order

Route::get('admin/workOrder', [AdminController::class, 'workOrder'])->middleware('auth', 'admin');

Route::get('admin/addWorkOrder', [AdminController::class, 'addWorkOrder'])->middleware('auth', 'admin');

Route::post('/fetch-work-order-items', [AdminController::class, 'fetchWorkOrderItems'])->name('fetch.work.order.items');

Route::get('admin/editWorkOrder/{workOrderId}', [AdminController::class, 'editWorkOrder'])->where('workOrderId', '.*')->middleware('auth', 'admin');

Route::post('admin/addWorkOrderDB', [AdminController::class, 'addWorkOrderDB'])->middleware('auth', 'admin');

Route::post('admin/updateWorkOrderDB/{workOrderId}', [AdminController::class, 'updateWorkOrderDB'])->where('workOrderId', '.*')->middleware('auth', 'admin');

Route::post('admin/deleteWorkOrder/{workOrderId}', [AdminController::class, 'deleteWorkOrder'])->where('workOrderId', '.*')->middleware('auth', 'admin');

Route::get('admin/viewWorkOrder/{workOrderId}', [AdminController::class, 'viewWorkOrder'])->where('workOrderId', '.*')->middleware('auth', 'admin');

Route::get('admin/WODailyUpdate/{workOrderId}', [AdminController::class, 'WODailyUpdate'])->where('workOrderId', '.*')->middleware('auth', 'admin');

Route::post('admin/addWODailyUpdateDB/{workOrderId}', [AdminController::class, 'addWODailyUpdateDB'])->where('workOrderId', '.*')->middleware('auth', 'admin');

Route::post('/work-order/approve/{workOrderId}', [AdminController::class, 'approveWorkOrder'])->where('workOrderId', '.*')->name('work-order.approve');

Route::post('/work-order/decline/{workOrderId}', [AdminController::class, 'declineWorkOrder'])->where('workOrderId', '.*')->name('work-order.decline');

Route::post('/work-order/reset/{workOrderId}', [AdminController::class, 'resetWorkOrder'])->where('workOrderId', '.*')->name('work-order.reset');

Route::post('/work-order/completed/{workOrderId}', [AdminController::class, 'completeWorkOrder'])->where('workOrderId', '.*')->name('work-order.completed');

Route::post('admin/downloadWOInvoice/{workOrderId}', [AdminController::class, 'downloadWOInvoice'])->where('workOrderId', '.*')->middleware('auth', 'admin');






// Material Issue

Route::get('admin/issue', [AdminController::class, 'issue'])->middleware('auth', 'admin');

Route::get('admin/addIssue', [AdminController::class, 'addIssue'])->middleware('auth', 'admin');

Route::get('admin/editIssue', [AdminController::class, 'editIssue'])->where('issueId', '.*')->middleware('auth', 'admin');

Route::post('admin/addIssueDB', [AdminController::class, 'addIssueDB'])->middleware('auth', 'admin');

Route::post('admin/updateIssueDB/{issueId}', [AdminController::class, 'updateIssueDB'])->where('issueId', '.*')->middleware('auth', 'admin');

Route::post('admin/deleteIssue/{issueId}', [AdminController::class, 'deleteIssue'])->where('issueId', '.*')->middleware('auth', 'admin');

Route::get('admin/viewIssue/{issueId}', [AdminController::class, 'viewIssue'])->where('issueId', '.*')->middleware('auth', 'admin');

Route::post('admin/downloadIssueInvoice/{issueId}', [AdminController::class, 'downloadIssueInvoice'])->where('issueId', '.*')->middleware('auth', 'admin');







// User login routes __________________________________________________________________________________________________


Route::get('user/dashboard', [AdminController::class, 'dashboard'])->middleware('auth', 'web');


// Project Category User_______________________________________________________________________________________________

Route::get('user/projectCategory', [AdminController::class, 'projectCategory'])->middleware('auth', 'web');

Route::get('user/addProjectCategory', [AdminController::class, 'addProjectCategory'])->middleware('auth', 'web');

Route::get('user/editProjectCategory/{projectCategoryId}', [AdminController::class, 'editProjectCategory'])->where('projectCategoryId', '.*')->middleware('auth', 'web');

Route::post('user/addProjectCategoryDB', [AdminController::class, 'addProjectCategoryDB'])->middleware('auth', 'web');

Route::post('user/updateProjectCategoryDB/{projectCategoryId}', [AdminController::class, 'updateProjectCategoryDB'])->where('projectCategoryId', '.*')->middleware('auth', 'web');

Route::post('user/deleteProjectCategory/{projectCategoryId}', [AdminController::class, 'deleteProjectCategory'])->where('projectCategoryId', '.*')->middleware('auth', 'web');



// Project Details Admin______________________________________________________________________________________________


Route::get('user/projectDetails', [AdminController::class, 'projectDetails'])->middleware('auth', 'web');

Route::get('user/addProjectDetails', [AdminController::class, 'addProjectDetails'])->middleware('auth', 'web');

Route::get('user/editProjectDetails/{projectId}', [AdminController::class, 'editProjectDetails'])->where('projectId', '.*')->middleware('auth', 'web');

Route::post('user/addProjectDetailsDB', [AdminController::class, 'addProjectDetailsDB'])->middleware('auth', 'web');

Route::post('user/UpdateProjectDetailsDB/{projectId}', [AdminController::class, 'UpdateProjectDetailsDB'])->where('projectId', '.*')->middleware('auth', 'web');

Route::post('user/deleteProjectDetails/{projectId}', [AdminController::class, 'deleteProjectDetails'])->where('projectId', '.*')->middleware('auth', 'web');




// Item Category Admin________________________________________________________________________________________________


Route::get('user/itemCategory', [AdminController::class, 'itemCategory'])->middleware('auth', 'web');

Route::get('user/addCategory', [AdminController::class, 'addCategory'])->middleware('auth', 'web');

Route::get('user/editCategory/{itemCategoryId}', [AdminController::class, 'editCategory'])->where('itemCategoryId', '.*')->middleware('auth', 'web');

Route::post('user/addCategoryDB', [AdminController::class, 'addCategoryDB'])->middleware('auth', 'web');

Route::post('user/updateCategoryDB/{itemCategoryId}', [AdminController::class, 'updateCategoryDB'])->where('itemCategoryId', '.*')->middleware('auth', 'web');

Route::post('user/deleteCategory/{itemCategoryId}', [AdminController::class, 'deleteCategory'])->where('itemCategoryId', '.*')->middleware('auth', 'web');



// Item Admin___________________________________________________________________________________________________________

Route::get('user/item', [AdminController::class, 'item'])->middleware('auth', 'web');

Route::get('user/addItem', [AdminController::class, 'addItem'])->middleware('auth', 'web');

Route::get('user/editItem/{itemId}', [AdminController::class, 'editItem'])->where('itemId', '.*')->middleware('auth', 'web');

Route::post('user/addItemDB', [AdminController::class, 'addItemDB'])->middleware('auth', 'web');

Route::post('user/updateItemDB/{itemId}', [AdminController::class, 'updateItemDB'])->where('itemId', '.*')->middleware('auth', 'web');

Route::post('user/deleteItem/{itemId}', [AdminController::class, 'deleteItem'])->where('itemId', '.*')->middleware('auth', 'web');


// Employee Admin_____________________________________________________________________________________________________

Route::get('user/employee', [AdminController::class, 'employee'])->middleware('auth', 'web');

Route::get('user/addEmployee', [AdminController::class, 'addEmployee'])->middleware('auth', 'web');

Route::get('user/editEmployee/{employeeId}', [AdminController::class, 'editEmployee'])->where('employeeId', '.*')->middleware('auth', 'web');

Route::post('user/addEmployeeDB', [AdminController::class, 'addEmployeeDB'])->middleware('auth', 'web');

Route::post('user/updateEmployeeDB/{employeeId}', [AdminController::class, 'updateEmployeeDB'])->where('employeeId', '.*')->middleware('auth', 'web');

Route::post('user/deleteEmployee/{employeeId}', [AdminController::class, 'deleteEmployee'])->where('employeeId', '.*')->middleware('auth', 'web');


// Expenses Category Admin_____________________________________________________________________________________________________


Route::get('user/expensesCategory', [AdminController::class, 'expensesCategory'])->middleware('auth', 'web');

Route::get('user/addExpensesCategory', [AdminController::class, 'addExpensesCategory'])->middleware('auth', 'web');

Route::get('user/editExpensesCategory/{expensesCategoryId}', [AdminController::class, 'editExpensesCategory'])->where('expensesCategoryId', '.*')->middleware('auth', 'web');

Route::post('user/addExpensesCategoryDB', [AdminController::class, 'addExpensesCategoryDB'])->middleware('auth', 'web');

Route::post('user/updateExpensesCategoryDB/{expensesCategoryId}', [AdminController::class, 'updateExpensesCategoryDB'])->where('expensesCategoryId', '.*')->middleware('auth', 'web');

Route::post('user/deleteExpensesCategory/{expensesCategoryId}', [AdminController::class, 'deleteExpensesCategory'])->where('expensesCategoryId', '.*')->middleware('auth', 'web');


// Expense Admin_____________________________________________________________________________________________________

Route::get('user/expenses', [AdminController::class, 'expenses'])->middleware('auth', 'web');

Route::get('user/addExpenses', [AdminController::class, 'addExpenses'])->middleware('auth', 'web');

Route::get('user/editExpenses/{expensesId}', [AdminController::class, 'editExpenses'])->where('expensesId', '.*')->middleware('auth', 'web');

Route::post('user/addExpensesDB', [AdminController::class, 'addExpensesDB'])->middleware('auth', 'web');

Route::post('user/updateExpensesDB/{expensesId}', [AdminController::class, 'updateExpensesDB'])->where('expensesId', '.*')->middleware('auth', 'web');

Route::post('user/deleteExpenses/{expensesId}', [AdminController::class, 'deleteExpenses'])->where('expensesId', '.*')->middleware('auth', 'web');


// PettyCashExpenses Admin_____________________________________________________________________________________________________


Route::get('user/pettyCashExpenses', [AdminController::class, 'pettyCashExpenses'])->middleware('auth', 'web');

Route::get('user/addPettyCashExpenses', [AdminController::class, 'addPettyCashExpenses'])->middleware('auth', 'web');

Route::get('user/editPettyCashExpenses/{pettyCashId}', [AdminController::class, 'editPettyCashExpenses'])->where('pettyCashId', '.*')->middleware('auth', 'web');

Route::post('user/addPettyCashExpensesDB', [AdminController::class, 'addPettyCashExpensesDB'])->middleware('auth', 'web');

Route::post('user/updatePettyCashExpensesDB/{pettyCashId}', [AdminController::class, 'updatePettyCashExpensesDB'])->where('pettyCashId', '.*')->middleware('auth', 'web');

Route::post('user/deletePettyCashExpenses/{pettyCashId}', [AdminController::class, 'deletePettyCashExpenses'])->where('pettyCashId', '.*')->middleware('auth', 'web');



// Supplier______________________________________________________________________________________________________________


Route::get('user/supplier', [AdminController::class, 'supplier'])->middleware('auth', 'web');

Route::get('user/addSupplier', [AdminController::class, 'addSupplier'])->middleware('auth', 'web');

Route::get('user/editSupplier/{supplierId}', [AdminController::class, 'editSupplier'])->where('supplierId', '.*')->middleware('auth', 'web');

Route::post('user/addSupplierDB', [AdminController::class, 'addSupplierDB'])->middleware('auth', 'web');

Route::post('user/updateSupplierDB/{supplierId}', [AdminController::class, 'updateSupplierDB'])->where('supplierId', '.*')->middleware('auth', 'web');

Route::post('user/deleteSupplier/{supplierId}', [AdminController::class, 'deleteSupplier'])->where('supplierId', '.*')->middleware('auth', 'web');


//Supplier Payment_____________________________________________________________________________________________________


Route::get('user/supplierPayment', [AdminController::class, 'supplierPayment'])->middleware('auth', 'web');

Route::get('user/addSupplierPayment', [AdminController::class, 'addSupplierPayment'])->middleware('auth', 'web');

Route::get('user/editSupplierPayment/{supplierPaymentId}', [AdminController::class, 'editSupplierPayment'])->where('supplierPaymentId', '.*')->middleware('auth', 'web');

Route::post('user/addSupplierPaymentDB', [AdminController::class, 'addSupplierPaymentDB'])->middleware('auth', 'web');

Route::post('user/updateSupplierPaymentDB/{supplierPaymentId}', [AdminController::class, 'updateSupplierPaymentDB'])->where('supplierPaymentId', '.*')->middleware('auth', 'web');

Route::post('user/deleteSupplierPayment/{supplierPaymentId}', [AdminController::class, 'deleteSupplierPayment'])->where('supplierPaymentId', '.*')->middleware('auth', 'web');


// ProjectIncome Admin___________________________________________________________________________________________________

Route::get('user/projectIncome', [AdminController::class, 'projectIncome'])->middleware('auth', 'web');

Route::get('user/addProjectIncome', [AdminController::class, 'addProjectIncome'])->middleware('auth', 'web');

Route::get('user/editProjectIncome/{projectIncomeId}', [AdminController::class, 'editProjectIncome'])->where('projectIncomeId', '.*')->middleware('auth', 'web');

Route::post('user/addProjectIncomeDB', [AdminController::class, 'addProjectIncomeDB'])->middleware('auth', 'web');

Route::post('user/updateProjectIncomeDB/{projectIncomeId}', [AdminController::class, 'updateProjectIncomeDB'])->where('projectIncomeId', '.*')->middleware('auth', 'web');

Route::post('user/deleteProjectIncome/{projectIncomeId}', [AdminController::class, 'deleteProjectIncome'])->where('projectIncomeId', '.*')->middleware('auth', 'web');



// Purchase Request______________________________________________________________________________________________________

Route::get('user/purchaseRequest', [AdminController::class, 'purchaseRequest'])->middleware('auth', 'web');

Route::get('user/addPurchaseRequest', [AdminController::class, 'addPurchaseRequest'])->middleware('auth', 'web');

Route::get('user/editPurchaseRequest/{purchaseRequestId}', [AdminController::class, 'editPurchaseRequest'])->where('purchaseRequestId', '.*')->middleware('auth', 'web');

Route::post('user/addPurchaseRequestDB', [AdminController::class, 'addPurchaseRequestDB'])->middleware('auth', 'web');

Route::post('user/updatePurchaseRequestDB/{purchaseRequestId}', [AdminController::class, 'updatePurchaseRequestDB'])->where('purchaseRequestId', '.*')->middleware('auth', 'web');

Route::post('user/deletePurchaseRequest/{purchaseRequestId}', [AdminController::class, 'deletePurchaseRequest'])->where('purchaseRequestId', '.*')->middleware('auth', 'web');

Route::get('user/viewPurchaseRequest/{purchaseRequestId}', [AdminController::class, 'viewPurchaseRequest'])->where('purchaseRequestId', '.*')->middleware('auth', 'web');

Route::post('/purchase-request/approve/{purchaseRequestId}', [AdminController::class, 'approvePurchaseRequest'])->where('purchaseRequestId', '.*')->name('purchase-request.approve');

Route::post('/purchase-request/decline/{purchaseRequestId}', [AdminController::class, 'declinePurchaseRequest'])->where('purchaseRequestId', '.*')->name('purchase-request.decline');

Route::post('/purchase-request/reset/{purchaseRequestId}', [AdminController::class, 'resetPurchaseRequest'])->where('purchaseRequestId', '.*')->name('purchase-request.reset');

Route::post('/user/downloadPRInvoice/{purchaseRequestId}', [AdminController::class, 'downloadPRInvoice'])->where('purchaseRequestId', '.*')->middleware('auth', 'web');



// Purchase Order_____________________________________________________________________________________________________

Route::get('user/purchaseOrder', [AdminController::class, 'purchaseOrder'])->middleware('auth', 'web');

Route::get('user/addPurchaseOrder', [AdminController::class, 'addPurchaseOrder'])->middleware('auth', 'web');

Route::post('/fetch-purchase-request', [AdminController::class, 'fetchPurchaseRequestDetails'])->name('fetch.purchase.request');

Route::get('user/editPurchaseOrder', [AdminController::class, 'editPurchaseOrder'])->middleware('auth', 'web');

Route::post('user/addPurchaseOrderDB', [AdminController::class, 'addPurchaseOrderDB'])->middleware('auth', 'web');

Route::post('user/updatePurchaseOrderDB/{purchaseOrderId}', [AdminController::class, 'updatePurchaseOrderDB'])->where('purchaseOrderId', '.*')->middleware('auth', 'web');

Route::post('user/deletePurchaseOrder/{purchaseOrderId}', [AdminController::class, 'deletePurchaseOrder'])->where('purchaseOrderId', '.*')->middleware('auth', 'web');

Route::get('user/viewPurchaseOrder/{purchaseOrderId}', [AdminController::class, 'viewPurchaseOrder'])->where('purchaseOrderId', '.*')->middleware('auth', 'web');

Route::post('/purchase-order/approve/{purchaseOrderId}', [AdminController::class, 'approvePurchaseOrder'])->where('purchaseOrderId', '.*')->name('purchase-order.approve');

Route::post('/purchase-order/decline/{purchaseOrderId}', [AdminController::class, 'declinePurchaseOrder'])->where('purchaseOrderId', '.*')->name('purchase-order.decline');

Route::post('/purchase-order/reset/{purchaseOrderId}', [AdminController::class, 'resetPurchaseOrder'])->where('purchaseOrderId', '.*')->name('purchase-order.reset');

Route::post('/user/downloadPOInvoice/{purchaseOrderId}', [AdminController::class, 'downloadPOInvoice'])->where('purchaseOrderId', '.*')->middleware('auth', 'web');


// Goods Received Note__________________________________________________________________________________________________

Route::get('user/goodsReceivedNote', [AdminController::class, 'goodsReceivedNote'])->middleware('auth', 'web');

Route::get('user/addGoodsReceivedNote', [AdminController::class, 'addGoodsReceivedNote'])->middleware('auth', 'web');

Route::post('/fetch-purchase-order', [AdminController::class, 'fetchPurchaseOrderDetails'])->name('fetch.purchase.order');

Route::get('user/editGoodsReceivedNote', [AdminController::class, 'editGoodsReceivedNote'])->middleware('auth', 'web');

Route::post('user/addGoodsReceivedNoteDB', [AdminController::class, 'addGoodsReceivedNoteDB'])->middleware('auth', 'web');

Route::post('user/updateGoodsReceivedNoteDB/{grnId}', [AdminController::class, 'updateGoodsReceivedNoteDB'])->where('grnId', '.*')->middleware('auth', 'web');

Route::post('user/deleteGoodsReceivedNote/{grnId}', [AdminController::class, 'deleteGoodsReceivedNote'])->where('grnId', '.*')->middleware('auth', 'web');

Route::get('user/viewGoodsReceivedNote/{grnId}', [AdminController::class, 'viewGoodsReceivedNote'])->where('grnId', '.*')->middleware('auth', 'web');

Route::post('/user/downloadGRNInvoice/{grnId}', [AdminController::class, 'downloadGRNInvoice'])->where('grnId', '.*')->middleware('auth', 'web');

// Route::post('/goods-received-note/approve/{grnId}', [AdminController::class, 'approveGoodsReceivedNote'])->name('goods-received-note.approve');

// Route::post('/goods-received-note/decline/{grnId}', [AdminController::class, 'declineGoodsReceivedNote'])->name('goods-received-note.decline');

// Route::post('/goods-received-note/reset/{grnId}', [AdminController::class, 'resetGoodsReceivedNote'])->name('goods-received-note.reset');



// Work Order____________________________________________________________________________________________________________

Route::get('user/workOrder', [AdminController::class, 'workOrder'])->middleware('auth', 'web');

Route::get('user/addWorkOrder', [AdminController::class, 'addWorkOrder'])->middleware('auth', 'web');

Route::get('user/editWorkOrder/{workOrderId}', [AdminController::class, 'editWorkOrder'])->where('workOrderId', '.*')->middleware('auth', 'web');

Route::post('user/addWorkOrderDB', [AdminController::class, 'addWorkOrderDB'])->middleware('auth', 'web');

Route::post('user/updateWorkOrderDB/{workOrderId}', [AdminController::class, 'updateWorkOrderDB'])->where('workOrderId', '.*')->middleware('auth', 'web');

Route::post('user/deleteWorkOrder/{workOrderId}', [AdminController::class, 'deleteWorkOrder'])->where('workOrderId', '.*')->middleware('auth', 'web');

Route::get('user/viewWorkOrder/{workOrderId}', [AdminController::class, 'viewWorkOrder'])->where('workOrderId', '.*')->middleware('auth', 'web');

Route::get('user/WODailyUpdate/{workOrderId}', [AdminController::class, 'WODailyUpdate'])->where('workOrderId', '.*')->middleware('auth', 'web');

Route::post('user/addWODailyUpdateDB/{workOrderId}', [AdminController::class, 'addWODailyUpdateDB'])->where('workOrderId', '.*')->middleware('auth', 'web');

Route::post('/work-order/approve/{workOrderId}', [AdminController::class, 'approveWorkOrder'])->where('workOrderId', '.*')->name('work-order.approve');

Route::post('/work-order/decline/{workOrderId}', [AdminController::class, 'declineWorkOrder'])->where('workOrderId', '.*')->name('work-order.decline');

Route::post('/work-order/reset/{workOrderId}', [AdminController::class, 'resetWorkOrder'])->where('workOrderId', '.*')->name('work-order.reset');

Route::post('user/downloadWOInvoice/{workOrderId}', [AdminController::class, 'downloadWOInvoice'])->where('workOrderId', '.*')->middleware('auth', 'web');



// Material Issue_______________________________________________________________________________________________________

Route::get('user/issue', [AdminController::class, 'issue'])->middleware('auth', 'web');

Route::get('user/addIssue', [AdminController::class, 'addIssue'])->middleware('auth', 'web');

Route::get('user/editIssue', [AdminController::class, 'editIssue'])->where('issueId', '.*')->middleware('auth', 'web');

Route::post('user/addIssueDB', [AdminController::class, 'addIssueDB'])->middleware('auth', 'web');

Route::post('user/updateIssueDB/{issueId}', [AdminController::class, 'updateIssueDB'])->where('issueId', '.*')->middleware('auth', 'web');

Route::post('user/deleteIssue/{issueId}', [AdminController::class, 'deleteIssue'])->where('issueId', '.*')->middleware('auth', 'web');

Route::get('user/viewIssue/{issueId}', [AdminController::class, 'viewIssue'])->where('issueId', '.*')->middleware('auth', 'web');

Route::post('user/downloadIssueInvoice/{issueId}', [AdminController::class, 'downloadIssueInvoice'])->where('issueId', '.*')->middleware('auth', 'web');







// Stock login routes____________________________________________________________________________________________________

Route::get('stock/dashboard', [AdminController::class, 'dashboard'])->middleware('auth', 'stock');



// Project Details Admin

Route::get('stock/projectDetails', [AdminController::class, 'projectDetails'])->middleware('auth', 'stock');

Route::get('stock/addProjectDetails', [AdminController::class, 'addProjectDetails'])->middleware('auth', 'stock');

Route::get('stock/editProjectDetails/{projectId}', [AdminController::class, 'editProjectDetails'])->where('projectId', '.*')->middleware('auth', 'stock');

Route::post('stock/addProjectDetailsDB', [AdminController::class, 'addProjectDetailsDB'])->middleware('auth', 'stock');

Route::post('stock/UpdateProjectDetailsDB/{projectId}', [AdminController::class, 'UpdateProjectDetailsDB'])->where('projectId', '.*')->middleware('auth', 'stock');

Route::post('stock/deleteProjectDetails/{projectId}', [AdminController::class, 'deleteProjectDetails'])->where('projectId', '.*')->middleware('auth', 'stock');















