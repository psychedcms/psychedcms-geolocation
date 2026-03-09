<?php

declare(strict_types=1);

namespace PsychedCms\Geolocation\Tests\Attribute;

use Attribute;
use PHPUnit\Framework\TestCase;
use PsychedCms\Core\Attribute\Field\FieldAttributeInterface;
use PsychedCms\Geolocation\Attribute\GeolocationField;
use ReflectionClass;

final class GeolocationFieldTest extends TestCase
{
    public function testImplementsFieldAttributeInterface(): void
    {
        $attribute = new GeolocationField();

        $this->assertInstanceOf(FieldAttributeInterface::class, $attribute);
    }

    public function testGetFieldTypeReturnsGeolocation(): void
    {
        $attribute = new GeolocationField();

        $this->assertSame('geolocation', $attribute->getFieldType());
    }

    public function testProviderOmittedWhenDefault(): void
    {
        $attribute = new GeolocationField();
        $schema = $attribute->toSchemaArray();

        $this->assertArrayNotHasKey('provider', $schema);
    }

    public function testProviderIncludedWhenCustom(): void
    {
        $attribute = new GeolocationField(provider: 'mapbox');
        $schema = $attribute->toSchemaArray();

        $this->assertArrayHasKey('provider', $schema);
        $this->assertSame('mapbox', $schema['provider']);
    }

    public function testDefaultZoomOmittedWhenDefault(): void
    {
        $attribute = new GeolocationField();
        $schema = $attribute->toSchemaArray();

        $this->assertArrayNotHasKey('defaultZoom', $schema);
    }

    public function testDefaultZoomIncludedWhenCustom(): void
    {
        $attribute = new GeolocationField(defaultZoom: 8);
        $schema = $attribute->toSchemaArray();

        $this->assertArrayHasKey('defaultZoom', $schema);
        $this->assertSame(8, $schema['defaultZoom']);
    }

    public function testDefaultLatOmittedWhenNull(): void
    {
        $attribute = new GeolocationField();
        $schema = $attribute->toSchemaArray();

        $this->assertArrayNotHasKey('defaultLat', $schema);
    }

    public function testDefaultLatIncludedWhenSet(): void
    {
        $attribute = new GeolocationField(defaultLat: 48.8566);
        $schema = $attribute->toSchemaArray();

        $this->assertArrayHasKey('defaultLat', $schema);
        $this->assertSame(48.8566, $schema['defaultLat']);
    }

    public function testDefaultLngOmittedWhenNull(): void
    {
        $attribute = new GeolocationField();
        $schema = $attribute->toSchemaArray();

        $this->assertArrayNotHasKey('defaultLng', $schema);
    }

    public function testDefaultLngIncludedWhenSet(): void
    {
        $attribute = new GeolocationField(defaultLng: 2.3522);
        $schema = $attribute->toSchemaArray();

        $this->assertArrayHasKey('defaultLng', $schema);
        $this->assertSame(2.3522, $schema['defaultLng']);
    }

    public function testAllOptionsTogetherSchema(): void
    {
        $attribute = new GeolocationField(
            provider: 'mapbox',
            defaultZoom: 10,
            defaultLat: 51.5074,
            defaultLng: -0.1278,
            label: 'Location',
            group: 'geo',
            required: true,
        );
        $schema = $attribute->toSchemaArray();

        $this->assertSame('geolocation', $schema['type']);
        $this->assertSame('mapbox', $schema['provider']);
        $this->assertSame(10, $schema['defaultZoom']);
        $this->assertSame(51.5074, $schema['defaultLat']);
        $this->assertSame(-0.1278, $schema['defaultLng']);
        $this->assertSame('Location', $schema['label']);
        $this->assertSame('geo', $schema['group']);
        $this->assertTrue($schema['required']);
    }

    public function testParentPropertiesPassThrough(): void
    {
        $attribute = new GeolocationField(
            label: 'Map Pin',
            group: 'location',
            required: true,
        );
        $schema = $attribute->toSchemaArray();

        $this->assertSame('Map Pin', $schema['label']);
        $this->assertSame('location', $schema['group']);
        $this->assertTrue($schema['required']);
    }

    public function testAttributeTargetsPropertyOnly(): void
    {
        $reflection = new ReflectionClass(GeolocationField::class);
        $attributes = $reflection->getAttributes(Attribute::class);

        $this->assertCount(1, $attributes);

        $attributeInstance = $attributes[0]->newInstance();
        $this->assertSame(Attribute::TARGET_PROPERTY, $attributeInstance->flags);
    }
}
