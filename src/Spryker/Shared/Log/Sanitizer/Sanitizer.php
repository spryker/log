<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Shared\Log\Sanitizer;

use Spryker\Service\Kernel\Locator;
use Spryker\Service\UtilSanitize\UtilSanitizeServiceInterface;

/**
 * @deprecated Use {@link \Spryker\Service\UtilSanitize\UtilSanitizeServiceInterface::sanitizeArray()} instead.
 */
class Sanitizer implements SanitizerInterface
{
    /**
     * @param array<string> $sanitizeKeys
     */
    public function __construct(
        protected array $sanitizeKeys,
        protected string $sanitizedValue,
        protected ?UtilSanitizeServiceInterface $utilSanitizeService = null,
    ) {
    }

    /**
     * @param array<mixed> $data
     *
     * @return array<mixed>
     */
    public function sanitize(array $data)
    {
        return $this->getUtilSanitizeService()->sanitizeArray($data, $this->sanitizeKeys, $this->sanitizedValue);
    }

    /**
     * @param mixed $value
     * @param string $key
     *
     * @return mixed
     */
    public function sanitizeValue($value, $key)
    {
        return $this->getUtilSanitizeService()->sanitizeArrayValue($value, $key, $this->sanitizeKeys, $this->sanitizedValue);
    }

    protected function getUtilSanitizeService(): UtilSanitizeServiceInterface
    {
        if ($this->utilSanitizeService === null) {
            /** @phpstan-ignore method.notFound */
            $this->utilSanitizeService = Locator::getInstance()->utilSanitize()->service();
        }

        return $this->utilSanitizeService;
    }
}
