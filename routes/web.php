<?php

use App\Http\Controllers\DevloperController;
use App\Http\Controllers\UploadFileController;
use Illuminate\Support\Facades\Route;

Route::get("/dev",[DevloperController::class, "index"])->name("dev.index");
Route::get("/dev/create", [DevloperController::class, "create" ])->name("dev.create");
Route::get("/dev/{id}/edit", [DevloperController::class, "edit"])->name("dev.edit");


Route::post("/dev", [DevloperController::class,"store"])->name("dev.store");
Route::get("/dev/{id}", [DevloperController::class, "show"])->name("dev.show");
Route::delete("/dev/{id}", [DevloperController::class, "destroy"])->name("dev.destroy");
Route::put("/dev/{id}", [DevloperController::class, "update"])->name("dev.update");

Route::get("/img_gallary",[UploadFileController::class, "index"])->name("img_gallary.index");
Route::get("/img_gallary/create", [UploadFileController::class, "create" ])->name("img_gallary.create");
Route::get("/img_gallary/{id}/edit", [UploadFileController::class, "edit"])->name("img_gallary.edit");


Route::post("/img_gallary", [UploadFileController::class,"store"])->name("img_gallary.store");
Route::get("/img_gallary/{id}", [UploadFileController::class, "show"])->name("img_gallary.show");
Route::delete("/img_gallary/{id}", [UploadFileController::class, "destroy"])->name("img_gallary.destroy");
Route::put("/img_gallary/{id}", [UploadFileController::class, "update"])->name("img_gallary.update");