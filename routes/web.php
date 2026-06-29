<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\OtpLoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Voter\DashboardController as VoterDashboardController;
use App\Http\Controllers\Voter\VoteController;
use App\Http\Controllers\Voter\ReceiptController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ElectionController;
use App\Http\Controllers\Admin\PositionController;
use App\Http\Controllers\Admin\CandidateController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\Admin\AuditController;
use App\Http\Controllers\Voter\FeedbackController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

// Public Pages
Route::get('/', function () {
    return view('home');
})->name('home');

// API Routes
Route::get('/api/live-dashboard', [App\Http\Controllers\Api\LiveDashboardController::class, 'index']);

Route::get('/study', function () {
    return view('study');
})->name('study');

Route::get('/student-life', function () {
    return view('student-life');
})->name('student-life');

Route::get('/programs', function () {
    return view('programs');
})->name('programs');

Route::get('/opportunities', function () {
    return view('opportunities');
})->name('opportunities');

Route::get('/discover', function () {
    return view('discover');
})->name('discover');

Route::post('/contact', function () {
    return redirect()->back()->with('success', 'Thank you for your message. We will respond shortly.');
})->name('contact.submit');

// Test Email Route (remove in production)
Route::get('/test-email', function() {
    try {
        Mail::raw('Test email from SRC E-voting System', function($message) {
            $message->to('moemedimaxtobane@gmail.com')
                    ->subject('Test Email from SRC E-voting');
        });
        return 'Email sent successfully! Check your inbox.';
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});

// Registration Routes
Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', function (Illuminate\Http\Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'student_id' => 'required|string|unique:users,student_id',
        'faculty' => 'required|string',
        'program' => 'required|string',
        'year_of_study' => 'required|integer|min:1|max:5',
        'password' => 'required|string|min:8|confirmed',
    ]);

    $user = App\Models\User::create([
        'name' => $request->name,
        'email' => $request->email,
        'student_id' => $request->student_id,
        'faculty' => $request->faculty,
        'program' => $request->program,
        'year_of_study' => $request->year_of_study,
        'password' => Illuminate\Support\Facades\Hash::make($request->password),
        'is_active' => true,
        'is_admin' => false,
    ]);

    Illuminate\Support\Facades\Auth::login($user);
    return redirect()->route('voter.dashboard')->with('success', 'Registration successful!');
})->name('register.store');

// Auth Routes
Route::get('/login', [OtpLoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [OtpLoginController::class, 'sendOtp'])->name('send.otp');
Route::get('/verify-otp', [OtpLoginController::class, 'showVerifyForm'])->name('verify.otp.form');
Route::post('/verify-otp', [OtpLoginController::class, 'verifyOtp'])->name('verify.otp');
Route::post('/resend-otp', [OtpLoginController::class, 'resendOtp'])->name('resend.otp');
Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');
Route::get('/toggle-theme', [App\Http\Controllers\ThemeController::class, 'toggle'])->name('theme.toggle');
// Protected Routes
Route::middleware(['auth'])->group(function () {
    
    // Voter Routes
    Route::prefix('voter')->name('voter.')->group(function () {
        Route::get('/dashboard', [VoterDashboardController::class, 'index'])->name('dashboard');
        
        // Candidate viewing routes
        Route::get('/candidates', [App\Http\Controllers\Voter\CandidateController::class, 'index'])->name('candidates.index');
        Route::get('/candidates/{candidate}', [App\Http\Controllers\Voter\CandidateController::class, 'show'])->name('candidates.show');
        Route::get('/candidates/election/{election}', [App\Http\Controllers\Voter\CandidateController::class, 'byElection'])->name('candidates.by-election');
        Route::get('/candidates/position/{position}', [App\Http\Controllers\Voter\CandidateController::class, 'byPosition'])->name('candidates.by-position');
        // Feedback Routes
Route::get('/feedback/{election}', [App\Http\Controllers\Voter\FeedbackController::class, 'showForm'])->name('feedback');
Route::post('/feedback/{election}', [App\Http\Controllers\Voter\FeedbackController::class, 'submit'])->name('feedback.submit');
// Compare Candidates
Route::get('/compare', [App\Http\Controllers\Voter\CompareController::class, 'index'])->name('compare.index');
Route::post('/compare', [App\Http\Controllers\Voter\CompareController::class, 'compare'])->name('compare.results');
Route::get('/compare/search', [App\Http\Controllers\Voter\CompareController::class, 'search'])->name('compare.search');        
// Live Dashboard
        Route::get('/live-dashboard', [VoterDashboardController::class, 'liveDashboard'])->name('live-dashboard');
        
        // Verify Vote Routes
        Route::get('/verify', [App\Http\Controllers\Voter\VerifyController::class, 'showForm'])->name('verify');
        Route::post('/verify', [App\Http\Controllers\Voter\VerifyController::class, 'verify'])->name('verify.submit');
        
        // Voting routes with middleware
        Route::middleware([
            \App\Http\Middleware\EnsureEligibleVoter::class,
            \App\Http\Middleware\CheckElectionStatus::class
        ])->group(function () {
            Route::get('/election/{election}/ballot', [VoteController::class, 'showBallot'])->name('ballot');
            Route::post('/election/{election}/review', [VoteController::class, 'review'])->name('review');
            Route::post('/election/{election}/vote', [VoteController::class, 'castVote'])->name('cast');
        });
        
        Route::get('/receipt/{receiptCode}', [ReceiptController::class, 'show'])->name('receipt');
    });
    
    // Admin Routes
    Route::prefix('admin')->name('admin.')->middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->group(function () {
        
        // Admin Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Admin User Management (CRUD) - ONLY ONCE
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'createAdmin'])->name('users.create');
        Route::post('/users', [UserController::class, 'storeAdmin'])->name('users.store');
        Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        // Audit Trail System
Route::get('/audit', [App\Http\Controllers\Admin\AuditController::class, 'index'])->name('audit.index');
Route::get('/audit/verify-integrity', [App\Http\Controllers\Admin\AuditController::class, 'verifyIntegrity'])->name('audit.verify-integrity');
Route::get('/audit/report', [App\Http\Controllers\Admin\AuditController::class, 'generateReport'])->name('audit.report');
Route::get('/audit/export', [App\Http\Controllers\Admin\AuditController::class, 'exportReport'])->name('audit.export');
Route::post('/audit/verify-vote', [App\Http\Controllers\Admin\AuditController::class, 'verifyVote'])->name('audit.verify-vote');
        // Election Management (FR3)
        Route::resource('elections', ElectionController::class);
        Route::post('/elections/{election}/toggle-publish', [ElectionController::class, 'togglePublish'])->name('elections.toggle-publish');
        Route::get('/elections/{election}/results', [ElectionController::class, 'results'])->name('elections.results');
        Route::post('/elections/{election}/extend', [ElectionController::class, 'extend'])->name('elections.extend');
        Route::post('/elections/{election}/archive', [ElectionController::class, 'archive'])->name('elections.archive');
        
        // Position Management (FR3.5)
        Route::get('/elections/{election}/positions/create', [PositionController::class, 'create'])->name('positions.create');
        Route::post('/elections/{election}/positions', [PositionController::class, 'store'])->name('positions.store');
        Route::get('/positions/{position}/edit', [PositionController::class, 'edit'])->name('positions.edit');
        Route::put('/positions/{position}', [PositionController::class, 'update'])->name('positions.update');
        Route::delete('/positions/{position}', [PositionController::class, 'destroy'])->name('positions.destroy');
        Route::post('/positions/reorder', [PositionController::class, 'reorder'])->name('positions.reorder');
        
        // Candidate Management (FR4)
        Route::get('/positions/{position}/candidates/create', [CandidateController::class, 'create'])->name('candidates.create');
        Route::post('/positions/{position}/candidates', [CandidateController::class, 'store'])->name('candidates.store');
        Route::get('/candidates/{candidate}/edit', [CandidateController::class, 'edit'])->name('candidates.edit');
        Route::put('/candidates/{candidate}', [CandidateController::class, 'update'])->name('candidates.update');
        Route::delete('/candidates/{candidate}', [CandidateController::class, 'destroy'])->name('candidates.destroy');
        Route::post('/positions/{position}/candidates/reorder', [CandidateController::class, 'reorder'])->name('candidates.reorder');
        Route::post('/positions/{position}/candidates/bulk-upload', [CandidateController::class, 'bulkUpload'])->name('candidates.bulk-upload');
        Route::get('/candidates/suggest-students', [CandidateController::class, 'suggestStudents'])->name('candidates.suggest');
        // Voters Roll (NEW)
Route::get('/voters', [App\Http\Controllers\Admin\VoterController::class, 'index'])->name('voters.index');
Route::get('/voters/export-csv', [App\Http\Controllers\Admin\VoterController::class, 'exportCsv'])->name('voters.export-csv');
Route::get('/voters/export-pdf', [App\Http\Controllers\Admin\VoterController::class, 'exportPdf'])->name('voters.export-pdf');
        // Reports (FR8)
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/election/{election}', [ReportController::class, 'electionReport'])->name('reports.election');
        Route::get('/reports/election/{election}/export-csv', [ReportController::class, 'exportCsv'])->name('reports.export-csv');
        Route::get('/reports/election/{election}/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.export-pdf');
        Route::get('/reports/candidate/{candidate}', [ReportController::class, 'candidateReport'])->name('reports.candidate');
        Route::get('/reports/audit-log', [ReportController::class, 'auditLog'])->name('reports.audit-log');
        Route::get('/reports/audit-log/export', [ReportController::class, 'exportAuditLog'])->name('reports.audit-log.export');
    });
});