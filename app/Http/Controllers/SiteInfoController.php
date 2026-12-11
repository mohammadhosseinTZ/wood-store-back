<?php

namespace App\Http\Controllers;

use App\Contracts\Interfaces\SiteInfoRepository;
use App\Http\Requests\SiteInfoRequest;
use App\Models\SiteInfo;

class SiteInfoController extends ApiController
{
    private $siteInfoRepository;

    public function __construct(SiteInfoRepository $siteInfoRepository)
    {
        $this->siteInfoRepository = $siteInfoRepository;
    }
    public function index()
    {
        return $this->successResponse($this->siteInfoRepository->getAll(), 200);
    }
    public function store(SiteInfoRequest $siteInfoRequest)
    {
        return $this->successResponse($this->siteInfoRepository->store($siteInfoRequest->validated()), 200);
    }
    public function destroy(SiteInfo $siteInfo)
    {
        $result = $this->siteInfoRepository->delete($siteInfo);
        return $this->successResponse($result, 200);
    }
}
