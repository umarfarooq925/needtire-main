<?php

namespace App\Http\Controllers\Admin\Payment;

use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use Omnipay\Omnipay;
use App\Models\Order;

// use Omnipay\Omnipay;
use App\Models\Payment;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use net\authorize\api\contract\v1 as AnetAPI;
use net\authorize\api\constants\ANetEnvironment;
use net\authorize\api\controller as AnetController;


class PaymentController extends Controller
{



    // public $gateway;

    // public function __construct()
    // {
    //     $this->gateway = Omnipay::create('AuthorizeNetApi_Api');
    //     $this->gateway->setAuthName('8p8Cb7MZUn8');
    //     $this->gateway->setTransactionKey('3V4C35j6LWtsB3Y7');
    //     $this->gateway->setTestMode(true); //comment this line when move to 'live'
    // }

    // public function index()
    // {
    //     return view('web.payment.index');
    // }

    // public function charge(Request $request)
    // {
    //     try {
    //         $creditCard = new \Omnipay\Common\CreditCard([
    //             'number' => $request->input('cc_number'),
    //             'expiryMonth' => $request->input('expiry_month'),
    //             'expiryYear' => $request->input('expiry_year'),
    //             'cvv' => $request->input('cvv'),
    //         ]);

    //         // Generate a unique merchant site transaction ID.
    //         $transactionId = rand(100000000, 999999999);

    //         $response = $this->gateway->authorize([
    //             'amount' => $request->input('amount'),
    //             'currency' => 'USD',
    //             'transactionId' => $transactionId,
    //             'card' => $creditCard,
    //         ])->send();

    //         if($response->isSuccessful()) {

    //             // Captured from the authorization response.
    //             $transactionReference = $response->getTransactionReference();

    //             $response = $this->gateway->capture([
    //                 'amount' => $request->input('amount'),
    //                 'currency' => 'USD',
    //                 'transactionReference' => $transactionReference,
    //                 ])->send();

    //             $transaction_id = $response->getTransactionReference();
    //             $amount = $request->input('amount');

    //             // Insert transaction data into the database
    //             $isPaymentExist = Payment::where('transaction_id', $transaction_id)->first();

    //             if(!$isPaymentExist)
    //             {
    //                 $payment = new Payment;
    //                 $payment->transaction_id = $transaction_id;
    //                 $payment->amount = $request->input('amount');
    //                 $payment->currency = 'USD';
    //                 $payment->payment_status = 'Captured';
    //                 $payment->save();
    //             }

    //             return "Payment is successful. Your transaction id is: ". $transaction_id;
    //         } else {
    //             // not successful
    //             return $response->getMessage();
    //         }
    //     } catch(Exception $e) {
    //         return $e->getMessage();
    //     }
    // }


    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {
        // $this->middleware('auth');
        // later enable it when needed user login while payment
    }

    // start page form after start
    public function pay() {

        $cartItems = Cart::where('user_id',Auth::id())->take(2)->get();
        $items = Cart::where('user_id',Auth::id())->get();

        return view('web.payment.index',get_defined_vars());
    }

    public function handleonlinepay(Request $request) {

        $input = $request->input();

        // dd($input);
        /* Create a merchantAuthenticationType object with authentication details
          retrieved from the constants file */
        $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
        $merchantAuthentication->setName('8p8Cb7MZUn8');
        $merchantAuthentication->setTransactionKey('3V4C35j6LWtsB3Y7');

        // Set the transaction's refId
        $refId = 'ref' . time();
        $cardNumber = preg_replace('/\s+/', '', $input['cardNumber']);

        // Create the payment data for a credit card
        $creditCard = new AnetAPI\CreditCardType();
        $creditCard->setCardNumber($cardNumber);
        $creditCard->setExpirationDate($input['expiration-year'] . "-" .$input['expiration-month']);
        $creditCard->setCardCode($input['cvv']);

        // Add the payment data to a paymentType object
        $paymentOne = new AnetAPI\PaymentType();
        $paymentOne->setCreditCard($creditCard);

        // Create a TransactionRequestType object and add the previous objects to it
        $transactionRequestType = new AnetAPI\TransactionRequestType();
        $transactionRequestType->setTransactionType("authCaptureTransaction");
        $transactionRequestType->setAmount($input['amount']);
        $transactionRequestType->setPayment($paymentOne);

        // Assemble the complete transaction request
        $requests = new AnetAPI\CreateTransactionRequest();
        $requests->setMerchantAuthentication($merchantAuthentication);
        $requests->setRefId($refId);
        $requests->setTransactionRequest($transactionRequestType);

        // Create the controller and get the response
        $controller = new AnetController\CreateTransactionController($requests);
        $response = $controller->executeWithApiResponse(\net\authorize\api\constants\ANetEnvironment::SANDBOX);



        // return $response;

        if ($response != null) {
            // Check to see if the API request was successfully received and acted upon
            if ($response->getMessages()->getResultCode() == "Ok") {
                // Since the API request was successful, look for a transaction response
                // and parse it to display the results of authorizing the card
                $tresponse = $response->getTransactionResponse();

                // return $tresponse;

                if ($tresponse != null && $tresponse->getMessages() != null) {
//                    echo " Successfully created transaction with Transaction ID: " . $tresponse->getTransId() . "\n";
//                    echo " Transaction Response Code: " . $tresponse->getResponseCode() . "\n";
//                    echo " Message Code: " . $tresponse->getMessages()[0]->getCode() . "\n";
//                    echo " Auth Code: " . $tresponse->getAuthCode() . "\n";
//                    echo " Description: " . $tresponse->getMessages()[0]->getDescription() . "\n";
                    $message_text = $tresponse->getMessages()[0]->getDescription().", Transaction ID: " . $tresponse->getTransId();
                    $msg_type = "success_msg";

                    Payment::create([
                        'amount' => $input['amount'],
                        'response_code' => $tresponse->getResponseCode(),
                        'transaction_id' => $tresponse->getTransId(),
                        'auth_id' => $tresponse->getAuthCode(),
                        'message_code' => $tresponse->getMessages()[0]->getCode(),
                        'name_on_card' => trim($input['owner']),
                        'user_id' => Auth::user()->id,
                        'quantity'=>1
                    ]);

                    $input['card_number'] = $input['cardNumber'];
                    $orders = new Order;
                    $order =  $orders->storeOrderDetails($input);

                    //
                } else {
                    $message_text = 'There were some issue with the payment. Please try again later.';
                    $msg_type = "error_msg";

                    if ($tresponse->getErrors() != null) {
                        $message_text = $tresponse->getErrors()[0]->getErrorText();
                        $msg_type = "error_msg";
                    }
                }
                // Or, print errors if the API request wasn't successful
            } else {
                $message_text = 'There were some issue with the payment. Please try again later.';
                $msg_type = "error_msg";

                $tresponse = $response->getTransactionResponse();

                if ($tresponse != null && $tresponse->getErrors() != null) {
                    $message_text = $tresponse->getErrors()[0]->getErrorText();
                    $msg_type = "error_msg";
                } else {
                    $message_text = $response->getMessages()->getMessage()[0]->getText();
                    $msg_type = "error_msg";
                }
            }
        } else {
            $message_text = "No response returned";
            $msg_type = "error_msg";
        }
        return back()->with($msg_type, $message_text);
    }
}
