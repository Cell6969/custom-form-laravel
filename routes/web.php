<?php

use App\Livewire\CustomForm;
use App\Livewire\DataForm;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', function () {
    return view('welcome');
})->name('home');


Route::get('/download/call-report', function () {
    $filePath = 'template-call-report.docx';
    $fullPath = public_path('storage/' . $filePath);

    if (!file_exists($fullPath)) {
        return redirect()->back()->with('error', 'File not found');
    }

    return response()->download($fullPath);
})->name('form.call-report');

Route::get('/form/add', DataForm::class)->name('form.add');
Route::get('/form/configure', CustomForm::class)->name('form.configure');
