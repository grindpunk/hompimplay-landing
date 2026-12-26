<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\SitemapController;

use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Dashboard\DashboardController;


//login
Route::middleware('guest.redirect')->group(function () {
    Route::get('/login', [MemberController::class, 'index_login']);
});
Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleController::class, 'callback']);

//logout
Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');

//promo
Route::get('/voucher', [HomeController::class, 'index_voucher']);
// Route::get('/promo', [HomeController::class, 'index_promo']);
Route::get('/promo-birthday', [HomeController::class, 'index_promo_birthday']);

//sitemap
Route::get('/sitemap.xml', [SitemapController::class, 'index']);
Route::get('/sitemap-blog.xml', [SitemapController::class, 'blog']);
Route::get('/sitemap-farm.xml', [SitemapController::class, 'animal']);
Route::get('/sitemap-jungle.xml', [SitemapController::class, 'jungle']);
Route::get('/sitemap-park.xml', [SitemapController::class, 'park']);
Route::get('/sitemap-city.xml', [SitemapController::class, 'city']);
Route::get('/sitemap-general.xml', [SitemapController::class, 'general']);
Route::get('/sitemap-product.xml', [SitemapController::class, 'product']);

//home
Route::get('/', [HomeController::class, 'home']);
Route::get('/new-home', [HomeController::class, 'new_home']);
Route::get('/ticket', [HomeController::class, 'index_ticket']);
Route::get('/kisah-bukit-strawberry', [HomeController::class, 'index_bukit_strawberry']);
Route::get('/store', [HomeController::class, 'index_store']);
Route::get('/mart', [HomeController::class, 'index_mart']);
Route::get('/about-us', [HomeController::class, 'index_about']);

//farm
Route::get('/farm', [HomeController::class, 'index_farm']);
Route::get('/farm/{animal}', [HomeController::class, 'detail_farm']);

//park
Route::get('/park', [HomeController::class, 'index_park']);
Route::get('/park/{park}', [HomeController::class, 'detail_park']);

//island
Route::get('/island', [HomeController::class, 'index_island']);
Route::get('/island/{island}', [HomeController::class, 'detail_island']);

//jungle
Route::get('/jungle', [HomeController::class, 'index_jungle']);
Route::get('/jungle/{jungle}', [HomeController::class, 'detail_jungle']);

//city
Route::get('/city', [HomeController::class, 'index_city']);
Route::get('/city/{city}', [HomeController::class, 'detail_city']);

//planet
Route::get('/planet', [HomeController::class, 'index_planet']);
Route::get('/planet/{planet}', [HomeController::class, 'detail_planet']);

//scare
Route::get('/scare', [HomeController::class, 'index_scare']);

//maskot
Route::get('/maskot', [HomeController::class, 'index_maskot']);
Route::get('/maskot/{maskot}', [HomeController::class, 'detail_maskot']);

//restaurant
Route::get('/restaurant', [HomeController::class, 'index_resto']);
Route::get('/restaurant/{resto}', [HomeController::class, 'detail_resto']);

//upload assets
Route::get('/upload', [HomeController::class, 'index_upload']);
Route::post('/upload/store', [HomeController::class, 'store_upload']);

//blog
Route::get('/blog', [BlogController::class, 'index_blog']);
Route::get('/blog/{slug}', [BlogController::class, 'resolve_blog']);
Route::get('/blog/{title}', [BlogController::class, 'detail_blog']);

//contact
Route::get('/contact', [HomeController::class, 'index_contact']);
Route::post('/contact/store', [HomeController::class, 'store_contact']);

Route::post('/login-member', [MemberController::class, 'login'])->name('login.process');

//dashboard - admin only (account_type = 1)
Route::middleware(['loguser', 'authAdmin'])->group(function () {
    Route::get('/dashboard-admin', [DashboardController::class, 'index_admin'])->name('admin.dashboard');
});

Route::middleware(['loguser', 'authUser'])->group(function () {
    Route::get('/member', [DashboardController::class, 'index_member']);
    Route::get('/user-settings', [DashboardController::class, 'user_settings'])->name('user.settings');

    Route::post('/user-settings/password', [DashboardController::class, 'updatePassword'])->name('user.password.update');
    Route::post('/user-settings/check-password', [DashboardController::class, 'checkCurrentPassword'])->name('user.password.check');

    Route::post('/user-settings', [DashboardController::class, 'update_user_settings'])->name('user.settings.update');
    Route::post('/check-affiliator-field', [DashboardController::class, 'checkAffiliatorField'])->name('check.affiliator.field');
    Route::post('/store-member', [DashboardController::class, 'store_member'])->name('store.member');
    Route::post('/claim-commission', [DashboardController::class, 'claim_komisi'])->name('claim.commission');
});
    

//Dashboard Route
// Route::group(['namespace'=>'Dashboard'], function(){
// 	Route::group(['middleware'=>'loguser'], function(){
// 		Route::group(['middleware'=>'auth'], function(){
// 			Route::get('dashboard', 'DashboardController@index');
// 			Route::get('panel-explore','PanelExploreController@index');
// 			Route::get('panel-explore/{id}/detail','PanelExploreController@show');
// 			Route::get('search_post', 'PanelExploreController@search_post');
// 		});
// 	});
// });
