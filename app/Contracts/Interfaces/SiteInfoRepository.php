<?php

namespace App\Contracts\Interfaces;

interface SiteInfoRepository
{
    public function getAll();
    public function store(array $data);
    public function delete(\App\Models\SiteInfo $siteInfo);
}
