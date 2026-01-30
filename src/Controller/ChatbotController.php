<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\AsciiSlugger;



final class ChatbotController extends AbstractController
{
    #[Route('/_chatbot/message', name: 'chatbot_message', methods: ['POST'])]
    public function chatbot(Request $request): JsonResponse
    {
        // 1er Version du chatbot
        $data = $request->toArray();
        $message = strtolower($data['message'] ?? '');
        $message = $data['message'] ?? '';
        $message = strip_tags($message);
        $message = strtolower(trim($message));


        $responses = [
            'bonjour' => 'Bonjour 👋 Comment puis-je vous aider ?',
            'salut' => 'Salut 🙂',
            'hello' => 'Hello 👋',
            'coucou' => 'Coucou 🙂',

            'prix' => 'Les tarifs sont indiqués sur chaque annonce de logement.',
            'tarif' => 'Les tarifs varient selon le logement et la ville.',
            'loyer' => 'Le loyer dépend du logement choisi et des charges incluses.',
            'paiement' => 'Le paiement se fait mensuellement, directement depuis votre espace.',
            'charges' => 'Les charges peuvent inclure eau, électricité et internet selon le logement.',

            'logement' => 'Vous pouvez consulter les logements disponibles sur la page dédiée.',
            'colocation' => 'CoLive propose des colocations étudiantes partout en France.',
            'chambre' => 'Chaque logement propose des chambres meublées.',
            'disponible' => 'Les disponibilités sont indiquées sur chaque annonce.',
            'visite' => 'Vous pouvez demander une visite directement depuis une annonce.',

            'inscription' => 'Vous pouvez créer un compte depuis la page
                <a href="'.$this->generateUrl('app_user_create').'" class="text-primary fw-bold" style="text-decoration: none">
                    Inscription
                </a>.',
            'compte' => 'Votre compte vous permet de gérer vos favoris et candidatures.',
            'connexion' => 'Vous pouvez vous connecter depuis la page
                <a href="'.$this->generateUrl('app_login').'" class="text-primary fw-bold"  style="text-decoration: none">
                    Se connecter
                </a>.',
            'mot de passe' => 'Vous pouvez réinitialiser votre mot de passe depuis la page de connexion.',
            'profil' => 'Votre profil est accessible depuis le menu en haut à droite.',

            'contact' => 'Vous pouvez nous contacter via le formulaire de contact.',
            'support' => 'Notre support est disponible via le formulaire de contact.',
            'aide' => 'Je peux vous aider sur les logements, les tarifs ou votre compte.',
            'probleme' => 'En cas de problème, contactez notre support via le formulaire.',

            'horaire' => 'Notre équipe est disponible de 9h à 18h, du lundi au vendredi.',
            'ouvert' => 'Nous sommes ouverts du lundi au vendredi, de 9h à 18h.',
            'week-end' => 'Le support est fermé le week-end.',

            'ville' => 'Nous proposons des logements dans plusieurs villes étudiantes.',
            'paris' => 'Nous avons plusieurs logements disponibles à
                <a href="'.$this->generateUrl('app_housing', ['search' => 'paris']).'" class="text-primary fw-bold"  style="text-decoration: none">
                    Paris
                </a>.',
            'lyon' => 'Des colocations sont disponibles à
                <a href="'.$this->generateUrl('app_housing', ['search' => 'lyon']).'" class="text-primary fw-bold"  style="text-decoration: none">
                    Lyon
                </a>.',
            'lille' => 'CoLive propose des logements à
                <a href="'.$this->generateUrl('app_housing', ['search' => 'lille']).'" class="text-primary fw-bold"  style="text-decoration: none">
                    Lille
                </a>.',
            'toulouse' => 'Vous pouvez trouver des logements à
                <a href="'.$this->generateUrl('app_housing', ['search' => 'toulouse']).'" class="text-primary fw-bold"  style="text-decoration: none">
                    Toulouse
                </a>.',

            'garantie' => 'Une garantie peut être demandée selon le logement.',
            'caution' => 'Une caution est généralement demandée à l’entrée.',
            'documents' => 'Les documents nécessaires sont indiqués lors de la candidature.',
            'animaux' => 'Les animaux sont acceptés selon les logements.',
        ];

        $matchedResponses = [];

        foreach ($responses as $keyword => $response) {
            if (str_contains($message, $keyword)) {
                $matchedResponses[] = $response;
            }
        }

        if (empty($matchedResponses)) {
            $matchedResponses[] = 'Je n’ai pas compris 😕 Pouvez-vous reformuler ?';
        }

        return $this->json([
            'replies' => array_unique($matchedResponses),
        ]);
    }
}
