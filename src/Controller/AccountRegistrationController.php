<?php
namespace App\Controller;

use App\Entity\User;
use App\Form\RegistrationFormType;
use App\Service\AccountCreationManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AccountRegistrationController extends AbstractController
{
    #[Route('/register', name: 'app_register')]
    public function signUp(Request $request, AccountCreationManager $accountManager): Response 
    {
        $newUser = new User();
        $registrationForm = $this->createForm(RegistrationFormType::class, $newUser);
        $registrationForm->handleRequest($request);

        if ($registrationForm->isSubmitted() && $registrationForm->isValid()) {
            $password = $registrationForm->get('plainPassword')->getData();
            
            $isCreated = $accountManager->processAccountCreation($newUser, $password);
            
            if ($isCreated) {
                $this->addFlash('success', 'Compte créé avec succès. Vous pouvez maintenant vous connecter.');
                return $this->redirectToRoute('app_login');
            }
            
            $this->addFlash('danger', 'Une erreur est survenue lors de la création de votre compte.');
        }

        return $this->render('security/register.html.twig', [
            'registrationForm' => $registrationForm->createView(),
        ]);
    }
}
