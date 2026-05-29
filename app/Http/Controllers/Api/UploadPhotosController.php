<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\UploadPhotosRequest;
use App\Services\MemberPhotoService;

class UploadPhotosController extends Controller
{
    public function __invoke(UploadPhotosRequest $request, MemberPhotoService $memberPhotoService)
    {
        $isUploaded = $memberPhotoService->uploadImage($request);
    }
}
