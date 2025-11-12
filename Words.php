<?php

class Words
{
    public static function getReversed(string $string): string
    {
        return mb_ereg_replace_callback('\p{L}+', function ($matches) {
            $wordChars = mb_str_split($matches[0]);
            $reversedChars = array_reverse($wordChars);
            foreach ($wordChars as $i => $wordChar) {
                $reversedChars[$i] = mb_strtoupper($wordChar) === $wordChar ? mb_strtoupper($reversedChars[$i]) : mb_strtolower($reversedChars[$i]);
            }
            return implode('', $reversedChars);
        }, $string);
    }
}