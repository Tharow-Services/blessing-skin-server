<?php

namespace App\Http\Controllers;

use Laravel\Passport\ClientRepository;
use Request;

class OAuthController extends Controller
{
    function createOAuthClient (Request $request, ClientRepository $clients) {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'redirect' => 'required|url',
        ]);

        $client = $clients->createAuthorizationCodeGrantClient(
            name: $data['name'],
            redirectUris: [$data['redirect']],
            confidential: true,
            user: auth()->user(),
        );

        return response()->json([
            'id' => $client->id,
            'name' => $client->name,
            'secret' => $client->plainSecret,
            'redirect_uris' => $client->redirect_uris,
        ], 201);
    }

    public function getOAuthClient() {
        return auth()->user()->oauthApps()->get();
    }

    public function deleteOAuthClient(string $clientId)
    {
        $client = auth()->user()->oauthApps()->findOrFail($clientId);
        $client->delete();
        return response()->noContent();
    }
}
