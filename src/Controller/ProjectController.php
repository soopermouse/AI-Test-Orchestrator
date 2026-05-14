<?php
namespace App\Controller;
use App\Entity\Project;
use App\Entity\TestRun;
use App\Service\WorkerClient;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProjectController extends AbstractController
{
    #[Route('/project/new', name: 'app_project_new')]
    public function new(Request $request, EntityManagerInterface $em, WorkerClient $worker): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        if ($request->isMethod('POST')) {
            $project = (new Project())
                ->setOwner($this->getUser())
                ->setName((string)$request->request->get('name'))
                ->setSourceType((string)$request->request->get('source_type', 'git'))
                ->setSourceUri((string)$request->request->get('source_uri'))
                ->setSpecText($request->request->get('spec_text'));
            $em->persist($project);
            $run = (new TestRun())->setProject($project)->setStatus('running');
            $payload = [
                'project_name'=>$project->getName(),
                'source_type'=>$project->getSourceType(),
                'source_uri'=>$project->getSourceUri(),
                'spec_text'=>$project->getSpecText(),
                'environment'=>['type'=>'docker']
            ];
            $run->setRequestPayload($payload);
            $em->persist($run); $em->flush();
            $report = $worker->runTest($payload);
            $run->setReport($report)->setStatus($report['status'] ?? 'completed');
            $em->flush();
            return $this->redirectToRoute('app_project_report', ['id'=>$run->getId()]);
        }
        return $this->render('project/new.html.twig');
    }

    #[Route('/project/report/{id}', name: 'app_project_report')]
    public function report(TestRun $run): Response
    { $this->denyAccessUnlessGranted('ROLE_USER'); return $this->render('project/report.html.twig', ['run'=>$run]); }
}
