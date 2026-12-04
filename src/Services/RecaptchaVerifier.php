<?php

namespace Elearnac\PageBuilder\Services;

use Illuminate\Support\Facades\Http;

class RecaptchaVerifier
{
    public function verify(?string $token, ?string $secret = null): bool
    {
        $secret = $secret ?: (string) config('services.recaptcha.secret_key');

        if ($secret === '' || ($token ?? '') === '') {
            return false;
        }

        return Http::asForm()
            ->timeout(5)
            ->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $secret,
                'response' => $token,
                'remoteip' => request()->ip(),
            ])
            ->json('success', false) === true;
    }
}
