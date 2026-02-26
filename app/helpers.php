<?php

use libphonenumber\PhoneNumberFormat;
use libphonenumber\PhoneNumberUtil;

if (!function_exists('telefone')) {
    function telefone($n, $ddi = '')
    {
        // Extrai apenas a parte antes do @, se existir
        $n = explode('@', $n)[0];

        // Remove tudo que não for número
        $n = preg_replace("/[^0-9]/", "", $n);

        // Remove o código do país (assumindo dois primeiros dígitos, ex: 55)
        if (str_starts_with($n, $ddi)) {
            $n = substr($n, strlen($ddi));
        }

        // Se ainda tiver menos que 2 dígitos, não dá para extrair DDD
        if (strlen($n) < 2) {
            return $n;
        }

        // Extrai DDD e número
        $ddd = substr($n, 0, 2);
        $numero = substr($n, 2);
        if(strlen($numero) == 9){
            // Formata número com 9 dígitos
            $numero = substr($numero, 0, 5) . '-' . substr($numero, 5);
        } else {
            // Formata número com 8 dígitos
            $numero = substr($numero, 0, 4) . '-' . substr($numero, 4);
        }

        // Retorna no formato desejado
        return "($ddd) $numero";
    }

}

if (!function_exists('edittelefone')) {
    function edittelefone($n, $ddi = '')
    {
        // Extrai apenas a parte antes do @, se existir
        $n = explode('@', $n)[0];

        // Remove tudo que não for número
        $n = preg_replace("/[^0-9]/", "", $n);

        // Remove o código do país (assumindo dois primeiros dígitos, ex: 55)
        if (str_starts_with($n, $ddi)) {
            $n = substr($n, strlen($ddi));
        }

        // Se ainda tiver menos que 2 dígitos, não dá para extrair DDD
        if (strlen($n) < 2) {
            return $n;
        }

        // Extrai DDD e número
        $ddd = substr($n, 0, 2);
        $numero = substr($n, 2);

        if(strlen($numero) == 9){
            // Formata número com 9 dígitos
            $numero = substr($numero, 0, 5) . '-' . substr($numero, 5);
        } else {
            // Formata número com 8 dígitos
            $numero = substr($numero, 0, 4) . '-' . substr($numero, 4);
        }

        // Retorna no formato desejado
        return "$ddd$numero";
    }

}

if (!function_exists('format_price')) {
    function format_price($price, $prefix = false): string
    {
        $numberAfterDot = 2;
        $price = str_replace(['R$'], '', $price);
        if (is_numeric($price)) {
            $price = preg_replace('/[^0-9,.]/s', '', $price);
        }

        $decimalSeparator = ',';
        $thousandSeparator = '.';

        $price = number_format(
            (float) str_replace(',', '.', str_replace('.', '.', (string) $price)),
            $numberAfterDot,
            $decimalSeparator,
            $thousandSeparator
        );

        if ($prefix) {
            return 'R$ ' . $price;
        }

        return $price;
    }
}

if (!function_exists('get_card_brand')) {
    function get_card_brand($number)
    {
        $number = preg_replace('/\D/', '', $number); // remove tudo que não é número

        $flags = [
            'visa'       => '/^4[0-9]{12}(?:[0-9]{3})?$/',
            'mastercard' => '/^5[1-5][0-9]{14}$/',
            'elo'        => '/^(4011(78|79)|431274|438935|451416|457393|4576(31|32)|504175|627780|636297|636368|650|651|652)[0-9]{0,10}$/',
            'amex'       => '/^3[47][0-9]{13}$/',
            'hipercard'  => '/^606282|3841(?:[0|4|6]{1})0/',
            'diners'     => '/^3(?:0[0-5]|[68][0-9])[0-9]{11}$/',
            'discover'   => '/^6(?:011|5[0-9]{2})[0-9]{12}$/',
        ];

        foreach ($flags as $flag => $regex) {
            if (preg_match($regex, $number)) {
                return $flag;
            }
        }

        return 'generic';
    }
}

if (!function_exists('format_phone_with_ddi')) {
    function format_phone_with_ddi($number)
    {
        $phoneUtil = PhoneNumberUtil::getInstance();
        $number = "+" . $number;
        try {
            // Tenta primeiro como internacional
            $parsed = $phoneUtil->parse($number, 'ZZ');

            return $phoneUtil->format($parsed, PhoneNumberFormat::INTERNATIONAL);
        } catch (\libphonenumber\NumberParseException $e) {
            return null;
        }
    }
}
if (!function_exists('decodeReferralCode')) {
    function decodeReferralCode(string $referralCode): int
    {
        return intval(substr($referralCode, 3));
    }
}
if (!function_exists('generateReferralCode')) {
    function generateReferralCode(int $userId): string
    {
        return 'REF' . str_pad($userId, 5, '0', STR_PAD_LEFT);
    }
}
