<?php

namespace App\Controller;

use App\Entity\Comment;
use App\Entity\Course;
use App\Form\CommentType;
use App\Repository\CommentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
#[Route('/course')]
final class CommentaireController extends AbstractController
{
    //enregistrer le commentaire
    #[Route('/commentaires/form/{id}', name: 'app_commentaire_form', methods: ['POST'])]
    public function form(
        Course $course,
        Request $request,
        EntityManagerInterface $manager,
        CommentRepository $commentRepository,

    ): Response {
        // Vérifier que l'utilisateur est connecté
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $user = $this->getUser();

        // Vérifier si l'utilisateur a déjà commenté ce cours
        $existingComment = $commentRepository->findOneBy([
            'userId' => $user,
            'courseId' => $course,
        ]);

        if ($existingComment) {
            $this->addFlash(
                'warning',
                'Vous avez déjà commenté cette formation.'
            );

            return $this->redirectToRoute('app_course', [
                'slug' => $course->getSlug()
            ]);
        }
        $comment = new Comment();

        $form = $this->createForm(CommentType::class, $comment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $comment->setCreatedAt(new \DateTimeImmutable());
            $comment->setIsDesabled(false);
            $comment->setUserId($this->getUser());
            $comment->setCourseId($course);

            $manager->persist($comment);
            $manager->flush();

            $this->addFlash('success', 'Commentaire ajouté avec succès !');
        }

        return $this->redirectToRoute('app_course', [
            'slug' => $course->getSlug()
        ]);
    }
}
