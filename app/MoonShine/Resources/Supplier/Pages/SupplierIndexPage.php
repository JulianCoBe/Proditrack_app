<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Supplier\Pages;

use MoonShine\Laravel\Pages\Crud\IndexPage;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Email;
use MoonShine\Support\ListOf;

class SupplierIndexPage extends IndexPage
{
    protected bool $isLazy = true;

    protected function fields(): iterable
    {
        return [
            ID::make()->sortable(),
            Text::make('Nombre', 'name')->sortable(),
            Email::make('Email', 'email'),
            Text::make('Teléfono', 'phone'),
        ];
    }

    protected function buttons(): ListOf
    {
        return parent::buttons();
    }
}
