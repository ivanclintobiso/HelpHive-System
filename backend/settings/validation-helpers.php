<?php

function cleanPhoneNumber($number) {
    $digits = preg_replace("/[^0-9]/", "", $number);

    if (strpos($digits, "63") === 0) {
        $digits = "0" . substr($digits, 2);
    }

    return $digits;
}


function isValidPhoneNumber($number) {
    $digits = cleanPhoneNumber($number);

    if (preg_match("/^09[0-9]{9}$/", $digits)) {
        return true;
    }

    return false;
}


function getPhoneErrorText() {
    return "Please enter a valid Philippine mobile number, for example 0917 123 4567.";
}
