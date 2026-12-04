<?php

namespace Tests\Unit;

use App\Enums\ProductCategory;
use App\Enums\ProductStyle;
use App\Http\Requests\ProductFilterRequest;
use App\Repositories\ProductRepository;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class ProductFilterRequestTest extends TestCase
{
    public function test_valid_catalog_filters_are_accepted(): void
    {
        $request = new ProductFilterRequest;
        $filters = [
            'category' => [ProductCategory::NATURE_LANDSCAPES->value, ProductCategory::PEOPLE_PORTRAITS->value],
            'style' => [ProductStyle::PHOTO_REALISM->value],
            'search' => 'landscape',
        ];

        $validator = Validator::make($filters, $request->rules());

        $this->assertTrue($validator->passes());
        $this->assertEquals($filters, $validator->validated());
        $this->assertTrue(Validator::make([], $request->rules())->passes());
        $this->assertTrue(Validator::make(['category' => [], 'style' => []], $request->rules())->passes());
    }

    public function test_invalid_filters_are_rejected_before_querying_products(): void
    {
        Queue::fake();
        $this->withoutMiddleware([
            \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
            \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
            \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class,
        ]);
        $repository = $this->mock(ProductRepository::class);
        $repository->shouldNotReceive('get');

        $invalidFilters = [
            ['category' => ProductCategory::NATURE_LANDSCAPES->value],
            ['style' => ProductStyle::PHOTO_REALISM->value],
            ['category' => ['unknown-category']],
            ['category' => ['people & portraits']],
            ['category' => ['Style']],
            ['category' => ["1' AND 1=1 UNION SELECT NULL-- -"]],
            ['category' => ["Style & Aesthetics' ORDER BY 1-- -"]],
            ['category' => ['Style & Aesthetics AND EXTRACTVALUE(6332,CONCAT(0x7e,((SELECT (ELT(6332=6332,1)))),0x7e))-- -']],
            ['style' => ['unknown-style']],
            ['category' => [['nested-value']]],
            ['style' => [['nested-value']]],
            ['category' => ['']],
            ['search' => ['landscape']],
        ];

        foreach ($invalidFilters as $filters) {
            $url = route('products.index', $filters);
            $field = array_key_first($filters);

            $response = $this->getJson($url);
            $errors = $response->json('errors');
            $errorField = array_key_first($errors);

            $response->assertUnprocessable();
            $this->assertNotEmpty($errors);
            $this->assertStringStartsWith($field, $errorField);
        }

        $catalogUrl = route('products.index');
        $invalidUrl = route('products.index', ['category' => ['people & portraits']]);
        $response = $this->from($catalogUrl)->get($invalidUrl);
        $response->assertRedirect($catalogUrl)->assertSessionHasErrors('category.0');

        Queue::assertNothingPushed();
    }
}
