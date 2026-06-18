<?php

use App\Http\Controllers\BannerController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\PackedProductsController;
use App\Http\Controllers\ProductsController;
use App\Models\Banner;
use App\Models\Categories;
use App\Models\Contact;
use App\Models\Enquiry;
use App\Models\PackedProducts;
use App\Models\Products;
use Illuminate\Support\Facades\Route;
use Rinvex\Country\CountryLoader;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/



Route::get('login',function ()
{
    return view('admin.login');    
})->name('admin.login');


Route::middleware(['auth'])->group(function () {
Route::get('admin/dashboard',function ()
{
    $pcount = Products::count(); 
    $ecount = Enquiry::count(); 
    $ccount = Contact::count(); 
    $catcount = Categories::count(); 
    $bcount = Banner::count(); 
    $packcount = PackedProducts::count(); 
    $count=compact('pcount','ecount','ccount','catcount','bcount','packcount');
 
    return view('admin.dashboard',$count);    

})->middleware('auth');

Route::get('home',function ()
{
    $pcount = Products::count(); 
    $ecount = Enquiry::count(); 
    $ccount = Contact::count(); 
    $catcount = Categories::count(); 
    $bcount = Banner::count(); 
    $packcount = PackedProducts::count(); 
    $count=compact('pcount','ecount','ccount','catcount','bcount','packcount');
 
    return view('admin.dashboard',$count);    

})->middleware('auth');


//========================================= Category ======================================


 


Route::get('admin/banner',[BannerController::class,'index'])->name('admin.banner');
Route::get('admin/bannercreate',[BannerController::class,'create'])->name('admin.bannercreate');;
Route::post('admin/bannerstore',[BannerController::class,'store'])->name('admin.bannerstore');;
Route::get('admin/bannerview/{id}',[BannerController::class,'show'])->name('admin.bannerview');
Route::get('admin/banneredit/{id}',[BannerController::class,'edit'])->name('admin.banneredit');;
Route::put('admin/bannerupdate/{id}',[BannerController::class,'update'])->name('admin.bannerupdate');;
Route::get('admin/bannerdelete/{id}',[BannerController::class,'destroy'])->name('admin.bannerdelete');;

 

//=========================================Category End  ====================================


//========================================= Category ======================================


 


Route::get('admin/category',[CategoriesController::class,'index'])->name('admin.category');
Route::get('admin/createcategory',[CategoriesController::class,'create'])->name('admin.createcategory');;
Route::post('admin/storecategory',[CategoriesController::class,'store'])->name('admin.storecategory');;
Route::get('admin/viewcategory/{id}',[CategoriesController::class,'show'])->name('admin.viewcategory');
Route::get('admin/editcategory/{id}',[CategoriesController::class,'edit'])->name('admin.editcategory');;
Route::put('admin/updatecategory/{id}',[CategoriesController::class,'update'])->name('admin.updatecategory');;
Route::get('admin/deletecategory/{id}',[CategoriesController::class,'destroy'])->name('admin.deletecategory');;

 

//=========================================Category End  ====================================


//========================================= Category ======================================


 

Route::get('admin/product',[ProductsController::class,'index'])->name('admin.product');
Route::get('admin/addproduct',[ProductsController::class,'create'])->name('admin.addproduct');
Route::post('admin/saveProduct',[ProductsController::class,'store'])->name('admin.saveProduct');
Route::get('admin/viewProduct/{id}',[ProductsController::class,'show'])->name('admin.viewProduct');
Route::get('admin/editProduct/{id}',[ProductsController::class,'edit'])->name('admin.editProduct');
Route::put('admin/updateProduct/{id}',[ProductsController::class,'update'])->name('admin.updateProduct');
Route::get('admin/deleteProduct/{id}',[ProductsController::class,'destroy'])->name('admin.deleteProduct');

 

//=========================================Category End  ====================================


//========================================= Packed Product ======================================


 

Route::get('admin/packproduct',[PackedProductsController::class,'index'])->name('admin.packproduct');
Route::get('admin/addpackproduct',[PackedProductsController::class,'create'])->name('admin.addpackproduct');
Route::post('admin/savepackProduct',[PackedProductsController::class,'store'])->name('admin.savepackProduct');
Route::get('admin/viewpackProduct/{id}',[PackedProductsController::class,'show'])->name('admin.viewpackProduct');
Route::get('admin/editpackProduct/{id}',[PackedProductsController::class,'edit'])->name('admin.editpackProduct');
Route::put('admin/updatepackProduct/{id}',[PackedProductsController::class,'update'])->name('admin.updatepackProduct');
Route::get('admin/deletepackProduct/{id}',[PackedProductsController::class,'destroy'])->name('admin.deletepackProduct');

 

//=========================================Category End  ====================================

Route::get('admin/enquiry',[EnquiryController::class,'index'])->name('admin.enquiry');
Route::get('admin/contact',[ContactController::class,'index'])->name('admin.contact');

Route::get('admin/enquirydelete/{id}',[EnquiryController::class,'destroy'])->name('admin.enquirydelete');
Route::get('admin/contactdelete/{id}',[ContactController::class,'destroy'])->name('admin.contactdelete');

});






/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////


Route::get('/', function () 
{
    $banner=Banner::all();
    $packProduct=PackedProducts::all();
    
    $data=compact('banner','packProduct');
    return view('user.index',$data);
});

Route::get('aboutus', function () 
{
    
    return view('user.about');
});

Route::get('contactus', function () 
{
    return view('user.contact');
});

Route::get('about-us', function () 
{
    return view('user.aboutus');
});

Route::get('blogs', function () 
{
    return view('user.blogs');
});

// Route::get('our-products/{id}', function ($id) 
// {
//     $ProductById = Products::find($id);
//     $data=compact('ProductById');

//     return view('user.ourproducts',$data);
// });

Route::get('packed-products', function () 
{
    $packProduct = PackedProducts::all();
    $data=compact('packProduct');

    return view('user.packedproduct',$data);
});

Route::get('contact-us', function () 
{
     
    $countries = countries(); 
    $data =compact('countries');
    return view('user.contactus');
});

Route::get('product-enquiry', function () 
{
     
    $countries = countries(); 
    $data =compact('countries');
    return view('user.enquiry',data: $data);
});

Route::post('contactForm',[ContactController::class,'store'])->name('contactForm');
Route::post('enquiryForm',[EnquiryController::class,'store'])->name('enquiryForm');

// Product Routhing//


Route::get('products-details', function () 
{
     
    $countries = countries(); 
    $data =compact('countries');
    return view('user.products',data: $data);
});
 

 
 

Route::get('garam-masala-powder-manufacturer-exporter-india', function () {
return view('user.garam-masala-powder-manufacturer-exporter-india'); });
 
Route::redirect('garam-masala-powder-manufacturer-india', '/garam-masala-powder-manufacturer-exporter-india', 301);
Route::redirect('garam-masala-wholesale-exporter', '/garam-masala-powder-manufacturer-exporter-india', 301);
Route::redirect('indian-spices/garam-masala-export-in-india', '/garam-masala-powder-manufacturer-exporter-india', 301);




Route::get('goda-masala-manufacturer-exporter-in-india', function () {
    return view('user.goda-masala-manufacturer-exporter-in-india'); }); 

Route::redirect('goda-masala-export-grade', '/goda-masala-manufacturer-exporter-in-india', 301);
Route::redirect('goda-masala-manufacturer-exporter', '/goda-masala-manufacturer-exporter-in-india', 301);
Route::redirect('indian-spices/goda-masala-exporter-from-india', '/goda-masala-manufacturer-exporter-in-india', 301);


Route::redirect('sabji-masala-export-grade', '/sabji-masala-manufacturer-exporter-india', 301);
Route::redirect('indian-spices/sabji-masala-exporter', '/sabji-masala-manufacturer-exporter-india', 301);
Route::redirect('sabji-masala-wholesale-manufacturer', '/sabji-masala-manufacturer-exporter-india', 301);
Route::redirect('sabji-masala-powder-from-india', '/sabji-masala-manufacturer-exporter-india', 301);

Route::get('sabji-masala-manufacturer-exporter-india', function () {
    return view('user.sabji-masala-manufacturer-exporter-india');
});





Route::get('paneer-masala-manufacturer-exporter-from-india', function () {
    return view('user.paneer-masala-manufacturer-exporter-from-india');
});

// Redirect duplicate URLs
Route::redirect('paneer-masala-powder-export', '/paneer-masala-manufacturer-exporter-from-india', 301);
Route::redirect('indian-spices/paneer-masala-exporter', '/paneer-masala-manufacturer-exporter-from-india', 301);
Route::redirect('paneer-masala-powder-from-india', '/paneer-masala-manufacturer-exporter-from-india', 301);



Route::get('biryani-masala-manufacturer-exporter-from-india', function () {
    return view('user.biryani-masala-manufacturer-exporter-from-india');
});

// Redirect duplicates
Route::redirect('biryani-masala-export', '/biryani-masala-manufacturer-exporter-from-india', 301);
Route::redirect('indian-spices/biryani-masala-exporter', '/biryani-masala-manufacturer-exporter-from-india', 301);
Route::redirect('biryani-masala-manufacturer-wholesale', '/biryani-masala-manufacturer-exporter-from-india', 301);
Route::redirect('premium-biryani-masala-from-india', '/biryani-masala-manufacturer-exporter-from-india', 301);



Route::get('chole-masala-manufacturer-exporter-in-india', function () {
    return view('user.chole-masala-manufacturer-exporter-in-india');
});

// Redirect duplicate URLs
Route::redirect('chole-masala-export-quality', '/chole-masala-manufacturer-exporter-in-india', 301);
Route::redirect('indian-spices/chole-masala-exporter', '/chole-masala-manufacturer-exporter-in-india', 301);
Route::redirect('chole-masala-wholesale-manufacturer', '/chole-masala-manufacturer-exporter-in-india', 301);
Route::redirect('punjabi-chole-masala-from-india', '/chole-masala-manufacturer-exporter-in-india', 301);




Route::get('chicken-masala-manufacturer-exporter-india', function () {
    return view('user.chicken-masala-manufacturer-exporter-india');
});

Route::redirect('export-quality-chicken-masala', '/chicken-masala-manufacturer-exporter-india', 301);
Route::redirect('indian-spices/chicken-masala-exporter', '/chicken-masala-manufacturer-exporter-india', 301);
Route::redirect('chicken-masala-from-pratap-enterprises', '/chicken-masala-manufacturer-exporter-india', 301);
 


Route::get('mutton-masala-manufacturer-exporter-from-india', function () {
    return view('user.mutton-masala-manufacturer-exporter-from-india');
});

Route::redirect('export-quality-mutton-masala', '/mutton-masala-manufacturer-exporter-from-india', 301);
Route::redirect('indian-spices/mutton-masala-exporter', '/mutton-masala-manufacturer-exporter-from-india', 301);
Route::redirect('mutton-masala-from-pratap-enterprises', '/mutton-masala-manufacturer-exporter-from-india', 301);
 
 

Route::get('kitchen-king-masala-manufacturer-exporter-from-india', function () {
    return view('user.kitchen-king-masala-manufacturer-exporter-from-india');
});

Route::redirect('export-quality-kitchen-king-masala', '/kitchen-king-masala-manufacturer-exporter-from-india', 301);
Route::redirect('indian-spices/kitchen-king-masala-exporter', '/kitchen-king-masala-manufacturer-exporter-from-india', 301);
Route::redirect('kitchen-king-masala-from-pratap-enterprises', '/kitchen-king-masala-manufacturer-exporter-from-india', 301);
 

 


Route::get('sambar-masala-manufacturer-exporter-from-india', function () {
    return view('user.sambar-masala-manufacturer-exporter-from-india');
});

Route::redirect('export-quality-sambar-masala', '/sambar-masala-manufacturer-exporter-from-india', 301);
Route::redirect('authentic-sambar-powder-exporter', '/sambar-masala-manufacturer-exporter-from-india', 301);
Route::redirect('indian-spices/sambar-masala-exporter', '/sambar-masala-manufacturer-exporter-from-india', 301);




Route::get('pav-bhaji-masala-manufacturer-exporter-from-india', function () {
    return view('user.pav-bhaji-masala-manufacturer-exporter-from-india');
});

Route::redirect('export-quality-pav-bhaji-masala', '/pav-bhaji-masala-manufacturer-exporter-from-india', 301);
Route::redirect('authentic-pav-bhaji-powder-exporter', '/pav-bhaji-masala-manufacturer-exporter-from-india', 301);
Route::redirect('indian-spices/pav-bhaji-masala-exporter', '/pav-bhaji-masala-manufacturer-exporter-from-india', 301);
Route::redirect('pav-bhaji-masala-from-pratap-enterprises', '/pav-bhaji-masala-manufacturer-exporter-from-india', 301);



Route::get('kala-masala-manufacturer-exporter-from-india', function () {
    return view('user.kala-masala-manufacturer-exporter-from-india');
});

Route::redirect('export-quality-kala-masala', '/kala-masala-manufacturer-exporter-from-india', 301);
Route::redirect('authentic-kala-powder-exporter', '/kala-masala-manufacturer-exporter-from-india', 301);
Route::redirect('indian-spices/kala-masala-exporter', '/kala-masala-manufacturer-exporter-from-india', 301);
Route::redirect('kala-masala-from-pratap-enterprises', '/kala-masala-manufacturer-exporter-from-india', 301);


// not done 

Route::get('chat-masala-manufacturer-exporter-from-india', function () {
    return view('user.chat-masala-manufacturer-exporter-from-india');
});

Route::redirect('authentic-chat-masala-exporter', '/chat-masala-manufacturer-exporter-from-india', 301);
Route::redirect('pratap-enterprises-chat-masala-premium-masala-blend', '/chat-masala-manufacturer-exporter-from-india', 301);
Route::redirect('indian-spices/pratap-enterprises-chat-masala-premium-masala-blend', '/chat-masala-manufacturer-exporter-from-india', 301);
 
Route::get('turmeric-powder-manufacturer-exporter-from-india', function () {
    return view('user.turmeric-powder-manufacturer-exporter-from-india');
});

Route::redirect('premium-curcumin-turmeric-powder-exporter', '/turmeric-powder-manufacturer-exporter-from-india', 301);
Route::redirect('pratap-enterprises-turmeric-powder', '/turmeric-powder-manufacturer-exporter-from-india', 301);
Route::redirect('indian-spices/pratap-enterprises-turmeric-powder', '/turmeric-powder-manufacturer-exporter-from-india', 301);



Route::get('red-chilli-powder-manufacturer-exporter-from-india', function () {
    return view('user.red-chilli-powder-manufacturer-exporter-from-india');
});

Route::redirect('premium-red-chilli-powder-exporter', '/red-chilli-powder-manufacturer-exporter-from-india', 301);
Route::redirect('pratap-enterprises-chilli-powder', '/red-chilli-powder-manufacturer-exporter-from-india', 301);
Route::redirect('indian-spices/pratap-enterprises-chilli-powder', '/red-chilli-powder-manufacturer-exporter-from-india', 301);
 


Route::get('byadgi-chilli-powder-manufacturer-exporter-from-india', function () {
    return view('user.byadgi-chilli-powder-manufacturer-exporter-from-india');
});

Route::redirect('pratap-enterprises-byadgi-chilli-powder', '/byadgi-chilli-powder-manufacturer-exporter-from-india', 301);
Route::redirect('premium-byadgi-red-chilli-powder-exporter', '/byadgi-chilli-powder-manufacturer-exporter-from-india', 301);
Route::redirect('indian-spices/premium-byadgi-red-chilli-powder-exporter', '/byadgi-chilli-powder-manufacturer-exporter-from-india', 301);


 
Route::get('cumin-powder-manufacturer-exporter-from-india', function () {
    return view('user.cumin-powder-manufacturer-exporter-from-india');
});

Route::redirect('jeera-powder-exporter-from-india', '/cumin-powder-manufacturer-exporter-from-india', 301);
Route::redirect('pratap-enterprises-cumin-powder', '/cumin-powder-manufacturer-exporter-from-india', 301);
Route::redirect('indian-spices/pratap-enterprises-cumin-powder', '/cumin-powder-manufacturer-exporter-from-india', 301);

 

Route::get('coriander-powder-manufacturer-exporter-from-india', function () {
    return view('user.coriander-powder-manufacturer-exporter-from-india');
});

Route::redirect('dhania-powder-exporter-from-india', '/coriander-powder-manufacturer-exporter-from-india', 301);
Route::redirect('pratap-enterprises-coriander-powder', '/coriander-powder-manufacturer-exporter-from-india', 301);
Route::redirect('indian-spices/pratap-enterprises-coriander-powder', '/coriander-powder-manufacturer-exporter-from-india', 301);

 

Route::get('kanda-lasun-masala-manufacturer-exporter-from-india', function () {
    return view('user.kanda-lasun-masala-manufacturer-exporter-from-india');
});

Route::redirect('authentic-maharashtrian-kanda-lasun-masala', '/kanda-lasun-masala-manufacturer-exporter-from-india', 301);
Route::redirect('pratap-enterprises-kanda-lasun-masala', '/kanda-lasun-masala-manufacturer-exporter-from-india', 301);
Route::redirect('indian-spices/pratap-enterprises-kanda-lasun-masala', '/kanda-lasun-masala-manufacturer-exporter-from-india', 301);






Route::get('/sitemap.xml', function () {

    $urls = [
        
        url('https://pratapenterprises.co.in/'),
        
        url('/about-us'),
        url('/packed-products'),
        url('/product-enquiry'),
        url('/contact-us'), 

        url('/garam-masala-powder-manufacturer-exporter-india'),
       

        url('/goda-masala-manufacturer-exporter-in-india'),
        

        url('/sabji-masala-manufacturer-exporter-india'),
        
 
 
        url('/paneer-masala-manufacturer-exporter-from-india'),
       
        
        url('/biryani-masala-manufacturer-exporter-from-india'),
       
        
        url('/chole-masala-manufacturer-exporter-in-india'),
       
        
        
        url('/chicken-masala-manufacturer-exporter-india'),
        
        
        url('/mutton-masala-manufacturer-exporter-from-india'),
        
    
        url('/kitchen-king-masala-manufacturer-exporter-from-india'),
         
        
        url('/sambar-masala-manufacturer-exporter-from-india'),
        
    
        url('/pav-bhaji-masala-manufacturer-exporter-from-india'),
         
        
        url('/kala-masala-manufacturer-exporter-from-india'),
         
        
        url('/chat-masala-manufacturer-exporter-from-india'),
        
        url('/turmeric-powder-manufacturer-exporter-from-india'),
        
        
        url('/red-chilli-powder-manufacturer-exporter-from-india'),
        
    
        url('/byadgi-chilli-powder-manufacturer-exporter-from-india'),
        

    
    
    // Cumin Pages
        url('/cumin-powder-manufacturer-exporter-from-india'),
        

        // Coriander Pages
        url('/coriander-powder-manufacturer-exporter-from-india'),
        
        
        
        url('/kanda-lasun-masala-manufacturer-exporter-from-india'),
         
    ];

    return response()->view('user.sitemap', compact('urls'))
            ->header('Content-Type', 'text/xml');

});


Route::get('test', function () 
{
    return view('user.test');
});

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});