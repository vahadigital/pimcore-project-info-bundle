<?php

namespace VahaDigital\ProjectInfoBundle;

use Pimcore\Extension\Bundle\AbstractPimcoreBundle;

class ProjectInfoBundle extends AbstractPimcoreBundle
{
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }
}