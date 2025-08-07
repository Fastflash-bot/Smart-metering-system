<?php
$message = '';
if(isset($_POST['submit'])){
    $amount = $_POST['amount']; //Amount to transact
    $phone = $_POST['phone']; // Phone number paying
    $Account_no = 'COMRADE MARKET'; // Enter account number optional


     // Remove leading '0' and add '254'
     $phone = '254' . ltrim($phone, '0');
     //254747635242

    // Requesting Access Token
    $ch = curl_init('https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials');
    $consumer_key = 'GswwLfq13u0yTxbeWtl8hFl9CPWJ6leSnCazjMQ5CbfroHH8';
    $consumer_secret = 'mxSdtSKGnXC7G31nbfZ8FCuWg58dqOu6of2xWjZcG4HIATifT1sfy2L14UJrGUYG';
    $credentials = base64_encode($consumer_key . ':' . $consumer_secret);
    $headers = array(
        'Authorization: Basic ' . $credentials,
        'Content-Type: application/json'
    );
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $response = curl_exec($ch);
    curl_close($ch);

    // Decoding JSON response to get access token
    $response_data = json_decode($response, true);
    $access_token = $response_data['access_token'];

    // var_dump($response);

    // Password Calculation
    $business_short_code = '174379';
    $passkey = 'bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919'; // Replace with your actual PassKey
    $timestamp = date('YmdHis'); // Current timestamp in the format YYYYMMDDHHmmss

    // Concatenate Business Short Code, PassKey, and Timestamp
    $concatenated = $business_short_code . $passkey . $timestamp;

    // Base64 encode the concatenated string
    $password = base64_encode($concatenated);

    // STK Push Request
    $url = 'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest';
    $data = array(
        'BusinessShortCode' => $business_short_code,
        'Password' => $password,
        'Timestamp' => $timestamp,
        'TransactionType' => 'CustomerPayBillOnline',
        'Amount' => $amount,
        'PartyA' => $phone, // MSISDN of the client
        'PartyB' => $business_short_code,
        'PhoneNumber' => $phone,
        'CallBackURL' => 'https://mydomain.com/path',
        'AccountReference' => 'Kilimani Cooperative Society',
        'TransactionDesc' => 'Payment of bill'
    );
    $payload = json_encode($data);

    $headers = array(
        'Content-Type: application/json',
        'Authorization: Bearer ' . $access_token
    );

    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
    $resp = curl_exec($curl);
    curl_close($curl);

    $msg_resp = json_decode($resp);
    // var_dump($msg_resp);

    if(isset($msg_resp->ResponseCode) && $msg_resp->ResponseCode == "0") {
        $message =  "WAIT FOR  STK POP UP🔥";
    } else {
        if(isset($msg_resp->errorMessage)) {
            $message  = "Transaction Failed: " . $msg_resp->errorMessage;
        } else {
           $message =  "Transaction Failed";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lipa na mpesa</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" rel="stylesheet" />
    <link href="" rel="stylesheet" />
    <!-- CSS only -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" ">
    <script
      type=" text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js">
    </script>
    <style>
        .message{
            text-align: center;
            padding: 40px auto !important;
            background-color: lightblue;
            font-size: 16px;
            width: 60%;
            margin: 0 auto;
            border-radius: 5px;
            color: black;
        }
    </style>
</head>

<body>
    <div class="navbar">
        <div class="holder1">
            <small>KILIMANI COOPERATIVE SOCIETY</small>

        </div>
        <div class="holder2 ">
        </div>
    </div>
    <br><br><a href="http://127.0.0.1/kibet/my-loans"><button>Back to Site</button></a>
    <?php if (isset($message) && $message != null) { ?>

        <div class="message"><?php echo $message; ?></div>

    <?php
    }
    ?>
    <div class="host">
        <div class="subhost1 ">

            <h1 class="hero ">Make Pay <br> for Your Loan</h1>



        </div>
        <div class="subhost2">
            <div class="card mt-5 px-3 py-4">
                <div class="d-flex flex-row justify-content-around">
                    <div class="mpesa"><span>Mpesa </span></div>

                </div>
                <div class="media mt-4 pl-2">
                    <img src="./images/1200px-M-PESA_LOGO-01.svg.png" class="mr-3" height="75" />
                    <div class="media-body">
                        <h6 class="mt-1">Enter Amount & Number</h6>
                    </div>
                </div>
                <div class="media mt-3 pl-2">
                    <!--bs5 input-->
                    <form class="row g-3" action="" method="POST">

                        <div class="col-12">
                            <label for="inputAddress" class="form-label">Amount</label>
                            <input type="text" class="form-control" name="amount" placeholder="Enter Amount">
                        </div>
                        <div class="col-12">
                            <label for="inputAddress2" class="form-label">Phone Number</label>
                            <input type="text" class="form-control" name="phone" placeholder="Enter Phone Number">
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-success" name="submit" value="submit">PAY</button>
                        </div>
                    </form>
                    <!--bs5 input-->
                </div>
            </div>


        </div>
    </div>
    </div>
    <script type="text/javascript" src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js">
    </script>
    <script type="text/javascript" src=""></script>
    <script type="text/javascript" src=""></script>
    <script type="text/Javascript"></script>
</body>

</html>