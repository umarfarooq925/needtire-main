<?php

use Illuminate\Support\Facades\Auth;

/**Using Web Controller*/

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\Blog\BlogCategory;

use App\Http\Controllers\Admin\FAQ\FAQController;

use App\Http\Controllers\Web\Cart\CartController;

use App\Http\Controllers\Web\Home\HomeController;

use App\Http\Controllers\Admin\Blog\BlogController;

use App\Http\Controllers\Admin\Logo\LogoController;



use App\Http\Controllers\Admin\Order\OrderController;



/**Using Admin Routes*/

use App\Http\Controllers\Admin\Pages\PagesController;

use App\Http\Controllers\Web\Filter\FilterController;

use App\Http\Controllers\Web\Review\ReviewController;
use App\Http\Controllers\Web\Static\StaticController;
use App\Http\Controllers\Admin\Coupan\CoupanController;

use App\Http\Controllers\Admin\Slider\SliderController;

use App\Http\Controllers\Web\Contact\ContactController;

use App\Http\Controllers\Admin\Dashboard\AdminController;

use App\Http\Controllers\Admin\Feature\FeatureController;

use App\Http\Controllers\Admin\Payment\PaymentController;

use App\Http\Controllers\Admin\Products\ProductController;

use App\Http\Controllers\Web\SiteMap\SitemapXmlController;

use App\Http\Controllers\Admin\Category\CategoryController;
use App\Http\Controllers\Admin\Specification\RimController;
use App\Http\Controllers\Admin\Specification\RatioController;
use App\Http\Controllers\Admin\Specification\WidthController;
use App\Http\Controllers\Admin\Category\CategoryRimController;
use App\Http\Controllers\Web\Dropshipper\DropshipperController;
use App\Http\Controllers\Admin\Category\CategoryRatioController;
use App\Http\Controllers\Admin\Category\CategoryWidthController;
use App\Http\Controllers\Web\Profile\ProfileController;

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

// Route::get('/', function () {
//     return view('welcome');
// });

Auth::routes();

// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');



/**Writing Wesite Routes*/

Route::controller(HomeController::class)->group(
    function () {
        /** Calling Home Route **/
        Route::get('/','index');

        /** Calling Product Route **/
        Route::get('/products','products');

        /** Calling ProductDetail Route **/
        Route::get('/product-detail/{name}/{id}','productDetail');

        // /**  Calling Search By Item And Search By Brand Route  **/
        Route::get('/brands','brands');
        Route::get('/brands-items/{id}','brandsItems');

        /**  Calling Search By Item And Search By Brand Route  **/
        Route::get('/search','searchItem');

        /** Getting Ratio And Rim Size With Ajax Route**/
        Route::post('/get-ratio','getRatio');
        Route::post('/get-rim','getRim');

        /**  serach Dropdown Sizes  **/
        Route::post('search-by-size','searchBySize');

        /**  Detail Against category Id  **/
        Route::get('search-by-category/{id}','showCategory');

        Route::get('companylist','getCompanyListByYear')->name('companylist');

        Route::get('vehiclemodellist','getVehicleModelListByCompany')->name('vehiclemodellist');

        Route::get('vehiclevariantlist','getVehicleVariantListByModel')->name('vehiclevariantlist');

        Route::post('search-by-vehicle','searchByVehicle');


        Route::get('about-us','aboutUs')->name('aboutus');
        Route::get('terms-of-use','termsOfUse')->name('terms-of-use');
        Route::get('privacy-policy','privacyPolicy')->name('privacy-policy');
        Route::get('return-policy','returnPolicy')->name('return-policy');
        Route::get('/blogs','blog');
        Route::get('blog/{slug}','blogDetail');

        // getting categories Ratio against category and width
        Route::get('get-category-ratio','getCategoryRatio');
        // getting categories Rim against category and width and ratio
        Route::get('get-category-rim','getCategoryRim');


    }
);


/**  Static Pages  **/
Route::controller(StaticController::class)->group(
    function () {
        // Speed Rating Chart
        Route::get('/speed-rating-chart','speedRating');
        // cancel Order
        Route::get('/cancel-order','cancelOrder');
        // Modify Order
        Route::get('/modify-order','modify');
        // Return Tire
        Route::get('/return-tire','returnTire');
        // return Policy
        Route::get('/return-policy','Policy');
    }
);


/** Client Submitting Query Route **/
Route::controller(ContactController::class)->group(
    function ()
    {
        Route::get('/contact','index');
        Route::post('/contact-form','submitForm');

        // NewsLetter subscription
        Route::post('subscibe-newsletter','newsletter');
    }
);


/** Become Dropshipper Route **/
Route::controller(DropshipperController::class)->group(
    function ()
    {
        Route::get('/dropshipper','index');
        Route::post('/dropshipper-form','submitForm')->name('dropshipper-form');
    }
);

/** Site Map **/
Route::get('/sitemap.xml', [SitemapXmlController::class, 'index']);





/**  Add To Cart Routes  **/

Route::get('/cart',[CartController::class,'cart']);

Route::middleware(['auth','verified'])->group( function(){
    // Add to Cart Routes
        Route::controller(CartController::class)->group(
        function () {
            Route::get('/show-cart-items','showCartItems');
            Route::post('/add-to-cart','addCartProcess');
            Route::get('/cart-delete','deleteprocess')->name('deletecart');
            Route::get('/check-out','checkoutProcess');
            // place order
            Route::post('/place-order','placeOrder');
            // my orders
            Route::get('/my-orders','orders');
            Route::get('/view-order/{id}','viewOrder');
        });

        // // Payment method

        // Route::controller(PaymentController::class)->group(
        //     function () {
        //         Route::get('payment','index');
        //         Route::post('charge','charge');

        //     }
        // );

        /** Change password **/

        Route::controller(ProfileController::class)->group(
            function()
            {
                Route::get('change-password','changePassword');
                Route::post('update-password','updatePassword');
            }
        );


        Route::controller(CoupanController::class)->group(
            function ()
            {
                Route::get('/couponpercentage','getCouponInfo');
            }
        );

        Route::controller(PaymentController::class)->group(
            function ()
            {
                Route::get('/pay','pay')->name('pay');
                Route::post('/dopay/online','handleonlinepay')->name('dopay.online');


            }
        );



        /**  CLient Feed Back On Tires (Products)  **/
        Route::controller(ReviewController::class)->group(
        function () {
            // submit Form
            Route::post('/submit-review','submitReview');

        });




    });




    Route::controller(ReviewController::class)->group(
        function () {
            // submit Form
            Route::get('/FAQS','faq');
        });


/** Filter Route For Showing Home Products  **/

Route::controller(FilterController::class)->group(
    function ()
    {
        // Getting All Tires Form Ajax Method
        Route::get('get-all-tire','getAllTire')->name('get-all-tire');
    }
);



    Route::post('storeorderdetails',[CartController::class,'storeOrderDetails'])->name('storeorderdetails');








/**Writing Admin Routes*/
Route::prefix('/admin')->group(function (){

    /** Calling Admin Login Route **/
    Route::match(['get','post'],'/',[AdminController::class,'adminLogin']);

    // Admin Login Middleware
    Route::group(['middleware'=>['admin']],function (){

        /**Using Dadboard Routes*/

        Route::controller(AdminController::class)->group(
            function () {
                /** Calling Dashboard Route **/
                Route::get('/dashboard','dashboard');

                /** Calling Admin Logout Route **/
                Route::get('/admin-logout','logout');

                /** Calling Brand List Route **/
                Route::get('/brand-list','brandList')->name('brand-list');

                /** Calling Brand Items Route **/
                Route::get('/brand-items/{id}','brandItem')->name('brand-items');

                /** Calling Brand Image Function **/
                Route::get('/add-brand-image/{id}','brandImg')->name('add-brand-image');
                Route::post('/store-brand-image','store')->name('store-image-image');
                Route::get('/brand-image/{id}','delete')->name('brand-image');

                /** Calling Product List Route **/
                Route::get('/product-list','productList')->name('product-list');

                /** Calling User List Route **/
                Route::get('/users-list','usersList')->name('users-list');

                /** Calling User List Route **/
                Route::get('/dropshipper-list','dropshipperList')->name('dropshipper-list');

                /** Calling User List Route **/
                Route::get('/all-querries','allQuerries')->name('all-querries');

                /** Calling User List Route **/
                Route::get('/all-comments','allComments')->name('all-comments');
                Route::post('/comment-active/{id}','commentActive');

                /**  Calling Newsletter Route    **/
                Route::get('get-newsletter','getNewsletter');

                // datatable project data

                Route::get('/products','getDatatableProjects')->name('products');


            }
        );

        /**Using Product Routes For Geeting products From Another Database*/
        Route::resource('product', ProductController::class);




            // Orders list
        Route::controller(OrderController::class)->group(
            function () {
                Route::get('/orders','allOrders');
                Route::get('/view-order/{id}','viewOrder');
                // update Order
                Route::put('/update-order/{id}','updateOrder');
                // Dispatch Orders List
                Route::get('/dispatch-orders','deliver');
                // Dispatch Order viewe
                Route::get('/dispatch-order-view/{id}','orderView');

            }
        );


        /**  Add Logo Routes  **/
        Route::controller(LogoController::class)->group(
            function () {
                Route::get('/lago-list','logoList');
                Route::get('/add-logo','addLogo');
                Route::post('/store-logo','store');
                Route::get('/delete-logo/{id}','deletLogo');
            }
        );


        /**  Add Feature Routes  **/
        Route::controller(FeatureController::class)->group(
            function () {
                Route::get('/feature-list','featureList');
                Route::get('/add-feature','addfeature');
                Route::post('/store-feature','store');
                Route::get('/delete-feature/{id}','deletFeature');
            }
        );


        /** Add category Route **/
        Route::controller(CategoryController::class)->group(
            function()
            {
                Route::get('/category','index');
                Route::get('/add-category','create');
                Route::post('/add-category-store','store');
                Route::get('/edit-category/{id}','edit');
                // Route::get('/update-category/{id}','update');
                Route::get('/delete-category/{id}','delete');
            }
        );


        /** Blog Category Route **/
        Route::controller(BlogCategory::class)->group(
            function()
            {
                Route::get('/blog-category','index');
                Route::get('/add-blog-category','create');
                Route::post('/blog-category-store','store');
                Route::get('/edit-blog-category/{slug}','edit');
                Route::post('/update-blog-category/{slug}','update');
                Route::get('/delete-blog-category/{slug}','delete');
            }
        );

        /** Blog  Route **/
        Route::controller(BlogController::class)->group(
            function()
            {
                Route::get('/blog','index');
                Route::get('/add-blog','create');
                Route::post('/blog-store','store');
                Route::get('/edit-blog/{slug}','edit');
                Route::post('/update-blog/{slug}','update');
                Route::get('/delete-blog/{slug}','delete');
            }
        );

        /** Blog  Route **/
        Route::controller(FAQController::class)->group(
            function()
            {
                Route::get('/faq','index');
                Route::get('/add-faq','create');
                Route::post('/faq-store','store');
                Route::get('/edit-faq/{slug}','edit');
                Route::post('/update-faq/{slug}','update');
                Route::get('/delete-faq/{slug}','delete');
            }
        );



        /** Add Category Width **/
        Route::controller(CategoryWidthController::class)->group(
            function()
            {
                Route::get('/category-width','index');
                Route::get('/add-category-width','create');
                Route::post('/add-category-width-store','store');
                Route::get('/edit-category-width/{id}','edit');
                Route::post('/update-category-width/{id}','update');
                Route::get('/delete-category-width/{id}','delete');
            }
        );

              /**  Add Pages Routes  **/
              Route::controller(PagesController::class)->group(
                function () {
                    Route::get('/custompages','index');
                    Route::match(['post','get'],'/storepage','storeCustomPage');
                    Route::match(['post','get'],'/updatepage','updateCustomPage')->name('update.page');


                }
            );



        /** Add Category Ratio **/
        Route::controller(CategoryRatioController::class)->group(
            function()
            {
                Route::get('/category-ratio','index');
                Route::get('/add-category-ratio','create');
                Route::post('/add-category-ratio-store','store');
                Route::get('/edit-category-ratio/{id}','edit');
                Route::post('/update-category-ratio/{id}','update');
                Route::get('/delete-category-ratio/{id}','delete');

                // Geeting Width Against Category
                Route::post('/category-id','categoryWidth');
            }
        );

         /** Add Category rim **/
         Route::controller(CategoryRimController::class)->group(
            function()
            {
                Route::get('/category-rim','index');
                Route::get('/add-category-rim','create');
                Route::post('/add-category-rim-store','store');
                Route::get('/edit-category-rim/{id}','edit');
                Route::post('/update-category-rim/{id}','update');
                Route::get('/delete-category-rim/{id}','delete');

                // Geeting Width Against Category
                Route::post('/categoryID','categoryWidth');
                // getting ratio Against Width
                Route::post('/widthID','categoryRatio');

            }
        );

        // Coupan Crud

        Route::controller(CoupanController::class)->group(
            function()
            {
                Route::get('/coupan','index');
                Route::get('/add-coupan','create');
                Route::post('/add-coupan-store','store');
                // Route::get('/edit-coupan/{id}','edit');
                // Route::post('/update-coupan/{id}','update');
                Route::get('/delete-coupan/{id}','delete');
            }
        );


        // Slider Crud

        Route::controller(SliderController::class)->group(
            function()
            {
                Route::get('/slider','index');
                Route::get('/add-slider','create');
                Route::post('/add-slider-store','store');
                // Route::get('/edit-slider/{id}','edit');
                // Route::post('/update-slider/{id}','update');
                Route::get('/delete-slider/{id}','delete');
            }
        );

            // dropdown width

        Route::get('/width',[WidthController::class,'width']);
        Route::get('/width-add',[WidthController::class,'widthAdd']);
        Route::post('/width-add-process',[WidthController::class,'widthAddProcess']);
        Route::get('/width-edit/{id}',[WidthController::class,'widthedit']);
        Route::put('/width-update/{id}',[WidthController::class,'widthUpdate']);
        Route::get('/width-delete/{id}',[WidthController::class,'widthdelete']);

        // Dropdown Ratio

        Route::get('/ratio',[RatioController::class,'ratio']);
        Route::get('/ratio-add',[RatioController::class,'ratioAdd']);
        Route::post('/ratio-add-process',[RatioController::class,'ratioAddProcess']);
        Route::get('/ratio-edit/{id}',[RatioController::class,'ratioedit']);
        Route::put('/ratio-update/{id}',[RatioController::class,'ratioUpdate']);
        Route::get('/ratio-delete/{id}',[RatioController::class,'ratiodelete']);



        // Getting Ratio against Width
        Route::post('/get-ratio',[RimController::class,'getRatio']);
        // Rim Crud Controller
        Route::get('/rim',[RimController::class,'rim']);
        Route::get('/rim-add',[RimController::class,'rimAdd']);
        Route::post('/rim-add-process',[RimController::class,'rimAddProcess']);
        Route::get('/rim-edit/{id}',[RimController::class,'rimedit']);
        Route::put('/rim-update/{id}',[RimController::class,'rimUpdate']);
        Route::get('/rim-delete/{id}',[RimController::class,'rimdelete']);



    });
});




