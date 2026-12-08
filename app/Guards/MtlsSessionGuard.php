<?php

namespace App\Guards;

use App\Models\User;
use Exception;
use Illuminate\Auth\SessionGuard;
use Illuminate\Contracts\Auth\Authenticatable;

class MtlsSessionGuard extends SessionGuard {
    const string MTLS_KEY = 'SSL_CLIENT_VERIFY';

    /**
     * Allows user to use both mtls sessions and cookie Sessions
     * @throws Exception
     * @noinspection PhpUndefinedMethodInspection
     */
    public function user(): User|Authenticatable|null
    {
        // User already logged in
        if (!is_null($this->user)) {
            return $this->user;
        }

        // Authenticated by SessionGuard
        if ($user = parent::user()) {
            return $user;
        }

        // Authenticated by MTLS
        if ($this->request->server(self::MTLS_KEY) === 'SUCCESS') {
            $certificate = openssl_x509_parse($this->request->server('SSL_CLIENT_CERT'));
            $uid = $certificate['subject']['UID'];
            if ($uid==null) {
                throw new Exception("Certificate Lacks UID");
            }

            if (is_array($uid)) {
                $uid = $uid[0];
            }
            $user = User::findOrFail($uid);
            $user->setRememberToken(self::MTLS_KEY); //Allows Users to
            $this->user = $user;
            return $user;
        }

        return null;
    }
}
