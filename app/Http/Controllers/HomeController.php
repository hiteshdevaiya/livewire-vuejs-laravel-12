<?php

namespace App\Http\Controllers;

use App\Interfaces\SmsGatewayInterface;
use App\Jobs\DealJob;
use App\Jobs\IDVerifyJob;
use App\Models\Deal;
use App\Models\Invoice;
use App\Models\PaymentHistory;
use App\Models\Product;
use App\Models\User;
use App\Services\Api\EdfpayService;
use App\Services\Api\InvoiceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(protected InvoiceService $invoiceService, protected EdfpayService $edfpayService)
    {
        $this->middleware('auth')->except(['changeLang', 'index', 'secureFile', 'product', 'successorfail']);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
         $payload = [
            'order_id' => 'ID_VERIFY_'. rand(4, 1000000),
            'order_amount' => '1',
            'order_currency' => config('constant.currency_code'),
            'order_description' => 'Id verify payment',
            'req_token' => 'N',
            'payer_first_name' => "test",
            'payer_last_name' => 'C2C',
            'payer_address' => 'As Sahafah, Olaya St',
            'payer_country' => 'SA',
            'payer_city' => 'Riyadh',
            'payer_zip' => '13321',
            'payer_email' => 'c2c@yahoo.com',
            'payer_phone' => '9661234567890',
        ];

        // $smsGateway = app(SmsGatewayInterface::class);
        // dd($smsGateway->sendMessage('966', "597394184", "Test message from local system"));

        // return $this->edfpayService->initiate($payload);
        dd($this->edfpayService->initiate($payload));
        $pdf = $this->invoiceService->createOrder(156);
        return response($pdf->output(), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="invoice-123.pdf"');

        return view('user.home');
    }

    public function changeLang(Request $request)
    {
        $lang = $request->lang;
        App::setLocale($lang);
        Session::put('locale', $lang);

        return redirect()->back();
    }

    public function secureFile(Request $request, $filename)
    {
        $path = storage_path("app/secure/{$filename}");

        if (!file_exists($path)) {
            abort(404);
        }

        return response()->file($path);
    }

    function product(Request $request)
    {
        $product = Product::where('qr_number', $request->qr_number)->first();
        return view('product', compact('product'));
    }

    function successorfail()
    {
        return view('successorfail');
    }
}
