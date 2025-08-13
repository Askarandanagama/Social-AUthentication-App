<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Inertia\Inertia;

class GoogleAuthController extends Controller
{
    /**
     * Redirect the user to Google's OAuth page with required scopes.
     */
    public function redirect()
    {
        return Socialite::driver('google')
            ->scopes([
                'openid',
                'profile',
                'email',
                'https://www.googleapis.com/auth/calendar.readonly',
                'https://www.googleapis.com/auth/gmail.readonly',
                'https://www.googleapis.com/auth/tasks.readonly',
            ])
            ->redirect();
    }

    /**
     * Handle the callback from Google and login user.
     */
    public function callbackGoogle()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();

            $user = User::where('email', $googleUser->getEmail())->first();

            if (!$user) {
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'password' => bcrypt(str()->random(16)),
                    'google_id' => $googleUser->getId(),
                ]);
            }

            // Save token in session for API calls
            session(['google_token' => $googleUser->token]);

            Auth::login($user);

            return redirect()->route('dashboard');
        } catch (\Throwable $th) {
            return redirect()->route('home')->with('error', 'Google login failed.');
        }
    }

    /**
     * Show Google Calendar events.
     */
    public function showCalendar()
    {
        $token = session('google_token');
        if (!$token) {
            return redirect()->route('google.login');
        }

        $response = Http::withToken($token)
            ->get('https://www.googleapis.com/calendar/v3/calendars/primary/events');

        $events = $response->json()['items'] ?? [];

        return Inertia::render('google/calendar', ['events' => $events]);
    }

    /**
     * Show Gmail inbox messages.
     */
    public function showEmails()
    {
        $token = session('google_token');
        if (!$token) {
            return redirect()->route('google.login');
        }

        $response = Http::withToken($token)
            ->get('https://gmail.googleapis.com/gmail/v1/users/me/messages', [
                'maxResults' => 10,
                'labelIds' => 'INBOX',
            ]);

        $messages = $response->json()['messages'] ?? [];

        return Inertia::render('google/email', ['messages' => $messages]);
    }

    /**
     * Show Google Tasks (ToDos).
     */
    public function showTodos()
    {
        $token = session('google_token');
        if (!$token) {
            return redirect()->route('google.login');
        }

        $response = Http::withToken($token)
            ->get('https://tasks.googleapis.com/tasks/v1/lists/@default/tasks');

        $tasks = $response->json()['items'] ?? [];

        return Inertia::render('google/todos', ['tasks' => $tasks]);
    }
}
