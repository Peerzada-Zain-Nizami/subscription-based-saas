<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;
use Stripe\PaymentIntent;

class CheckoutController extends Controller
{
    public function checkout(string $locale, $priceId)
    {
        $quantity = 1;
        $user = User::where('email', 'test@user.com')->first();

        return $user->checkout([$priceId => $quantity], [
            'mode' => 'subscription', // Ensure subscription mode
            'success_url' => route('checkout.success', [app()->getLocale()]),
            'cancel_url' => route('checkout.cancel', [app()->getLocale()]),
            'locale' => 'en',
        ]);
    }

    public function createSession(Request $request, string $locale)
    {
        try {
            $amountDue = (float) $request->input('amount_due', 0);
            $amountCents = (int) round($amountDue * 100);

            if ($amountCents <= 0) {
                return response()->json(['error' => 'Invalid amount'], 422);
            }

            Stripe::setApiKey(config('services.stripe.secret'));

            $session = StripeSession::create([
                'mode' => 'payment',
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => 'ORMAF Subscription',
                        ],
                        'unit_amount' => $amountCents,
                    ],
                    'quantity' => 1,
                ]],
                'success_url' => route('checkout.success', [app()->getLocale()]),
                'cancel_url' => route('checkout.cancel', [app()->getLocale()]),
                'locale' => 'en',
            ]);

            return response()->json(['url' => $session->url]);
        } catch (\Throwable $e) {
            return response()->json([
                'error' => 'Stripe initialization failed',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function success(Request $request)
    {
        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }
        return view('checkout.success');
    }
    public function cancel()
    {
        dd('Payment Failed');
    }

    // Elements (USD-only)
    public function elements(Request $request, string $locale)
    {
        $amountDue = (float) $request->query('amount_due', 0);
        if ($amountDue <= 0) {
            return redirect()->route('subscription.info', [$locale])
                ->with('error', 'Invalid amount for checkout.');
        }

        return view('checkout.elements', [
            'amountDue' => $amountDue,
            'publishableKey' => config('services.stripe.key'),
        ]);
    }

    public function createPaymentIntent(Request $request, string $locale)
    {
        try {
            $amountDue = (float) $request->input('amount_due', 0);
            $amountCents = (int) round($amountDue * 100);

            if ($amountCents <= 0) {
                return response()->json(['error' => 'Invalid amount'], 422);
            }

            Stripe::setApiKey(config('services.stripe.secret'));

            $intent = PaymentIntent::create([
                'amount' => $amountCents,
                'currency' => 'usd',
                'automatic_payment_methods' => ['enabled' => true],
            ]);

            return response()->json(['client_secret' => $intent->client_secret]);
        } catch (\Throwable $e) {
            return response()->json([
                'error' => 'intent_failed',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
