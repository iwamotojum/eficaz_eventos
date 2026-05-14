<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MyRegistrationsController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        assert($user instanceof User);

        $subscriptions = $user->subscriptions()
            ->with('event')
            ->latest()
            ->get();

        return view('my-registrations.index', compact('subscriptions'));
    }
}
