<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Arr;
use App\Models\expenses;
use App\Models\expenses_category;
use App\Models\item_category;
use App\Models\petty_cash_expenses;
use App\Models\project_details;
use App\Models\project_categories;
use App\Models\project_income;
use App\Models\item;
use App\Models\item_batches;
use App\Models\employees;
use App\Models\supplier;
use App\Models\supplier_payment;
use App\Models\purchase_request;
use App\Models\purchase_request_item;
use App\Models\purchase_order;
use App\Models\purchase_order_item;
use App\Models\goods_received_note;
use App\Models\goods_received_note_item;
use App\Models\work_order;
use App\Models\work_order_item;
use App\Models\work_order_progress;
use App\Models\work_order_progress_items;
use App\Models\work_order_progress__employee;
use App\Models\issue;
use App\Models\issue_item;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;


class AdminController extends Controller 
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }



    // Project Details Controller

    public function projectDetails(Request $request){

        // Get the search term from the request
        $search = $request->get('search');

        $query = DB::table('project_details')
        ->where('project_details.deleted', false)
        ->join('project_categories', 'project_details.projectCategoryId', '=', 'project_categories.projectCategoryId')
        ->select(
            'project_details.*', 
            'project_categories.projectCategoryName as category_name'
        );

        // If there is a search term, apply the search condition
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('project_details.projectName', 'like', '%' . $search . '%')
                ->orWhere('projectId', 'like', '%' . $search . '%')
                ->orWhere('clientName', 'like', '%' . $search . '%')
                ->orWhere('clientContact', 'like', '%' . $search . '%')
                ->orWhere('description', 'like', '%' . $search . '%')
                ->orWhere('clientAddressStreet', 'like', '%' . $search . '%')
                ->orWhere('clientAddressCity', 'like', '%' . $search . '%')
                ->orWhere('clientAddressPostalCode', 'like', '%' . $search . '%')
                ->orWhere('project_categories.projectCategoryName', 'like', '%' . $search . '%');
            });
        }

        // Execute the query and get the results
        $projectDetail = $query->get();

        // Pass the project details to the view
        return view('admin.projectDetails', compact('projectDetail'));

    }

    public function addProjectDetails(){

        // $projectID = project_details::latest('projectId')->first();
        // $nextID = $projectID ? $projectID->projectId + 1 : '';

        $projectCategory = DB::table('project_categories')
        ->where('deleted', false) // Only fetch non-deleted suppliers
        ->get();


        return view('admin.addProjectDetails',compact('projectCategory'));
    }


    public function editProjectDetails($projectId){

        $decodedId = urldecode($projectId);

        $projectDetail = DB::table('project_details')
        ->join('project_categories', 'project_details.projectCategoryId', '=', 'project_categories.projectCategoryId')
        ->select(
            'project_details.*',
            'project_categories.projectCategoryName  as category_name'
        )
        ->where('project_details.projectId', $decodedId ) // Fetch the expense by its ID
        ->first();

        $projectCategory = DB::table('project_categories')
        ->where('deleted', false) // Only fetch non-deleted suppliers
        ->get();
        
        return view('admin.editProjectDetails',compact('projectDetail','projectCategory'));

        // $projectDetail = project_details::find($projectId);
        
        // return view('admin.editProjectDetails',compact('projectDetail')); 
        
    }


    public function addProjectDetailsDB(Request $request){
        
        // Validate the data before saving
        $validatedData = $request->validate([
            'project_id' => ['required', 'string', 'max:255', 'unique:project_details,projectId'],
            'project_name' => ['required', 'string', 'max:255', 'unique:project_details,projectName'],
            'project_category_id' => ['required', 'string', 'max:255', 'exists:project_categories,projectCategoryId'],
            'client_name' => ['required', 'string', 'max:255'],
            'contact_number' => ['required', 'regex:/^[0-9]{10,15}$/'], // Ensures the phone number is between 10-15 digits
            'description' => ['string', 'max:255', 'nullable'],
            'client_address_street' => ['required', 'string', 'max:255'],
            'client_address_city' => ['required', 'string', 'max:255'],
            'client_address_postal_code' => ['required', 'string', 'max:10'],
        ]);


        $data = new project_details;

        $data->projectId = $validatedData['project_id'];
        $data->projectName = $validatedData['project_name'];
        $data->projectCategoryId = $validatedData['project_category_id'];
        $data->clientName = $validatedData['client_name'];
        $data->clientContact = $validatedData['contact_number'];
        $data->description = $validatedData['description'];
        $data->clientAddressStreet = $validatedData['client_address_street'];
        $data->clientAddressCity = $validatedData['client_address_city'];
        $data->clientAddressPostalCode = $validatedData['client_address_postal_code'];
    
        $data->save();


        toastr()->closeButton()->success('Project Details Added Successfully');


        return redirect(Auth::user()->usertype . '/projectDetails');

        
    }

    public function UpdateProjectDetailsDB(Request $request,$projectId){

        // Validate the data before saving
        $validatedData = $request->validate([
            'project_id' => ['required', 'string', 'max:255', Rule::unique('project_details', 'projectId')->ignore($projectId, 'projectId')],
            'project_name' => ['required', 'string', 'max:255'],
            'project_category_id' => ['required', 'string', 'max:255', 'exists:project_categories,projectCategoryId'],
            'client_name' => ['required', 'string', 'max:255'],
            'contact_number' => ['required', 'regex:/^[0-9]{10,15}$/'], // Ensures the phone number is between 10-15 digits
            'description' => ['string', 'max:255', 'nullable'],
            'client_address_street' => ['required', 'string', 'max:255'],
            'client_address_city' => ['required', 'string', 'max:255'],
            'client_address_postal_code' => ['required', 'string', 'max:10'],
        ]);

        $data = project_details::find($projectId);

        
        $data->projectId = $validatedData['project_id'];
        $data->projectName = $validatedData['project_name'];
        $data->projectCategoryId = $validatedData['project_category_id'];
        $data->clientName = $validatedData['client_name'];
        $data->clientContact = $validatedData['contact_number'];
        $data->description = $validatedData['description'];
        $data->clientAddressStreet = $validatedData['client_address_street'];
        $data->clientAddressCity = $validatedData['client_address_city'];
        $data->clientAddressPostalCode = $validatedData['client_address_postal_code'];

        $data->save();

        toastr()->closeButton()->success('Project Details Updated Successfully');

        return redirect(Auth::user()->usertype . '/projectDetails');

    }

    public function deleteProjectDetails(Request $request ,$projectId){

        $decodedId = urldecode($projectId);

        DB::table('project_details')
        ->where('projectId', $decodedId)
        ->update([
            'deleted' => true,
            'deletedBy' => $request->deletedBy, // Save the username in deletedBy
        ]);

        toastr()->closeButton()->success('Project Details Deleted Successfully');
 
        return redirect(Auth::user()->usertype . '/projectDetails');

    }



    // Project Category Controller


    public function projectCategory(Request $request){

        // Get the search term from the request
        $search = $request->get('search');

        // If there is a search term, filter the project details excluding soft-deleted ones
        if ($search) {
            $projectCategory = project_categories::where('deleted', false) // Exclude soft-deleted records
                ->where(function($query) use ($search) {
                    $query->where('projectCategoryId', 'like', '%' . $search . '%')
                        ->orWhere('projectCategoryName', 'like', '%' . $search . '%');
                })
                ->get();
        } else {
            // Otherwise, get all items excluding soft-deleted ones
            $projectCategory = project_categories::where('deleted', false)->get();
        }

        // Pass the items to the view
        return view('admin.projectCategory', compact('projectCategory'));
        
    }

    public function addProjectCategory(){

        return view('admin.addProjectCategory');

    }

    public function editProjectCategory($projectCategoryId){

        $decodedId = urldecode($projectCategoryId);
        $projectCategory = project_categories::find($decodedId);
        
        return view('admin.editProjectCategory',compact('projectCategory')); 
        
    }

    public function addProjectCategoryDB(Request $request){

        // Validate the data before saving
        $validatedData = $request->validate([
            'category_id' => ['required', 'string', 'max:255', 'unique:project_categories,projectCategoryId'],
            'category_name' => ['required', 'string', 'max:255', 'unique:project_categories,projectCategoryName'],
        ]);

        $data = new project_categories;

        $data->projectCategoryId = $validatedData['category_id'];
        $data->projectCategoryName = $validatedData['category_name'];

        $data->save();

        toastr()->closeButton()->success('Project Category Added Successfully');

        return redirect(Auth::user()->usertype . '/projectCategory');

    }

    public function updateProjectCategoryDB(Request $request,$projectCategoryId){

        // Validate the data before saving
        $validatedData = $request->validate([
            'category_id' => ['required', 'string', 'max:255', Rule::unique('project_categories', 'projectCategoryId')->ignore($projectCategoryId, 'projectCategoryId')],
            'category_name' => ['required', 'string', 'max:255'],
        ]);

        $data = project_categories::find($projectCategoryId);

        $data->projectCategoryId = $validatedData['category_id'];
        $data->projectCategoryName = $validatedData['category_name'];

        $data->save();

        toastr()->closeButton()->success('Project Category Updated Successfully');

        return redirect(Auth::user()->usertype . '/projectCategory');

    }

    public function deleteProjectCategory(Request $request ,$projectCategoryId){

        $decodedId = urldecode($projectCategoryId);

        DB::table('project_categories')
        ->where('projectCategoryId', $decodedId)
        ->update([
            'deleted' => true,
            'deletedBy' => $request->deletedBy, // Save the username in deletedBy
        ]);

        toastr()->closeButton()->success('Project Category Deleted Successfully');

        return redirect(Auth::user()->usertype . '/projectCategory');

    }




    // Item Category Controller


    public function itemCategory(Request $request){

        // Get the search term from the request
        $search = $request->get('search');

        // If there is a search term, filter the project details excluding soft-deleted ones
        if ($search) {
            $item = item_category::where('deleted', false) // Exclude soft-deleted records
                ->where(function($query) use ($search) {
                    $query->where('itemCategoryId', 'like', '%' . $search . '%')
                        ->orWhere('categoryName', 'like', '%' . $search . '%');
                })
                ->get();
        } else {
            // Otherwise, get all items excluding soft-deleted ones
            $item = item_category::where('deleted', false)->get();
        }

        // Pass the items to the view
        return view('admin.itemCategory', compact('item'));
        
    }

    public function addCategory(){

        
        // $ItemID = item_category::latest('itemCategoryId')->first();
        // $nextID = $ItemID ? $ItemID->itemCategoryId + 1 :  1;

        return view('admin.addCategory');
    }

    public function editCategory($itemCategoryId){

        $decodedId = urldecode($itemCategoryId);
        $item = item_category::find($decodedId);

        return view('admin.editCategory',compact('item'));
    }

    public function addCategoryDB(Request $request){

        // Validate the data before saving
        $validatedData = $request->validate([
            'category_id' => ['required', 'string', 'max:255', 'unique:item_categories,itemCategoryId'],
            'category_name' => ['required', 'string', 'max:255', 'unique:item_categories,categoryName'],
        ]);

        $data = new item_category;

        $data->itemCategoryId = $validatedData['category_id'];
        $data->categoryName = $validatedData['category_name'];

        $data->save();


        toastr()->closeButton()->success('Category Added Successfully');


        return redirect(Auth::user()->usertype . '/itemCategory');

    }

    public function updateCategoryDB(Request $request,$itemCategoryId){

        // Validate the data before saving
        $validatedData = $request->validate([
            'category_id' => ['required', 'string', 'max:255', Rule::unique('item_categories', 'itemCategoryId')->ignore($itemCategoryId, 'itemCategoryId')],
            'category_name' => ['required', 'string', 'max:255'],
        ]);

        $data = item_category::find($itemCategoryId);

        $data->itemCategoryId = $validatedData['category_id'];
        $data->categoryName = $validatedData['category_name'];

        $data->save();

        toastr()->closeButton()->success('Category Updated Successfully');


        return redirect(Auth::user()->usertype . '/itemCategory');

    }

    public function deleteCategory(Request $request ,$itemCategoryId){

        $decodedId = urldecode($itemCategoryId);
        
        DB::table('item_categories')
        ->where('itemCategoryId', $decodedId)
        ->update([
            'deleted' => true,
            'deletedBy' => $request->deletedBy, // Save the username in deletedBy
        ]);

        toastr()->closeButton()->success('Item Category Details Deleted Successfully');

 
        return redirect(Auth::user()->usertype . '/itemCategory');

    }


    // Employee Controller

    public function employee(Request $request){

        // Get the search term from the request
        $search = $request->get('search');

        // If there is a search term, filter the project details excluding soft-deleted ones
        if ($search) {
            $employee = employees::where('deleted', false) // Exclude soft-deleted records
                ->where(function($query) use ($search) {
                    $query->where('employeeId', 'like', '%' . $search . '%')
                        ->orWhere('employeeName', 'like', '%' . $search . '%')
                        ->orWhere('employeeGender', 'like', '%' . $search . '%')
                        ->orWhere('employeeDateOfBirth', 'like', '%' . $search . '%')
                        ->orWhere('employeeEmail', 'like', '%' . $search . '%')
                        ->orWhere('employeeContact', 'like', '%' . $search . '%')
                        ->orWhere('employeePosition', 'like', '%' . $search . '%')
                        ->orWhere('employeeAddressStreet', 'like', '%' . $search . '%')
                        ->orWhere('employeeAddressCity', 'like', '%' . $search . '%')
                        ->orWhere('employeeAddressPostalCode', 'like', '%' . $search . '%')
                        ->orWhere('employeeStatus', 'like', '%' . $search . '%');
                })
                ->get();
        } else {
            // Otherwise, get all items excluding soft-deleted ones
            $employee = employees::where('deleted', false)->get();
        }

        // Pass the items to the view
        return view('admin.employee', compact('employee'));

    }


    public function addEmployee(){

        return view('admin.addEmployee');
    }


    public function editEmployee($employeeId){

        $decodedId = urldecode($employeeId);
        $employee = employees::find($decodedId);

        $employee->employeeDateOfBirth = Carbon::parse($employee->employeeDateOfBirth);

        return view('admin.editEmployee',compact('employee'));
    }


    public function addEmployeeDB(Request $request){

        // Validate the data before saving
        $validatedData = $request->validate([
            'employee_id' => ['required', 'string', 'max:255', 'unique:employees,employeeId'],
            'employee_name' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'string', 'max:255'],
            'dob' => ['date', 'nullable'],
            'email' => ['string', 'max:255', 'nullable'],
            'phone' => ['required', 'regex:/^[0-9]{10,15}$/'],
            'employee_position' => ['string', 'max:255', 'nullable'],
            'street' => ['string', 'max:255', 'nullable'],
            'city' => ['string', 'max:255', 'nullable'],
            'postal_code' => ['string', 'max:255', 'nullable'],
            'status' => ['required', 'string', 'max:255'],
        ]);

        $data = new employees;

        $data->employeeId = $validatedData['employee_id'];
        $data->employeeName = $validatedData['employee_name'];
        $data->employeeGender = $validatedData['gender'];
        $data->employeeDateOfBirth = $validatedData['dob'];
        $data->employeeEmail = $validatedData['email'];
        $data->employeeContact = $validatedData['phone'];
        $data->employeePosition = $validatedData['employee_position'];
        $data->employeeAddressStreet = $validatedData['street'];
        $data->employeeAddressCity = $validatedData['city'];
        $data->employeeAddressPostalCode = $validatedData['postal_code'];
        $data->employeeStatus = $validatedData['status'];

        $data->save();

        toastr()->closeButton()->success('Employee Added Successfully');

        return redirect(Auth::user()->usertype . '/employee');
    }              
    

    public function updateEmployeeDB(Request $request, $employeeId){

        // Validate the data before saving
        $validatedData = $request->validate([
            'employee_id' => ['required', 'string', 'max:255', Rule::unique('employees', 'employeeId')->ignore($employeeId, 'employeeId')],
            'employee_name' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'string', 'max:255'],
            'dob' => ['date', 'nullable'],
            'email' => ['string', 'max:255', 'nullable'],
            'phone' => ['required', 'regex:/^[0-9]{10,15}$/'],
            'employee_position' => ['string', 'max:255', 'nullable'],
            'street' => ['string', 'max:255', 'nullable'],
            'city' => ['string', 'max:255', 'nullable'],
            'postal_code' => ['string', 'max:255', 'nullable'],
            'status' => ['required', 'string', 'max:255'],
        ]);

        $data = employees::find($employeeId);

        $data->employeeId = $validatedData['employee_id'];
        $data->employeeName = $validatedData['employee_name'];
        $data->employeeGender = $validatedData['gender'];
        $data->employeeDateOfBirth = $validatedData['dob'];
        $data->employeeEmail = $validatedData['email'];
        $data->employeeContact = $validatedData['phone'];
        $data->employeePosition = $validatedData['employee_position'];
        $data->employeeAddressStreet = $validatedData['street'];
        $data->employeeAddressCity = $validatedData['city'];
        $data->employeeAddressPostalCode = $validatedData['postal_code'];
        $data->employeeStatus = $validatedData['status'];

        $data->save();

        toastr()->closeButton()->success('Employee Updated Successfully');

        return redirect(Auth::user()->usertype . '/employee');
    }


    public function deleteEmployee($employeeId, Request $request){

        $decodedId = urldecode($employeeId);
        
        DB::table('employees')
        ->where('employeeId', $decodedId)
        ->update([
            'deleted' => true,
            'deletedBy' => $request->deletedBy, // Save the username in deletedBy
        ]);

        toastr()->closeButton()->success('Employee Details Deleted Successfully');

 
        return redirect(Auth::user()->usertype . '/employee');
    }



    // Expenses Category Controller


    public function expensesCategory(Request $request){

        // Get the search term from the request
        $search = $request->get('search');

        // If there is a search term, filter the project details excluding soft-deleted ones
        if ($search) {
            $expensesCategory = expenses_category::where('deleted', false) // Exclude soft-deleted records
                ->where(function($query) use ($search) {
                    $query->where('expensesCategoryId', 'like', '%' . $search . '%')
                        ->orWhere('categoryName', 'like', '%' . $search . '%');
                })
                ->get();
        } else {
            // Otherwise, get all items excluding soft-deleted ones
            $expensesCategory = expenses_category::where('deleted', false)->get();
        }

        // Pass the items to the view
        return view('admin.expensesCategory', compact('expensesCategory'));

    }


    public function addExpensesCategory(){

        // $ExpensesCategoryID = expenses_category::latest('expensesCategoryId')->first();
        // $nextID = $ExpensesCategoryID ? $ExpensesCategoryID->expensesCategoryId + 1 :  1;

        return view('admin.addExpensesCategory');
    }

    public function editExpensesCategory($expensesCategoryId){

        $decodedId = urldecode($expensesCategoryId);

        $expensesCategory = expenses_category::find($decodedId);

        return view('admin.editExpensesCategory',compact('expensesCategory'));
    }


    public function addExpensesCategoryDB(Request $request){
        
        // Validate the data before saving
        $validatedData = $request->validate([
            'expenses_category_id' => ['required', 'string', 'max:255', 'unique:expenses_categories,expensesCategoryId'],
            'expenses_category_name' => ['required', 'string', 'max:255', 'unique:expenses_categories,categoryName'],
        ]);

        $data = new expenses_category;

        $data->expensesCategoryId = $validatedData['expenses_category_id'];
        $data->categoryName = $validatedData['expenses_category_name'];

        $data->save();


        toastr()->closeButton()->success('Category Added Successfully');


        return redirect(Auth::user()->usertype . '/expensesCategory');
    }

    public function updateExpensesCategoryDB(Request $request,$expensesCategoryId){

        // Validate the data before saving
        $validatedData = $request->validate([
            'expenses_category_id' => ['required', 'string', 'max:255', Rule::unique('expenses_categories', 'expensesCategoryId')->ignore($expensesCategoryId, 'expensesCategoryId')],
            'expenses_category_name' => ['required', 'string', 'max:255'],
        ]);

        $data = expenses_category::find($expensesCategoryId);

        $data->expensesCategoryId = $validatedData['expenses_category_id'];
        $data->categoryName = $validatedData['expenses_category_name'];

        $data->save();

        toastr()->closeButton()->success('Category Updated Successfully');


        return redirect(Auth::user()->usertype . '/expensesCategory');

    }


    public function deleteExpensesCategory(Request $request ,$expensesCategoryId){

        $decodedId = urldecode($expensesCategoryId);
        
        DB::table('expenses_categories')
        ->where('expensesCategoryId', $decodedId)
        ->update([
            'deleted' => true,
            'deletedBy' => $request->deletedBy, // Save the username in deletedBy
        ]);

        toastr()->closeButton()->success('Expenses Category Details Deleted Successfully');

 
        return redirect(Auth::user()->usertype . '/expensesCategory');

    }



    // Expenses Controller


    public function expenses(Request $request){
        // Get the search term from the request
        $search = $request->get('search');

        // Query to retrieve expenses with related categories and project details
        $query = DB::table('expenses')
            ->where('expenses.deleted', false) // Exclude soft-deleted records
            ->join('expenses_categories', 'expenses.expensesCategoryId', '=', 'expenses_categories.expensesCategoryId')
            ->join('project_details', 'expenses.projectId', '=', 'project_details.projectId') // Join with the project table
            ->select(
                'expenses.*', 
                'expenses_categories.categoryName as category_name', 
                'project_details.projectName as project_name', // Assuming your project table has a column 'projectName'
                'project_details.projectId as project_id'
            )
            ->orderBy('expenses.created_at', 'desc');

        // If there is a search term, apply the search condition
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('expenses.expensesId', 'like', '%' . $search . '%')
                ->orWhere('expenses.description', 'like', '%' . $search . '%')
                ->orWhere('expenses_categories.categoryName', 'like', '%' . $search . '%')
                ->orWhere('project_details.projectName', 'like', '%' . $search . '%')
                ->orWhere('project_details.projectId', 'like', '%' . $search . '%');
            });
        }

        // Execute the query and get the results
        $expenses = $query->get();

        // Pass the results to the view
        return view('admin.expenses', compact('expenses'));
    }


    public function addExpenses(){

        // $ExpensesID = expenses::latest('expensesId')->first();
        // $nextID = $ExpensesID ? $ExpensesID->expensesId  + 1 :  1;

        $expensesCategory = DB::table('expenses_categories')
        ->where('deleted', false) // Only fetch non-deleted suppliers
        ->get();

        $projectName = DB::table('project_details')
        ->where('deleted', false) // Only fetch non-deleted suppliers
        ->get();


        return view('admin.addExpenses',compact('expensesCategory','projectName'));

    }

    public function editExpenses($expensesId){

        $decodedId = urldecode($expensesId);

        $expense = DB::table('expenses')
        ->join('expenses_categories', 'expenses.expensesCategoryId', '=', 'expenses_categories.expensesCategoryId')
        ->join('project_details', 'expenses.projectId', '=', 'project_details.projectId')
        ->select(
            'expenses.*',
            'expenses_categories.categoryName as category_name',
            'project_details.projectName as project_name'
        )
        ->where('expenses.expensesId', $decodedId) // Fetch the expense by its ID
        ->first();

        $expense->date = Carbon::parse($expense->date);

        $categories = DB::table('expenses_categories') // Get all expense categories
        ->where('deleted', false) // Only fetch non-deleted suppliers
        ->get();

        $projects = DB::table('project_details') // Get all projects
        ->where('deleted', false) // Only fetch non-deleted suppliers
        ->get();

        return view('admin.editExpenses',compact('expense','categories','projects'));

    }

    public function addExpensesDB(Request $request){
        // Validate the data before saving
        $validatedData = $request->validate([
            'expenses_id' => ['required', 'string', 'max:255', 'unique:expenses,expensesId'],
            'expenses_category' => ['required', 'string', 'max:255', 'exists:expenses_categories,expensesCategoryId'], // Now the category ID
            'project_id' => ['required', 'string', 'max:255', 'exists:project_details,projectId'],
            // 'project_name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
            'expense_date' => ['required', 'date'],
            'voucher_number' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'string', 'max:255'],
        ]);
    
        $data = new expenses;
    
        $data->expensesId = $validatedData['expenses_id'];
        $data->expensesCategoryId = $validatedData['expenses_category']; // Now the category ID
        $data->projectId = $validatedData['project_id'];
        // $data->projectName = $validatedData['project_name'];
        $data->description = $validatedData['description'];
        $data->date = $validatedData['expense_date'];
        $data->voucherNo = $validatedData['voucher_number']; 
        $data->amount = $validatedData['amount']; 
    
        $data->save();
    
        toastr()->closeButton()->success('Expenses Added Successfully');
    
        return redirect(Auth::user()->usertype . '/expenses');
    }
    


    public function updateExpensesDB(Request $request,$expensesId){

        // Validate the data before saving
        $validatedData = $request->validate([
            'expenses_id' => ['required', 'string', 'max:255', Rule::unique('expenses', 'expensesId')->ignore($expensesId, 'expensesId')],
            'expenses_category' => ['required', 'string', 'max:255', 'exists:expenses_categories,expensesCategoryId'],
            'project_id' => ['required', 'string', 'max:255', 'exists:project_details,projectId'],
            // 'project_name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
            'expense_date' => ['required', 'date'],
            'voucher_number' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'string', 'max:255'],
        ]);

        $data = expenses::find($expensesId);

        $data->expensesId = $validatedData['expenses_id'];
        $data->expensesCategoryId = $validatedData['expenses_category'];
        $data->projectId = $validatedData['project_id'];
        // $data->projectName = $validatedData['project_name'];
        $data->description = $validatedData['description'];
        $data->date = $validatedData['expense_date'];
        $data->voucherNo = $validatedData['voucher_number']; 
        $data->amount = $validatedData['amount'];

        $data->save();

        toastr()->closeButton()->success('Expenses Updated Successfully');

        return redirect(Auth::user()->usertype . '/expenses');

    }


    public function deleteExpenses(Request $request,$expensesId){

        $decodedId = urldecode($expensesId);

        DB::table('expenses')
        ->where('expensesId', $decodedId)
        ->update([
            'deleted' => true,
            'deletedBy' => $request->deletedBy, // Save the username in deletedBy
        ]);

        toastr()->closeButton()->success('Expenses Details Deleted Successfully');

        return redirect(Auth::user()->usertype . '/expenses');
    }



    // PettyCashExpenses Controller


    public function pettyCashExpenses(Request $request){
    
        // Get the search term from the request
        $search = $request->get('search');
            
        $query = DB::table('petty_cash_expenses')
            ->where('petty_cash_expenses.deleted', false)
            ->join('project_details', 'petty_cash_expenses.projectId', '=', 'project_details.projectId') // Join with the project table
            ->join('employees', 'petty_cash_expenses.employeeId', '=', 'employees.employeeId')
            ->select(
                'petty_cash_expenses.*', 
                'project_details.projectName as project_name', // Assuming your project table has a column 'projectName'
                'employees.employeeName as employee_name'
            )
            ->orderBy('petty_cash_expenses.created_at', 'desc');
        
        // If there is a search term, apply the search condition
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('petty_cash_expenses.pettyCashId', 'like', '%' . $search . '%')
                ->orWhere('petty_cash_expenses.date', 'like', '%' . $search . '%')
                ->orWhere('petty_cash_expenses.amount', 'like', '%' . $search . '%')
                ->orWhere('petty_cash_expenses.description', 'like', '%' . $search . '%')
                ->orWhere('project_details.projectName', 'like', '%' . $search . '%')
                ->orWhere('employees.employeeName', 'like', '%' . $search . '%');
            });
        }

        // Execute the query and get the results
        $pettyCashExpenses = $query->get();

        // Pass the results to the view
        return view('admin.pettyCashExpenses', compact('pettyCashExpenses'));

    }


    
    public function addPettyCashExpenses(){

        // $pettyCashExpensesID = petty_cash_expenses::latest('pettyCashId')->first();
        // $nextID = $pettyCashExpensesID ? $pettyCashExpensesID->pettyCashId  + 1 :  1;

        $projectName = DB::table('project_details')
        ->where('deleted', false) // Only fetch non-deleted suppliers
        ->get();

        $employees = DB::table('employees')
        ->where('deleted', false) // Only fetch non-deleted suppliers
        ->get();


        return view('admin.addPettyCashExpenses', compact('projectName', 'employees'));
    }

    public function editPettyCashExpenses($pettyCashId){

        $decodedId = urldecode($pettyCashId);

        $pettyCashExpenses = DB::table('petty_cash_expenses')
        ->join('project_details', 'petty_cash_expenses.projectId', '=', 'project_details.projectId')
        ->join('employees', 'petty_cash_expenses.employeeId', '=', 'employees.employeeId')
        ->select(
            'petty_cash_expenses.*',
            'project_details.projectName as project_name',
            'employees.employeeName as employee_name'
        )
        ->where('petty_cash_expenses.pettyCashId', $decodedId) // Fetch the expense by its ID
        ->first();

        $pettyCashExpenses->date = Carbon::parse($pettyCashExpenses->date);

        $projects = DB::table('project_details')
        ->where('deleted', false) // Only fetch non-deleted suppliers
        ->get();

        $employees = DB::table('employees')
        ->where('deleted', false) // Only fetch non-deleted suppliers
        ->get();

        return view('admin.editPettyCashExpenses',compact('pettyCashExpenses','projects','employees'));


    }

    public function addPettyCashExpensesDB(Request $request){

        // Validate the data before saving
        $validatedData = $request->validate([
            'petty_cash_id' => ['required', 'string', 'max:255', 'unique:petty_cash_expenses,pettyCashId'],
            'project_name' => ['required', 'string', 'max:255', 'exists:project_details,projectId'],
            'expense_date' => ['required', 'date'],
            'employee_id' => ['required', 'string', 'max:255', 'exists:employees,employeeId'],
            'amount' => ['required', 'numeric'],
            'description' => ['required', 'string', 'max:255'],
        ]);

        $data = new petty_cash_expenses;

        $data->pettyCashId = $validatedData['petty_cash_id'];
        $data->projectId = $validatedData['project_name'];
        $data->date = $validatedData['expense_date'];
        $data->employeeId = $validatedData['employee_id'];
        $data->amount = $validatedData['amount'];
        $data->description = $validatedData['description'];

        $data->save();

        toastr()->closeButton()->success('Petty Cash Expenses Added Successfully');

        return redirect(Auth::user()->usertype . '/pettyCashExpenses');

    }

    public function updatePettyCashExpensesDB(Request $request,$pettyCashId){

        // Validate the data before saving
        $validatedData = $request->validate([
            'petty_cash_id' => ['required', 'string', 'max:255', Rule::unique('petty_cash_expenses', 'pettyCashId')->ignore($pettyCashId, 'pettyCashId')],
            'project_id' => ['required', 'string', 'max:255', 'exists:project_details,projectId'],
            'expense_date' => ['required', 'date'],
            'employee_id' => ['required', 'string', 'max:255', 'exists:employees,employeeId'],
            'amount' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
        ]);

        $data = petty_cash_expenses::find($pettyCashId);

        $data->pettyCashId = $validatedData['petty_cash_id'];
        $data->projectId = $validatedData['project_id'];
        $data->date = $validatedData['expense_date'];
        $data->employeeId = $validatedData['employee_id'];
        $data->amount = $validatedData['amount'];
        $data->description = $validatedData['description'];
   
        $data->save();

        toastr()->closeButton()->success('Petty Cash expenses Updated Successfully');

        return redirect(Auth::user()->usertype . '/pettyCashExpenses');
    }



    public function deletePettyCashExpenses(Request $request,$pettyCashId){

        $decodedId = urldecode($pettyCashId);

        DB::table('petty_cash_expenses')
        ->where('pettyCashId', $decodedId)
        ->update([
            'deleted' => true,
            'deletedBy' => $request->deletedBy, // Save the username in deletedBy
        ]);

        toastr()->closeButton()->success('Petty Cash expenses Details Deleted Successfully');

        return redirect(Auth::user()->usertype . '/pettyCashExpenses');
    }



    // Project Income Controller

    public function projectIncome(Request $request){

        // Get the search term from the request
        $search = $request->get('search');

        $query = DB::table('project_incomes')
        ->where('project_incomes.deleted', false)
        ->join('project_details', 'project_incomes.projectId', '=', 'project_details.projectId') // Join with the project table
        ->select(
            'project_incomes.*', 
            'project_details.projectName as project_name' // Assuming your project table has a column 'projectName'
        )
        ->orderBy('project_incomes.created_at', 'desc');

        // If there is a search term, apply the search condition
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('project_incomes.projectIncomeId', 'like', '%' . $search . '%')
                ->orWhere('project_incomes.date', 'like', '%' . $search . '%')
                ->orWhere('project_incomes.amount', 'like', '%' . $search . '%')
                ->orWhere('project_incomes.description', 'like', '%' . $search . '%')
                ->orWhere('project_details.projectName', 'like', '%' . $search . '%');
            });
        }

        // Execute the query and get the results
        $project_incomes = $query->get();
    

        return view('admin.projectIncome',compact('project_incomes'));

    }

    public function addProjectIncome(){

        // $project_incomeID = project_income::latest('projectIncomeId')->first();
        // $nextID = $project_incomeID ? $project_incomeID->projectIncomeId  + 1 :  1;

        $projectName = DB::table('project_details')
        ->where('deleted', false) // Only fetch non-deleted suppliers
        ->get();

        return view('admin.addProjectIncome',compact('projectName'));

    }

    public function editProjectIncome($projectIncomeId){

        $decodedId = urldecode($projectIncomeId);

        $project_incomes = DB::table('project_incomes')
        ->join('project_details', 'project_incomes.projectId', '=', 'project_details.projectId')
        ->select(
            'project_incomes.*',
            'project_details.projectName as project_name'
        )
        ->where('project_incomes.projectIncomeId', $decodedId) // Fetch the expense by its ID
        ->first();

        $project_incomes->date = Carbon::parse($project_incomes->date);

        $projects = DB::table('project_details')
        ->where('deleted', false) // Only fetch non-deleted suppliers
        ->get();

        return view('admin.editProjectIncome',compact('project_incomes','projects'));

        

    }

    public function addProjectIncomeDB(Request $request){

        // Validate the data before saving
        $validatedData = $request->validate([
            'project_income_id' => ['required', 'string', 'max:255', 'unique:project_incomes,projectIncomeId'],
            'project_id' => ['required', 'string', 'max:255', 'exists:project_details,projectId'],
            'expense_date' => ['required', 'date'],
            'amount' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
        ]);


        $data = new project_income;

        $data->projectIncomeId = $validatedData['project_income_id'];
        $data->projectId = $validatedData['project_id'];
        $data->date = $validatedData['expense_date'];
        $data->amount = $validatedData['amount'];
        $data->description = $validatedData['description'];
   

        $data->save();


        toastr()->closeButton()->success('Project Income Added Successfully');        


        return redirect(Auth::user()->usertype . '/projectIncome');

    }

    public function updateProjectIncomeDB(Request $request,$projectIncomeId){

        // Validate the data before saving
        $validatedData = $request->validate([
            'project_income_id' => ['required', 'string', 'max:255', Rule::unique('project_incomes', 'projectIncomeId')->ignore($projectIncomeId, 'projectIncomeId')],
            'project_id' => ['required', 'string', 'max:255', 'exists:project_details,projectId'],
            'expense_date' => ['required', 'date'],
            'amount' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
        ]);

        $data = project_income::find($projectIncomeId);

        $data->projectIncomeId = $validatedData['project_income_id'];
        $data->projectId = $validatedData['project_id'];
        $data->date = $validatedData['expense_date'];
        $data->amount = $validatedData['amount'];
        $data->description = $validatedData['description'];

        $data->save();

        toastr()->closeButton()->success('Project Income Updated Successfully');        

        return redirect(Auth::user()->usertype . '/projectIncome');
    }


    public function deleteProjectIncome(Request $request,$projectIncomeId){

        $decodedId = urldecode($projectIncomeId);

        DB::table('project_incomes')
        ->where('projectIncomeId', $decodedId)
        ->update([
            'deleted' => true,
            'deletedBy' => $request->deletedBy, // Save the username in deletedBy
        ]);

        toastr()->closeButton()->success('Project Income Details Deleted Successfully');

        return redirect(Auth::user()->usertype . '/projectIncome');
    }


    // item Controller


    public function item(Request $request){

        // Get the search term from the request
        $search = $request->get('search');

        $query = DB::table('items')
        ->where('items.deleted', false)
        ->join('item_batches', 'items.itemId', '=', 'item_batches.itemId')
        ->join('item_categories', 'items.itemCategoryId', '=', 'item_categories.itemCategoryId')
        ->leftJoin('suppliers', 'items.supplierId', '=', 'suppliers.supplierId')
        ->select(
            'items.*',
            DB::raw('SUM(item_batches.quantity) as total_quantity'),
            DB::raw('(SELECT price FROM item_batches 
                  WHERE item_batches.itemId = items.itemId 
                  ORDER BY batchNumber DESC 
                  LIMIT 1) as latest_price'),
            'item_categories.categoryName as item_category_name',
            'suppliers.supplierName as supplier_name'
        )
        ->groupBy(
            'items.itemId', 'items.itemName', 'items.fixed',
            'items.stockUnit', 'items.status', 'items.itemCategoryId',
            'items.supplierId', 'items.deleted', 'items.deletedBy',
            'items.created_at', 'items.updated_at',
            'item_categories.categoryName', 'suppliers.supplierName'
        );

        // If there is a search term, apply the search condition
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('items.itemId', 'like', '%' . $search . '%')
                ->orWhere('items.itemName', 'like', '%' . $search . '%')
                ->orWhere('item_batches.price', 'like', '%' . $search . '%')
                ->orWhere('item_batches.quantity', 'like', '%' . $search . '%')
                ->orWhere('items.stockUnit', 'like', '%' . $search . '%')
                ->orWhere('items.status', 'like', '%' . $search . '%')
                ->orWhere('item_categories.categoryName', 'like', '%' . $search . '%')
                ->orWhere('suppliers.supplierName', 'like', '%' . $search . '%');
            });
        }

        // Execute the query and get the results
        $items = $query->get();

        return view('admin.item', compact('items'));

    }


    public function addItem(){

        // $itemId = item::latest('itemId')->first();
        // $nextID = $itemId ? $itemId->itemId  + 1 :  1;

        $latestBatch = DB::table('item_batches')
            // ->where('itemId', $itemId)
            ->orderBy('batchNumber', 'desc')
            ->value('batchNumber');

        $newBatchNumber = $latestBatch ? $latestBatch + 1 : 1;


        $categories = DB::table('item_categories')
        ->where('deleted', false) // Only fetch non-deleted categories
        ->get();

        $suppliers = DB::table('suppliers')
        ->where('deleted', false) // Only fetch non-deleted suppliers
        ->get();

        return view('admin.addItem',compact('categories', 'suppliers','newBatchNumber'));

    }

    public function editItem($itemId){
        
        $decodedId = urldecode($itemId);

        $items = DB::table('items')
        ->join('item_categories', 'items.itemCategoryId', '=', 'item_categories.itemCategoryId')
        ->join('item_batches', 'items.itemId', '=', 'item_batches.itemId')
        ->leftJoin('suppliers', 'items.supplierId', '=', 'suppliers.supplierId')
        ->select(
            'items.*',
            'item_batches.itemId',
            'item_batches.batchNumber',
            DB::raw('SUM(item_batches.quantity) as total_quantity'),
            DB::raw('(SELECT price FROM item_batches 
                  WHERE item_batches.itemId = items.itemId 
                  ORDER BY batchNumber DESC 
                  LIMIT 1) as latest_price'),
            'item_categories.categoryName as item_category_name',
            'suppliers.supplierName as supplier_name'
        )
        ->groupBy(
            'items.itemId', 'items.itemName', 'items.fixed',
            'items.stockUnit', 'items.status', 'items.itemCategoryId',
            'items.supplierId', 'items.deleted', 'items.deletedBy',
            'items.created_at', 'items.updated_at',
            'item_batches.batchNumber', 'item_batches.itemId',
            'item_categories.categoryName', 'suppliers.supplierName'
        )
        ->where('items.itemId', $decodedId) // Fetch the expense by its ID
        ->first();

        // Fetch only the suppliers where deleted is false
        $suppliers = DB::table('suppliers')
        ->where('deleted', false) // Only fetch non-deleted suppliers
        ->get();

        // Fetch only the categories where deleted is false
        $categories = DB::table('item_categories')
        ->where('deleted', false) // Only fetch non-deleted categories
        ->get();

        return view('admin.editItem', compact('items', 'suppliers', 'categories'));
    }


    public function addItemDB(Request $request){

        // dd($request->all());

        $validatedData = $request->validate([
            'batch_number' => ['required', 'numeric', 'max:255'],
            'item_id' => ['required', 'string', 'max:255', 'unique:items,itemId'],
            'item_name' => ['required', 'string', 'max:255', 'unique:items,itemName'],
            'item_category_id' => ['required', 'string', 'max:255'],
            'supplier_name_id' => ['string', 'max:255', 'nullable', 'exists:suppliers,supplierId'],
            'price' => ['nullable', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'quantity' => ['required', 'numeric', 'max:255'],
            'stock_unit' => ['required', 'string', 'max:255'],
            'status' => ['required', 'string', 'max:255'],
        ]);

        $data = new item;

        $data->itemId = $validatedData['item_id'];
        $data->itemName = $validatedData['item_name'];
        $data->itemCategoryId = $validatedData['item_category_id'];
        $data->supplierId = $validatedData['supplier_name_id'];
        $data->fixed = $request->has('price_checkbox') ? 1 : 0;
        // $data->price = $validatedData['price']?? 00.00;
        // $data->quantity = $validatedData['quantity'];
        $data->stockUnit = $validatedData['stock_unit'];
        $data->status = $validatedData['status'];

        $data->save();

        $itemBatchesDetails = new item_batches;

        $itemBatchesDetails->itemId = $validatedData['item_id'];
        $itemBatchesDetails->batchNumber = $validatedData['batch_number']?? 1;
        $itemBatchesDetails->price = $validatedData['price']?? 00.00;
        $itemBatchesDetails->quantity = $validatedData['quantity'];

        $itemBatchesDetails->save();


        toastr()->closeButton()->success('Item Added Successfully');        

        return redirect(Auth::user()->usertype . '/item');

    }

    public function updateItemDB(Request $request,$itemId){

        // dd ($request->all());

        $validatedData = $request->validate([
            'batch_number' => ['required', 'numeric', 'max:255'],
            'item_id' => ['required', 'string', 'max:255', Rule::unique('items', 'itemId')->ignore($itemId, 'itemId')],
            'item_name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'string', 'max:255'],
            'supplier_id' => ['string', 'max:255', 'nullable'],
            'price' => ['nullable', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'quantity' => ['required', 'numeric', 'max:255'],
            'stock_unit' => ['required', 'string', 'max:255'],
            'status' => ['required', 'string', 'max:255'],
        ]);

        $data = item::find($itemId);

        $data->itemId = $validatedData['item_id'];
        $data->itemName = $validatedData['item_name'];
        $data->itemCategoryId = $validatedData['category_id'];
        $data->supplierId = $validatedData['supplier_id'];
        $data->fixed = $request->has('price_checkbox') ? 1 : 0;
        // $data->price = $validatedData['price']?? 00.00;
        // $data->quantity = $validatedData['quantity'];
        $data->stockUnit = $validatedData['stock_unit'];
        $data->status = $validatedData['status'];

        $data->save();

        $itemBatchesDetails = item_batches::where('itemId', $validatedData['item_id'])->first();

        $itemBatchesDetails->itemId = $validatedData['item_id'];
        $itemBatchesDetails->batchNumber = $validatedData['batch_number'];
        $itemBatchesDetails->price = $validatedData['price']?? 00.00;
        $itemBatchesDetails->quantity = $validatedData['quantity'];

        $itemBatchesDetails->save();

        toastr()->closeButton()->success('Item Updated Successfully');        


        return redirect(Auth::user()->usertype . '/item');
    }



    public function deleteItem(Request $request,$itemId){

        $decodedId = urldecode($itemId);

        DB::table('items')
        ->where('itemId', $decodedId)
        ->update([
            'deleted' => true,
            'deletedBy' => $request->deletedBy, // Save the username in deletedBy
        ]);

        DB::table('item_batches')
        ->where('itemId', $decodedId)
        ->update([
            'deleted' => true,
            'deletedBy' => $request->deletedBy, // Save the username in deletedBy
        ]);

        toastr()->closeButton()->success('Item Details Deleted Successfully');

        return redirect(Auth::user()->usertype . '/item');
    }




    // supplier Controller

    public function supplier(Request $request){

        // Get the search term from the request
        $search = $request->get('search');

        // If there is a search term, filter the project details excluding soft-deleted ones
        if ($search) {
            $suppliers = supplier::where('deleted', false) // Exclude soft-deleted records
                ->where(function($query) use ($search) {
                    $query->where('supplierId', 'like', '%' . $search . '%')
                        ->orWhere('supplierName', 'like', '%' . $search . '%')
                        ->orWhere('contactPerson', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%')
                        ->orWhere('phoneOne', 'like', '%' . $search . '%')
                        ->orWhere('phoneTwo', 'like', '%' . $search . '%')
                        ->orWhere('street', 'like', '%' . $search . '%')
                        ->orWhere('city', 'like', '%' . $search . '%')
                        ->orWhere('postalCode', 'like', '%' . $search . '%');
                })
                ->get();
        } else {
            // Otherwise, get all items excluding soft-deleted ones
            $suppliers = supplier::where('deleted', false)->get();
        }

        return view('admin.supplier', compact('suppliers'));
    }

    public function addSupplier(){

        // $supplierId = supplier::latest('supplierId')->first();
        // $nextID = $supplierId ? $supplierId->supplierId + 1 :  1;

        return view('admin.addSupplier');
    }

    public function editSupplier($supplierId) {

        $decodedId = urldecode($supplierId);

        $supplier = supplier::find($decodedId);

        return view('admin.editSupplier',compact('supplier'));

    }


    public function addSupplierDB(Request $request){

        $validatedData = $request->validate([
            'supplier_id' => ['required', 'string', 'max:255', 'unique:suppliers,supplierId'],
            'supplier_name' => ['required', 'string', 'max:255'],
            'contact_person' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone_one' => ['required', 'regex:/^[0-9]{10,15}$/'],
            'phone_two' => ['nullable','regex:/^[0-9]{10,15}$/'],
            'street' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'postal_code' => ['required', 'integer'],
        ]);

        $data = new supplier;

        $data->supplierId = $validatedData['supplier_id'];
        $data->supplierName = $validatedData['supplier_name'];
        $data->contactPerson = $validatedData['contact_person'];
        $data->email = $validatedData['email'];
        $data->phoneOne = $validatedData['phone_one'];
        $data->phoneTwo = $validatedData['phone_two']?? null;
        $data->street = $validatedData['street'];
        $data->city = $validatedData['city'];
        $data->postalCode = $validatedData['postal_code'];
    
        $data->save();


        toastr()->closeButton()->success('Supplier Details Added Successfully');


        return redirect(Auth::user()->usertype . '/supplier');

    }


    public function updateSupplierDB(Request $request, $supplierId){

        $validatedData = $request->validate([
            'supplier_id' => ['required', 'string', 'max:255', Rule::unique('suppliers', 'supplierId')->ignore($supplierId, 'supplierId')],
            'supplier_name' => ['required', 'string', 'max:255'],
            'contact_person' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone_one' => ['required', 'regex:/^[0-9]{10,15}$/'],
            'phone_two' => ['nullable','regex:/^[0-9]{10,15}$/'],
            'street' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'postal_code' => ['required', 'string'],
        ]);

        $data = supplier::find($supplierId);

        $data->supplierId = $validatedData['supplier_id'];
        $data->supplierName = $validatedData['supplier_name'];
        $data->contactPerson = $validatedData['contact_person'];
        $data->email = $validatedData['email'];
        $data->phoneOne = $validatedData['phone_one'];
        $data->phoneTwo = $validatedData['phone_two']?? null;
        $data->street = $validatedData['street'];
        $data->city = $validatedData['city'];
        $data->postalCode = $validatedData['postal_code'];
    
        $data->save();

        toastr()->closeButton()->success('Supplier Details Updated Successfully');

        return redirect(Auth::user()->usertype . '/supplier');
    }

    public function deleteSupplier(Request $request, $supplierId){

        $decodedId = urldecode($supplierId);

        DB::table('suppliers')
        ->where('supplierId', $decodedId)
        ->update([
        'deleted' => true,
        'deletedBy' => $request->deletedBy, // Save the username in deletedBy
    ]);

        toastr()->closeButton()->success('Supplier Details Deleted Successfully');
 
        return redirect(Auth::user()->usertype . '/supplier');

    }


    // Supplier Payment Controller

    public function supplierPayment(Request $request){

        // Get the search term from the request
        $search = $request->get('search');

        $query = DB::table('supplier_payments')
        ->where('supplier_payments.deleted', false)
        ->join('suppliers', 'supplier_payments.supplierId', '=', 'suppliers.supplierId')
        
        ->select(
            'supplier_payments.*',
            'suppliers.supplierName as supplier_name'
        )
        ->orderBy('supplier_payments.created_at', 'desc');

        // If there is a search term, apply the search condition
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('supplier_payments.supplierPaymentId', 'like', '%' . $search . '%')
                ->orWhere('supplier_payments.paymentDate', 'like', '%' . $search . '%')
                ->orWhere('supplier_payments.paymentAmount', 'like', '%' . $search . '%')
                ->orWhere('supplier_payments.paymentMethod', 'like', '%' . $search . '%')
                ->orWhere('supplier_payments.status', 'like', '%' . $search . '%')
                ->orWhere('suppliers.supplierName', 'like', '%' . $search . '%');
            });
        }

        // Execute the query and get the results
        $supplierPayments = $query->get();

        return view('admin.supplierPayment', compact('supplierPayments'));

    }

    public function addSupplierPayment(){

        // $supplierPaymentId = supplier_payment::latest('supplierId')->first();
        // $nextID = $supplierPaymentId ? $supplierPaymentId->supplierPaymentId + 1 :  1;

        $suppliers = DB::table('suppliers')
        ->where('deleted', false) // Only fetch non-deleted suppliers
        ->get();
        
        return view('admin.addSupplierPayment', compact('suppliers'));
    }



    public function editSupplierPayment($supplierPaymentId) {

        $decodedId = urldecode($supplierPaymentId);

        $supplierPayments = DB::table('supplier_payments')
        ->join('suppliers', 'supplier_payments.supplierId', '=', 'suppliers.supplierId')
        
        ->select(
            'supplier_payments.*',
            'suppliers.supplierName as supplier_name'
        )
        ->where('supplier_payments.supplierPaymentId', $decodedId)
        ->first();

        $supplierPayments->paymentDate = Carbon::parse($supplierPayments->paymentDate);
        
        $suppliers = DB::table('suppliers')
        ->where('deleted', false) // Only fetch non-deleted suppliers
        ->get();
        
        return view('admin.editSupplierPayment', compact('supplierPayments','suppliers'));
    }


    public function addSupplierPaymentDB(Request $request){

        $validatedData = $request->validate([
            'supplier_payment_id' => ['required', 'string', 'max:255', 'unique:supplier_payments,supplierPaymentId'],
            'supplier_name_id' => ['required', 'string', 'max:255', 'exists:suppliers,supplierId'],
            'payment_date' => ['required', 'date'],
            'amount' => ['required', 'numeric'],
            'payment_method' => ['required', 'string', 'max:255'],
            'status' => ['required', 'string', 'max:255'],
        ]);

        $data = new supplier_payment;

        $data->supplierPaymentId = $validatedData['supplier_payment_id'];
        $data->supplierId = $validatedData['supplier_name_id'];
        $data->paymentDate = $validatedData['payment_date'];
        $data->paymentAmount = $validatedData['amount'];
        $data->paymentMethod = $validatedData['payment_method'];
        $data->status = $validatedData['status'];
    
        $data->save();

        toastr()->closeButton()->success('Supplier Payment Added Successfully');

        return redirect(Auth::user()->usertype . '/supplierPayment');
    }


    public function updateSupplierPaymentDB(Request $request, $supplierPaymentId){

        $validatedData = $request->validate([
            'supplier_payment_id' => ['required', 'string', 'max:255', Rule::unique('supplier_payments', 'supplierPaymentId')->ignore($supplierPaymentId, 'supplierPaymentId')],
            'supplier_id' => ['required', 'string', 'max:255', 'exists:suppliers,supplierId'],
            'payment_date' => ['required', 'date'],
            'payment_amount' => ['required', 'numeric'],
            'payment_method' => ['required', 'string', 'max:255'],
            'status' => ['required', 'string', 'max:255'],
        ]);

        $data = supplier_payment::find($supplierPaymentId);

        $data->supplierPaymentId = $validatedData['supplier_payment_id'];
        $data->supplierId = $validatedData['supplier_id'];
        $data->paymentDate = $validatedData['payment_date'];
        $data->paymentAmount = $validatedData['payment_amount'];
        $data->paymentMethod = $validatedData['payment_method'];
        $data->status = $validatedData['status'];
    
        $data->save();

        toastr()->closeButton()->success('Supplier Payment Updated Successfully');

        return redirect(Auth::user()->usertype . '/supplierPayment');
    }


    public function deleteSupplierPayment(Request $request,$supplierPaymentId){

        $decodedId = urldecode($supplierPaymentId);

        DB::table('supplier_payments')
        ->where('supplierPaymentId', $decodedId)
        ->update([
            'deleted' => true,
            'deletedBy' => $request->deletedBy, // Save the username in deletedBy
        ]);

        toastr()->closeButton()->success('Supplier Payment Details Deleted Successfully');

 
        return redirect(Auth::user()->usertype . '/supplierPayment');

    }



    // Purchase Request Controller

    public function purchaseRequest(Request $request){

        $search = $request->get('search');

        $query = DB::table('purchase_requests')
        ->where('purchase_requests.deleted', false)
        ->join('suppliers', 'purchase_requests.supplierId', '=', 'suppliers.supplierId')
        
        ->select(
            'purchase_requests.*',
            'suppliers.supplierName as supplier_name'
        )
        ->orderBy('purchase_requests.created_at', 'desc');

        // If there is a search term, apply the search condition
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('purchase_requests.purchaseRequestId', 'like', '%' . $search . '%')
                ->orWhere('purchase_requests.purchaseRequestDate', 'like', '%' . $search . '%')
                ->orWhere('purchase_requests.expectedDelivery', 'like', '%' . $search . '%')
                ->orWhere('purchase_requests.grandTotal', 'like', '%' . $search . '%')
                ->orWhere('purchase_requests.status', 'like', '%' . $search . '%')
                ->orWhere('suppliers.supplierName', 'like', '%' . $search . '%');
            });
        }

        // Execute the query and get the results
        $purchaseRequests = $query->get();

        return view('admin.purchaseRequest', compact('purchaseRequests'));

    }


    public function addPurchaseRequest(){

        $suppliers = DB::table('suppliers')
        ->where('deleted', false) // Only fetch non-deleted suppliers
        ->get();

        $categories = DB::table('item_categories')
        ->where('deleted', false) // Only fetch non-deleted categories
        ->get();

        $items = DB::table('items')
        ->where('deleted', false) // Only fetch non-deleted items
        ->where('status', 'Active')
        ->get();

        // Group items by their category ID
        $itemsGroupedByCategory = $items->groupBy('itemCategoryId');

        // Map categories with their corresponding items
        $categoriesWithItems = $categories->mapWithKeys(function ($category) use ($itemsGroupedByCategory) {
            return [$category->itemCategoryId => $itemsGroupedByCategory->get($category->itemCategoryId, collect())];
        });
        
        return view('admin.addPurchaseRequest', compact('suppliers', 'categories', 'items', 'categoriesWithItems'));

    }


    public function editPurchaseRequest($purchaseRequestId) {

        $decodedId = urldecode($purchaseRequestId);

        $purchaseRequest = DB::table('purchase_requests')
        ->join('suppliers', 'purchase_requests.supplierId', '=', 'suppliers.supplierId')
        ->select(
            'purchase_requests.*',
            'suppliers.supplierName as supplier_name'
        )
        ->where('purchase_requests.purchaseRequestId', $decodedId) // Fetch the expense by its ID
        ->first();

        $purchaseRequestItems = DB::table('purchase_request_items')
        ->join('items', 'purchase_request_items.itemId', '=', 'items.itemId')
        ->join('item_categories', 'purchase_request_items.itemCategoryId', '=', 'item_categories.itemCategoryId')
        ->select(
            'purchase_request_items.*',
            'items.itemName as item_name',
            'item_categories.categoryName as category_name'
        )
        ->where('purchase_request_items.purchaseRequestId', $decodedId) // Fetch the expense by its ID
        ->get();

        $purchaseRequest->purchaseRequestDate = Carbon::parse($purchaseRequest->purchaseRequestDate);
        $purchaseRequest->expectedDelivery = Carbon::parse($purchaseRequest->expectedDelivery);

        $suppliers = DB::table('suppliers')
        ->where('deleted', false) // Only fetch non-deleted suppliers
        ->get();

        $categories = DB::table('item_categories')
        ->where('deleted', false) // Only fetch non-deleted categories
        ->get();

        $items = DB::table('items')
        ->where('deleted', false) // Only fetch non-deleted items
        ->get();

        // Group items by their category ID
        $itemsGroupedByCategory = $items->groupBy('itemCategoryId');

        // Map categories with their corresponding items
        $categoriesWithItems = $categories->mapWithKeys(function ($category) use ($itemsGroupedByCategory) {
            return [$category->itemCategoryId => $itemsGroupedByCategory->get($category->itemCategoryId, collect())];
        });

        
        return view('admin.editPurchaseRequest', [
            'purchaseRequestId' => $purchaseRequestId,
            'purchaseRequestItems' => $purchaseRequestItems,
        ], compact('purchaseRequest', 'suppliers', 'categories', 'items', 'categoriesWithItems'));
        
    }


    public function addPurchaseRequestDB(Request $request){

        

        // Validate the form data
        $validatedData = $request->validate([
            'purchase_request_id' => ['required', 'string', 'max:255', Rule::unique('purchase_requests', 'purchaseRequestId')],
            'order_date' => ['required', 'date'],
            'expected_delivery' => ['required', 'date'],
            'status' => ['nullable' ,'string', 'max:255'],
            'supplier_name_id' => ['required', 'string', 'max:255', 'exists:suppliers,supplierId'],
            'po_grand_total' => ['required', 'numeric', 'min:0'],

            'items' => ['required', 'array'],
            'items.*.sequence_number' => ['required', 'numeric', 'min:0'],
            'items.*.category_id' => ['required', 'string', 'exists:item_categories,itemCategoryId'],
            'items.*.purchase_request_id' => ['required', 'string'],
            // 'items.*.item_id' => [
            //     'required',
            //     'string',
            //     Rule::unique('purchase_request_items', 'itemId')->where(function ($query) use ($request) {
            //         return $query->where('purchaseRequestId', $request->input('purchase_request_id'));
            //     }),
            // ],
            'items.*.item_id' => [
                'required',
                'string',
                Rule::unique('purchase_request_items', 'itemId')
                    ->where(function ($query) use ($request) {
                        return $query
                            ->where('purchaseRequestId', $request->input('purchase_request_id'))
                            ->where('sequenceNumber', $request->input('items.*.sequence_number'));
                    }),
            ],
            'items.*.quantity' => ['required', 'numeric', 'min:0'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.total_amount' => ['required', 'numeric', 'min:0'],
        ]);
        
        if (!$validatedData) {
            return redirect()->back()->withErrors($validatedData)->withInput();
        }

        // dd($validatedData);


        DB::beginTransaction();

        try {
            // Save purchase request
            $data = new purchase_request;
            $data->purchaseRequestId = $validatedData['purchase_request_id'];
            $data->purchaseRequestDate = $validatedData['order_date'];
            $data->expectedDelivery = $validatedData['expected_delivery'];
            $data->status = $validatedData['status'] ?? 'Pending';
            $data->supplierId = $validatedData['supplier_name_id'];
            $data->grandTotal = $validatedData['po_grand_total'];
            $data->save();

            // Ensure items array is valid
            $items = $validatedData['items'] ?? [];

            // dd($items);

            if (!is_array($items)) {
                throw new \Exception('Invalid items data: items should be an array');
            }

            foreach ($items as $item) {
                // Ensure each item contains required keys
                $requiredKeys = ['purchase_request_id', 'category_id', 'item_id', 'quantity', 'unit_price'];
                foreach ($requiredKeys as $key) {
                    if (!array_key_exists($key, $item)) {
                        throw new \Exception("Missing key: {$key} in item data");
                    }
                }
            
                // dd ($item);

                // Save purchase request items
                $purchaseRequestItem = new purchase_request_item;
 
                $purchaseRequestItem->sequenceNumber = $item['sequence_number'];
                $purchaseRequestItem->purchaseRequestId = $item['purchase_request_id'];
                $purchaseRequestItem->itemCategoryId = $item['category_id'];
                $purchaseRequestItem->itemId = $item['item_id'];
                $purchaseRequestItem->quantity = $item['quantity'];
                $purchaseRequestItem->unitPrice = $item['unit_price'];
                $purchaseRequestItem->totalAmount = $item['total_amount'];

                if (purchase_request_item::isDuplicate($item['item_id'], $item['purchase_request_id'], $item['sequence_number'])) {
                    throw new \Exception('Duplicate entry found for itemId, purchaseRequestId, and sequenceNumber');
                }

                $purchaseRequestItem->save();

                // dd ($purchaseRequestItem);

                

            }

            DB::commit(); // Commit the transaction

            toastr()->closeButton()->success('Purchase Request Added Successfully');

            return redirect(Auth::user()->usertype . '/purchaseRequest');


        } catch (\Exception $e) {
            DB::rollBack(); // Rollback the transaction
            Log::error('Error saving purchase request: ' . $e->getMessage());
            throw $e;
        }

    }


    public function updatePurchaseRequestDB(Request $request, $purchaseRequestId){

        // dd(request()->all());


        // Validate the form data
        $validatedData = $request->validate([
            'purchase_request_id' => ['required', 'string', 'max:255'],
            'order_date' => ['required', 'date'],
            'expected_delivery' => ['required', 'date'],
            'status' => ['required', 'string', 'max:255'],
            'supplier_name_id' => ['required', 'string', 'max:255'],
            'po_grand_total' => ['required', 'numeric', 'min:0'],

            'items' => ['required', 'array'],
            'items.*.category_id' => ['required', 'string'],
            'items.*.purchase_request_id' => ['required', 'string'],
            'items.*.item_id' => [
            'required',
            'string',
                Rule::unique('purchase_request_items', 'itemId')->where(function ($query) use ($request) {
                    return $query->where('purchaseRequestId', $request->input('purchase_request_id'));
                })->ignore(
                    // Retrieve the `id` based on purchase_request_id and item_id
                    \App\Models\purchase_request_item::where('purchaseRequestId', $request->input('items.*.purchase_request_id'))
                        ->where('itemId', $request->input('items.*.item_id'))
                        ->value('id'),
                    'id'
                ),
            ],
            'items.*.quantity' => ['required', 'numeric', 'min:0'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.total_amount' => ['required', 'numeric', 'min:0'],
        ]);

        $data = purchase_request::find($purchaseRequestId);

        $data->purchaseRequestId = $validatedData['purchase_request_id'];
        $data->purchaseRequestDate = $validatedData['order_date'];
        $data->expectedDelivery = $validatedData['expected_delivery'];
        $data->status = $validatedData['status'];
        $data->supplierId = $validatedData['supplier_name_id'];
        $data->grandTotal = $validatedData['po_grand_total'];
        $data->save();

        // Ensure items array is valid
        $items = $validatedData['items'] ?? [];

        if (!is_array($items)) {
            throw new \Exception('Invalid items data: items should be an array');
        }

        foreach ($items as $item) {
            // Find the purchase_request_item using purchaseRequestId and itemId
            $purchaseRequestItem = purchase_request_item::where('purchaseRequestId', $item['purchase_request_id'])
                ->where('itemId', $item['item_id'])
                ->first();
        
            // If the item doesn't exist, create a new one
            if (!$purchaseRequestItem) {
                $purchaseRequestItem = new purchase_request_item();
                $purchaseRequestItem->purchaseRequestId = $item['purchase_request_id'];
                $purchaseRequestItem->itemId = $item['item_id'];
            }
        
            // Update or set other fields
            $purchaseRequestItem->itemCategoryId = $item['category_id'];
            $purchaseRequestItem->quantity = $item['quantity'];
            $purchaseRequestItem->unitPrice = $item['unit_price'];
            $purchaseRequestItem->totalAmount = $item['total_amount'];
            $purchaseRequestItem->save();
        }

        toastr()->closeButton()->success('Purchase Request Updated Successfully');

        return redirect(Auth::user()->usertype . '/purchaseRequest');
    }


    public function deletePurchaseRequest(Request $request,$purchaseRequestId){

        $decodedId = urldecode($purchaseRequestId);

        DB::table('purchase_requests')
        ->where('purchaseRequestId', $decodedId)
        ->update([
            'deleted' => true,
            'deletedBy' => $request->deletedBy, // Save the username in deletedBy
        ]);

        DB::table('purchase_request_items')
        ->where('purchaseRequestId', $decodedId)
        ->update([
            'deleted' => true,
            'deletedBy' => $request->deletedBy, // Save the username in deletedBy
        ]);

        toastr()->closeButton()->success('Purchase Request Details Deleted Successfully');

        return redirect(Auth::user()->usertype . '/purchaseRequest');
    }


    public function viewPurchaseRequest($purchaseRequestId){

        $decodedId = urldecode($purchaseRequestId);

        $purchaseRequests = purchase_request::join('suppliers', 'purchase_requests.supplierId', '=', 'suppliers.supplierId') // Replace 'supplier_id' and 'id' with your actual column names
        ->select('purchase_requests.*', 'suppliers.supplierName') // Include supplier columns
        ->where('purchase_requests.purchaseRequestId', $decodedId)
        ->first();

        $purchaseRequestItems = purchase_request_item::join('items', 'purchase_request_items.itemId', '=', 'items.itemId')
        ->join('item_categories', 'purchase_request_items.itemCategoryId', '=', 'item_categories.itemCategoryId')
        ->select('purchase_request_items.*', 'items.itemName', 'item_categories.categoryName')
        ->where('purchase_request_items.purchaseRequestId', $decodedId)
        ->orderBy('purchase_request_items.sequenceNumber')
        ->get();

        // dd ($purchaseRequestItems);

        if (!$purchaseRequests) {
            return redirect()->back()->with('error', 'Purchase request not found.');
        }

        return view('admin/viewPurchaseRequest', compact('purchaseRequests', 'purchaseRequestItems'));
    }


    public function approvePurchaseRequest($purchaseRequestId){
        $decodedId = urldecode($purchaseRequestId);

        $purchaseRequest = purchase_request::find($decodedId);

        if (!$purchaseRequest) {
            return redirect()->back()->with('error', 'Purchase request not found.');
        }

        $purchaseRequest->status = 'Approved';
        $purchaseRequest->save();

        toastr()->closeButton()->success('Purchase request approved successfully.');

        return redirect(Auth::user()->usertype . '/purchaseRequest');
    }


    public function declinePurchaseRequest($purchaseRequestId){
        $decodedId = urldecode($purchaseRequestId);

        $purchaseRequest = purchase_request::find($decodedId);

        if (!$purchaseRequest) {
            return redirect()->back()->with('error', 'Purchase request not found.');
        }

        $purchaseRequest->status = 'Declined';
        $purchaseRequest->save();

        toastr()->closeButton()->success('Purchase request declined successfully.');

        return redirect(Auth::user()->usertype . '/purchaseRequest');
    }

    public function resetPurchaseRequest($purchaseRequestId){
        $decodedId = urldecode($purchaseRequestId);

        $purchaseRequest = purchase_request::find($decodedId);

        if (!$purchaseRequest) {
            return redirect()->back()->with('error', 'Purchase request not found.');
        }

        $purchaseRequest->status = 'Pending';
        $purchaseRequest->save();

        toastr()->closeButton()->success('Purchase request reset successfully.');

        return redirect(Auth::user()->usertype . '/purchaseRequest');
    }


    public function downloadPRInvoice($purchaseRequestId){

        $decodedId = urldecode($purchaseRequestId);

        $purchaseRequests = purchase_request::join('suppliers', 'purchase_requests.supplierId', '=', 'suppliers.supplierId') // Replace 'supplier_id' and 'id' with your actual column names
        ->select('purchase_requests.*', 'suppliers.supplierName') // Include supplier columns
        ->where('purchase_requests.purchaseRequestId', $decodedId)
        ->first();

        $purchaseRequestItems = purchase_request_item::join('items', 'purchase_request_items.itemId', '=', 'items.itemId')
        ->join('item_categories', 'purchase_request_items.itemCategoryId', '=', 'item_categories.itemCategoryId')
        ->select('purchase_request_items.*', 'items.itemName', 'item_categories.categoryName')
        ->where('purchase_request_items.purchaseRequestId', $decodedId)
        ->orderBy('purchase_request_items.sequenceNumber')
        ->get();


        $pdf = PDF::loadView('admin.PRInvoice', compact('purchaseRequests', 'purchaseRequestItems'))
        ->setPaper('A4')
        ->setOption('isRemoteEnabled', true);

        $fileName = 'Purchase Request_' . Str::slug($purchaseRequests->purchaseRequestId, '_') . '.pdf';
        return $pdf->download($fileName);

        // return view ('admin.PRInvoice', compact('purchaseRequests', 'purchaseRequestItems'));

    }




    // Purchase Order Controller

    public function purchaseOrder(Request $request){

        $search = $request->get('search');

        $query = DB::table('purchase_orders')
        ->where('purchase_orders.deleted', false)
        ->join('suppliers', 'purchase_orders.supplierId', '=', 'suppliers.supplierId')
        
        ->select(
            'purchase_orders.*',
            'suppliers.supplierName as supplier_name'
        )
        ->orderBy('purchase_orders.created_at', 'desc');

        // If there is a search term, apply the search condition
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('purchase_orders.purchaseOrderId', 'like', '%' . $search . '%')
                ->orWhere('purchase_orders.purchaseOrderDate', 'like', '%' . $search . '%')
                ->orWhere('purchase_orders.expectedDelivery', 'like', '%' . $search . '%')
                ->orWhere('purchase_orders.grandTotal', 'like', '%' . $search . '%')
                ->orWhere('purchase_orders.status', 'like', '%' . $search . '%')
                ->orWhere('suppliers.supplierName', 'like', '%' . $search . '%');
            });
        }

        // Execute the query and get the results
        $purchaseOrders = $query->get();

        return view('admin.purchaseOrder', compact('purchaseOrders'));

    }


    // public function fetchPurchaseRequestDetails(Request $request){
    //     $purchaseRequestId = $request->purchase_request_id;

    //     // Fetch the purchase request with related items and their category names
    //     $purchaseRequests = purchase_request::with([
    //         'items.item',               // Fetch item details
    //         'items.category'        // Fetch item category details
    //     ])->find($purchaseRequestId);

    //     if ($purchaseRequests) {
    //         return response()->json([
    //             'success' => true,
    //             'data' => $purchaseRequests
    //         ]);
    //     }

    //     return response()->json([
    //         'success' => false,
    //         'message' => 'Purchase request not found'
    //     ]);
    // }


    public function fetchPurchaseRequestDetails(Request $request) {
        $purchaseRequestId = $request->purchase_request_id;

        $purchaseRequestDetails = DB::table('purchase_requests')
            ->join('purchase_request_items', 'purchase_requests.purchaseRequestId', '=', 'purchase_request_items.purchaseRequestId')
            ->join('items', 'purchase_request_items.itemId', '=', 'items.itemId')
            ->join('item_categories', 'purchase_request_items.itemCategoryId', '=', 'item_categories.itemCategoryId')
            ->join('suppliers', 'purchase_requests.supplierId', '=', 'suppliers.supplierId')
            ->select(
                'purchase_requests.purchaseRequestId',
                DB::raw('DATE_FORMAT(purchase_requests.purchaseRequestDate, "%Y-%m-%d") as purchaseRequestDate'),
                DB::raw('DATE_FORMAT(purchase_requests.expectedDelivery, "%Y-%m-%d") as expectedDelivery'),
                'purchase_requests.grandTotal',
                'purchase_requests.status',
                'purchase_request_items.sequenceNumber',
                'purchase_request_items.quantity',
                'purchase_request_items.unitPrice',
                'purchase_request_items.totalAmount',
                'items.itemId',
                'items.itemName',
                'item_categories.itemCategoryId',
                'item_categories.categoryName',
                'suppliers.supplierName',
                'suppliers.supplierId'
            )
            ->where('purchase_requests.purchaseRequestId', $purchaseRequestId)
            ->get();

        if ($purchaseRequestDetails->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Purchase request not found'
            ]);
        }

        $firstRequest = $purchaseRequestDetails->first();

        return response()->json([
            'success' => true,
            'supplier' => [
                'supplierId' => $firstRequest->supplierId,
                'supplierName' => $firstRequest->supplierName,
            ],
            'details' => [
                'purchaseRequestDate' => $firstRequest->purchaseRequestDate,
                'expectedDelivery' => $firstRequest->expectedDelivery,
                'grandTotal' => $firstRequest->grandTotal,
            ],
            'items' => $purchaseRequestDetails,
        ]);
    }



    public function addPurchaseOrder(){

        // $seqNo = supplier_payment::latest('supplierId')->first();
        // $nextID = $seqNo ? $seqNo->supplierPaymentId + 1 :  1;

        $suppliers = DB::table('suppliers')
        ->where('deleted', false) // Only fetch non-deleted suppliers
        ->get();

        $categories = DB::table('item_categories')
        ->where('deleted', false) // Only fetch non-deleted categories
        ->get();

        $items = DB::table('items')
        ->where('deleted', false) // Only fetch non-deleted items
        ->where('status', 'Active')
        ->get();

        $purchaseRequests = DB::table('purchase_requests')
        ->where('deleted', false) // Only fetch non-deleted purchase requests
        ->where('status', 'Approved')
        ->get();

        // Group items by their category ID
        $itemsGroupedByCategory = $items->groupBy('itemCategoryId');

        // Map categories with their corresponding items
        $categoriesWithItems = $categories->mapWithKeys(function ($category) use ($itemsGroupedByCategory) {
            return [$category->itemCategoryId => $itemsGroupedByCategory->get($category->itemCategoryId, collect())];
        });
        
        return view('admin.addPurchaseOrder', compact('suppliers', 'categories', 'items', 'categoriesWithItems', 'purchaseRequests'));

    }


    public function editPurchaseOrder() {
        
        return view('admin.editPurchaseOrder');
    }

    public function addPurchaseOrderDB(Request $request){
        
        // dd(request()->all());

        // Validate the form data
        $validatedData = $request->validate([
            'purchase_order_id' => ['required', 'string', 'max:255', Rule::unique('purchase_orders', 'purchaseOrderId')],
            'purchase_request_id' => ['required', 'string', 'max:255','exists:purchase_requests,purchaseRequestId'],
            'order_date' => ['required', 'date'],
            'expected_delivery' => ['required', 'date'],
            'status' => ['nullable' ,'string', 'max:255'],
            'supplier_name_id' => ['required', 'string', 'max:255', 'exists:suppliers,supplierId'],
            'po_grand_total' => ['required', 'numeric', 'min:0'],

            'items' => ['required', 'array'],
            'items.*.sequence_number' => ['required', 'numeric', 'min:0'],
            'items.*.category_id' => ['required', 'string', 'exists:item_categories,itemCategoryId'],
            'items.*.purchase_order_id' => ['required', 'string'],
            // 'items.*.item_id' => [
            //     'required',
            //     'string',
            //     Rule::unique('purchase_order_items', 'itemId')->where(function ($query) use ($request) {
            //         return $query->where('purchaseOrderId', $request->input('purchase_order_id'));
            //     }),
            // ],
            'items.*.item_id' => [
                'required',
                'string',
                Rule::unique('purchase_order_items', 'itemId')
                    ->where(function ($query) use ($request) {
                        return $query
                            ->where('purchaseOrderId', $request->input('purchase_order_id'))
                            ->where('sequenceNumber', $request->input('items.*.sequence_number'));
                    }),
            ],
            'items.*.quantity' => ['required', 'numeric', 'min:0'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.total_amount' => ['required', 'numeric', 'min:0'],
        ]);
        
        if (!$validatedData) {
            return redirect()->back()->withErrors($validatedData)->withInput();
        }

        // dd($validatedData);


        DB::beginTransaction();

        try {
            // Save purchase request
            $data = new purchase_order;
            $data->purchaseOrderId = $validatedData['purchase_order_id'];
            $data->purchaseRequestId = $validatedData['purchase_request_id'];
            $data->purchaseOrderDate = $validatedData['order_date'];
            $data->expectedDelivery = $validatedData['expected_delivery'];
            $data->status = $validatedData['status'] ?? 'Pending';
            $data->supplierId = $validatedData['supplier_name_id'];
            $data->grandTotal = $validatedData['po_grand_total'];
            $data->save();

            // Ensure items array is valid
            $items = $validatedData['items'] ?? [];

            // dd($items);

            if (!is_array($items)) {
                throw new \Exception('Invalid items data: items should be an array');
            }

            foreach ($items as $item) {
                // Ensure each item contains required keys
                $requiredKeys = ['purchase_order_id', 'category_id', 'item_id', 'quantity', 'unit_price'];
                foreach ($requiredKeys as $key) {
                    if (!array_key_exists($key, $item)) {
                        throw new \Exception("Missing key: {$key} in item data");
                    }
                }
            
            // dd ($item);

                // Save purchase request items
                $purchaseOrderItem = new purchase_order_item;
 
                $purchaseOrderItem->sequenceNumber = $item['sequence_number'];
                $purchaseOrderItem->purchaseOrderId = $item['purchase_order_id'];
                $purchaseOrderItem->itemCategoryId = $item['category_id'];
                $purchaseOrderItem->itemId = $item['item_id'];
                $purchaseOrderItem->quantity = $item['quantity'];
                $purchaseOrderItem->unitPrice = $item['unit_price'];
                $purchaseOrderItem->totalAmount = $item['total_amount'];

                if (purchase_order_item::isDuplicate($item['item_id'], $item['purchase_order_id'], $item['sequence_number'])) {
                    throw new \Exception('Duplicate entry found for itemId, purchaseRequestId, and sequenceNumber');
                }

                $purchaseOrderItem->save();

                // dd ($purchaseOrderItem);
            }

            DB::commit(); // Commit the transaction

            toastr()->closeButton()->success('Purchase Order Added Successfully');

            return redirect(Auth::user()->usertype . '/purchaseOrder');


        } catch (\Exception $e) {
            DB::rollBack(); // Rollback the transaction
            Log::error('Error saving purchase request: ' . $e->getMessage());
            throw $e;
        }

    }


    public function deletePurchaseOrder(Request $request, $purchaseOrderId){

        $decodedId = urldecode($purchaseOrderId);

        DB::table('purchase_orders')
        ->where('purchaseOrderId', $decodedId)
        ->update([
            'deleted' => true,
            'deletedBy' => $request->deletedBy, // Save the username in deletedBy
        ]);

        DB::table('purchase_order_items')
        ->where('purchaseOrderId', $decodedId)
        ->update([
            'deleted' => true,
            'deletedBy' => $request->deletedBy, // Save the username in deletedBy
        ]);

        toastr()->closeButton()->success('Purchase Order Details Deleted Successfully');

        return redirect(Auth::user()->usertype . '/purchaseOrder');

    }


    Public function viewPurchaseOrder($purchaseOrderId){

        $decodedId = urldecode($purchaseOrderId);

        // dd ($decodedId);

        $purchaseOrders = purchase_order::join('suppliers', 'purchase_orders.supplierId', '=', 'suppliers.supplierId')
        ->join('purchase_requests', 'purchase_orders.purchaseRequestId', '=', 'purchase_requests.purchaseRequestId')
        ->select('purchase_orders.*', 'suppliers.supplierName', 'purchase_requests.purchaseRequestId') // Include supplier columns
        ->where('purchase_orders.purchaseOrderId', $decodedId)
        ->first();

        $purchaseOrderItems = purchase_order_item::join('items', 'purchase_order_items.itemId', '=', 'items.itemId')
        ->join('item_categories', 'purchase_order_items.itemCategoryId', '=', 'item_categories.itemCategoryId')
        ->select('purchase_order_items.*', 'items.itemName', 'item_categories.categoryName')
        ->where('purchase_order_items.purchaseOrderId', $decodedId)
        ->orderBy('purchase_order_items.sequenceNumber', 'asc')
        ->get();

        return view('admin.viewPurchaseOrder', compact('purchaseOrders', 'purchaseOrderItems'));
    }


    public function approvePurchaseOrder($purchaseOrderId){
        $decodedId = urldecode($purchaseOrderId);

        $purchaseOrders = purchase_order::find($decodedId);

        if (!$purchaseOrders) {
            return redirect()->back()->with('error', 'Purchase Order not found.');
        }

        $purchaseOrders->status = 'Approved';
        $purchaseOrders->save();

        toastr()->closeButton()->success('Purchase Order approved successfully.');

        return redirect(Auth::user()->usertype . '/purchaseOrder');
    }


    public function declinePurchaseOrder($purchaseOrderId){
        $decodedId = urldecode($purchaseOrderId);

        $purchaseOrders = purchase_order::find($decodedId);

        if (!$purchaseOrders) {
            return redirect()->back()->with('error', 'Purchase Order not found.');
        }

        $purchaseOrders->status = 'Declined';
        $purchaseOrders->save();

        toastr()->closeButton()->success('Purchase Order declined successfully.');

        return redirect(Auth::user()->usertype . '/purchaseOrder');
    }

    public function resetPurchaseOrder($purchaseOrderId){
        $decodedId = urldecode($purchaseOrderId);

        $purchaseOrders = purchase_order::find($decodedId);

        if (!$purchaseOrders) {
            return redirect()->back()->with('error', 'Purchase Order not found.');
        }

        $purchaseOrders->status = 'Pending';
        $purchaseOrders->save();

        toastr()->closeButton()->success('Purchase Order reset successfully.');

        return redirect(Auth::user()->usertype . '/purchaseOrder');
    }


    public function downloadPOInvoice($purchaseOrderId){

        $decodedId = urldecode($purchaseOrderId);

        $purchaseOrders = purchase_order::join('suppliers', 'purchase_orders.supplierId', '=', 'suppliers.supplierId')
        ->join('purchase_requests', 'purchase_orders.purchaseRequestId', '=', 'purchase_requests.purchaseRequestId')
        ->select('purchase_orders.*', 'suppliers.supplierName', 'purchase_requests.purchaseRequestId') // Include supplier columns
        ->where('purchase_orders.purchaseOrderId', $decodedId)
        ->first();

        $purchaseOrderItems = purchase_order_item::join('items', 'purchase_order_items.itemId', '=', 'items.itemId')
        ->join('item_categories', 'purchase_order_items.itemCategoryId', '=', 'item_categories.itemCategoryId')
        ->select('purchase_order_items.*', 'items.itemName', 'item_categories.categoryName')
        ->where('purchase_order_items.purchaseOrderId', $decodedId)
        ->orderBy('purchase_order_items.sequenceNumber', 'asc')
        ->get();



        $pdf = PDF::loadView('admin.POInvoice', compact('purchaseOrders', 'purchaseOrderItems'))
        ->setPaper('A4')
        ->setOption('isRemoteEnabled', true);

        $fileName = 'Purchase Order_' . Str::slug($purchaseOrders->purchaseOrderId, '_') . '.pdf';
        return $pdf->download($fileName);

        // return view ('admin.POInvoice', compact('purchaseOrders', 'purchaseOrderItems'));

    }





    // Goods Received Note Controller

    public function goodsReceivedNote(Request $request){

        $search = $request->get('search');

        $query = DB::table('goods_received_notes')
        ->where('goods_received_notes.deleted', false)
        ->join('suppliers', 'goods_received_notes.supplierId', '=', 'suppliers.supplierId')
        ->join('purchase_orders', 'goods_received_notes.purchaseOrderId', '=', 'purchase_orders.purchaseOrderId')
        
        ->select(
            'goods_received_notes.*',
            'suppliers.supplierName as supplier_name',
            'purchase_orders.purchaseOrderId as purchase_order_id'
        )
        ->orderBy('goods_received_notes.created_at', 'desc');

        // If there is a search term, apply the search condition
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('goods_received_notes.grnId', 'like', '%' . $search . '%')
                ->orWhere('goods_received_notes.grnDate', 'like', '%' . $search . '%')
                ->orWhere('goods_received_notes.discount', 'like', '%' . $search . '%')
                ->orWhere('goods_received_notes.vat', 'like', '%' . $search . '%')
                ->orWhere('goods_received_notes.grandTotal', 'like', '%' . $search . '%')
                ->orWhere('suppliers.supplierName', 'like', '%' . $search . '%')
                ->orWhere('purchase_orders.purchaseOrderId', 'like', '%' . $search . '%');
            });
        }

        // Execute the query and get the results
        $grns = $query->get();

        return view('admin.goodsReceivedNote', compact('grns'));

    }



    public function fetchPurchaseOrderDetails(Request $request) {
        $purchaseOrderId = $request->purchase_order_id;

        $purchaseOrderDetails = DB::table('purchase_orders')
            ->join('purchase_order_items', 'purchase_orders.purchaseOrderId', '=', 'purchase_order_items.purchaseOrderId')
            ->join('items', 'purchase_order_items.itemId', '=', 'items.itemId')
            ->join('item_categories', 'purchase_order_items.itemCategoryId', '=', 'item_categories.itemCategoryId')
            ->join('suppliers', 'purchase_orders.supplierId', '=', 'suppliers.supplierId')
            ->select(
                'purchase_orders.purchaseOrderId',
                DB::raw('DATE_FORMAT(purchase_orders.purchaseOrderDate, "%Y-%m-%d") as purchaseOrderDate'),
                DB::raw('DATE_FORMAT(purchase_orders.expectedDelivery, "%Y-%m-%d") as expectedDelivery'),
                'purchase_orders.grandTotal',
                'purchase_orders.status',
                'purchase_order_items.sequenceNumber',
                'purchase_order_items.quantity',
                'purchase_order_items.unitPrice',
                'purchase_order_items.totalAmount',
                'items.itemId',
                'items.itemName',
                'item_categories.itemCategoryId',
                'item_categories.categoryName',
                'suppliers.supplierName',
                'suppliers.supplierId'
            )
            ->where('purchase_orders.purchaseOrderId', $purchaseOrderId)
            ->get();

        if ($purchaseOrderDetails->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Purchase order not found'
            ]);
        }

        $firstOrder = $purchaseOrderDetails->first();

        return response()->json([
            'success' => true,
            'supplier' => [
                'supplierId' => $firstOrder->supplierId,
                'supplierName' => $firstOrder->supplierName,
            ],
            'details' => [
                'purchaseOrderDate' => $firstOrder->purchaseOrderDate,
                'expectedDelivery' => $firstOrder->expectedDelivery,
                'grandTotal' => $firstOrder->grandTotal,
            ],
            'items' => $purchaseOrderDetails,
        ]);
    }


    

    public function addGoodsReceivedNote(){

        // $latestBatch = item_batches::latest('batchNumber')->first();
        // $nextBatchNumber = $batchNumber ? $batchNumber->batchNumber + 1 :  1;


        $latestBatch = DB::table('item_batches')
            // ->where('itemId', $itemId)
            ->orderBy('batchNumber', 'desc')
            ->value('batchNumber');

        $newBatchNumber = $latestBatch ? $latestBatch + 1 : 1;


        $suppliers = DB::table('suppliers')
        ->where('deleted', false) // Only fetch non-deleted suppliers
        ->get();

        $categories = DB::table('item_categories')
        ->where('deleted', false) // Only fetch non-deleted categories
        ->get();

        $items = DB::table('items')
        ->where('deleted', false) // Only fetch non-deleted items
        ->where('status', 'Active')
        ->get();

        $purchaseOrders = DB::table('purchase_orders')
        ->where('deleted', false) // Only fetch non-deleted suppliers
        ->where('status', 'Approved')
        ->get();

        // Group items by their category ID
        $itemsGroupedByCategory = $items->groupBy('itemCategoryId');

        // Map categories with their corresponding items
        $categoriesWithItems = $categories->mapWithKeys(function ($category) use ($itemsGroupedByCategory) {
            return [$category->itemCategoryId => $itemsGroupedByCategory->get($category->itemCategoryId, collect())];
        });

        return view('admin.addGoodsReceivedNote' , compact('suppliers', 'categories', 'items', 'categoriesWithItems', 'purchaseOrders', 'newBatchNumber'));

    }


    public function editGoodsReceivedNote() {
        
        return view('admin.editGoodsReceivedNote');
    }


    public function addGoodsReceivedNoteDB(Request $request) {

        // dd(request()->all());

        // Validate the form data
        $validatedData = $request->validate([
            'grn_id' => ['required', 'string', 'max:255', Rule::unique('goods_received_notes', 'grnId')],
            'purchase_order_id' => ['required', 'string', 'max:255','exists:purchase_orders,purchaseOrderId'],
            'grn_date' => ['required', 'date'],
            'supplier_name_id' => ['required', 'string', 'max:255', 'exists:suppliers,supplierId'],
            'grn_discount' => ['required', 'numeric', 'min:0'],
            'grn_vat' => ['required', 'numeric', 'min:0'],
            'grn_grand_total' => ['required', 'numeric'],

            'items' => ['required', 'array'],
            'items.*.sequence_number' => ['required', 'numeric', 'min:0'],
            'items.*.batch_number' => ['required', 'numeric', 'min:1'],
            'items.*.category_id' => ['required', 'string', 'exists:item_categories,itemCategoryId'],
            'items.*.grn_id' => ['required', 'string'],
            // 'items.*.item_id' => [
            //     'required',
            //     'string',
            //     Rule::unique('goods_received_note_items', 'itemId')->where(function ($query) use ($request) {
            //         return $query->where('grnId', $request->input('grn_id'));
            //     }),
            // ],
            'items.*.item_id' => [
                'required',
                'string',
                Rule::unique('goods_received_note_items', 'itemId')
                    ->where(function ($query) use ($request) {
                        return $query
                            ->where('grnId', $request->input('grn_id'))
                            ->where('sequenceNumber', $request->input('items.*.sequence_number'));
                    }),
            ],
            'items.*.quantity' => ['required', 'numeric', 'min:0'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.total_amount' => ['required', 'numeric', 'min:0'],
        ]);
        
        if (!$validatedData) {
            return redirect()->back()->withErrors($validatedData)->withInput();
        }

        // dd($validatedData);


        DB::beginTransaction();

        try {
            // Save purchase request
            $data = new goods_received_note;
            $data->grnId = $validatedData['grn_id'];
            $data->purchaseOrderId = $validatedData['purchase_order_id'];
            $data->grnDate = $validatedData['grn_date'];
            $data->supplierId = $validatedData['supplier_name_id'];
            $data->discount = $validatedData['grn_discount'];
            $data->vat = $validatedData['grn_vat'];
            $data->grandTotal = $validatedData['grn_grand_total'];
            $data->save();

            // Ensure items array is valid
            $items = $validatedData['items'] ?? [];

            // dd($items);

            if (!is_array($items)) {
                throw new \Exception('Invalid items data: items should be an array');
            }

            foreach ($items as $item) {
                // Ensure each item contains required keys
                $requiredKeys = ['grn_id', 'category_id', 'item_id', 'quantity', 'unit_price'];
                foreach ($requiredKeys as $key) {
                    if (!array_key_exists($key, $item)) {
                        throw new \Exception("Missing key: {$key} in item data");
                    }
                }
            
            // dd ($item);

                // Save purchase request items
                $grnItems = new goods_received_note_item;
 
                $grnItems->sequenceNumber = $item['sequence_number'];
                $grnItems->batchNumber = $item['batch_number'];
                $grnItems->grnId = $item['grn_id'];
                $grnItems->itemCategoryId = $item['category_id'];
                $grnItems->itemId = $item['item_id'];
                $grnItems->receivedQuantity = $item['quantity'];
                $grnItems->unitPrice = $item['unit_price'];
                $grnItems->totalAmount = $item['total_amount'];

                if (goods_received_note_item::isDuplicate($item['item_id'], $item['grn_id'], $item['sequence_number'])) {
                    throw new \Exception('Duplicate entry found for itemId, purchaseRequestId, and sequenceNumber');
                }

                $grnItems->save();

                // dd ($purchaseOrderItem);

                $itemBatchModel = Item_batches::where('itemId', $item['item_id'])->first();
                
                if ($itemBatchModel) {
                    $itemBatchModel->price = $item['unit_price'];
                    // $itemBatchModel->quantity += $item['quantity'];
                    $itemBatchModel->save();
                }

                $itemModel = new item_batches;

                $itemModel->itemId = $item['item_id'];
                $itemModel->batchNumber = $item['batch_number'];
                $itemModel->quantity = $item['quantity'];
                $itemModel->price = $item['unit_price'];
                $itemModel->save();


            }

            DB::commit(); // Commit the transaction

            toastr()->closeButton()->success('GRN Added Successfully');

            return redirect(Auth::user()->usertype . '/goodsReceivedNote');


        } catch (\Exception $e) {
            DB::rollBack(); // Rollback the transaction
            Log::error('Error saving purchase request: ' . $e->getMessage());
            throw $e;
        }

    }


    public function deleteGoodsReceivedNote(Request $request, $grnId) {

        $decodedId = urldecode($grnId);

        DB::table('goods_received_notes')
        ->where('grnId', $decodedId)
        ->update([
            'deleted' => true,
            'deletedBy' => $request->deletedBy, // Save the username in deletedBy
        ]);

        DB::table('goods_received_note_items')
        ->where('grnId', $decodedId)
        ->update([
            'deleted' => true,
            'deletedBy' => $request->deletedBy, // Save the username in deletedBy
        ]);

        toastr()->closeButton()->success('GRN Details Deleted Successfully');

        return redirect(Auth::user()->usertype . '/goodsReceivedNote');

    }

    
    public function viewGoodsReceivedNote($grnId) {

        $decodedId = urldecode($grnId);

        // dd ($decodedId);

        $grn = goods_received_note::join('suppliers', 'goods_received_notes.supplierId', '=', 'suppliers.supplierId')
        ->join('purchase_orders', 'goods_received_notes.purchaseOrderId', '=', 'purchase_orders.purchaseOrderId')
        ->select('goods_received_notes.*', 'suppliers.supplierName', 'purchase_orders.purchaseOrderId') // Include supplier columns
        ->where('goods_received_notes.grnId', $decodedId)
        ->first();

        $grnItems = goods_received_note_item::join('items', 'goods_received_note_items.itemId', '=', 'items.itemId')
        ->join('item_categories', 'goods_received_note_items.itemCategoryId', '=', 'item_categories.itemCategoryId')
        ->select('goods_received_note_items.*', 'items.itemName', 'item_categories.categoryName')
        ->where('goods_received_note_items.grnId', $decodedId)
        ->orderBy('goods_received_note_items.sequenceNumber', 'asc')
        ->get();

        return view('admin.viewGoodsReceivedNote', compact('grn', 'grnItems'));
    }


    public function downloadGRNInvoice($grnId) {

        $decodedId = urldecode($grnId);

        $grn = goods_received_note::join('suppliers', 'goods_received_notes.supplierId', '=', 'suppliers.supplierId')
        ->join('purchase_orders', 'goods_received_notes.purchaseOrderId', '=', 'purchase_orders.purchaseOrderId')
        ->select('goods_received_notes.*', 'suppliers.supplierName', 'purchase_orders.purchaseOrderId') // Include supplier columns
        ->where('goods_received_notes.grnId', $decodedId)
        ->first();

        $grnItems = goods_received_note_item::join('items', 'goods_received_note_items.itemId', '=', 'items.itemId')
        ->join('item_categories', 'goods_received_note_items.itemCategoryId', '=', 'item_categories.itemCategoryId')
        ->select('goods_received_note_items.*', 'items.itemName', 'item_categories.categoryName')
        ->where('goods_received_note_items.grnId', $decodedId)
        ->orderBy('goods_received_note_items.sequenceNumber', 'asc')
        ->get();

        $pdf = PDF::loadView('admin.GRNInvoice', compact('grn', 'grnItems'))
        ->setPaper('A4')
        ->setOption('isRemoteEnabled', true);

        $fileName = 'GRN Invoice_' . Str::slug($grn->grnId, '_') . '.pdf';
        return $pdf->download($fileName);

        // return view ('admin.GRNInvoice', compact('grn', 'grnItems'));
    }




    // Work Order Controller

    public function workOrder(Request $request) {

        $search = $request->get('search');

        $query = DB::table('work_orders')
        ->where('work_orders.deleted', false)
        ->join('project_details', 'work_orders.projectId', '=', 'project_details.projectId')
        
        ->select(
            'work_orders.*',
            'project_details.projectName as project_name'
        )
        ->orderBy('work_orders.created_at', 'desc');

        // If there is a search term, apply the search condition
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('work_orders.workOrderId', 'like', '%' . $search . '%')
                ->orWhere('work_orders.projectId', 'like', '%' . $search . '%')
                ->orWhere('work_orders.description', 'like', '%' . $search . '%')
                ->orWhere('work_orders.startDate', 'like', '%' . $search . '%')
                ->orWhere('work_orders.endDate', 'like', '%' . $search . '%')
                ->orWhere('work_orders.status', 'like', '%' . $search . '%')
                ->orWhere('project_details.projectName', 'like', '%' . $search . '%');
            });
        }

        // Execute the query and get the results
        $workOrders = $query->get();

        return view('admin.workOrder',compact('workOrders'));
    }
    

    public function addWorkOrder(){

        $projects = DB::table('project_details')
        ->where('project_details.deleted', false)
        ->get();

        $employees = DB::table('employees')
        ->where('employees.deleted', false)
        ->get();

        $categories = DB::table('item_categories')
        ->where('deleted', false) // Only fetch non-deleted categories
        ->get();

        $items = DB::table('items')
        ->where('deleted', false) // Only fetch non-deleted items
        ->where('status', 'Active')
        ->get();

        // Group items by their category ID
        $itemsGroupedByCategory = $items->groupBy('itemCategoryId');

        // Map categories with their corresponding items
        $categoriesWithItems = $categories->mapWithKeys(function ($category) use ($itemsGroupedByCategory) {
            return [$category->itemCategoryId => $itemsGroupedByCategory->get($category->itemCategoryId, collect())];
        });


        return view('admin.addWorkOrder', compact('projects', 'employees', 'categories', 'items', 'categoriesWithItems'));
    }

    public function fetchWorkOrderItems (Request $request) {

        $workOrderId = $request->work_order_id;

        $workOrderItems = DB::table('work_order_items')
        ->join('items', 'work_order_items.itemId', '=', 'items.itemId')
        ->join('item_categories', 'work_order_items.itemCategoryId', '=', 'item_categories.itemCategoryId')
        ->select(
            'work_order_items.*',
            'items.itemId',
            'items.itemName',
            'item_categories.itemCategoryId',
            'item_categories.categoryName'
        )
        ->where('workOrderId', $workOrderId)
        ->get();

        if ($workOrderItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Work order not found'
            ]);
        }

        // dd ($workOrderItems);

        return response()->json([
            'success' => true,
            'items' => $workOrderItems,
        ]);
        
    }


    public function editWorkOrder($workOrderId){

        $decodedId = urldecode($workOrderId);

        $workOrder = DB::table('work_orders')
        ->where('work_orders.workOrderId', $decodedId)
        ->join('project_details', 'work_orders.projectId', '=', 'project_details.projectId')
        ->join('employees', 'work_orders.assignedTo', '=', 'employees.employeeId')
        ->select(
            'work_orders.*',
            'project_details.projectName as projectName',
            'employees.employeeName as employeeName'
        )
        ->first();

        $workOrder->startDate = Carbon::parse($workOrder->startDate);
        $workOrder->endDate = Carbon::parse($workOrder->endDate);

        $projects = DB::table('project_details')
        ->where('project_details.deleted', false)
        ->get();

        $employees = DB::table('employees')
        ->where('employees.deleted', false)
        ->get();

        $categories = DB::table('item_categories')
        ->where('deleted', false) // Only fetch non-deleted categories
        ->get();

        $items = DB::table('items')
        ->where('deleted', false) // Only fetch non-deleted items
        ->where('status', 'Active')
        ->get();

        // Group items by their category ID
        $itemsGroupedByCategory = $items->groupBy('itemCategoryId');

        // Map categories with their corresponding items
        $categoriesWithItems = $categories->mapWithKeys(function ($category) use ($itemsGroupedByCategory) {
            return [$category->itemCategoryId => $itemsGroupedByCategory->get($category->itemCategoryId, collect())];
        });

        return view('admin.editWorkOrder', compact('workOrder', 'projects', 'employees', 'categories', 'items', 'categoriesWithItems'));
    }


    public function addWorkOrderDB(Request $request) {
    
        // dd ($request->all());

        // Validate the form data
        $validatedData = $request->validate([
            'work_order_id' => ['required', 'string', 'max:255', Rule::unique('work_orders', 'workOrderId')],
            'project_id' => ['required', 'string', 'max:255', 'exists:project_details,projectId'],
            'assigned_to' => ['required', 'string', 'max:255', 'exists:employees,employeeId'],
            'description' => ['nullable', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date'],
            'status' => ['required', 'string', 'max:255'],

            'items' => ['required', 'array'],
            'items.*.sequence_number' => ['required', 'numeric', 'min:0'],
            'items.*.category_id' => ['required', 'string', 'exists:item_categories,itemCategoryId'],
            'items.*.work_order_id' => ['required', 'string'],
            // 'items.*.item_id' => [
            //     'required',
            //     'string',
            //     Rule::unique('purchase_request_items', 'itemId')->where(function ($query) use ($request) {
            //         return $query->where('purchaseRequestId', $request->input('purchase_request_id'));
            //     }),
            // ],
            'items.*.item_id' => [
                'required',
                'string',
                Rule::unique('work_order_items', 'itemId')
                    ->where(function ($query) use ($request) {
                        return $query
                            ->where('workOrderId', $request->input('work_order_id'))
                            ->where('sequenceNumber', $request->input('items.*.sequence_number'));
                    }),
            ],
            'items.*.quantity' => ['required', 'numeric', 'min:0'],
        ]);
        
        if (!$validatedData) {
            return redirect()->back()->withErrors($validatedData)->withInput();
        }

        // dd($validatedData);


        DB::beginTransaction();

        try {
            // Save purchase request
            $data = new work_order;
            $data->workOrderId = $validatedData['work_order_id'];
            $data->projectId = $validatedData['project_id'];
            $data->assignedTo = $validatedData['assigned_to'];
            $data->description = $validatedData['description'];
            $data->startDate = $validatedData['start_date'];
            $data->endDate = $validatedData['end_date'];
            $data->status = $validatedData['status'] ?? 'Pending';
            $data->save();

            // Ensure items array is valid
            $items = $validatedData['items'] ?? [];

            // dd($items);

            if (!is_array($items)) {
                throw new \Exception('Invalid items data: items should be an array');
            }

            foreach ($items as $item) {
                // Ensure each item contains required keys
                $requiredKeys = ['work_order_id', 'category_id', 'item_id', 'quantity'];
                foreach ($requiredKeys as $key) {
                    if (!array_key_exists($key, $item)) {
                        throw new \Exception("Missing key: {$key} in item data");
                    }
                }
            
                // dd ($item);

                // Save purchase request items
                $workOrderItem = new work_order_item;
 
                $workOrderItem->sequenceNumber = $item['sequence_number'];
                $workOrderItem->workOrderId = $item['work_order_id'];
                $workOrderItem->itemCategoryId = $item['category_id'];
                $workOrderItem->itemId = $item['item_id'];
                $workOrderItem->quantity = $item['quantity'];

                if (work_order_item::isDuplicate($item['item_id'], $item['work_order_id'], $item['sequence_number'])) {
                    // throw new \Exception('Duplicate entry found for itemId, workOrderId, and sequenceNumber');
                    toastr()->closeButton()->error('Duplicate entry found for itemId, workOrderId, and sequenceNumber');
                }

                $workOrderItem->save();

                // dd ($purchaseRequestItem); 

                

            }

            DB::commit(); // Commit the transaction

            toastr()->closeButton()->success('Work Order Added Successfully');

            return redirect(Auth::user()->usertype . '/workOrder');


        } catch (\Exception $e) {
            DB::rollBack(); // Rollback the transaction
            Log::error('Error saving work order: ' . $e->getMessage());
            throw $e;
        }



    }


    public function updateWorkOrderDB(Request $request, $workOrderId) {

        // dd ($request->all());

        $validatedData = $request->validate([
            'work_order_id' => ['required', 'string', 'max:255'],
            'project_id' => ['required', 'string', 'max:255', 'exists:project_details,projectId'],
            'assigned_to' => ['required', 'string', 'max:255', 'exists:employees,employeeId'],
            'description' => ['nullable', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date'],
            'status' => ['required', 'string', 'max:255'],

            'items' => ['required', 'array'],
            'items.*.sequence_number' => ['required', 'numeric'],
            'items.*.category_id' => ['required', 'string', 'exists:item_categories,itemCategoryId'],
            'items.*.work_order_id' => ['required', 'string'],
            'items.*.item_id' => [
                'required',
                'string',
                // Rule::unique('work_order_items', 'itemId')
                //     // ->ignore($request->input('items.*.item_id'), 'itemId')
                //     ->where(function ($query) use ($request) {
                //         return $query
                //             ->where('workOrderId', $request->input('work_order_id'));
                //     }),
            ],
            'items.*.quantity' => ['required', 'numeric', 'min:0'],
        ]);

        DB::beginTransaction();

        try {
            // Save purchase request
            $data = work_order::find($validatedData['work_order_id']);
            $data->projectId = $validatedData['project_id'];
            $data->assignedTo = $validatedData['assigned_to'];
            $data->description = $validatedData['description'];
            $data->startDate = $validatedData['start_date'];
            $data->endDate = $validatedData['end_date'];
            $data->status = $validatedData['status'];
            $data->save();

            // dd($items);

            // Ensure items array is valid
            $items = $validatedData['items'] ?? [];

            if (!is_array($items)) {
                throw new \Exception('Invalid items data: items should be an array');
            }

            foreach ($items as $item) {
                // Ensure each item contains required keys
                $requiredKeys = ['category_id', 'item_id', 'quantity'];
                foreach ($requiredKeys as $key) {
                    if (!array_key_exists($key, $item)) {
                        throw new \Exception("Missing key: {$key} in item data");
                    }
                }
            
                // dd ($item);

                // Track this item for deletion logic later
                $submittedItemKeys[] = $item['item_id'];

                

                $existingWorkOrderItems = work_order_item::where('itemId', $item['item_id'])
                ->where('workOrderId', $item['work_order_id'])
                ->first();

                if ($existingWorkOrderItems) {

                $existingWorkOrderItems->sequenceNumber = $item['sequence_number'];
                $existingWorkOrderItems->workOrderId = $item['work_order_id'];
                $existingWorkOrderItems->itemCategoryId = $item['category_id'];
                $existingWorkOrderItems->itemId = $item['item_id'];
                $existingWorkOrderItems->quantity = $item['quantity'];

                $existingWorkOrderItems->save();

                }else {

                    $workOrderItem = new work_order_item;
 
                    $workOrderItem->sequenceNumber = $item['sequence_number'];
                    $workOrderItem->workOrderId = $item['work_order_id'];
                    $workOrderItem->itemCategoryId = $item['category_id'];
                    $workOrderItem->itemId = $item['item_id'];
                    $workOrderItem->quantity = $item['quantity'];
                    $workOrderItem->save();
                }

                // Now soft-delete any items NOT in submittedItemKeys
                work_order_item::where('workOrderId', $item['work_order_id'])
                ->whereNotIn('itemId', $submittedItemKeys)
                ->delete();

                // Save purchase request items
                // work_order_item::updateOrCreate(
                //     [
                //         'itemId' => $item['item_id'],
                //         'workOrderId' => $item['work_order_id'],
                //     ],
                //     [
                //         'sequenceNumber' => $item['sequence_number'],
                //         'itemCategoryId' => $item['category_id'],
                //         'quantity' => $item['quantity'],
                //     ]
                // );

            }

            DB::commit(); // Commit the transaction
        } catch (\Exception $e) {
            // DB::rollBack();
            Log::error('Error saving work order: ' . $e->getMessage());
            throw $e;
        }

        // dd ($validator);

        toastr()->closeButton()->success('Work Order Updated Successfully');

        return redirect(Auth::user()->usertype . '/workOrder');
    }



    public function deleteWorkOrder(Request $request, $workOrderId) {

        $decodedId = urldecode($workOrderId);

        DB::table('work_orders')
        ->where('workOrderId', $decodedId)
        ->update([
            'deleted' => true,
            'deletedBy' => $request->deletedBy, // Save the username in deletedBy
        ]);

        DB::table('work_order_items')
        ->where('workOrderId', $decodedId)
        ->update([
            'deleted' => true,
            'deletedBy' => $request->deletedBy, // Save the username in deletedBy
        ]);

        DB::table('work_order_progress')
        ->where('workOrderId', $decodedId)
        ->update([
            'deleted' => true,
            'deletedBy' => $request->deletedBy, // Save the username in deletedBy
        ]);

        DB::table('work_order_progress_items')
        ->where('workOrderId', $decodedId)
        ->update([
            'deleted' => true,
            'deletedBy' => $request->deletedBy, // Save the username in deletedBy
        ]);

        DB::table('work_order_progress_employee')
        ->where('workOrderId', $decodedId)
        ->update([
            'deleted' => true,
            'deletedBy' => $request->deletedBy, // Save the username in deletedBy
        ]);

        toastr()->closeButton()->success('Work Order Details Deleted Successfully');

        return redirect(Auth::user()->usertype . '/workOrder');

    }


    public function viewWorkOrder($workOrderId) {
        $decodedId = urldecode($workOrderId);
    
        $workOrders = work_order::join('project_details', 'work_orders.projectId', '=', 'project_details.projectId')
            ->join('employees', 'work_orders.assignedTo', '=', 'employees.employeeId')
            ->select('work_orders.*', 'project_details.projectName', 'employees.employeeName')
            ->where('work_orders.workOrderId', $decodedId)
            ->first();
    
        if (!$workOrders) {
            return redirect()->back()->with('error', 'Work Order not found.');
        }
    
        $workOrderItems = work_order_item::join('items', 'work_order_items.itemId', '=', 'items.itemId')
            ->join('item_categories', 'work_order_items.itemCategoryId', '=', 'item_categories.itemCategoryId')
            ->select('work_order_items.*', 'items.itemName', 'item_categories.categoryName')
            ->where('work_order_items.workOrderId', $decodedId)
            ->orderBy('work_order_items.sequenceNumber')
            ->get();
    
        $workOrderProgress = work_order_progress::where('workOrderId', $decodedId)->get();
    
        // Store items grouped by WorkOrderProgressId
        $workOrderProgressItems = [];
    
        foreach ($workOrderProgress as $progress) {
            $workOrderProgressItems[$progress->WorkOrderProgressId] = work_order_progress_items::join('items', 'work_order_progress_items.itemId', '=', 'items.itemId')
                ->join('item_categories', 'work_order_progress_items.itemCategoryId', '=', 'item_categories.itemCategoryId')
                ->select('work_order_progress_items.*', 'items.itemName', 'item_categories.categoryName')
                ->where('work_order_progress_items.WorkOrderProgressId', $progress->WorkOrderProgressId)
                ->orderBy('work_order_progress_items.sequenceNumber')
                ->get();
        }

        $workOrderProgressEmployees = [];

        foreach ($workOrderProgress as $progress) {
            $workOrderProgressEmployees[$progress->WorkOrderProgressId] = work_order_progress__employee::join('employees', 'work_order_progress_employee.employeeId', '=', 'employees.employeeId')
                ->select('work_order_progress_employee.*', 'employees.employeeName')
                ->where('work_order_progress_employee.WorkOrderProgressId', $progress->WorkOrderProgressId)
                ->orderBy('work_order_progress_employee.sequenceNumber')
                ->get();
        }
    
        // $workOrderProgressEmployees = work_order_progress__employee::join('employees', 'work_order_progress_employee.employeeId', '=', 'employees.employeeId')
        //     ->select('work_order_progress_employee.*', 'employees.employeeName')
        //     ->where('work_order_progress_employee.workOrderId', $decodedId)
        //     ->orderBy('work_order_progress_employee.sequenceNumber')
        //     ->get();
    
        return view('admin.viewWorkOrder', compact(
            'workOrders',
            'workOrderItems',
            'workOrderProgress',
            'workOrderProgressItems',
            'workOrderProgressEmployees'
        ));
    }




    public function approveWorkOrder($workOrderId) {

        $decodedId = urldecode($workOrderId);

        $workOrder = work_order::find($decodedId);

        if (!$workOrder) {
            return redirect()->back()->with('error', 'Work Order not found.');
        }

        $workOrder->status = 'On Going';
        $workOrder->save();

        toastr()->closeButton()->success('Work Order approved successfully.');

        return redirect(Auth::user()->usertype . '/workOrder');

    }


    public function declineWorkOrder($workOrderId) {

        $decodedId = urldecode($workOrderId);

        $workOrder = work_order::find($decodedId);

        if (!$workOrder) {
            return redirect()->back()->with('error', 'Work Order not found.');
        }

        $workOrder->status = 'Declined';
        $workOrder->save();

        toastr()->closeButton()->success('Work Order declined successfully.');

        return redirect(Auth::user()->usertype . '/workOrder');

    }


    public function resetWorkOrder($workOrderId) {

        $decodedId = urldecode($workOrderId);

        $workOrder = work_order::find($decodedId);

        if (!$workOrder) {
            return redirect()->back()->with('error', 'Work Order not found.');
        }

        $workOrder->status = 'Pending';
        $workOrder->save();

        toastr()->closeButton()->success('Work Order reset successfully.');

        return redirect(Auth::user()->usertype . '/workOrder');

    }


    public function completeWorkOrder($workOrderId) {

        $decodedId = urldecode($workOrderId);

        $workOrder = work_order::find($decodedId);

        if (!$workOrder) {
            return redirect()->back()->with('error', 'Work Order not found.');
        }

        $workOrder->status = 'Completed';
        $workOrder->save();

        toastr()->closeButton()->success('Work Order approved successfully.');

        return redirect(Auth::user()->usertype . '/workOrder');

    }



    public function downloadWOInvoice($workOrderId) {

        $decodedId = urldecode($workOrderId);

        $workOrder = work_order::join('project_details', 'work_orders.projectId', '=', 'project_details.projectId')
        ->select('work_orders.*', 'project_details.projectName')
        ->where('work_orders.workOrderId', $decodedId)
        ->first();

        $workOrderItems = work_order_item::join('items', 'work_order_items.itemId', '=', 'items.itemId')
        ->join('item_categories', 'work_order_items.itemCategoryId', '=', 'item_categories.itemCategoryId')
        ->select('work_order_items.*', 'items.itemName', 'item_categories.categoryName')
        ->where('work_order_items.workOrderId', $decodedId)
        ->orderBy('work_order_items.sequenceNumber')
        ->get();

        $workOrderProgress = work_order_progress::where('workOrderId', $decodedId)->get();
    
        // Store items grouped by WorkOrderProgressId
        $workOrderProgressItems = [];
        
        foreach ($workOrderProgress as $progress) {
            $workOrderProgressItems[$progress->WorkOrderProgressId] = work_order_progress_items::join('items', 'work_order_progress_items.itemId', '=', 'items.itemId')
                ->join('item_categories', 'work_order_progress_items.itemCategoryId', '=', 'item_categories.itemCategoryId')
                ->select('work_order_progress_items.*', 'items.itemName', 'item_categories.categoryName')
                ->where('work_order_progress_items.WorkOrderProgressId', $progress->WorkOrderProgressId)
                ->orderBy('work_order_progress_items.sequenceNumber')
                ->get();
        }

        // dd($workOrderProgressItems);



        $pdf = Pdf::loadView('admin.WOInvoice', compact('workOrder', 'workOrderItems', 'workOrderProgress', 'workOrderProgressItems', 'progress'))
        ->setPaper('A4')
        ->setOption('isRemoteEnabled', true);

        $fileName = 'Work Order_' . Str::slug($workOrder->workOrderId, '_') . '.pdf';
        return $pdf->download($fileName);

        // return view ('admin.issueInvoice', compact('issues', 'issueItems'));

    }



    public function WODailyUpdate($workOrderId) {

        $decodedId = urldecode($workOrderId);

        $workOrders = work_order::join('project_details', 'work_orders.projectId', '=', 'project_details.projectId')
        ->join('employees', 'work_orders.assignedTo', '=', 'employees.employeeId')
        ->select('work_orders.*', 'project_details.projectName', 'employees.employeeName')
        ->where('work_orders.workOrderId', $decodedId)
        ->first();

        // Get the highest WorkOrderProgressId and increment it
        $latestWorkOrderProgressId = work_order_progress::max('WorkOrderProgressId');
        $newWorkOrderProgressId = $latestWorkOrderProgressId ? $latestWorkOrderProgressId + 1 : 1;



        $employees = DB::table('employees')
        ->where('employees.deleted', false)
        ->where('employees.employeeStatus', 'Active')
        ->get();

        $categories = DB::table('item_categories')
        ->where('deleted', false) // Only fetch non-deleted categories
        ->get();

        $items = DB::table('items')
        ->where('deleted', false) // Only fetch non-deleted items
        ->where('status', 'Active')
        ->get();

        // Group items by their category ID
        $itemsGroupedByCategory = $items->groupBy('itemCategoryId');

        // Map categories with their corresponding items
        $categoriesWithItems = $categories->mapWithKeys(function ($category) use ($itemsGroupedByCategory) {
            return [$category->itemCategoryId => $itemsGroupedByCategory->get($category->itemCategoryId, collect())];
        });

        


        return view('admin.WODailyUpdate', compact('workOrders', 'employees', 'categoriesWithItems', 'items','categories', 'newWorkOrderProgressId'));
    }


    public function addWODailyUpdateDB(Request $request) {
        
        // dd ($request->all());

        $validatedData = $request->validate([
            'daily_progress_id' => ['required', 'string'],
            'work_order_id' => ['required', 'string', 'max:255', 'exists:work_orders,workOrderId'],
            'updated_by' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'string', 'max:255'],

            'items' => ['required', 'array'],
            'items.*.daily_progress_id' => ['required', 'numeric'],
            'items.*.sequence_number' => ['required', 'numeric', 'min:0'],
            'items.*.category_id' => ['required', 'string', 'exists:item_categories,itemCategoryId'],
            // 'items.*.work_order_id' => ['required', 'string'],
            'items.*.item_id' => [
                'required',
                'string',
                'exists:items,itemId',
                // Rule::unique('work_order_progress_items', 'itemId')
                //     ->where(function ($query) use ($request) {
                //         return $query
                //             ->where('workOrderId', $request->input('work_order_id'))
                //             ->where('sequenceNumber', $request->input('items.*.sequence_number'));
                //     }),
            ],
            'items.*.quantity' => ['required', 'numeric', 'min:1'],

            'employees' => ['required', 'array'],
            'employees.*.daily_progress_id' => ['required', 'numeric'],
            'employees.*.sequence_number' => ['required', 'numeric', 'min:0'],
            'employees.*.work_order_id' => ['required', 'string'],
            'employees.*.employee_id' => ['required', 'string', 'exists:employees,employeeId'],
            'employees.*.start_time' => ['required', 'date_format:H:i'],
            'employees.*.end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'employees.*.worked_hours' => ['required', 'string', 'min:1'],
            'employees.*.payment' => ['required', 'numeric', 'min:1'],
        ]);


        if (!$validatedData) {
            return redirect()->back()->withErrors($validatedData)->withInput();
        }

        // dd ($validatedData);

        
        DB::beginTransaction();

        try {
            $workOrderprogress = new work_order_progress();
            $workOrderprogress->WorkOrderProgressId = $validatedData['daily_progress_id'];
            $workOrderprogress->workOrderId = $validatedData['work_order_id'];
            $workOrderprogress->updatedBy = $validatedData['updated_by'];
            $workOrderprogress->date = $validatedData['date'];
            $workOrderprogress->description = $validatedData['description'];
            $workOrderprogress->status = $validatedData['status'];
            $workOrderprogress->save();


            // Ensure items array is valid
            $items = $validatedData['items'] ?? [];

            // dd($items);

            if (!is_array($items)) {
                throw new \Exception('Invalid items data: items should be an array');
            }


            foreach ($items as $item) {
                // Ensure each item contains required keys
                $requiredKeys = ['category_id', 'item_id', 'quantity'];
                foreach ($requiredKeys as $key) {
                    if (!array_key_exists($key, $item)) {
                        throw new \Exception("Missing key: {$key} in item data");
                    }
                }
            
                // dd ($item);

                // Save work order progress items
                $workOrderprogressItems = new work_order_progress_items();
 
                $workOrderprogressItems->WorkOrderProgressId = $item['daily_progress_id'];
                $workOrderprogressItems->sequenceNumber = $item['sequence_number'];
                $workOrderprogressItems->workOrderId = $validatedData['work_order_id'];
                $workOrderprogressItems->itemCategoryId = $item['category_id'];
                $workOrderprogressItems->itemId = $item['item_id'];
                $workOrderprogressItems->quantity = $item['quantity'];

                // if (work_order_progress::isDuplicate($item['item_id'], $item['work_order_id'], $item['sequence_number'])) {
                //     // throw new \Exception('Duplicate entry found for itemId, workOrderId, and sequenceNumber');
                //     toastr()->closeButton()->error('Duplicate entry found for itemId, workOrderId, and sequenceNumber');
                // }

                $workOrderprogressItems->save();

                // dd ($purchaseRequestItem); 

            }



            // Ensure employees array is valid
            $employees = $validatedData['employees'] ?? [];

            if (!is_array($employees)) {
                throw new \Exception('Invalid employees data: employees should be an array');
            }

            foreach ($employees as $employee) {
                // Ensure each employee contains required keys
                $requiredKeys = ['employee_id', 'start_time', 'end_time', 'worked_hours', 'payment'];
                foreach ($requiredKeys as $key) {
                    if (!array_key_exists($key, $employee)) {
                        throw new \Exception("Missing key: {$key} in item data");
                    }
                }

                // dd ($employee);

                //save work order progress employees
                $workOrderprogressEmps = new work_order_progress__employee();

                $workOrderprogressEmps->WorkOrderProgressId = $item['daily_progress_id'];
                $workOrderprogressEmps->sequenceNumber = $employee['sequence_number'];
                $workOrderprogressEmps->workOrderId = $validatedData['work_order_id'];
                $workOrderprogressEmps->employeeId = $employee['employee_id'];
                $workOrderprogressEmps->startTime = $employee['start_time'];
                $workOrderprogressEmps->endTime = $employee['end_time'];
                $workOrderprogressEmps->workedHours = $employee['worked_hours'];
                $workOrderprogressEmps->payment = $employee['payment'];

                $workOrderprogressEmps->save();

            }


            DB::commit(); // Commit the transaction

            toastr()->closeButton()->success('Work Order Progress Updated Successfully');

            return redirect(Auth::user()->usertype . '/workOrder');
            


        } catch (\Exception $e) {
                DB::rollBack(); // Rollback the transaction
                Log::error('Error saving work order: ' . $e->getMessage());
                throw $e;
        }

    }



    // Material Issue Controller

    public function issue(Request $request) {

        $search = $request->get('search');

        $query = DB::table('issues')
        ->where('issues.deleted', false)
        ->join('project_details', 'issues.projectId', '=', 'project_details.projectId')
        ->join('employees', 'issues.employeeId', '=', 'employees.employeeId')
        
        ->select(
            'issues.*',
            'project_details.projectName as project_name',
            'employees.employeeName as employee_name'
        )
        ->orderBy('issues.created_at', 'desc');

        // If there is a search term, apply the search condition
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('issues.issueId', 'like', '%' . $search . '%')
                ->orWhere('issues.issuedBy', 'like', '%' . $search . '%')
                ->orWhere('issues.issueDate', 'like', '%' . $search . '%')
                ->orWhere('issues.status', 'like', '%' . $search . '%')
                ->orWhere('project_details.projectName', 'like', '%' . $search . '%')
                ->orWhere('employees.employeeName', 'like', '%' . $search . '%');
            });
        }

        // Execute the query and get the results
        $issues = $query->get();

        return view('admin.issue', compact('issues'));
    }
    

    public function addIssue(){

        $projects = DB::table('project_details')
        ->where('project_details.deleted', false)
        ->get();

        $employees = DB::table('employees')
        ->where('deleted', false) // Only fetch non-deleted suppliers
        ->get();

        $categories = DB::table('item_categories')
        ->where('deleted', false) // Only fetch non-deleted categories
        ->get();

        // Join items with item_batches and calculate total quantity for each item
        $items = DB::table('items')
        ->join('item_batches', 'items.itemId', '=', 'item_batches.itemId')
        ->where('items.deleted', false)
        ->where('items.status', 'Active')
        ->select(
            'items.itemId', 
            'items.itemName', 
            'items.itemCategoryId',
            DB::raw('SUM(item_batches.quantity) as total_quantity')
        )
        ->groupBy('items.itemId', 'items.itemName', 'items.itemCategoryId')
        ->get();

        // Group items by their category ID
        $itemsGroupedByCategory = $items->groupBy('itemCategoryId');

        // Map categories with their corresponding items
        $categoriesWithItems = $categories->mapWithKeys(function ($category) use ($itemsGroupedByCategory) {
            return [$category->itemCategoryId => $itemsGroupedByCategory->get($category->itemCategoryId, collect())];
        });


        return view('admin.addIssue', compact('projects', 'categories', 'items', 'categoriesWithItems', 'employees'));

    }


    public function editIssue() {
        
        return view('admin.editIssue');
    }


    public function addIssueDB(Request $request) {
    
        // dd ($request->all());

        // Validate the form data
        $validatedData = $request->validate([
            'issue_id' => ['required', 'string', 'max:255', Rule::unique('issues', 'issueId')],
            'project_id' => ['required', 'string', 'max:255', 'exists:project_details,projectId'],
            'issued_to' => ['nullable', 'string', 'max:255', 'exists:employees,employeeId'],
            'issued_by' => ['required', 'string', 'max:255'],
            'issue_date' => ['required', 'date'],
            'status' => ['required', 'string', 'max:255'],

            'items' => ['required', 'array'],
            'items.*.sequence_number' => ['required', 'numeric', 'min:0'],
            'items.*.category_id' => ['required', 'string', 'exists:item_categories,itemCategoryId'],
            'items.*.issue_id' => ['required', 'string'],
            // 'items.*.item_id' => [
            //     'required',
            //     'string',
            //     Rule::unique('purchase_request_items', 'itemId')->where(function ($query) use ($request) {
            //         return $query->where('purchaseRequestId', $request->input('purchase_request_id'));
            //     }),
            // ],
            'items.*.item_id' => [
                'required',
                'string',
                Rule::unique('issue_items', 'itemId')
                    ->where(function ($query) use ($request) {
                        return $query
                            ->where('issueId', $request->input('issue_id'))
                            ->where('sequenceNumber', $request->input('items.*.sequence_number'));
                    }),
            ],
            'items.*.quantity' => ['required', 'numeric', 'min:0'],
        ]);
        
        if (!$validatedData) {
            return redirect()->back()->withErrors($validatedData)->withInput();
        }

        // dd($validatedData);


        DB::beginTransaction();

        try {
            // Save purchase request
            $data = new issue;
            $data->issueId = $validatedData['issue_id'];
            $data->projectId = $validatedData['project_id'];
            $data->employeeId = $validatedData['issued_to'];
            $data->issuedBy = $validatedData['issued_by'];
            $data->issueDate = $validatedData['issue_date'];
            $data->status = $validatedData['status'] ?? 'Open';
            $data->save();

            // Ensure items array is valid
            $items = $validatedData['items'] ?? [];

            // dd($items);

            if (!is_array($items)) {
                throw new \Exception('Invalid items data: items should be an array');
            }

            foreach ($items as $item) {
                // Ensure each item contains required keys
                $requiredKeys = ['issue_id', 'sequence_number', 'category_id', 'item_id', 'quantity'];
                foreach ($requiredKeys as $key) {
                    if (!array_key_exists($key, $item)) {
                        throw new \Exception("Missing key: {$key} in item data");
                    }
                }
            
            // dd ($item);

                // Save purchase request items
                $issueItem = new issue_item;
 
                $issueItem->sequenceNumber = $item['sequence_number'];
                $issueItem->issueId = $item['issue_id'];
                $issueItem->itemCategoryId = $item['category_id'];
                $issueItem->itemId = $item['item_id'];
                $issueItem->quantity = $item['quantity'];

                if (issue_item::isDuplicate($item['item_id'], $item['issue_id'], $item['sequence_number'])) {
                    // throw new \Exception('Duplicate entry found for itemId, workOrderId, and sequenceNumber');
                    toastr()->closeButton()->error('Duplicate entry found for Items record');
                }

                $issueItem->save();

                // $itemModel = Item::find($item['item_id']);
                // if ($itemModel) {
                //     $itemModel->quantity -= $item['quantity'];
                //     $itemModel->save();
                // }


                // Get the batches for an item, ordered by oldest first
                $batches = DB::table('item_batches')
                ->where('itemId', $item['item_id'])
                ->where('quantity', '>', 0) // Only non-empty batches
                ->orderBy('batchNumber', 'asc')
                ->lockForUpdate() // Lock rows for consistent updates during the transaction
                ->get();

                $remainingQuantityToIssue = $item['quantity'];

                foreach ($batches as $batch) {
                    if ($remainingQuantityToIssue <= 0) {
                        break;
                    }
        
                    if ($batch->quantity >= $remainingQuantityToIssue) {
                        // Deduct from the current batch
                        DB::table('item_batches')
                            ->where('batchNumber', $batch->batchNumber)
                            ->update(['quantity' => $batch->quantity - $remainingQuantityToIssue]);
        
                        $remainingQuantityToIssue = 0;
                    } else {
                        // Consume the entire batch and move to the next
                        $remainingQuantityToIssue -= $batch->quantity;
                        DB::table('item_batches')
                            ->where('batchNumber', $batch->batchNumber)
                            ->update(['quantity' => 0]);
                    }
                }

                if ($remainingQuantityToIssue > 0) {
                    // Handle insufficient quantity scenario
                    return back()->withErrors('Not enough stock to fulfill the request.');
                }


                

            }

            DB::commit(); // Commit the transaction

            toastr()->closeButton()->success('Material Issue Added Successfully');

            return redirect(Auth::user()->usertype . '/issue');


        } catch (\Exception $e) {
            DB::rollBack(); // Rollback the transaction
            Log::error('Error saving Material Issue: ' . $e->getMessage());
            throw $e;
        }

        
    }


    public function viewIssue($issueId) {

        $decodedId = urldecode($issueId);

        $issues = issue::join('project_details', 'issues.projectId', '=', 'project_details.projectId')
        ->join('employees', 'issues.employeeId', '=', 'employees.employeeId')
        ->select('issues.*', 'project_details.projectName', 'employees.employeeName')
        ->where('issues.issueId', $decodedId)
        ->first();

        $issueItems = issue_item::join('items', 'issue_items.itemId', '=', 'items.itemId')
        ->join('item_categories', 'issue_items.itemCategoryId', '=', 'item_categories.itemCategoryId')
        ->select('issue_items.*', 'items.itemName', 'item_categories.categoryName')
        ->where('issue_items.issueId', $decodedId)
        ->orderBy('issue_items.sequenceNumber')
        ->get();

        if (!$issues) {
            return redirect()->back()->with('error', 'Material Issue not found.');
        }
    
        return view('admin.viewIssue', compact('issues', 'issueItems'));

    }



    public function downloadIssueInvoice($issueId) {

        $decodedId = urldecode($issueId);

        $issues = issue::join('project_details', 'issues.projectId', '=', 'project_details.projectId')
        ->join('employees', 'issues.employeeId', '=', 'employees.employeeId')
        ->select('issues.*', 'project_details.projectName', 'employees.employeeName')
        ->where('issues.issueId', $decodedId)
        ->first();

        $issueItems = issue_item::join('items', 'issue_items.itemId', '=', 'items.itemId')
        ->join('item_categories', 'issue_items.itemCategoryId', '=', 'item_categories.itemCategoryId')
        ->select('issue_items.*', 'items.itemName', 'item_categories.categoryName')
        ->where('issue_items.issueId', $decodedId)
        ->orderBy('issue_items.sequenceNumber')
        ->get();

        $pdf = Pdf::loadView('admin.issueInvoice', compact('issues', 'issueItems'))
        ->setPaper('A4')
        ->setOption('isRemoteEnabled', true);

        $fileName = 'Material Issue_' . Str::slug($issues->issueId, '_') . '.pdf';
        return $pdf->download($fileName);

        // return view ('admin.issueInvoice', compact('issues', 'issueItems'));

    }




    public function deleteIssue(Request $request, $issueId) {

        $decodedId = urldecode($issueId);

        DB::table('issues')
        ->where('issueId', $decodedId)
        ->update([
            'deleted' => true,
            'deletedBy' => $request->deletedBy, // Save the username in deletedBy
        ]);

        DB::table('issue_items')
        ->where('issueId', $decodedId)
        ->update([
            'deleted' => true,
            'deletedBy' => $request->deletedBy, // Save the username in deletedBy
        ]);

        toastr()->closeButton()->success('Material Issue Details Deleted Successfully');

        return redirect(Auth::user()->usertype . '/issue');

    }


}
