<?php
namespace App\Service;
use App\Entity\User;
use Stripe\StripeClient;

final class StripeBillingService
{
    public function __construct(
        private readonly string $secretKey,
        private readonly string $publicUrl,
        private readonly string $starterPrice,
        private readonly string $proPrice,
        private readonly string $enterprisePrice,
    ) {}

    public function createCheckoutSession(User $user, string $plan): string
    {
        $prices = ['starter'=>$this->starterPrice, 'pro'=>$this->proPrice, 'enterprise'=>$this->enterprisePrice];
        if (!isset($prices[$plan])) { throw new \InvalidArgumentException('Unknown plan'); }
        $stripe = new StripeClient($this->secretKey);
        $session = $stripe->checkout->sessions->create([
            'mode' => 'subscription',
            'customer_email' => $user->getEmail(),
            'client_reference_id' => (string) $user->getId(),
            'line_items' => [[ 'price' => $prices[$plan], 'quantity' => 1 ]],
            'success_url' => $this->publicUrl.'/billing/success?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => $this->publicUrl.'/pricing',
            'metadata' => ['plan' => $plan],
        ]);
        return $session->url;
    }
}
