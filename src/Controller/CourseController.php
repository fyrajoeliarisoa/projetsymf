<?php
// src/Controller/CourseController.php

namespace App\Controller;

use App\Entity\Course;
use App\Form\CourseType;
use App\Repository\CourseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/course')]
class CourseController extends AbstractController
{
    #[Route('/', name: 'app_course_index', methods: ['GET'])]
    public function index(CourseRepository $courseRepository): Response
    {
        return $this->render('course/index.html.twig', [
            'courses' => $courseRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_course_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $course = new Course();
        $form = $this->createForm(CourseType::class, $course);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($course);
            $entityManager->flush();

            $this->addFlash('success', 'Course créée avec succès!');
            return $this->redirectToRoute('app_course_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('course/new.html.twig', [
            'course' => $course,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_course_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, int $id, CourseRepository $courseRepository, EntityManagerInterface $entityManager): Response
    {
        $course = $courseRepository->find($id);
        
        if (!$course) {
            throw $this->createNotFoundException('La course n\'existe pas');
        }

        $form = $this->createForm(CourseType::class, $course);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Course modifiée avec succès!');
            return $this->redirectToRoute('app_course_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('course/edit.html.twig', [
            'course' => $course,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_course_delete', methods: ['POST'])]
    public function delete(Request $request, int $id, CourseRepository $courseRepository, EntityManagerInterface $entityManager): Response
    {
        $course = $courseRepository->find($id);
        
        if (!$course) {
            throw $this->createNotFoundException('La course n\'existe pas');
        }

        if ($this->isCsrfTokenValid('delete'.$course->getId(), $request->request->get('_token'))) {
            $entityManager->remove($course);
            $entityManager->flush();
            $this->addFlash('success', 'Course supprimée avec succès!');
        }

        return $this->redirectToRoute('app_course_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{id}/changer-statut', name: 'app_course_changer_statut', methods: ['POST'])]
    public function changerStatut(Request $request, int $id, CourseRepository $courseRepository, EntityManagerInterface $entityManager): Response
    {
        $course = $courseRepository->find($id);
        
        if (!$course) {
            throw $this->createNotFoundException('La course n\'existe pas');
        }

        $nouveauStatut = $request->request->get('statut');
        
        if (in_array($nouveauStatut, array_values(Course::getStatuts()))) {
            $course->setStatut($nouveauStatut);
            $entityManager->flush();
            
            $this->addFlash('success', 'Statut de la course mis à jour!');
        } else {
            $this->addFlash('error', 'Statut invalide!');
        }

        return $this->redirectToRoute('app_course_index');
    }
}