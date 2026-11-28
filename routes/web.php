<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\SessiontController;
use App\Http\Controllers\Stdudent_feeController;
use App\Http\Controllers\CertificateController;




use App\Http\Controllers\FeeController;



use App\Http\Controllers\ClassController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|


Route::get('/', function () {
    return view('auth.login');
});

*/
Route::get('/', [DashboardController::class, 'index'])->middleware('auth');
//Studens


Route::get('/students/data', [StudentController::class, 'getStudents'])->name('getStudents')->middleware('auth');

Route::get('/student/feeplan-edit/{id}', [StudentController::class, 'editfeeplan'])->name('editfeeplan')->middleware('auth');

Route::get('/student/details/{id}', [StudentController::class, 'studentfeeajax'])->name('studentfeeajax')->middleware('auth');


Route::get('/students/show', [StudentController::class, 'index'])->name('students')->middleware('auth');

Route::get('/students/view', [StudentController::class, 'ajaxstudents'])->name('ajaxstudents')->middleware('auth');
Route::get('/addstudent', [StudentController::class, 'addstudent'])->name('addstudent')->middleware('auth');

Route::get('/student/promote', [StudentController::class, 'promote_student'])->middleware('auth');

Route::post('/student/promote/save', [StudentController::class, 'promote_student_update'])->middleware('auth');

Route::post('/student/save', [StudentController::class, 'save'])->middleware('auth');
Route::get('/student/edit/{id}', [StudentController::class, 'editstudent'])->name('editstudent')->middleware('auth');
Route::post('/student/update', [StudentController::class, 'updatestudent'])->name('updatestudent')->middleware('auth');
Route::get('/student/delete/{id}', [StudentController::class, 'deletestudent'])->name('deletestudent')->middleware('auth');

Route::get('/student/bulk/add', [StudentController::class, 'importget'])->middleware('auth');

Route::post('/import/students', [StudentController::class, 'import'])->middleware('auth')->name('import.students');


Route::get('/student/view/{id}', [StudentController::class, 'view_student'])->name('view_student')->middleware('auth');
Route::get('/printable/student/table/{id}', [StudentController::class, 'printableTable'])->middleware('auth')->name('printable.student.table');

Route::get('/student-cards', [StudentController::class, 'studentCards'])->name('student.cards');

Route::get('/student/card/{id}', [StudentController::class, 'studentcard'])->name('studentcard')->middleware('auth');

Route::get('/student/fee-create/{id}', [StudentController::class, 'studentfee'])->name('studentfee')->middleware('auth');



Route::post('/student/fee/update', [StudentController::class, 'feeupdate'])->middleware('auth');


Route::post('/student/fee/save', [StudentController::class, 'feesave'])->middleware('auth');

Route::get('/student/fees', [StudentController::class, 'index_student_fee'])->name('index_student_fee')->middleware('auth');



//Student Vouchers

Route::get('/voucher/status/{id}', [Stdudent_feeController::class, 'editvoucher'])->name('editvoucher')->middleware('auth');
Route::post('/student/voucher/update', [Stdudent_feeController::class, 'updatevoucher'])->middleware('auth');


Route::get('/student/vouchers/print', [Stdudent_feeController::class, 'vouchersprint'])->name('vouchersprint')->middleware('auth');

Route::get('/vouchers/print', [Stdudent_feeController::class, 'vouchersprints'])->name('vouchersprints')->middleware('auth');

Route::get('/student/vouchers/all', [Stdudent_feeController::class, 'vouchersshow'])->name('vouchersshow')->middleware('auth');

Route::get('/student/paid/vouchers/', [Stdudent_feeController::class, 'vouchersshowsd'])->name('vouchersshowsd')->middleware('auth');


Route::get('/student/vouchers', [Stdudent_feeController::class, 'index'])->name('vouchers')->middleware('auth');

Route::get('students/vouchers/ajax', [Stdudent_feeController::class, 'vouchersajax'])->name('vouchersajax')->middleware('auth');

Route::get('students/vouchers/new/ajax', [Stdudent_feeController::class, 'vouchersstajax'])->name('vouchersstajax')->middleware('auth');
Route::get('student/vouchers/paid/ajax', [Stdudent_feeController::class, 'voucherspaidajax'])->name('voucherspaidajax')->middleware('auth');


Route::get('/fee/vouchers/{id}', [Stdudent_feeController::class, 'voucherfeeajax'])->name('voucherfeeajax')->middleware('auth');

Route::get('/student/vouchers/{id}', [Stdudent_feeController::class, 'studentfeeajax'])->name('studentfeeajaxss')->middleware('auth');

Route::post('/student/voucher/save', [Stdudent_feeController::class, 'savevoucher'])->middleware('auth');




//Teachers
Route::get('/addteacher', [TeacherController::class, 'addteacher'])->middleware('auth');
Route::get('/teacher', [TeacherController::class, 'index'])->middleware('auth');

//Class

Route::get('/addclass', [ClassController::class, 'addclass'])->middleware('auth');
Route::get('/class', [ClassController::class, 'index'])->name('class')->middleware('auth');


Route::post('/class/save', [ClassController::class, 'save'])->middleware('auth');

Route::get('/class/edit/{id}', [ClassController::class, 'editclass'])->name('editclass')->middleware('auth');
Route::post('/class/update', [ClassController::class, 'updateclass'])->name('updateclass')->middleware('auth');

Route::get('/class/delete/{id}', [ClassController::class, 'deleteclass'])->name('deleteclass')->middleware('auth');


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home')->middleware('auth');


//Sessions Route



Route::get('/addsession', [SessiontController::class, 'addsession'])->middleware('auth');
Route::get('/session', [SessiontController::class, 'index'])->name('session')->middleware('auth');


Route::post('/session/save', [SessiontController::class, 'save'])->middleware('auth');

Route::get('/session/edit/{id}', [SessiontController::class, 'editsession'])->name('editsession')->middleware('auth');
Route::post('/session/update', [SessiontController::class, 'updatesession'])->name('updatesession')->middleware('auth');

Route::get('/session/delete/{id}', [SessiontController::class, 'deletesession'])->name('deletesession')->middleware('auth');



//Fee Routes


Route::get('/addfeetype', [FeeController::class, 'addfeetype'])->middleware('auth');
Route::get('/feetype', [FeeController::class, 'feetype'])->name('feetype')->middleware('auth');


Route::post('/feetype/save', [FeeController::class, 'savefeetype'])->middleware('auth');

Route::get('/feetype/edit/{id}', [FeeController::class, 'editfeetype'])->name('editfeetype')->middleware('auth');
Route::post('/feetype/update', [FeeController::class, 'updatefeetype'])->name('updatefeetype')->middleware('auth');

Route::get('/feetype/delete/{id}', [FeeController::class, 'deletefeetype'])->name('deletefeetype')->middleware('auth');

Route::get('/get-feetype-details/{id}', [FeeController::class, 'getFeetype'])->name('getFeetype')->middleware('auth');



Route::get('/addfee', [FeeController::class, 'addfee'])->middleware('auth');
Route::get('/fee', [FeeController::class, 'index'])->name('fee')->middleware('auth');


Route::post('/fee/save', [FeeController::class, 'save'])->middleware('auth');

Route::get('/fee/edit/{id}', [FeeController::class, 'editfee'])->name('editfee')->middleware('auth');
Route::post('/fee/update', [FeeController::class, 'updatefee'])->name('updatefee')->middleware('auth');

Route::get('/fee/delete/{id}', [FeeController::class, 'deletefee'])->name('deletefee')->middleware('auth');

Route::get('/get-fee-details/{id}', [FeeController::class, 'getFeeDetails'])->name('getFeeDetails')->middleware('auth');

//certificate

//Route::get('/certificate', [CertificateController::class, 'index'])->middleware('auth');

//Route::get('/certificate', [CertificateController::class, 'index'])->middleware('auth');
//Route::get('/certificates/create', [CertificateController::class, 'create'])->middleware('auth');
//Route::post('/certificates/store', [CertificateController::class, 'store'])->middleware('auth');
//Route::get('/certificates/{id}/edit', [CertificateController::class, 'edit'])->middleware('auth');
//Route::put('/certificates/{id}', [CertificateController::class, 'update'])->middleware('auth');
//Route::delete('/certificates/{id}', [CertificateController::class, 'destroy'])->middleware('auth');
Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index')->middleware('auth');
Route::get('/certificates/create', [CertificateController::class, 'create'])->name('certificates.create')->middleware('auth');
Route::post('/certificates/store', [CertificateController::class, 'store'])->name('certificates.store')->middleware('auth');
Route::get('/certificates/edit/{id}', [CertificateController::class, 'edit'])->name('certificates.edit')->middleware('auth');
Route::put('/certificates/{id}', [CertificateController::class, 'update'])->name('certificates.update')->middleware('auth');
Route::get('/certificates/{id}', [CertificateController::class, 'destroy'])->name('certificates.destroy')->middleware('auth');


Route::get('/view_certificate/{id}', [CertificateController::class, 'view'])->middleware('auth');


//report
Route::get('/report', [Stdudent_feeController::class, 'report'])->middleware('auth');
Route::get('/get/report',[Stdudent_feeController::class,'getreport'])->middleware('auth');
Route::get('/date/report', [Stdudent_feeController::class, 'datereport'])->middleware('auth');


//new routes


Route::get('/expenses', [TeacherController::class, 'showExpensesPage'])->middleware('auth');
Route::get('/accounts', [TeacherController::class, 'accounts'])->middleware('auth');
Route::post('/accounts/save', [TeacherController::class, 'save'])->middleware('auth')->name('accounts.save');


//Teachers

Route::get('/addteacher', [TeacherController::class, 'addteacher'])->middleware('auth');
Route::get('/teacher', [TeacherController::class, 'teacher'])->name('teacher')->middleware('auth');
Route::get('/teacher/view', [TeacherController::class, 'ajaxteacher'])->name('teacher.view')->middleware('auth');

Route::post('/teacher/store', [TeacherController::class, 'store'])->middleware('auth');
Route::get('/teacher/edit/{id}', [TeacherController::class, 'editteacher'])->name('editteacher')->middleware('auth');
Route::post('/teacher/update/{id}', [TeacherController::class, 'updateteacher'])->name('updateteacher')->middleware('auth');
Route::delete('/teacher/delete/{id}', [TeacherController::class, 'deletet'])->name('deletet')->middleware('auth');


//Settings

Route::get('/settings', [DashboardController::class, 'settings'])->middleware('auth');
Route::post('/update/settings', [DashboardController::class, 'updatesettings'])->middleware('auth');

Route::get('/students/class/{id}', [StudentController::class, 'getStudentsid'])->name('getStudentsid')->middleware('auth');



Route::get('/get-vouchers', [DashboardController::class, 'getVouchers'])->name('get.vouchers')->middleware('auth');

Route::post('/expenses/fetchData', [TeacherController::class, 'fetchData'])->name('expenses.fetchData')->middleware('auth');






Route::get('/get-attendance-for-calendar', [DashboardController::class, 'getAttendanceForCalendar'])->middleware('auth');







//attendance
Route::get('/create_attendance', [StudentController::class, 'create_attendance'])->middleware('auth');
Route::get('/attendance', [StudentController::class, 'attendance'])->middleware('auth');
Route::get('/attendance/get', [StudentController::class, 'getattendance'])->name('getattendance')->middleware('auth');
Route::post('/get/ajaxx', [StudentController::class, 'ajaxx'])->middleware('auth');
Route::post('/update-status', [StudentController::class, 'updateStatus'])->name('update-status');




//


Route::get('/cardsprint/{classId}', [StudentController::class, 'CardsPrint'])->name('cardsprint');
