<?php

namespace App\Providers;

use App\Models\Exhibitor;
use App\Models\User;
use App\Modules\InvoiceManagement\Contracts\InvoiceProviderInterface;
use App\Modules\InvoiceManagement\Infrastructure\Stripe\StripeInvoiceProviderInterface;
use App\Modules\Shared\Contracts\PdfProviderInterface;
use App\Modules\Shared\Contracts\TextProcessorInterface;
use App\Modules\Shared\Infrastructure\AI\OpenAiTextProcessor;
use App\Modules\Shared\Infrastructure\Pdf\DomPdfProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Laravel\Cashier\Cashier;
use Laravel\Telescope\TelescopeServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PdfProviderInterface::class, DomPdfProvider::class);

        $this->app->bind(TextProcessorInterface::class, OpenAiTextProcessor::class);

        $this->app->bind(InvoiceProviderInterface::class, function () {
            return new StripeInvoiceProviderInterface(
                config('cashier.secret'),
                config('cashier.currency', 'cad'),
                config('payments.payment_deadline_days', 14)
            );
        });

        if ($this->app->environment(['local', 'staging']) && class_exists(TelescopeServiceProvider::class)) {
            $this->app->register(TelescopeServiceProvider::class);
            $this->app->register(TelescopeServiceProvider::class);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);

        Cashier::useCustomerModel(Exhibitor::class);

        Gate::define('viewPulse', function (User $user) {

            return $user->isAdmin();

        });
    }
}
