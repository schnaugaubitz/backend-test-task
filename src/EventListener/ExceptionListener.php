<?php

namespace App\EventListener;

use App\Exception\AbstractException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\Validator\Exception\ValidationFailedException;

class ExceptionListener
{
    public function __invoke(ExceptionEvent $event): void
    {
        $e = $event->getThrowable();
        $response = new JsonResponse();
        if ($e instanceof HttpExceptionInterface && $e->getPrevious() instanceof ValidationFailedException) {
            $response->setStatusCode($e->getStatusCode());
            $response->headers->replace($e->getHeaders());
            /** @var ValidationFailedException */
            $pe = $e->getPrevious();
            $errors = [];
            foreach ($pe->getViolations() as $violation) {
                $errors[$violation->getPropertyPath()][] = $violation->getMessage();
            }
            $response->setData([
                'status' => $e->getStatusCode(),
                'error' => 'Validation failed',
                'errors' => $errors,
            ]);
        } elseif ($e instanceof AbstractException) {
            $response->setStatusCode($e->getStatus());
            $response->setData([
                'status' => $e->getStatus(),
                'error' => $e->getMessage(),
            ]);
        } else {
            $statusCode = Response::HTTP_INTERNAL_SERVER_ERROR;
            $response->setStatusCode($statusCode);
            $response->setData([
                'status' => $statusCode,
                'error' => $e->getMessage(),
            ]);
        }
        $event->setResponse($response);
    }
}