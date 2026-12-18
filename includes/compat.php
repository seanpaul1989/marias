<?php
/**
 * Fallbacks for servers without the PHP "mbstring" extension
 * (for example DigitalOcean App Platform with its default PHP setup).
 * When mbstring is installed, PHP's own functions are used and nothing here runs.
 */

if (!function_exists('mb_strlen')) {
    function mb_strlen(string $string, ?string $encoding = null): int
    {
        $n = preg_match_all('/./us', $string);
        return $n === false ? strlen($string) : $n;
    }
}

if (!function_exists('mb_substr')) {
    function mb_substr(string $string, int $start, ?int $length = null, ?string $encoding = null): string
    {
        $chars = preg_split('//u', $string, -1, PREG_SPLIT_NO_EMPTY);
        if ($chars === false) return (string)substr($string, $start, $length);
        return implode('', array_slice($chars, $start, $length));
    }
}

if (!function_exists('mb_strtolower')) {
    function mb_strtolower(string $string, ?string $encoding = null): string
    {
        static $map = [
            'À'=>'à','Á'=>'á','Â'=>'â','Ã'=>'ã','Ä'=>'ä','Å'=>'å','Æ'=>'æ','Ç'=>'ç',
            'È'=>'è','É'=>'é','Ê'=>'ê','Ë'=>'ë','Ì'=>'ì','Í'=>'í','Î'=>'î','Ï'=>'ï',
            'Ñ'=>'ñ','Ò'=>'ò','Ó'=>'ó','Ô'=>'ô','Õ'=>'õ','Ö'=>'ö','Ø'=>'ø','Ù'=>'ù',
            'Ú'=>'ú','Û'=>'û','Ü'=>'ü','Ý'=>'ý',
        ];
        return strtr(strtolower($string), $map);
    }
}
