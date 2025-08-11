<?php

class Payment
{
    protected static $merchant_id;
    public static $amount;
    protected static $callback_url;
    protected static $description;
    protected static $metadata;
    protected static $RefID;
    
    public static function gateway()
    {
        /*        var_dump(self::$amount);
                var_dump(self::$merchant_id);
                var_dump(self::$description);
                var_dump(self::$metadata);
                die();*/
        $data = array("merchant_id" => self::$merchant_id,
            "amount" => self::$amount * 10,
            "callback_url" => site_url(self::$callback_url),
            "description" => 'پرداخت جهت عضویت ویژه پلن : ' . self::$description,
            "metadata" => ["email" => self::$metadata['email'], self::$metadata['phone']],
        );
        $jsonData = json_encode($data);
        $ch = curl_init('https://api.zarinpal.com/pg/v4/payment/request.json');
        curl_setopt($ch, CURLOPT_USERAGENT, 'ZarinPal Rest Api v1');
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Content-Length: ' . strlen($jsonData)
        ));
        
        $result = curl_exec($ch);
        $err = curl_error($ch);
        $result = json_decode($result, true, JSON_PRETTY_PRINT);
        curl_close($ch);
        
        
        if ($err) {
            echo "cURL Error #:" . $err;
        } else {
            if (empty($result['errors'])) {
                if ($result['data']['code'] == 100) {
                    header('Location: https://www.zarinpal.com/pg/StartPay/' . $result['data']["authority"]);
                }
            } else {
                echo 'Error Code: ' . $result['errors']['code'];
                echo 'message: ' . $result['errors']['message'];
                
            }
        }
        
    }
    
    public static function payment_result(){
$Authority = $_GET['Authority'];
$data = array(
    "merchant_id" => self::$merchant_id,
    "authority" => $Authority,
    "amount" => self::$amount * 10
);
$jsonData = json_encode($data);
$ch = curl_init('https://api.zarinpal.com/pg/v4/payment/verify.json');
curl_setopt($ch, CURLOPT_USERAGENT, 'ZarinPal Rest Api v4');
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'Content-Type: application/json',
    'Content-Length: ' . strlen($jsonData)
));

$result = curl_exec($ch);
curl_close($ch);
$result = json_decode($result, true);
if ($err) {
    echo "cURL Error #:" . $err;
} else {
    if ($result['data']['code'] == 100) {
        self::$RefID =$result['data']['ref_id'] ;
        $transaction = new Transaction();
        $transaction->update($result['data']['ref_id'],Session::get('user_plan_data')['order_number']);
        User::add_vip_user(Session::get('user_plan_data')['plan_type'],get_current_user_id());
        /*echo 'Transation success. RefID:' . $result['data']['ref_id'];*/
    } else {
        echo'code: ' . $result['errors']['code'];
        echo'message: ' .  $result['errors']['message'];
    }
}

    }
    
    public static function setter($data, $description = null)
    {
        self::$amount = $data['price'];
        self::$description = $description;
        self::$metadata = [
            'email' => $data['email'],
            'mobile' => '09022207077'
        ];
        $vip_setting = get_option('_vip_setting');
        self::$merchant_id = $vip_setting['merchant_id'];
        self::$callback_url = $vip_setting['callback_url'];
    }
    
    public static function getRefID()
    {
        return self::$RefID ;
    }
}