<?php
namespace App\Controller;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\UserRepository;
use Stripe\Webhook;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class StripeWebhookController extends AbstractController
{
    #[Route('/webhooks/stripe', name: 'app_stripe_webhook', methods: ['POST'])]
    public function stripe(Request $request, UserRepository $users, EntityManagerInterface $em): Response
    {
        $payload = $request->getContent();
        $sig = $request->headers->get('stripe-signature');
        $secret = $_ENV['STRIPE_WEBHOOK_SECRET'] ?? '';
        try { $event = Webhook::constructEvent($payload, $sig, $secret); }
        catch (\Throwable $e) { return new Response('Invalid webhook', 400); }

        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;
            $user = $users->find((int)$session->client_reference_id);
            if ($user) {
                $user->setStripeCustomerId($session->customer ?? null);
                $user->setSubscriptionStatus('active');
                $user->setPlan($session->metadata->plan ?? 'paid');
                $em->flush();
            }
        }
        return new Response('ok');
    }
}
