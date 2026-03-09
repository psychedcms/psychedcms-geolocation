<?php

declare(strict_types=1);

namespace PsychedCms\Geolocation\Attribute;

use Attribute;
use PsychedCms\Core\Attribute\Field\FieldAttribute;

#[Attribute(Attribute::TARGET_PROPERTY)]
final class GeolocationField extends FieldAttribute
{
    public function __construct(
        public readonly string $provider = 'google',
        public readonly int $defaultZoom = 13,
        public readonly ?float $defaultLat = null,
        public readonly ?float $defaultLng = null,
        ?string $label = null,
        ?string $group = null,
        ?string $placeholder = null,
        ?string $info = null,
        ?string $prefix = null,
        ?string $postfix = null,
        bool $separator = false,
        ?string $class = null,
        mixed $default = null,
        bool $required = false,
        bool $readonly = false,
        ?string $pattern = null,
        bool $index = false,
        bool $searchable = false,
        bool $translatable = false,
        bool $sanitise = true,
        ?bool $allowHtml = null,
    ) {
        parent::__construct(
            label: $label,
            group: $group,
            placeholder: $placeholder,
            info: $info,
            prefix: $prefix,
            postfix: $postfix,
            separator: $separator,
            class: $class,
            default: $default,
            required: $required,
            readonly: $readonly,
            pattern: $pattern,
            index: $index,
            searchable: $searchable,
            translatable: $translatable,
            sanitise: $sanitise,
            allowHtml: $allowHtml,
        );
    }

    public function getFieldType(): string
    {
        return 'geolocation';
    }

    /**
     * @return array<string, mixed>
     */
    public function toSchemaArray(): array
    {
        $schema = parent::toSchemaArray();

        if ($this->provider !== 'google') {
            $schema['provider'] = $this->provider;
        }

        if ($this->defaultZoom !== 13) {
            $schema['defaultZoom'] = $this->defaultZoom;
        }

        if ($this->defaultLat !== null) {
            $schema['defaultLat'] = $this->defaultLat;
        }

        if ($this->defaultLng !== null) {
            $schema['defaultLng'] = $this->defaultLng;
        }

        return $schema;
    }
}
