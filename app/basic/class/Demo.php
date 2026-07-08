<?php

class Demo {

    private static $suffix;
    public const SUFFIX = 'OK'; // Ou 'private'..

    public static function index()
    {
        Demo::text(); // Ou..
        self::text();
        self::$suffix;
        self::SUFFIX;
    }

    public static function text()
    {
    }
}