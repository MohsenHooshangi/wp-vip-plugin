<?php
if($_SERVER['REQUEST_METHOD'] == "GET") {
    if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
        $transaction_id = intval($_GET['id']);
        $transaction = new Transaction();
        $transaction = $transaction->delete($transaction_id);
        if($transaction){
            FlashMessage::addMsg('تراکنش مورد نظر با موفقیت حذف گردید.',1);
        }else{
            FlashMessage::addMsg('خطایی در حذف تراکنش مورد نظر رخ داده است!',0);
        }
        
}
}
