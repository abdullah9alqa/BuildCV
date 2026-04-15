<?php

namespace App\Providers;

use App\Services\Ai\AiEnhancer;
use App\Services\Ai\GeminiEnhancer;
use App\Services\Ai\OpenAiEnhancer;
use App\Services\Payments\PaymentService;
use App\Services\Payments\StripePaymentService;
use Illuminate\Support\ServiceProvider;
use Stripe\StripeClient;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(AiEnhancer::class, function () {
            $provider = (string) config('services.ai.provider', 'openai');

            if ($provider === 'gemini') {
                return new GeminiEnhancer(
                    (string) config('services.ai.gemini.api_key', ''),
                    (string) config('services.ai.gemini.model', 'gemini-1.5-flash'),
                );
            }

            return new OpenAiEnhancer(
                (string) config('services.ai.openai.api_key', ''),
                (string) config('services.ai.openai.model', 'gpt-4.1-mini'),
            );
        });

        $this->app->singleton(StripeClient::class, function () {
            return new StripeClient((string) config('services.stripe.secret', ''));
        });

        $this->app->singleton(PaymentService::class, function ($app) {
            return new StripePaymentService(
                $app->make(StripeClient::class),
                (string) config('services.stripe.webhook_secret', ''),
                (int) config('services.stripe.price_cents', 499),
                (string) config('services.stripe.currency', 'usd'),
                (string) config('services.stripe.success_url', config('app.url').'/paid'),
                (string) config('services.stripe.cancel_url', config('app.url').'/cancelled'),
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
