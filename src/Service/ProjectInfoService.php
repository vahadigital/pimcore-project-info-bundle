<?php

namespace VahaDigital\ProjectInfoBundle\Service;

class ProjectInfoService
{
    /**
     * Get project name from environment variable
     */
    public function getProjectName(): string
    {
        return $_ENV['PROJECT_NAME'] ?? 'Pimcore Project';
    }

    /**
     * Get application environment
     */
    public function getEnvironment(): string
    {
        return $_ENV['APP_ENV'] ?? 'dev';
    }

    /**
     * Get display name with environment if not production
     */
    public function getDisplayName(): string
    {
        $projectName = $this->getProjectName();
        $environment = $this->getEnvironment();

        if ($environment !== 'prod') {
            return $projectName . ' (' . strtoupper($environment) . ')';
        }

        return $projectName;
    }

    /**
     * Get all project information as array
     */
    public function getProjectInfo(): array
    {
        return [
            'name' => $this->getProjectName(),
            'environment' => $this->getEnvironment(),
            'display_name' => $this->getDisplayName(),
            'is_production' => $this->getEnvironment() === 'prod',
            'is_development' => $this->getEnvironment() === 'dev',
        ];
    }
}