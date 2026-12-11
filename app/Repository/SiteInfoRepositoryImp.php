<?php

namespace App\Repository;

use App\Contracts\Interfaces\HeroRepository;
use App\Contracts\Interfaces\SiteInfoRepository;
use App\Models\Hero;
use App\Models\SiteInfo;

class SiteInfoRepositoryImp implements SiteInfoRepository
{
    public function getAll()
    {
        return SiteInfo::all();
    }
    public function store(array $data)
    {
        $result = SiteInfo::create($data);
        return $result;
    }
    public function delete(SiteInfo $siteInfo)
    {
        $siteInfo->delete();
        return $siteInfo;
    }
}
