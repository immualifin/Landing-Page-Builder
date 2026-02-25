<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\LandingPage;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class PublicController extends Controller
{
    public function show(string $slug)
    {
        $landingPage = LandingPage::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('landing.show', compact('landingPage'));
    }

    public function submitOrder(StoreOrderRequest $request, string $slug)
    {
        $landingPage = LandingPage::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        DB::transaction(function () use ($request, $landingPage) {
            $validated = $request->validated();
            $validated['landing_page_id'] = $landingPage->id;
            $validated['total_price'] = $landingPage->price * $validated['quantity'];

            Order::create($validated);
        });

        return redirect()->route('landing.thanks', $slug)
            ->with('success', 'Pesanan berhasil dikirim!');
    }

    public function thankYou(string $slug)
    {
        $landingPage = LandingPage::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('landing.thank-you', compact('landingPage'));
    }
}