<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Attribute;
use App\Models\Currency;
use App\Models\ShippingMethod;
use App\Models\TaxRate;
use App\Models\Coupon;
use App\Models\CmsPage;
use App\Models\BlogCategory;
use App\Models\BlogTag;
use App\Models\User;
use Illuminate\Http\Request;

class DropdownController extends Controller
{
    protected $sources = [
        'categories' => ['model' => Category::class, 'value' => 'id', 'label' => 'name', 'scope' => 'active'],
        'brands' => ['model' => Brand::class, 'value' => 'id', 'label' => 'name', 'scope' => 'active'],
        'roles' => ['model' => Role::class, 'value' => 'id', 'label' => 'name'],
        'permissions' => ['model' => Permission::class, 'value' => 'id', 'label' => 'name'],
        'attributes' => ['model' => Attribute::class, 'value' => 'id', 'label' => 'name'],
        'currencies' => ['model' => Currency::class, 'value' => 'id', 'label' => 'name'],
        'shipping_methods' => ['model' => ShippingMethod::class, 'value' => 'id', 'label' => 'name'],
        'tax_rates' => ['model' => TaxRate::class, 'value' => 'id', 'label' => 'name'],
        'coupons' => ['model' => Coupon::class, 'value' => 'id', 'label' => 'code'],
        'cms_pages' => ['model' => CmsPage::class, 'value' => 'id', 'label' => 'title'],
        'blog_categories' => ['model' => BlogCategory::class, 'value' => 'id', 'label' => 'name'],
        'blog_tags' => ['model' => BlogTag::class, 'value' => 'id', 'label' => 'name'],
        'vendors' => ['model' => User::class, 'value' => 'id', 'label' => 'name', 'scope' => 'vendor'],
        'customers' => ['model' => User::class, 'value' => 'id', 'label' => 'name', 'scope' => 'customer'],
        'users' => ['model' => User::class, 'value' => 'id', 'label' => 'name'],
    ];

    public function __invoke(Request $request, $type)
    {
        if (!isset($this->sources[$type])) {
            return $this->errorResponse('Invalid dropdown type: ' . $type, 400);
        }

        try {
            $config = $this->sources[$type];
            $query = $config['model']::query();

            if (isset($config['scope'])) {
                $scope = $config['scope'];
                if (method_exists($config['model'], 'scope' . ucfirst($scope))) {
                    $query->$scope();
                }
            }

            if ($request->filled('q')) {
                $label = $config['label'];
                $query->where($label, 'like', '%' . $request->q . '%');
            }

            $items = $query->orderBy($config['label'])->limit(100)->get();

            $data = $items->map(function ($item) use ($config) {
                return [
                    'id' => $item->{$config['value']},
                    'label' => $item->{$config['label']},
                ];
            });

            return $this->successResponse($data);
        } catch (\Exception $e) {
            \Log::error('Dropdown error: ' . $e->getMessage());
            return $this->errorResponse('Failed to load ' . $type, 500);
        }
    }
}
