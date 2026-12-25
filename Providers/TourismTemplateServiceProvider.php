<?php

namespace Templates\Tourism\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class TourismTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Tourism';

    protected string $moduleNameLower = 'tourism';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
