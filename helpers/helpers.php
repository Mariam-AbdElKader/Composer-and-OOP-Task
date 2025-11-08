<?php

if(! function_exists('dd')) {
    function dd(...$variables)
    {
        echo '<pre>';
        var_dump($variables);
        echo '</pre>';
        die();
    }
}