<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Order\Pages;

use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;
use MoonShine\Support\ListOf;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Relationships\BelongsTo;
use MoonShine\UI\Fields\Relationships\BelongsToMany;
use App\MoonShine\Resources\Customer\CustomerResource;
use App\MoonShine\Resources\Product\ProductResource;
use MoonShine\UI\Components\Layout\Box;

class OrderFormPage extends FormPage
{
    protected function fields(): iterable
    {
        return [
            Box::make([
                ID::make(),
                BelongsTo::make('Cliente', 'customer', resource: CustomerResource::class)->required(),
                Number::make('Total', 'total')->min(0)->step(0.01)->default(0),
                Select::make('Estado', 'status')
                    ->options([
                        'pending' => 'Pendiente',
                        'completed' => 'Completado',
                        'cancelled' => 'Cancelado',
                    ])
                    ->default('pending')
                    ->required(),
                BelongsToMany::make('Productos', 'products', resource: ProductResource::class)
                    ->fields([
                        Number::make('Cantidad', 'quantity')->min(1)->default(1),
                        Number::make('Precio', 'price')->min(0)->step(0.01),
                    ]),
            ]),
        ];
    }

    protected function buttons(): ListOf
    {
        return parent::buttons();
    }

    protected function formButtons(): ListOf
    {
        return parent::formButtons();
    }

    protected function rules(DataWrapperContract $item): array
    {
        return [
            'customer_id' => ['required', 'exists:customers,id'],
            'total' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:pending,completed,cancelled'],
        ];
    }
}
