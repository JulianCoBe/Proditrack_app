<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Customer;

use Illuminate\Database\Eloquent\Model;
use App\Models\Customer;
use App\MoonShine\Resources\Customer\Pages\CustomerIndexPage;
use App\MoonShine\Resources\Customer\Pages\CustomerFormPage;
use App\MoonShine\Resources\Customer\Pages\CustomerDetailPage;

use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\Contracts\Core\PageContract;

/**
 * @extends ModelResource<Customer, CustomerIndexPage, CustomerFormPage, CustomerDetailPage>
 */
class CustomerResource extends ModelResource
{
    protected string $model = Customer::class;

    protected string $title = 'Clientes';

    protected string $column = 'name';

    public function getUriKey(): string
    {
        return 'customer-resource';
    }

    /**
     * @return list<class-string<PageContract>>
     */
    protected function pages(): array
    {
        return [
            CustomerIndexPage::class,
            CustomerFormPage::class,
            CustomerDetailPage::class,
        ];
    }
}
