<?php

namespace App\Http\Controllers;

use App\Http\Requests\SecureStorageKeyRequest;
use App\Http\Requests\SecureStorageSetRequest;
use Illuminate\Http\JsonResponse;
use Inertia\Inertia;
use Inertia\Response;
use Native\Mobile\Facades\SecureStorage;

class SecureStorageController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('SecureStorage');
    }

    public function store(SecureStorageSetRequest $request): JsonResponse
    {
        $key = $request->validated('key');
        $value = $request->validated('value');

        $result = SecureStorage::set($key, $value);

        return response()->json([
            'operation' => 'SET',
            'key' => $key,
            'value' => $value,
            'result' => $result,
        ]);
    }

    public function show(SecureStorageKeyRequest $request): JsonResponse
    {
        $key = $request->validated('key');

        $result = SecureStorage::get($key);

        return response()->json([
            'operation' => 'GET',
            'key' => $key,
            'result' => $result,
        ]);
    }

    public function destroy(SecureStorageKeyRequest $request): JsonResponse
    {
        $key = $request->validated('key');

        $result = SecureStorage::delete($key);

        return response()->json([
            'operation' => 'DELETE',
            'key' => $key,
            'result' => $result,
        ]);
    }
}
