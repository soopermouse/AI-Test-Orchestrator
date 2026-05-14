<?php
namespace App\Controller;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\NewsletterSubscriber;
use App\Entity\InvestorLead;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): Response { return $this->render('home/index.html.twig'); }

    #[Route('/newsletter/signup', name: 'app_newsletter_signup', methods: ['POST'])]
    public function newsletter(Request $request, EntityManagerInterface $em): Response
    {
        $subscriber = (new NewsletterSubscriber())
            ->setEmail((string)$request->request->get('email'))
            ->setName($request->request->get('name'))
            ->setConsentGiven((bool)$request->request->get('consent'));
        $em->persist($subscriber); $em->flush();
        $this->addFlash('success', 'You have joined the newsletter.');
        return $this->redirectToRoute('app_home');
    }

    #[Route('/investment-interest', name: 'app_investment_interest', methods: ['POST'])]
    public function investor(Request $request, EntityManagerInterface $em): Response
    {
        $lead = (new InvestorLead())
            ->setName((string)$request->request->get('name'))
            ->setEmail((string)$request->request->get('email'))
            ->setCompany($request->request->get('company'))
            ->setInvestorType((string)$request->request->get('investor_type', 'angel'))
            ->setTicketSizeRange($request->request->get('ticket_size'))
            ->setInterestArea($request->request->get('interest_area'))
            ->setMessage($request->request->get('message'))
            ->setNdaRequested((bool)$request->request->get('nda_requested'))
            ->setConsentGiven((bool)$request->request->get('consent'));
        $em->persist($lead); $em->flush();
        $this->addFlash('success', 'Your interest has been registered.');
        return $this->redirectToRoute('app_pricing');
    }
}
