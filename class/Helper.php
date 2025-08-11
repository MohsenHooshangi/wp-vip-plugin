<?php

class Helper
{
    /*public static function wp_check_style()
    {
        $handles =['css-boostrap','bootstrap-4','boots','bootstrap-css'];
        foreach ($handles as $handle){
            if(!wp_style_is($handle)){
                wp_register_style('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css', '', '4.6.0');
                wp_enqueue_style('bootstrap');
            }
        }
    }*/
    
    public static function accountType($type)
    {
        switch ($type) {
            case 1:
                return '<span style="background-color: #d3f403;color:#000;border-radius: 3px;padding: 2px 4px">طلایی</span>';
                break;
            case 2:
                return '<span style="background-color: #c9c9c9;color:#000;border-radius: 3px;padding: 2px 4px">نقره ای</span>';
                break;
            case 3:
                return '<span style="background-color: #4c0d0d;color:#fff;border-radius: 3px;padding: 2px 4px">برنزی</span>';
                break;
        }
    }
    
    public static function dropZero($price)
    {
        return rtrim($price, '0');
    }
    
    public static function benefits($benefits)
    {
        $benefits = explode('|', $benefits);
        $item = '';
        foreach ($benefits as $benefit) {
            $item .= '<li>' . $benefit . '</li>';
        }
        return $item;
    }
    
    public static function orderNumber()
    {
        return jdate('Ynj') . rand(10000, 99999);
    }
    
    public static function vipStatus($status)
    {
        switch ($status) {
            case 0:
                return '<span class="uk-badge">غیر فعال</span>';
                break;
            case 1:
                return '<span class="uk-badge">فعال</span>';
        }
    }
    
    public static function vipTransactionStatus($status)
    {
        switch ($status) {
            case 0:
                return '<span class="uk-badge">ناموفق</span>';
                break;
            case 1:
                return '<span class="uk-badge">موفق</span>';
        }
    }
    
    public static function toJalali($date, $separator)
    {
        if (empty($date)) {
            return 'تاریخی ثبت نشده است!';
        }
        switch ($separator) {
            case '-' :
                $date = explode('-', $date);
                $year = $date[0];
                $month = $date[1];
                $day = $date[2];
                return gregorian_to_jalali($year, $month, $day, '-');
                break;
            case '/' :
                $date = explode('-', $date);
                $year = $date[0];
                $month = $date[1];
                $day = $date[2];
                return gregorian_to_jalali($year, $month, $day, '/');
                break;
        }
    }
    
    public static function toGregorian($date, $separator)
    {
        if (empty($date)) {
            return 'تاریخی ثبت نشده است!';
        }
        switch ($separator) {
            case '-' :
                $date = explode('-', $date);
                $year = $date[0];
                $month = $date[1];
                $day = $date[2];
                return jalali_to_gregorian($year, $month, $day, '-');
                break;
            case '/' :
                $date = explode('-', $date);
                $year = $date[0];
                $month = $date[1];
                $day = $date[2];
                return jalali_to_gregorian($year, $month, $day, '/');
                break;
        }
    }
    
    public static function calculateRemainingVipCredit($expiredDate)
    {
        $currentDate = strtotime(date('Y-m-d'));
        $expiredDate = strtotime($expiredDate);
        $remainingTime = round(($expiredDate - $currentDate) / (60 * 60 * 24)) . 'روز';
        if ($remainingTime >= 0) {
            return $remainingTime;
        } else {
            return '0';
        }
    }
    
}