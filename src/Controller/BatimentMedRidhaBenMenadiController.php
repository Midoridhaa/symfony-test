<?php

namespace App\Controller;

use App\Entity\BatimentMedRidhaBenMenadi;
use App\Form\BatimentMedRidhaBenMenadiType;
use App\Repository\BatimentMedRidhaBenMenadiRepository;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Form\AbstractType;

final class BatimentMedRidhaBenMenadiController extends AbstractController
{


    #[Route('/BatimentMedRidhaBenMenadi', name: 'app_BatimentMedRidhaBenMenadi')]
    public function index(): Response
    {
        return $this->render('batiment_med_ridha_ben_menadi/index.html.twig', [
            'controller_name' => 'BatimentMedRidhaBenMenadi',
        ]);
    }

    #[Route('/BatimentMedRidhaBenMenadi/list', name: 'app_BatimentMedRidhaBenMenadi_list')]
    public function list(BatimentMedRidhaBenMenadiRepository $BatimentMedRidhaBenMenadiRepository): Response
    {   
        $BatimentMedRidhaBenMenadiDB = $BatimentMedRidhaBenMenadiRepository->findAll();
        return $this->render('batiment_med_ridha_ben_menadi/list.html.twig', [
            'BatimentMedRidhaBenMenadi' => $BatimentMedRidhaBenMenadiDB,
        ]);
    }

    #[Route('/batiment_med_ridha_ben_menadi/details/{id}', name: 'app_author_details')]
    public function details($id, BatimentMedRidhaBenMenadiRepository $BatimentMedRidhaBenMenadiRepository): Response{
     
        $batiment_med_ridha_ben_menadi = $BatimentMedRidhaBenMenadiRepository->find($id);
        return $this->render('batiment_med_ridha_ben_menadi/details.html.twig', [
            "BatimentMedRidhaBenMenadi" => $batiment_med_ridha_ben_menadi,
            "title" => "Batiment Details",
        ]);
    }

    #[Route('/BatimentMedRidhaBenMenadi/create', name:'app_BatimentMedRidhaBenMenadi_create')]
    public function createBatimentMedRidhaBenMenadi(Request $request, EntityManagerInterface $em){
        $batiment_med_ridha_ben_menadi = new BatimentMedRidhaBenMenadi();
        //$author->setEmail('test@gmail.commmm');
        $form= $this->createForm(BatimentMedRidhaBenMenadiType::class, $batiment_med_ridha_ben_menadi);
        $form->handleRequest($request);
        if($form->isSubmitted()){
            $em->persist($batiment_med_ridha_ben_menadi);
            $em->flush();
            return $this->redirectToRoute('app_BatimentMedRidhaBenMenadi_list');
        }
        return $this->render('BatimentMedRidhaBenMenadi/form.html.twig', [
            "title" => "Create BatimentMedRidhaBenMenadi",
            "form" => $form
        ]);
    }

    #[Route('/BatimentMedRidhaBenMenadi/edit/{id}', name:'app_BatimentMedRidhaBenMenadi_edit')]
    public function editBatimentMedRidhaBenMenadi($id, EntityManagerInterface $em, BatimentMedRidhaBenMenadiRepository $BatimentMedRidhaBenMenadiRepository){
        $batiment_med_ridha_ben_menadi = $BatimentMedRidhaBenMenadiRepository->find($id);
        $batiment_med_ridha_ben_menadi->setNbBooks(150);
        //$em->persist($author);
        $em->flush();
        dd($batiment_med_ridha_ben_menadi);
    }

    #[Route('/BatimentMedRidhaBenMenadi/update/{id}', name:'app_BatimentMedRidhaBenMenadi_update')]
    public function updateBatimentMedRidhaBenMenadi($id, Request $request, BatimentMedRidhaBenMenadiRepository $BatimentMedRidhaBenMenadiRepository, EntityManagerInterface $em){
        $batiment_med_ridha_ben_menadi = $BatimentMedRidhaBenMenadiRepository->find($id);
        $form= $this->createForm(BatimentMedRidhaBenMenadiType::class, $batiment_med_ridha_ben_menadi);
        $form->handleRequest($request);
        if($form->isSubmitted()){
            $em->flush();
            return $this->redirectToRoute('app_BatimentMedRidhaBenMenadi_list');
        }
        return $this->render('BatimentMedRidhaBenMenadi/form.html.twig', [
            "title" => "Update BatimentMedRidhaBenMenadi",
            "form" => $form
        ]);
    }

    #[Route('/BatimentMedRidhaBenMenadi/delete/{id}', name:'app_batiment_BatimentMedRidhaBenMenadi_delete')]
    public function deleteBatimentMedRidhaBenMenadi($id, EntityManagerInterface $em, BatimentMedRidhaBenMenadiRepository $BatimentMedRidhaBenMenadiRepository){
        $batiment_med_ridha_ben_menadi = $BatimentMedRidhaBenMenadiRepository->find($id);
        $em->remove($batiment_med_ridha_ben_menadi);
        $em->flush();
        return $this->redirectToRoute('app_BatimentMedRidhaBenMenadi_list');
    }


}