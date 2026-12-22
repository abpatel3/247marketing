<?php

namespace App\Support;

class FormCaptcha
{
    public static function challenge(string $formKey): array
    {
        $a = random_int(2, 9);
        $b = random_int(1, 9);

        session()->put("form_captcha.{$formKey}", $a + $b);

        return [
            'a' => $a,
            'b' => $b,
            'question' => "{$a} + {$b}",
        ];
    }

    public static function verify(string $formKey, mixed $answer): bool
    {
        $expected = session()->pull("form_captcha.{$formKey}");

        if ($expected === null || $answer === null || ! is_numeric($answer)) {
            return false;
        }

        return (int) $answer === (int) $expected;
    }
}
