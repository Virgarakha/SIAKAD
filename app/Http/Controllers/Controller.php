<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;

abstract class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Return success JSON response
     */
    protected function success(mixed $data = null, string $message = 'Success', int $code = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => [
                'title' => 'Berhasil',
                'body' => $message,
            ],
            'data' => $data,
        ], $code);
    }

    /**
     * Return error JSON response
     */
    protected function error(string $message = 'Error', int $code = 500, mixed $errors = null): JsonResponse
    {
        $response = [
            'success' => false,
            'message' => [
                'title' => 'Gagal',
                'body' => $message,
            ],
        ];

        if ($errors) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $code);
    }

    /**
     * Return created JSON response
     */
    protected function created(mixed $data = null, string $message = 'Data berhasil ditambahkan'): JsonResponse
    {
        return $this->success($data, $message, 201);
    }

    /**
     * Return updated JSON response
     */
    protected function updated(mixed $data = null, string $message = 'Data berhasil diupdate'): JsonResponse
    {
        return $this->success($data, $message, 200);
    }

    /**
     * Return deleted JSON response
     */
    protected function deleted(string $message = 'Data berhasil dihapus'): JsonResponse
    {
        return $this->success(null, $message, 200);
    }

    /**
     * Return not found response
     */
    protected function notFound(string $message = 'Data tidak ditemukan'): JsonResponse
    {
        return $this->error($message, 404);
    }

    /**
     * Return unauthorized response
     */
    protected function unauthorized(string $message = 'Unauthorized'): JsonResponse
    {
        return $this->error($message, 401);
    }

    /**
     * Return forbidden response
     */
    protected function forbidden(string $message = 'Forbidden'): JsonResponse
    {
        return $this->error($message, 403);
    }

    /**
     * Return validation error response
     */
    protected function validationError($errors, string $message = 'Validasi gagal'): JsonResponse
    {
        return $this->error($message, 422, $errors);
    }

    /**
     * Return redirect with success flash message
     */
    protected function redirectSuccess(string $url, string $message): \Illuminate\Http\RedirectResponse
    {
        return redirect($url)->with('success', [
            'title' => 'Berhasil',
            'body' => $message,
        ]);
    }

    /**
     * Return redirect with error flash message
     */
    protected function redirectError(string $url, string $message): \Illuminate\Http\RedirectResponse
    {
        return redirect($url)->with('error', [
            'title' => 'Gagal',
            'body' => $message,
        ]);
    }

    /**
     * Return back with success flash message
     */
    protected function backSuccess(string $message): \Illuminate\Http\RedirectResponse
    {
        return back()->with('success', [
            'title' => 'Berhasil',
            'body' => $message,
        ]);
    }

    /**
     * Return back with error flash message
     */
    protected function backError(string $message): \Illuminate\Http\RedirectResponse
    {
        return back()->with('error', [
            'title' => 'Gagal',
            'body' => $message,
        ])->withInput();
    }
}
