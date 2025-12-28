<?php

declare(strict_types=1);

namespace App\MoonShine\Layouts;

use MoonShine\ColorManager\Palettes\NeutralPalette;
use MoonShine\Laravel\Layouts\AppLayout;
use MoonShine\Contracts\ColorManager\PaletteContract;

final class MoonShineLayout extends AppLayout
{
    /**
     * @var null|class-string<PaletteContract>
     */
    protected ?string $palette = NeutralPalette::class;

    protected function menu(): array
    {
        return $this->autoloadMenu(onlyIcons: true);
    }
}
