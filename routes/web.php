<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Warga\DashboardController as WargaDashboardController;
use App\Http\Controllers\Warga\AjuanSuratController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\KelolaSuratController;
use App\Http\Controllers\PDFController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    if (Auth::check()) {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('warga.dashboard');
    }
    return redirect()->route('login');
});

// RUTE LOGIN TESTING YANG ADA
Route::get('/login-admin', function () {
    $user = \App\Models\User::where('email', 'admin@mail.com')->first();
    if ($user) {
        Auth::login($user);
        return redirect('/admin/dashboard');
    }
    return "Admin tidak ditemukan";
});

Route::get('/login-warga', function () {
    $user = \App\Models\User::where('email', 'warga@mail.com')->first();
    if ($user) {
        Auth::login($user);
        return redirect('/warga/dashboard');
    }
    return "Warga tidak ditemukan";
});

// Rute dashboard utama
Route::get('/dashboard', function () {
    if (!Auth::check()) {
        return redirect('/login');
    }
    
    if (Auth::user()->role === 'admin') {
        return redirect('/admin/dashboard');
    }
    
    return redirect('/warga/dashboard');
})->middleware(['auth'])->name('dashboard');

// Rute yang memerlukan auth
Route::middleware(['auth'])->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Warga routes
Route::prefix('warga')->name('warga.')->middleware('warga')->group(function () {
    Route::get('/dashboard', [WargaDashboardController::class, 'index'])->name('dashboard');
    
    Route::prefix('ajuan')->name('ajuan.')->group(function () {
        Route::get('/', [AjuanSuratController::class, 'pilihJenisSurat'])->name('pilih');
        Route::get('/{id}/form', [AjuanSuratController::class, 'formAjuan'])->name('form');
        Route::post('/{id}/store', [AjuanSuratController::class, 'storeAjuan'])->name('store');
        Route::get('/{id}/detail', [AjuanSuratController::class, 'detailAjuan'])->name('detail');
        
        // Tambahkan route khusus untuk warga download PDF
        Route::get('/{id}/download-pdf', [AjuanSuratController::class, 'downloadPDF'])->name('download.pdf');
    });
});

   
    // Debug route
Route::get('/debug-surat/{id}', function($id) {
    $surat = \App\Models\Surat::with(['warga', 'jenisSurat'])->find($id);
    
    if (!$surat) {
        return response()->json(['error' => 'Surat tidak ditemukan'], 404);
    }
    
    return response()->json([
        'id' => $surat->id,
        'warga' => $surat->warga ? $surat->warga->name : 'Tidak ada',
        'jenis_surat' => $surat->jenisSurat ? $surat->jenisSurat->nama : 'Tidak ada',
        'data_form' => $surat->data_form,
        'status' => $surat->status,
        'view_exists' => view()->exists('admin.detail-surat'),
        'path' => resource_path('views/admin/detail-surat.blade.php'),
        'file_exists' => file_exists(resource_path('views/admin/detail-surat.blade.php'))
    ]);
});
   // Admin routes
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    Route::prefix('surat')->name('surat.')->group(function () {
        Route::get('/', [KelolaSuratController::class, 'index'])->name('index');
        Route::get('/{id}', [KelolaSuratController::class, 'detail'])->name('detail');
        Route::post('/{id}/status', [KelolaSuratController::class, 'updateStatus'])->name('update-status');
        Route::get('/{id}/pdf', [KelolaSuratController::class, 'generatePDF'])->name('pdf.generate');
        Route::get('/{id}/view', [KelolaSuratController::class, 'viewPDF'])->name('pdf.view');
    });
});

    // Public PDF route
    Route::get('/pdf/surat/{id}', [PDFController::class, 'generateSurat'])->name('pdf.surat');
});

require __DIR__.'/auth.php';