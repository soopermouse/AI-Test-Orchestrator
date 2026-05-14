<?php
namespace App\Controller;
use App\Service\StripeBillingService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PricingController extends AbstractController
{
    #[Route('/pricing', name: 'app_pricing')]
    public function pricing(): Response { return $this->render('pricing/index.html.twig'); }

    #[Route('/billing/checkout/{plan}', name: 'app_billing_checkout')]
    public function checkout(string $plan, StripeBillingService $billing): RedirectResponse
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        return $this->redirect($billing->createCheckoutSession($this->getUser(), $plan));
    }

    #[Route('/billing/success', name: 'app_billing_success')]
    public function success(): Response { return $this->render('pricing/success.html.twig'); }
}
