<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Auth\User;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Google\Client as GoogleClient;

class GoogleAuthController extends Controller
{
    private GoogleClient $googleClient;

    public function __construct()
    {
        $this->googleClient = $this->createGoogleClient();
    }

    public function googleLogin(Request $request)
    {
        $request->validate([
            'idToken' => 'required|string'
        ]);

        try {
            $accessToken = $this->exchangeCodeForToken($request->idToken);
            $payload = $this->verifyAndExtractPayload($accessToken);
            $user = $this->findOrCreateUser($payload);
            $token = JWTAuth::fromUser($user);

            return response()->json([
                'token' => $token,
                'user' => $user
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Auth Error: ' . $e->getMessage()], 500);
        }
    }

    private function createGoogleClient(): GoogleClient
    {
        $client = new GoogleClient();
        $client->setClientId(env('GOOGLE_CLIENT_ID'));
        $client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
        $client->setRedirectUri('postmessage');

        return $client;
    }

    private function exchangeCodeForToken(string $code): array
    {
        $accessToken = $this->googleClient->fetchAccessTokenWithAuthCode($code);

        if (isset($accessToken['error'])) {
            throw new \Exception('Token exchange failed');
        }

        return $accessToken;
    }

    private function verifyAndExtractPayload(array $accessToken): array
    {
        $payload = $this->googleClient->verifyIdToken($accessToken['id_token']);

        if (!$payload) {
            throw new \Exception('Invalid Google payload');
        }

        return $payload;
    }

    private function findOrCreateUser(array $payload): User
    {
        return User::firstOrCreate(
            ['google_id' => $payload['sub']],
            [
                'name' => $payload['name'] ?? 'No Name',
                'picture' => $payload['picture'] ?? null,
                'status' => 'pending'
            ]
        );
    }
}
