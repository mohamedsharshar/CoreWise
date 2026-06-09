<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;

class SubscriptionController extends Controller
{
    /**
     * Start the checkout process
     */
    public function checkout(Request $request)
    {
        // 1. Get the authenticated user's company
        $user = $request->user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        // We assume the user has a company_id or relationship to Company
        // If your users table has company_id: $company = Company::find($user->company_id);
        // Let's check how user is linked to company.
        $company = $user->company;

        if (!$company) {
            return redirect()->route('dashboard')->with('error', 'You do not have a company associated with your account.');
        }

        $plan = $request->input('plan', 'starter'); // starter, growth, enterprise
        $billing = $request->input('billing', 'monthly'); // monthly, annually
        
        \Log::info("Checkout hit!", [
            'user' => $user->id, 
            'company' => $company ? $company->id : 'none', 
            'plan' => $plan, 
            'billing' => $billing
        ]);

        // Define your Stripe Price IDs here
        // These should ideally be in config/services.php or .env, but hardcoded here for the initial setup
        $prices = [
            'starter' => [
                'monthly' => env('STRIPE_PRICE_STARTER_MONTHLY', 'price_starter_m_dummy'),
                'annually' => env('STRIPE_PRICE_STARTER_YEARLY', 'price_starter_y_dummy'),
            ],
            'growth' => [
                'monthly' => env('STRIPE_PRICE_GROWTH_MONTHLY', 'price_growth_m_dummy'),
                'annually' => env('STRIPE_PRICE_GROWTH_YEARLY', 'price_growth_y_dummy'),
            ],
            'enterprise' => [
                'monthly' => env('STRIPE_PRICE_ENTERPRISE_MONTHLY', 'price_enterprise_m_dummy'),
                'annually' => env('STRIPE_PRICE_ENTERPRISE_YEARLY', 'price_enterprise_y_dummy'),
            ],
        ];

        if (!isset($prices[$plan][$billing])) {
            return back()->with('error', 'Invalid plan selected.');
        }

        $priceId = $prices[$plan][$billing];

        // Ensure company is a Stripe customer
        if (!$company->hasStripeId()) {
            $company->createAsStripeCustomer();
        }

        // Calculate the number of active employees to set as the quantity
        $quantity = max(1, $company->active_users_count);

        // Return the Cashier checkout redirect
        return $company->newSubscription('default', $priceId)
            ->quantity($quantity)
            ->checkout([
                'success_url' => route('subscription.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('subscription.cancel'),
            ]);
    }

    /**
     * Successful payment
     */
    public function success(Request $request)
    {
        // Get the Stripe session ID from the URL if needed: $request->query('session_id')
        return view('subscription.success');
    }

    /**
     * Cancelled payment
     */
    public function cancel(Request $request)
    {
        return redirect()->route('pricing')->with('error', 'Payment was cancelled.');
    }
}
