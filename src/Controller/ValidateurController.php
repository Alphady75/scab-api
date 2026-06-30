<?php

namespace App\Controller;

use App\DTO\User\ValidateurDTO;
use App\Entity\Validateur;
use App\Repository\DepartementRepository;
use App\Repository\ValidateurRepository;
use App\Repository\UserRepository;
use App\Service\GenererCodeService;
use Doctrine\ORM\EntityManagerInterface;
use Nelmio\ApiDocBundle\Attribute\Security;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use OpenApi\Attributes as OA;

#[Route('/api/validateurs', name: 'api_validateur_')]
#[Security(name: 'BearerAuth')]
final class ValidateurController extends AbstractController
{
    public function __construct(
        private ValidateurRepository $validateurRepository,
        private EntityManagerInterface $entityManager,
        private SerializerInterface $serializer,
        private DepartementRepository $departementRepository,
        private GenererCodeService $genererCodeService,
        private UserRepository $userRepository,
        private ValidatorInterface $validator
    ) {
    }

    #[Route('', name: 'list', methods: ['GET'])]
    #[OA\Get(
        path: "/api/validateurs",
        summary: "Liste des validateurs (Engagements & Demandes)",
        description: "Retourne la liste paginée des validateurs"
    )]
    #[OA\Parameter(
        name: "page",
        in: "query",
        required: false,
        schema: new OA\Schema(type: "integer", example: 1)
    )]
    #[OA\Parameter(
        name: "limit",
        in: "query",
        required: false,
        schema: new OA\Schema(type: "integer", example: 10)
    )]
    #[OA\Response(
        response: 200,
        description: "Liste des validateurs (Engagements & Demandes)"
    )]
    #[OA\Tag(name: 'Gestion des valideurs (Demandes & engagements)')]
    public function list(Request $request): JsonResponse
    {
        $page = $request->query->getInt('page', 1);
        $limit = $request->query->getInt('limit', 10);
        $offset = ($page - 1) * $limit;

        $validateurs = $this->validateurRepository->findBy([], null, $limit, $offset);
        $total = $this->validateurRepository->count([]);

        return $this->json([
            'data' => $validateurs,
            'page' => $page,
            'limit' => $limit,
            'total' => $total
        ], Response::HTTP_OK, [], [
            'groups' => 'validateur:read'
        ]);
    }

    #[Route('/create', name: 'create', methods: ['POST'])]
    #[OA\Post(
        path: "/api/validateurs/create",
        summary: "Créer un validateur",
        description: "Permet de créer un nouveau validateur en associant un département et un user."
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ["user_id"],
            properties: [
                new OA\Property(property: "user_id", type: "integer", example: 3, description: "IDENTIFIANT du validateur"),
                new OA\Property(property: "delegate_to_id", type: "integer", example: 5, description: "IDENTIFIANT du délégué")
            ]
        )
    )]
    #[OA\Response(
        response: 201,
        description: "Validateur créé avec succès",
    )]
    #[OA\Response(
        response: 400,
        description: "Erreur métier ou requête invalide",
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: "success", type: "boolean", example: false),
                new OA\Property(property: "error", type: "string", example: "Erreur lors de la création du validateur"),
                new OA\Property(property: "details", type: "string", example: "Le validateur est obligatoire")
            ]
        )
    )]
    #[OA\Response(
        response: 422,
        description: "Erreur de validation",
        content: new OA\JsonContent(
            type: "array",
            items: new OA\Items(
                properties: [
                    new OA\Property(property: "propertyPath", type: "string"),
                    new OA\Property(property: "message", type: "string")
                ]
            )
        )
    )]
    #[OA\Tag(name: 'Gestion des valideurs (Demandes & engagements)')]
    public function create(Request $request): JsonResponse
    {
        throw new \DomainException("Vous ne pouvez pas céer des valideurs pour l'intant, accès refusé");

        /** @var ValidateurDTO $dto */
        $dto = $this->serializer->deserialize(
            $request->getContent(),
            ValidateurDTO::class,
            'json'
        );
        $errors = $this->validator->validate($dto);

        if (count($errors) > 0) {
            return $this->json($errors, Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {

            # Check validateur
            $user = $this->userRepository->find($dto->user_id);
            if (!$user) {
                throw new \DomainException("Validateur introuvable");
            }

            # Check delegateTO
            $delegateTO = $this->userRepository->find($dto->delegate_to_id);
            if (!empty($delegateTO) && $user->getService() !== $delegateTO->getService()) {
                throw new \DomainException("Le délégué doit faire partie du même service que le validateur.");
            }

            $validateur = new Validateur();
            $validateur->setCode(str_replace('ROLE_', '', $delegateTO->getRole()->getCode()));
            $validateur->setUser($user);
            $validateur->setDelegateTo($delegateTO);
            $this->entityManager->persist($validateur);
            $this->entityManager->flush();

            return $this->json(
                $validateur,
                Response::HTTP_CREATED,
                [],
                ['groups' => 'validateur:read']
            );

        } catch (\Throwable $e) {
            return $this->json([
                'success' => false,
                'error' => "Erreur : erreur lors de la création du validateur",
                'details' => $e->getMessage(),
            ], Response::HTTP_BAD_REQUEST);
        }
    }

    #[Route('/read/{id}', name: 'show', methods: ['GET'])]
    #[OA\Get(
        path: "/api/validateurs/read/{id}",
        summary: "Détails d'un validateur",
        description: "Permet de récupérer les informations complètes d'un validateur via son identifiant."
    )]
    #[OA\Parameter(
        name: "id",
        in: "path",
        required: true,
        description: "ID du validateur",
        schema: new OA\Schema(type: "integer", example: 1)
    )]
    #[OA\Response(
        response: 200,
        description: "Validateur trouvé",
    )]
    #[OA\Response(
        response: 404,
        description: "Validateur introuvable",
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: "message", type: "string", example: "Validateur introuvable")
            ]
        )
    )]
    #[OA\Tag(name: 'Gestion des valideurs (Demandes & engagements)')]
    public function read(int $id): JsonResponse
    {
        $validateur = $this->validateurRepository->find($id);

        if (!$validateur) {
            return $this->json(
                ['message' => 'validateur introuvable'],
                Response::HTTP_NOT_FOUND
            );
        }

        return $this->json(
            $validateur,
            Response::HTTP_OK,
            [],
            ['groups' => 'validateur:read']
        );
    }

    #[Route('/update/{id}', name: 'update', methods: ['PUT'])]
    #[OA\Put(
        path: "/api/validateurs/update/{id}",
        summary: "Modifier un validateur",
        description: "Permet de mettre à jour les informations d'un validateur existant."
    )]
    #[OA\Parameter(
        name: "id",
        in: "path",
        required: true,
        description: "ID du validateur à modifier",
        schema: new OA\Schema(type: "integer", example: 1)
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ["user_id"],
            properties: [
                new OA\Property(property: "user_id", type: "integer", example: 3, description: "IDENTIFIANT du validateur"),
                new OA\Property(property: "delegate_to_id", type: "integer", example: 5, description: "IDENTIFIANT du délégué")
            ]
        )
    )]
    #[OA\Response(
        response: 200,
        description: "Validateur mis à jour avec succès",
    )]
    #[OA\Response(
        response: 404,
        description: "Validateur ou ressource associée introuvable",
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: "message", type: "string", example: "Validateur introuvable")
            ]
        )
    )]
    #[OA\Response(
        response: 422,
        description: "Erreur de validation",
        content: new OA\JsonContent(
            type: "array",
            items: new OA\Items(
                properties: [
                    new OA\Property(property: "propertyPath", type: "string"),
                    new OA\Property(property: "message", type: "string")
                ]
            )
        )
    )]
    #[OA\Tag(name: 'Gestion des valideurs (Demandes & engagements)')]
    public function update(Request $request, Validateur $validateur): JsonResponse
    {
        throw new \DomainException("Vous ne pouvez pas céer des valideurs pour l'intant, accès refusé");
        
        /** @var ValidateurDTO $dto */
        $dto = $this->serializer->deserialize(
            $request->getContent(),
            ValidateurDTO::class,
            'json'
        );

        $errors = $this->validator->validate($dto);

        if (count($errors) > 0) {
            return $this->json($errors, Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        # Check validateur
        $user = $this->userRepository->find($dto->user_id);
        if (!$user) {
            throw new \DomainException("Validateur introuvable");
        }

        # Check delegateTO
        $delegateTO = $this->userRepository->find($dto->delegate_to_id);
        if (!empty($delegateTO) && $user->getService() !== $delegateTO->getService()) {
            throw new \DomainException("Le délégué doit faire partie du même service que le validateur.");
        }

        $validateur->setCode(str_replace('ROLE_', '', $delegateTO->getRole()->getCode()));
        $validateur->setUser($user);
        $validateur->setDelegateTo($delegateTO);
        $this->entityManager->flush();

        return $this->json(
            $validateur,
            Response::HTTP_OK,
            [],
            ['groups' => 'validateur:read']
        );
    }

    #[Route('/delete/{id}', name: 'delete', methods: ['DELETE'])]
    #[OA\Delete(
        path: "/api/validateurs/delete/{id}",
        summary: "Supprimer un validateur",
        description: "Permet de supprimer un validateur existant via son identifiant."
    )]
    #[OA\Parameter(
        name: "id",
        in: "path",
        required: true,
        description: "ID du validateur à supprimer",
        schema: new OA\Schema(type: "integer", example: 1)
    )]
    #[OA\Response(
        response: 204,
        description: "Validateur supprimé avec succès"
    )]
    #[OA\Response(
        response: 404,
        description: "Validateur introuvable",
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: "message", type: "string", example: "Validateur introuvable")
            ]
        )
    )]
    #[OA\Tag(name: 'Gestion des valideurs (Demandes & engagements)')]
    public function delete(Validateur $validateur): JsonResponse
    {
        $this->entityManager->remove($validateur);
        $this->entityManager->flush();

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }
}
