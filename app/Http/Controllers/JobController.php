<?php

namespace App\Http\Controllers;

use App\Http\Requests\ValidateABNRequest;
use App\Services\JobService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JobController extends Controller
{

    public function __construct(
        protected JobService $jobService
    ) {}

    /**
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $data = $this->jobService
            ->includes(['photos', 'category'])
            ->filters([
                'category_id' => 1,
                'author_id' => 1,
                'search' => 'lorem'
            ])
            ->page(2)
            ->get();

        return response()->json($data);
    }

    /**
     * @param ValidateABNRequest $request
     * @return JsonResponse
     */
    public function validateAbn(ValidateABNRequest $request): JsonResponse
    {
        $ab = $request->get('abn');

       return response()->json([
           'valid' => true,
           'abn' => $ab
       ]);
    }
}
