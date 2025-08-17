<?php

namespace VahaDigital\ProjectInfoBundle\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;
use VahaDigital\ProjectInfoBundle\Service\ProjectInfoService;

class ProjectInfoExtension extends AbstractExtension
{
    private ProjectInfoService $projectInfoService;

    public function __construct(ProjectInfoService $projectInfoService)
    {
        $this->projectInfoService = $projectInfoService;
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('project_name', [$this, 'getProjectName']),
            new TwigFunction('project_display_name', [$this, 'getProjectDisplayName']),
            new TwigFunction('project_info', [$this, 'getProjectInfo']),
        ];
    }

    /**
     * Get project name
     */
    public function getProjectName(): string
    {
        return $this->projectInfoService->getProjectName();
    }

    /**
     * Get project display name (with environment if not prod)
     */
    public function getProjectDisplayName(): string
    {
        return $this->projectInfoService->getDisplayName();
    }

    /**
     * Get all project information
     */
    public function getProjectInfo(): array
    {
        return $this->projectInfoService->getProjectInfo();
    }
}