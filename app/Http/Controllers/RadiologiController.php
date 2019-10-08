<?php


namespace App\Http\Controllers;

use App\Http\Responses\RadiologiFormResponse;
use App\Repositories\LogRadiologiRepository;

class RadiologiController extends Controller
{
    public function show($id, LogRadiologiRepository $logRadiologiRepository)
    {
        $radiologi = $logRadiologiRepository->get($id);

        return new RadiologiFormResponse($radiologi);
    }
}
