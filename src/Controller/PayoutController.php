<?php

declare(strict_types=1);

namespace App\Controller;

use App\Dto\CreatePayoutInput;
use App\Dto\ProviderCallbackInput;
use App\Exception\DuplicateMerchantReferenceException;
use App\Exception\InvalidCallbackSecretException;
use App\Exception\PayoutNotFoundException;
use App\Service\PayoutService;
use JsonException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\ConstraintViolationInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use ValueError;

final class PayoutController extends AbstractController
{
    #[Route('/v1/payouts', name: 'create_payout', methods: ['POST'])]
    public function create(
        Request $request,
        ValidatorInterface $validator,
        PayoutService $payoutService,
    ): JsonResponse {
        try {
            $payload = $this->decodePayload($request);
            $input = CreatePayoutInput::fromArray($payload);
            $violations = $validator->validate($input);

            if (count($violations) > 0) {
                return $this->json([
                    'error' => [
                        'code' => 'validation_error',
                        'details' => array_map(
                            static fn (ConstraintViolationInterface $violation): array => [
                                'field' => (string) $violation->getPropertyPath(),
                                'message' => $violation->getMessage(),
                            ],
                            iterator_to_array($violations),
                        ),
                    ],
                ], Response::HTTP_UNPROCESSABLE_ENTITY);
            }

            $payout = $payoutService->create($input);

            return $this->json($payout->toArray(), Response::HTTP_CREATED);
        } catch (JsonException) {
            return $this->jsonError('invalid_json', 'The request body must contain valid JSON.', Response::HTTP_BAD_REQUEST);
        } catch (DuplicateMerchantReferenceException $exception) {
            return $this->jsonError('duplicate_merchant_reference', $exception->getMessage(), Response::HTTP_CONFLICT);
        }
    }

    #[Route('/v1/payouts/{reference}', name: 'get_payout', methods: ['GET'])]
    public function get(string $reference, PayoutService $payoutService): JsonResponse
    {
        try {
            $payout = $payoutService->get($reference);

            return $this->json($payout->toArray());
        } catch (PayoutNotFoundException $exception) {
            return $this->jsonError('payout_not_found', $exception->getMessage(), Response::HTTP_NOT_FOUND);
        }
    }

    #[Route('/v1/providers/mock/callback/{reference}', name: 'provider_callback', methods: ['POST'])]
    public function callback(
        string $reference,
        Request $request,
        ValidatorInterface $validator,
        PayoutService $payoutService,
    ): JsonResponse {
        try {
            $payload = $this->decodePayload($request);
            $input = ProviderCallbackInput::fromArray($payload);
            $violations = $validator->validate($input);

            if (count($violations) > 0) {
                return $this->json([
                    'error' => [
                        'code' => 'validation_error',
                        'details' => array_map(
                            static fn (ConstraintViolationInterface $violation): array => [
                                'field' => (string) $violation->getPropertyPath(),
                                'message' => $violation->getMessage(),
                            ],
                            iterator_to_array($violations),
                        ),
                    ],
                ], Response::HTTP_UNPROCESSABLE_ENTITY);
            }

            $payout = $payoutService->handleProviderCallback(
                $reference,
                $input,
                $request->query->get('secret'),
            );

            return $this->json($payout->toArray(), Response::HTTP_ACCEPTED);
        } catch (JsonException) {
            return $this->jsonError('invalid_json', 'The request body must contain valid JSON.', Response::HTTP_BAD_REQUEST);
        } catch (InvalidCallbackSecretException $exception) {
            return $this->jsonError('invalid_callback_secret', $exception->getMessage(), Response::HTTP_FORBIDDEN);
        } catch (PayoutNotFoundException $exception) {
            return $this->jsonError('payout_not_found', $exception->getMessage(), Response::HTTP_NOT_FOUND);
        } catch (ValueError $exception) {
            return $this->jsonError('invalid_status', $exception->getMessage(), Response::HTTP_UNPROCESSABLE_ENTITY);
        }
    }

    private function decodePayload(Request $request): array
    {
        $content = trim((string) $request->getContent());
        if ($content === '') {
            return [];
        }

        $payload = json_decode($content, true, 512, JSON_THROW_ON_ERROR);

        return is_array($payload) ? $payload : [];
    }

    private function jsonError(string $code, string $message, int $status): JsonResponse
    {
        return $this->json([
            'error' => [
                'code' => $code,
                'message' => $message,
            ],
        ], $status);
    }
}
