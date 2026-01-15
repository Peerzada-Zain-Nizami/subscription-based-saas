<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Module;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\InvoiceMail;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    public function modules()
    {
        $modules = Module::with('items')->get();

        return view('subscription.modules', compact('modules'));
    }

    public function selectedModules()
    {
        $modules = Module::with('plans.features')->whereIn('id', request()->moduleIds)->get();
        $annualTab = request()->annualTab;

         session  ([
            'selectedModules' => $modules,
            'annualTab' => $annualTab
        ]);

         return response()->json([
            'redirect_url' => route('subscription.plans', app()->getLocale()),
         ]);
    }

    public function plans()
    {
        $selectedModules = session('selectedModules');
        $annualTab = session('annualTab');
        return view('subscription.plans', compact('selectedModules', 'annualTab'));
    }

    public function info()
    {
        $paymentMethods = PaymentMethod::all();
        $countries = Country::all();
        return view('subscription.info', compact('countries', 'paymentMethods'));
    }

    public function sendInvoice(Request $request, string $locale)
    {
        try {
            $validated = $request->validate([
                'email' => 'required|email',
                'first_name' => 'required|string',
                'last_name' => 'required|string',
                'invoice' => 'required|array',
                'discount' => 'nullable|numeric',
                'sub_total' => 'required|numeric',
                'tax' => 'required|numeric',
                'amount_due' => 'required|numeric',
            ]);

            $data = [
                'full_name' => $validated['first_name'].' '.$validated['last_name'],
                'email' => $validated['email'],
                'invoice' => $validated['invoice'],
                'discount' => (float)($validated['discount'] ?? 0),
                'sub_total' => (float)$validated['sub_total'],
                'tax' => (float)$validated['tax'],
                'amount_due' => (float)$validated['amount_due'],
            ];

            $pdf = Pdf::loadView('subscription.invoice-pdf', $data);
            $pdfContent = $pdf->output();

            Mail::to($data['email'])->send(new InvoiceMail($data, $pdfContent));

            // Ensure next redirect lands on login, not dashboard
            if (Auth::check()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            return response()->json([
                'status' => 'sent',
                'redirect_url' => route('login', ['locale' => app()->getLocale()]),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'error' => 'send-invoice-failed',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
