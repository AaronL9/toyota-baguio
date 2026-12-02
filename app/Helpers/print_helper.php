<?php

if (!function_exists('pretty_print')) {
    function pretty_print($data)
    {
        echo "<pre>";
        print_r($data);
        echo "</pre>";
    }
}
