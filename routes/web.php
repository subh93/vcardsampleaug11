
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

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/register', function () {
    return redirect(route('login'));
});

Route::get('/', function () {
    return redirect(route('login'));
});
Route::get('/login-with-otp', [App\Http\Controllers\Auth\LoginController::class, 'index'])->name('login-with-otp');

Route::get('/send-login-otp', [App\Http\Controllers\Auth\LoginController::class, 'loginOtp'])->name('send-login-otp');

Route::get('/verify-login-otp', [App\Http\Controllers\Auth\LoginController::class, 'verifyOtp'])->name('verify-login-otp');

Route::post('/vcard/mail', [App\Http\Controllers\VcardController::class, 'store'])->name('vcard.mail');

Route::get('getstates', [App\Http\Controllers\VcardController::class, 'getstates'])->name('states');
// getstates?countryName=India

Route::get('sendotp', [App\Http\Controllers\RegistrationController::class, 'sendOtp'])->name('sendotp');

Route::get('verifyotp', [App\Http\Controllers\RegistrationController::class, 'otpVerify'])->name('verifyotp');

Auth::routes(['reset' => false, 'register' => false]);

// Route::get('visiting/vcard/{id}/{groupid}/{name}', [App\Http\Controllers\VcardController::class, 'index'])->name('visiting.card');

Route::get('/{name?}', [App\Http\Controllers\VcardController::class, 'index'])->name('visiting.card');
// /subhashis

Route::get('visiting/vcard/{id}/{name}', [App\Http\Controllers\VcardController::class, 'default'])->name('default-vistingcard');

Route::middleware(['auth'])->group(function () {

    // Route::get('/dashboard', [App\Http\Controllers\BackendController::class, 'index']);

    Route::prefix('backend')->group(function () {

        Route::resource('company', App\Http\Controllers\CompanyController::class);

        Route::resource('brand', App\Http\Controllers\BrandController::class)->middleware('checkUser');

        Route::resource('users', App\Http\Controllers\UserController::class);

        Route::get('login-as-user/{id}', [App\Http\Controllers\UserController::class, 'loginAsUser'])->name('loginAsUser');

        Route::get('login-as-admin/{id}', [App\Http\Controllers\UserController::class, 'loginAsAdmin'])->name('loginAsAdmin');

        Route::resource('profile-group', App\Http\Controllers\ProfilegroupController::class);


        Route::controller(App\Http\Controllers\BackendController::class)->group(function () {
            Route::get('/dashboard', 'index')->name('backend.dashboard');

            Route::get('/switchgroup/{id?}', 'switchGroup')->name('switchgroup');

            Route::get('select', 'select')->name('select');
        });

        Route::controller(App\Http\Controllers\ChangePasswordController::class)->group(function () {
            Route::get('changepassword', 'index')->name('changepassword');
            Route::post('changepassword', 'store')->name('change.password');
            Route::get('createpassword', 'createPassword')->name('createpassword');
            Route::post('savepassword', 'savePassword')->name('savepassword');
        });

        Route::controller(App\Http\Controllers\LeadController::class)->group(function () {

            Route::get('lead', 'index')->name('lead.index');
        });

        Route::controller(App\Http\Controllers\MenuController::class)->group(function () {

            Route::get('menu', 'index')->name('menu.index');

            Route::get('menu/create', 'create')->name('menu.create');

            Route::post('menu/store', 'store')->name('menu.store');

            Route::get('/menu/edit/{id}', 'edit')->name('menu.edit');

            Route::post('/menu/update/{id}', 'update')->name('menu.update');
        });

        Route::resource('permissions', App\Http\Controllers\PermissionController::class);
        Route::controller(App\Http\Controllers\PermissionController::class)->group(function () {

            Route::get('action', 'actionList');

            Route::post('getcontroller', 'BackendControllerList');
        });

        Route::resource('roles',  App\Http\Controllers\RoleController::class);
        Route::controller(App\Http\Controllers\RoleController::class)->group(function () {

            Route::get('role/{id}/permissions', 'permissions')->name('roles.permissions');

            Route::put('roles/{id}/update_permissions', 'updatePermissions')->name('roles.update_permissions');
        });

        Route::controller(App\Http\Controllers\GroupPermissionController::class)->group(function () {

            Route::get('group/permission', 'index')->name('group.permission.index');

            Route::get('group/permission/create', 'create')->name('group.permission.create');

            Route::post('group/permission/store', 'store')->name('group.permission.store');

            Route::get('group/permission/edit/{id}', 'edit')->name('group.permission.edit');

            Route::get('get/actions', 'getActions')->name('get.actions');

            Route::post('group/permission/update/{id}', 'update')->name('group.permission.update');

            Route::get('group/permission/delete', 'destroy')->name('group.permission.delete');
        });

        Route::controller(App\Http\Controllers\ProfileController::class)->group(function () {

            Route::get('/profile', 'index')->name('profile.index');

            Route::get('/create', 'create')->name('profile.create');

            Route::get('/edit', 'edit')->name('profile.edit');

            Route::post('/update', 'update')->name('update');

            Route::get('/show', 'show')->name('profile.show');

            Route::get('genrate/qr', 'genrateQrCode')->name('genrate.qr');

            // Route::get('profile/document', 'document')->name('profile.document');

            Route::get('{slug}/contact', 'contact')->name('profile.contact');

            Route::post('profile/update/user', 'store')->name('update.user');

            Route::get('profile/store-form', 'storeForm')->name('store-form');

            Route::get('profile/social/delete', 'socialDelete')->name('social.delete');
        });

        Route::controller(App\Http\Controllers\AboutController::class)->group(function () {

            Route::get('{slug}/about', 'index')->name('profile.about');

            Route::post('profile/update', 'update')->name('profile.update');

            Route::get('profile/about/setting', 'storeSetting')->name('about.setting');
        });

        Route::controller(App\Http\Controllers\GalleryController::class)->group(function () {

            Route::get('{slug}/gallery', 'index')->name('profile.gallery');

            Route::post('profile/gupdate', 'update')->name('profile.gupdate');

            Route::post('profile/gallery/delete/{id}', 'destroy')->name('profile.gdelete');

            Route::get('profile/gallery/setting', 'storeSetting')->name('gallery.setting');
        });

        Route::controller(App\Http\Controllers\ServiceController::class)->group(function () {

            Route::get('{slug}/service', 'index')->name('profile.service');

            Route::post('profile/supdate', 'update')->name('profile.supdate');

            Route::post('profile/service/delete/{id}', 'destroy')->name('profile.sdelete');

            Route::get('profile/service/setting', 'storeSetting')->name('service.setting');
        });

        Route::controller(App\Http\Controllers\ClientController::class)->group(function () {

            Route::get('{slug}/client', 'index')->name('profile.clients');

            Route::post('profile/clients/delete/{id}', 'destroy')->name('profile.cdelete');

            Route::post('profile/cupdate', 'update')->name('profile.cupdate');

            Route::get('profile/client/setting', 'storeSetting')->name('client.setting');
        });

        Route::controller(App\Http\Controllers\DocumentController::class)->group(function () {

            Route::get('{slug}/document', 'index')->name('profile.document');

            Route::post('profile/document/delete/{id}', 'destroy')->name('profile.docdelete');

            Route::post('profile/dupdate', 'update')->name('profile.dupdate');

            Route::get('profile/document/setting', 'storeSetting')->name('document.setting');
        });

        Route::controller(App\Http\Controllers\SettingController::class)->group(function () {

            Route::get('profile/setting', 'index')->name('setting');

            Route::get('profile/home/visibility', 'storeSetting')->name('home.setting');
        });

        Route::controller(App\Http\Controllers\UploadCardController::class)->group(function () {

            Route::get('upload-card/create/{id}', 'index')->name('upload-card');
            
            Route::post('upload-card/edit','cardEdit')->name('edit-card');

            Route::get('upload-card/view', 'viewCard')->name('view-card');

            Route::post('upload-card/save', 'storeCard')->name('save-card');

            Route::get('upload-card/note', 'note')->name('meeting-notes');

            Route::post('upload-card/save-note','saveNote')->name('save-note');

            Route::get('upload-card/time','time')->name('time');

            Route::post('upload-card/save-time','saveTime')->name('save-time');

            Route::get('card-list', 'cardData')->name('card-list');

            Route::get('card-show/{id}', 'cardShow')->name('card-show');

            Route::get('card-edit/{id}', 'edit')->name('card-edit');

            Route::post('card-update/{id}', 'updateCard')->name('card-update');

            Route::delete('card-delete/{id}', 'deleteCard')->name('card-delete');
        });    

        Route::controller(App\Http\Controllers\ActivityController::class)->group(function () {

            Route::get('activity', 'index')->name('activity.index');

        });
        Route::controller(App\Http\Controllers\TemplateController::class)->group(function () {

            Route::get('template/save', 'save')->name('updatetemp');

            Route::get('template', 'index')->name('template.index');


        });

    });
});

Route::get('test/2', function ($id) {
    return $id;
});
