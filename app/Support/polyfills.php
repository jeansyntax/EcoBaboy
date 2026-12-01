<?php

/*
 * Some PHP builds (for example the one on Wasmer Edge) include mbstring but
 * not its regex functions. Laravel calls mb_split() in Str::studly() and
 * friends, so provide a fallback when the function is missing.
 */
if (! function_exists('mb_split')) {
    function mb_split(string $pattern, string $string, int $limit = -1): array|false
    {
        $parts = @preg_split('/'.str_replace('/', '\/', $pattern).'/u', $string, $limit);

        return $parts === false ? false : $parts;
    }
}
