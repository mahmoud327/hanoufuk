<?php


use Google_Client as GoogleClient;
use GuzzleHttp\Client as GuzzleHttpClient;

function responseSuccess($data, ?string $message = "data loaded successfully", int $code = 200)
{
    return response()->json([
        'status' => true,
        'message' => $message,
        'data' => $data
    ], $code);
}

function responseError(mixed $message, ?int $code)
{
    return response()->json([
        'status' => false,
        'message' => $message,
    ], $code);
}

if (!function_exists('refreshPublicStorage')) {
    function refreshPublicStorage()
    {
        $source = storage_path('app/public');
        $destination = public_path('storage');

        $copyDirectory = function ($src, $dst) use (&$copyDirectory) {
            if (!is_dir($src)) return;

            @mkdir($dst, 0755, true);
            foreach (scandir($src) as $file) {
                if ($file === '.' || $file === '..') continue;

                $srcPath = $src . DIRECTORY_SEPARATOR . $file;
                $dstPath = $dst . DIRECTORY_SEPARATOR . $file;

                if (is_dir($srcPath)) {
                    $copyDirectory($srcPath, $dstPath);
                } else {
                    @copy($srcPath, $dstPath);
                }
            }
        };

        $copyDirectory($source, $destination);
    }
}
function notifyByFirebase($title, $body, $tokens)
{
    foreach ($tokens as $token) {
        $url = 'https://fcm.googleapis.com/v1/projects/hanoufuk-71911/messages:send';
        $serviceAccountPath = storage_path('hanoufuk-71911-firebase-adminsdk-fbsvc-de0351cfc5.json');
        $client = new GoogleClient();
        $client->setAuthConfig($serviceAccountPath);
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
        $accessToken = $client->fetchAccessTokenWithAssertion()['access_token'];

        $data = [
            "message" => [
                "token" => $token,

                // ✅ ADDED: This is the main fix - notification field for FCM
                "notification" => [
                    "title" => $title,
                    "body" => $body
                ],

                "data" => [
                    "title" => $title,
                    "body" => $body,
                    "click_action" => "FLUTTER_NOTIFICATION_CLICK",
                    "key" => "notification",
                ],

                // ✅ Android-specific settings
                "android" => [
                    "priority" => "high",
                    "notification" => [
                        "icon" => "ic_launcher",
                        "color" => "#FF0000",
                        "click_action" => "FLUTTER_NOTIFICATION_CLICK"
                    ]
                ],

                // ✅ iOS-specific settings
                "apns" => [
                    "headers" => [
                        "apns-priority" => "10"
                    ],
                    "payload" => [
                        "aps" => [
                            "alert" => [
                                "title" => $title,
                                "body" => $body
                            ],
                            "badge" => 1,
                            "sound" => "default",
                            "category" => "NEW_MESSAGE_CATEGORY",
                            "content-available" => 1
                        ]
                    ]
                ],

                // ✅ Web push settings (optional)
                "webpush" => [
                    "headers" => [
                        "Urgency" => "high"
                    ],
                    "notification" => [
                        "icon" => "/icons/icon-192.png",
                        "click_action" => "https://funtok.app"
                    ]
                ]
            ]
        ];

        $httpClient = new GuzzleHttpClient();
        try {
            $response = $httpClient->post($url, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type' => 'application/json',
                ],
                'json' => $data,
                'verify' => true,
            ]);

            return $response->getBody()->getContents();
        } catch (\Exception $e) {
            Log::error('Failed to send notification', ['error' => $e->getMessage()]);
            return $e->getMessage();
        }
    }
}
