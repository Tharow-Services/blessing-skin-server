<?php

namespace App\Rules;

use Composer\CaBundle\CaBundle;
use Gregwar\Captcha\CaptchaBuilder;
use Illuminate\Contracts\Translation\Translator;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class Captcha implements Rule
{
    /**
     * @throws ConnectionException
     */
    public function passes($attribute, $value): bool
    {
        $secret_key = option('recaptcha_secretkey');
        if ($secret_key) {
            return Http::asForm()
                ->withOptions(['verify' => CaBundle::getSystemCaRootBundlePath()])
                ->post('https://www.recaptcha.net/recaptcha/api/siteverify', [
                    'secret' => $secret_key,
                    'response' => $value,
                ])
                ->json()['success'];
        }

        $builder = new CaptchaBuilder(session()->pull('captcha'));

        return $builder->testPhrase($value);
    }

    public function message(): array|string|Translator
    {
        return option('recaptcha_secretkey')
            ? trans('validation.recaptcha')
            : trans('validation.captcha');
    }
}
