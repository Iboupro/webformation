<?php

namespace App\Controller;

use App\Entity\Comment;
use App\Form\CommentType;
use App\Repository\CommentRepository;
use App\Repository\CourseCategoryRepository;
use App\Repository\CourseRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CourseController extends AbstractController
{
    //récupérer tous les cours ou en fonction de sa catégorie
    #[Route('/courses', name: 'app_courses')]
    #[Route('/courses/categorie/{slug}', name: 'app_course_category')]
    public function courses(
        CourseRepository $courseRepository,
        CourseCategoryRepository $categoryRepository,
        ?string $slug = null
    ): Response {
        $currentCategory = null;

        if ($slug !== null) {
            $currentCategory = $categoryRepository->findOneBy(['slug' => $slug]);

            if (!$currentCategory) {
                throw $this->createNotFoundException('Catégorie introuvable.');
            }

            $courses = $courseRepository->findByCategorySlug($slug);
        } else {
            $courses = $courseRepository->findBy(
                ['isPublished' => true],
                ['createdAt' => 'DESC']
            );
        }

        return $this->render('course/courses.html.twig', [
            'courses'         => $courses,
            'categories'      => $categoryRepository->findAll(),
            'currentCategory' => $currentCategory,
        ]);
    }
    //profile d'un cours avec ses commentaires et le formulaire du commentaire
    #[Route('/courses/{slug}', name: 'app_course')]
    public function course(
        CourseRepository $courseRepository,
        CommentRepository $commentRepository,
        string $slug
    ): Response {

        $course = $courseRepository->findOneBy(['slug' => $slug,'isPublished' => true]);

        if (!$course) {
            throw $this->createNotFoundException('Formation introuvable.');
        }

        $comments = $commentRepository->findBy(
            [
                'courseId' => $course,
                'isDesabled' => false
            ],
            ['createdAt' => 'DESC']
        );
       $comment = new Comment;
        $form = $this->createForm(CommentType::class,$comment );

        return $this->render('course/course.html.twig', [
            'course' => $course,
            'comments' => $comments,
            'form' => $form,
        ]);
    }
}
